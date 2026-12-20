<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class DatabaseMigrationRunner
{
    private const BACKUP_DIRECTORY = 'app/private/database-backups';

    private const BACKUP_PATTERN = 'database-*.sql.gz';

    /**
     * Create and verify a private database backup, then run migrations and optimize.
     */
    public function run(): string
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }
        if (function_exists('ignore_user_abort')) {
            @ignore_user_abort(true);
        }

        $lockPath = storage_path('framework/database-migration.lock');
        $lock = @fopen($lockPath, 'c');

        if ($lock === false) {
            throw new DatabaseMigrationException('Could not create the migration lock. No backup or migrations were run.');
        }

        $locked = false;

        try {
            if (! @chmod($lockPath, 0600)) {
                throw new DatabaseMigrationException('Could not secure the migration lock. No backup or migrations were run.');
            }

            if (! flock($lock, LOCK_EX | LOCK_NB)) {
                throw new DatabaseMigrationException('Another database migration is already running.');
            }
            $locked = true;

            $backupPath = $this->createDatabaseBackup();
            $backupFilename = basename($backupPath);

            try {
                $this->removeExpiredBackups(dirname($backupPath));
            } catch (Throwable) {
                throw new DatabaseMigrationException(
                    "The backup {$backupFilename} was created and kept, but expired backup cleanup failed. Migrations were not run."
                );
            }

            $this->runArtisanStep('migrate', ['--force' => true], 'Database migrations', $backupFilename);
            $this->runArtisanStep('optimize', [], 'Laravel optimization', $backupFilename);

            return $backupFilename;
        } finally {
            if ($locked) {
                flock($lock, LOCK_UN);
            }

            fclose($lock);
        }
    }

    private function createDatabaseBackup(): string
    {
        try {
            $connection = DB::connection()->getConfig();
        } catch (Throwable) {
            throw new DatabaseMigrationException('Could not read the active database configuration. No migrations were run.');
        }

        if (strtolower((string) ($connection['driver'] ?? '')) !== 'mysql') {
            throw new DatabaseMigrationException('A verified backup is only supported for MySQL. No migrations were run.');
        }

        if (! function_exists('proc_open')) {
            throw new DatabaseMigrationException('The server must allow PHP proc_open to create and verify a MySQL backup. No migrations were run.');
        }

        $bash = $this->resolveExecutable('bash');
        $mysqldump = $this->resolveExecutable('mysqldump');
        $gzip = $this->resolveExecutable('gzip');
        $database = trim((string) ($connection['database'] ?? ''));

        if ($database === '') {
            throw new DatabaseMigrationException('The active MySQL connection has no database name. No migrations were run.');
        }

        $backupDirectory = $this->ensurePrivateBackupDirectory();
        $timestamp = now()->utc()->format('Ymd\THis\Z');
        $backupPath = $backupDirectory.DIRECTORY_SEPARATOR.'database-'.$timestamp.'.sql.gz';
        if (file_exists($backupPath)) {
            $backupPath = $backupDirectory.DIRECTORY_SEPARATOR.'database-'.$timestamp.'-'.bin2hex(random_bytes(4)).'.sql.gz';
        }

        $temporaryBackupPath = $backupPath.'.tmp';
        $credentialsPath = tempnam(sys_get_temp_dir(), 'laravel-mysql-');

        if ($credentialsPath === false) {
            throw new DatabaseMigrationException('Could not create temporary MySQL credentials. No migrations were run.');
        }

        try {
            $credentialContents = $this->makeCredentialsFileContents($connection);
            if (file_put_contents($credentialsPath, $credentialContents, LOCK_EX) === false || ! @chmod($credentialsPath, 0600)) {
                throw new DatabaseMigrationException('Could not securely prepare temporary MySQL credentials. No migrations were run.');
            }

            $dumpCommand = implode(' ', [
                escapeshellarg($mysqldump),
                '--defaults-extra-file='.escapeshellarg($credentialsPath),
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--hex-blob',
                '--no-tablespaces',
                escapeshellarg($database),
            ]);

            $shellCommand = 'umask 077; '.$dumpCommand.' | '.escapeshellarg($gzip).' -c > '.escapeshellarg($temporaryBackupPath);
            $dumpProcess = new Process([$bash, '-o', 'pipefail', '-c', $shellCommand]);
            $dumpProcess->setTimeout(1200);
            $dumpProcess->run();

            if (! $dumpProcess->isSuccessful()) {
                throw new DatabaseMigrationException('The MySQL backup command failed. No migrations were run. Check that Hostinger permits mysqldump and gzip.');
            }

            $hasBackupContent = false;
            $verification = new Process([$gzip, '-dc', $temporaryBackupPath]);
            $verification->disableOutput();
            $verification->setTimeout(1200);
            $verification->run(function (string $type, string $buffer) use (&$hasBackupContent): void {
                if ($type === Process::OUT && trim($buffer) !== '') {
                    $hasBackupContent = true;
                }
            });

            if (! $verification->isSuccessful() || ! $hasBackupContent || ! is_file($temporaryBackupPath) || (filesize($temporaryBackupPath) ?: 0) < 21) {
                throw new DatabaseMigrationException('The compressed database backup failed verification. No migrations were run.');
            }

            if (! @chmod($temporaryBackupPath, 0600) || ! @rename($temporaryBackupPath, $backupPath)) {
                throw new DatabaseMigrationException('Could not securely save the verified database backup. No migrations were run.');
            }

            return $backupPath;
        } catch (DatabaseMigrationException $exception) {
            @unlink($temporaryBackupPath);
            throw $exception;
        } catch (Throwable) {
            @unlink($temporaryBackupPath);
            throw new DatabaseMigrationException('The MySQL backup process failed. No migrations were run.');
        } finally {
            if (is_file($credentialsPath) && ! @unlink($credentialsPath)) {
                throw new DatabaseMigrationException('Temporary MySQL credentials could not be removed. Migrations were not run. Contact the hosting administrator.');
            }
        }
    }

    private function makeCredentialsFileContents(array $connection): string
    {
        $lines = [
            '[client]',
            'user='.$this->quoteMySqlOption((string) ($connection['username'] ?? '')),
            'password='.$this->quoteMySqlOption((string) ($connection['password'] ?? '')),
        ];

        $socket = trim((string) ($connection['unix_socket'] ?? ''));
        if ($socket !== '') {
            $lines[] = 'socket='.$this->quoteMySqlOption($socket);
        } else {
            $host = $connection['host'] ?? 'localhost';
            if (is_array($host)) {
                if (count($host) !== 1) {
                    throw new DatabaseMigrationException('The active MySQL connection has an unsupported host configuration. No migrations were run.');
                }
                $host = reset($host);
            }

            $lines[] = 'host='.$this->quoteMySqlOption((string) $host);
            $lines[] = 'port='.$this->quoteMySqlOption((string) ($connection['port'] ?? '3306'));
        }

        return implode("\n", $lines)."\n";
    }

    private function quoteMySqlOption(string $value): string
    {
        return '"'.str_replace(
            ['\\', '"', "\r", "\n"],
            ['\\\\', '\\"', '\\r', '\\n'],
            $value
        ).'"';
    }

    private function resolveExecutable(string $name): string
    {
        $searchPath = getenv('PATH');
        foreach (explode(PATH_SEPARATOR, is_string($searchPath) ? $searchPath : '') as $directory) {
            if ($directory === '') {
                continue;
            }

            $path = rtrim($directory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$name;
            if (is_file($path) && is_executable($path)) {
                return $path;
            }
        }

        throw new DatabaseMigrationException("The server must provide {$name}. No migrations were run.");
    }

    private function ensurePrivateBackupDirectory(): string
    {
        $backupDirectory = storage_path(self::BACKUP_DIRECTORY);
        $privateDirectory = storage_path('app/private');

        if (is_link($privateDirectory) || is_link($backupDirectory)) {
            throw new DatabaseMigrationException('The private backup directory cannot be a symbolic link. No migrations were run.');
        }

        if (! is_dir($backupDirectory) && ! @mkdir($backupDirectory, 0700, true) && ! is_dir($backupDirectory)) {
            throw new DatabaseMigrationException('Could not create the private database backup directory. No migrations were run.');
        }

        if (! @chmod($backupDirectory, 0700)) {
            throw new DatabaseMigrationException('Could not secure the private database backup directory. No migrations were run.');
        }

        $resolvedDirectory = realpath($backupDirectory);
        $publicDirectory = realpath(public_path());
        if ($resolvedDirectory === false || $publicDirectory === false || $resolvedDirectory === $publicDirectory || str_starts_with($resolvedDirectory, $publicDirectory.DIRECTORY_SEPARATOR)) {
            throw new DatabaseMigrationException('The configured backup directory is not safely outside the public web directory. No migrations were run.');
        }

        return $resolvedDirectory;
    }

    private function removeExpiredBackups(string $backupDirectory): void
    {
        $expiredBefore = now()->subDays(30)->timestamp;

        foreach (glob($backupDirectory.DIRECTORY_SEPARATOR.self::BACKUP_PATTERN) ?: [] as $path) {
            if (is_link($path) || ! is_file($path)) {
                continue;
            }

            $modifiedAt = filemtime($path);
            if ($modifiedAt !== false && $modifiedAt < $expiredBefore && ! @unlink($path)) {
                throw new RuntimeException('Expired backup cleanup failed.');
            }
        }
    }

    private function runArtisanStep(string $command, array $arguments, string $stepName, string $backupFilename): void
    {
        try {
            $exitCode = Artisan::call($command, $arguments);
        } catch (Throwable) {
            throw new DatabaseMigrationException("{$stepName} failed. The backup {$backupFilename} was kept.");
        }

        if ($exitCode !== 0) {
            throw new DatabaseMigrationException("{$stepName} failed with exit code {$exitCode}. The backup {$backupFilename} was kept.");
        }
    }
}
