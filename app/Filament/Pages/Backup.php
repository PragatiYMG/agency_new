<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class Backup extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static string $view = 'filament.pages.backup';
    protected static ?string $navigationGroup = 'System';
    
    public $progress = '';
    public $isProcessing = false;

    public function createBackup()
    {
        try {
            $this->isProcessing = true;
            $this->progress = 'Starting backup...';
            
            $timestamp = date('Y-m-d_H-i-s');
            $backupDir = storage_path('app/backups');
            
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Database backup
            $this->progress = 'Backing up database...';
            $dbFile = $backupDir . '/database_' . $timestamp . '.sql';
            
            $password = config('database.connections.mysql.password');
            $passwordArg = $password ? '-p' . $password : '';
            
            $command = sprintf(
                'C:\\xampp\\mysql\\bin\\mysqldump.exe -u%s %s %s > %s 2>&1',
                config('database.connections.mysql.username'),
                $passwordArg,
                config('database.connections.mysql.database'),
                $dbFile
            );
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0 || !file_exists($dbFile)) {
                throw new \Exception('Database backup failed');
            }

            // Create ZIP
            $this->progress = 'Creating ZIP archive...';
            $zipFile = $backupDir . '/backup_' . $timestamp . '.zip';
            $zip = new ZipArchive();
            
            if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
                // Add database
                $this->progress = 'Adding database to archive...';
                $zip->addFile($dbFile, 'database.sql');
                
                // Add application files
                $this->progress = 'Adding app files...';
                $this->addDirectoryToZip($zip, base_path('app'), 'app');
                
                $this->progress = 'Adding config files...';
                $this->addDirectoryToZip($zip, base_path('config'), 'config');
                
                $this->progress = 'Adding database migrations...';
                $this->addDirectoryToZip($zip, base_path('database'), 'database');
                
                $this->progress = 'Adding routes...';
                $this->addDirectoryToZip($zip, base_path('routes'), 'routes');
                
                $this->progress = 'Adding resources...';
                $this->addDirectoryToZip($zip, base_path('resources'), 'resources');
                
                if (file_exists(base_path('.env'))) {
                    $zip->addFile(base_path('.env'), '.env');
                }
                if (file_exists(base_path('composer.json'))) {
                    $zip->addFile(base_path('composer.json'), 'composer.json');
                }
                
                $this->progress = 'Finalizing backup...';
                $zip->close();
                
                // Delete temp SQL file
                unlink($dbFile);
                
                $this->isProcessing = false;
                $this->progress = 'Backup completed!';
                
                Notification::make()
                    ->title('Backup created successfully')
                    ->body('File: ' . basename($zipFile))
                    ->success()
                    ->send();
                
                $this->dispatch('backup-complete');
            } else {
                throw new \Exception('Failed to create ZIP file');
            }
            
        } catch (\Exception $e) {
            $this->isProcessing = false;
            $this->progress = 'Backup failed!';
            
            Notification::make()
                ->title('Backup failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    private function addDirectoryToZip($zip, $dir, $zipDir)
    {
        if (!is_dir($dir)) return;
        
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipDir . '/' . substr($filePath, strlen($dir) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }

    public function getBackups()
    {
        $backupDir = storage_path('app/backups');
        if (!file_exists($backupDir)) {
            return [];
        }

        $files = glob($backupDir . '/backup_*.zip');
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'name' => basename($file),
                'size' => $this->formatBytes(filesize($file)),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'path' => $file,
            ];
        }

        return array_reverse($backups);
    }

    public function downloadBackup($filename)
    {
        $file = storage_path('app/backups/' . $filename);
        if (file_exists($file)) {
            return response()->download($file);
        }
    }

    public function deleteBackup($filename)
    {
        $file = storage_path('app/backups/' . $filename);
        if (file_exists($file)) {
            unlink($file);
            Notification::make()
                ->title('Backup deleted')
                ->success()
                ->send();
        }
    }

    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
