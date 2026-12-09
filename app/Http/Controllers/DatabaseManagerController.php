<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use RuntimeException;
use Throwable;

class DatabaseManagerController extends Controller
{
    private string $sourceDatabase = 'fixorav2';
    private string $mirrorDatabase = 'fixorav2_mirror';

    private function backupDirectory(): string
    {
        return storage_path('app/private/database-backups');
    }

    public function index()
    {
        $directory = $this->backupDirectory();

        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }

        $files = glob($directory . '/fixorav2_*.sql') ?: [];

        usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

        $backups = array_map(function ($file) {
            return [
                'filename' => basename($file),
                'size' => filesize($file),
                'date' => date('d-m-Y H:i:s', filemtime($file)),
            ];
        }, $files);

        return view('admin.database', [
            'authUser' => Auth::user(),
            'backups' => $backups,
            'sourceDatabase' => $this->sourceDatabase,
            'mirrorDatabase' => $this->mirrorDatabase,
        ]);
    }

    private function createDatabaseCredentials(): string
    {
        $connectionName = config('database.default');
        $connection = config("database.connections.{$connectionName}");

        if (!$connection) {
            throw new RuntimeException('Konfigurasi database Laravel tidak ditemukan.');
        }

        $directory = $this->backupDirectory();

        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }

        $escape = static function ($value) {
            return '"' . str_replace(
                ["\\", '"', "\n", "\r"],
                ["\\\\", '\\"', "\\n", "\\r"],
                (string) $value
            ) . '"';
        };

        $content = "[client]\n";
        $content .= 'host=' . $escape($connection['host'] ?? 'localhost') . "\n";
        $content .= 'port=' . (int) ($connection['port'] ?? 3306) . "\n";
        $content .= 'user=' . $escape($connection['username'] ?? '') . "\n";
        $content .= 'password=' . $escape($connection['password'] ?? '') . "\n";
        $content .= "default-character-set=utf8mb4\n";

        if (!empty($connection['unix_socket'])) {
            $content .= 'socket=' . $escape($connection['unix_socket']) . "\n";
        }

        $path = tempnam($directory, 'db-credentials-');

        if ($path === false || file_put_contents($path, $content) === false) {
            throw new RuntimeException('Tidak dapat membuat konfigurasi sementara database.');
        }

        chmod($path, 0600);

        return $path;
    }

    private function createBackup(string $prefix = 'fixorav2_'): string
    {
        $connectionName = config('database.default');
        $connection = config("database.connections.{$connectionName}");

        if (($connection['database'] ?? null) !== $this->sourceDatabase) {
            throw new RuntimeException('Database utama Laravel bukan fixorav2. Proses dibatalkan.');
        }

        $directory = $this->backupDirectory();

        if (!is_dir($directory) && !mkdir($directory, 0700, true)) {
            throw new RuntimeException('Folder backup tidak dapat dibuat.');
        }

        if (!is_writable($directory)) {
            throw new RuntimeException('Folder backup tidak dapat ditulis oleh server web.');
        }

        $filename = $prefix . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.sql';
        $dumpPath = $directory . '/' . $filename;
        $credentialsPath = $this->createDatabaseCredentials();
        $handle = fopen($dumpPath, 'xb');

        if (!$handle) {
            @unlink($credentialsPath);
            throw new RuntimeException('File backup tidak dapat dibuat.');
        }

        $stderr = '';

        try {
            $process = new Process([
                '/usr/bin/mysqldump',
                '--defaults-extra-file=' . $credentialsPath,
                '--single-transaction',
                '--routines',
                '--triggers',
                '--events',
                '--hex-blob',
                '--default-character-set=utf8mb4',
                '--add-drop-table',
                $this->sourceDatabase,
            ]);

            $process->setTimeout(3600);

            $process->run(function ($type, $buffer) use ($handle, &$stderr) {
                if ($type === Process::OUT) {
                    fwrite($handle, $buffer);
                } else {
                    $stderr .= $buffer;
                }
            });

            fflush($handle);

            if (!$process->isSuccessful()) {
                throw new RuntimeException('mysqldump gagal: ' . $stderr);
            }

            if (filesize($dumpPath) === 0) {
                throw new RuntimeException('File backup kosong.');
            }

            return $filename;
        } catch (Throwable $e) {
            @unlink($dumpPath);
            throw $e;
        } finally {
            fclose($handle);
            @unlink($credentialsPath);
        }
    }

    public function backup()
    {
        try {
            $filename = $this->createBackup();

            return back()->with(
                'status',
                'Backup database berhasil dibuat: ' . $filename
            );
        } catch (Throwable $e) {
            Log::error('Database backup gagal', ['error' => $e->getMessage()]);

            return back()->with(
                'error',
                'Backup gagal. Periksa log Laravel untuk detail kesalahan.'
            );
        }
    }

    public function mirror()
    {
        try {
            // Backup database utama terlebih dahulu.
            $filename = $this->createBackup('fixorav2_before_mirror_');
            $dumpPath = $this->backupDirectory() . '/' . $filename;

            // Pastikan target tidak sama dengan database utama.
            if ($this->sourceDatabase === $this->mirrorDatabase) {
                throw new RuntimeException('Database sumber dan target tidak boleh sama.');
            }

            $credentialsPath = $this->createDatabaseCredentials();

            try {
                $command = 'mysql'
                    . ' --defaults-extra-file=' . escapeshellarg($credentialsPath)
                    . ' --default-character-set=utf8mb4 '
                    . escapeshellarg($this->mirrorDatabase)
                    . ' < ' . escapeshellarg($dumpPath);

                $process = Process::fromShellCommandline($command);
                $process->setTimeout(3600);
                $process->run();

                if (!$process->isSuccessful()) {
                    throw new RuntimeException($process->getErrorOutput());
                }
            } finally {
                @unlink($credentialsPath);
            }

            return back()->with(
                'status',
                'Mirror berhasil diperbarui. Backup pengaman: ' . $filename
            );
        } catch (Throwable $e) {
            Log::error('Database mirror gagal', ['error' => $e->getMessage()]);

            return back()->with(
                'error',
                'Mirror gagal. Database utama tidak dijadikan target perubahan. Backup pengaman, jika sudah terbentuk, tetap disimpan.'
            );
        }
    }

    public function download(string $filename)
    {
        $filename = basename($filename);

        if (!preg_match('/\Afixorav2_(?:before_mirror_)?\d{8}_\d{6}_[a-f0-9]{8}\.sql\z/', $filename)) {
            abort(404);
        }

        $path = $this->backupDirectory() . '/' . $filename;

        if (!is_file($path)) {
            abort(404);
        }

        return response()->download($path, $filename, [
            'Content-Type' => 'application/sql',
        ]);
    }
}
