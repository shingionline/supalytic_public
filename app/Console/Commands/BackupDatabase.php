<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Spatie\DbDumper\Databases\MySql;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupDatabase extends Command
{
    protected $signature = 'db:backup';
    
    protected $description = 'Back up the database, zip the backup, and upload to S3';

    const MAX_BACKUPS = 5;

    public function handle()
    {
        $connectionName = config('database.default');

        $connectionConfig = config("database.connections.{$connectionName}");

        if (!$connectionConfig) {
            return $this->error("The database connection '{$connectionName}' is not configured.");
        }

        $databaseName = $connectionConfig['database'];
        $userName = $connectionConfig['username'];
        $password = $connectionConfig['password'];
        $host = $connectionConfig['host'];

        // File names
        $prefix = now()->format('Y-m-d_H-i-s') . '_backup';
        $fileName = $prefix . '.sql';
        $folder = 'backups/';

        // check if the folder exists, if not create it
        if (!Storage::disk('local')->exists($folder)) {
            $this->info('Creating backup folder ...');
            Storage::disk('local')->makeDirectory($folder);
        }

        $backupPath = $folder . $fileName;
        $zipFileName = $prefix . '.zip';
        $zipBackupPath = $folder . $zipFileName;

        // Exclude tables
        $excludedTables = ['sessions'];

        try {
            // Step 1: Dump the database to a temporary SQL file
            $this->info('Backing up database ...');
            MySql::create()
                 ->setDbName($databaseName)
                 ->setUserName($userName)
                 ->setPassword($password)
                 ->setHost($host)
                 ->excludeTables($excludedTables)
                 ->setDefaultCharacterSet('utf8mb4')
                 ->dumpToFile(Storage::path($backupPath));

            // Step 2: Create a zip file containing the SQL dump
            $this->info('Creating zip archive ...');
            $zip = new ZipArchive();
            $zipFilePath = Storage::path($zipBackupPath);

            if ($zip->open($zipFilePath, ZipArchive::CREATE) === true) {
                $sqlFilePath = Storage::path($backupPath);
                $zip->addFile($sqlFilePath, $fileName);
                $zip->close();
            } else {
                throw new Exception('Failed to create zip archive');
            }

            // Step 3: Upload the zip file to S3
            $this->info('Uploading to S3 ...');
            $zipContents = Storage::get($zipBackupPath);
            Storage::disk('s3')->put($zipBackupPath, $zipContents);

            // Step 4: Get the URL of the uploaded zip file
            $this->info('Getting S3 url ...');
            $url = Storage::disk('s3')->url($zipBackupPath);

            // Step 5: Cleaning up
            $this->info('Cleaning up ...');
            Storage::delete([$backupPath, $zipBackupPath]);

            // Step 6: Remove old backups
            $this->removeOldBackups($folder);

            // Output success message
            $this->info("Backup complete: $url");

        } catch (Exception $e) {
            $this->error('Backup failed: ' . $e->getMessage());
        }
    }

    private function removeOldBackups($folder)
    {
        $this->info('Removing old backups ...');

        $files = Storage::disk('s3')->files($folder);

        $files = collect($files)->sortByDesc(function ($file) use ($folder) {
            return Storage::disk('s3')->lastModified($file);
        })->values()->all();

        $filesToDelete = array_slice($files, self::MAX_BACKUPS);

        if (!empty($filesToDelete)) {
            Storage::disk('s3')->delete($filesToDelete);
            $this->info('Backups deleted: ' . count($filesToDelete));
        } else {
            $this->info('No old backups to delete');
        }
    }
}
