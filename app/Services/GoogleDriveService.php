<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Drive\DriveFile;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    protected GoogleClient $client;
    protected GoogleDrive $service;

    public function __construct()
    {
        $client = new GoogleClient();
        $client->setApplicationName(config('app.name', 'Laravel'));
        $client->setScopes([GoogleDrive::DRIVE_FILE]);
        
        // Gunakan OAuth Client ID & Secret
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setAccessType('offline');

        // Load Token
        $tokenPath = storage_path('app/private/google_token.json');
        
        if (file_exists($tokenPath)) {
            $accessToken = json_decode(file_get_contents($tokenPath), true);
            $client->setAccessToken($accessToken);
        } else {
            // Jika token belum ada, jangan error dulu, nanti akan gagal saat upload
            // Admin harus login dulu lewat /admin/google/auth
        }

        // Auto Refresh Token jika expired
        if ($client->isAccessTokenExpired()) {
            if ($client->getRefreshToken()) {
                $newAccessToken = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                $client->setAccessToken($newAccessToken);
                file_put_contents($tokenPath, json_encode($client->getAccessToken()));
            }
        }

        $this->client = $client;
        $this->service = new GoogleDrive($client);
    }

    public function uploadDesign(string $localPath, string $fileName): ?string
    {
        if (!is_file($localPath) || !is_readable($localPath)) {
            return null;
        }

        // Cek apakah ada setting custom folder ID
        $settingsPath = storage_path('app/private/google_settings.json');
        $folderId = config('services.google.drive_folder_id'); // Default dari .env

        if (file_exists($settingsPath)) {
            $settings = json_decode(file_get_contents($settingsPath), true);
            if (!empty($settings['folder_id'])) {
                $folderId = $settings['folder_id'];
            }
        }

        $fileMetadata = new DriveFile([
            'name' => $fileName,
            'parents' => $folderId ? [$folderId] : [],
        ]);

        $content = file_get_contents($localPath);

        $mimeType = mime_content_type($localPath) ?: 'application/octet-stream';

        $file = $this->service->files->create(
            $fileMetadata,
            [
                'data' => $content,
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
                'fields' => 'id',
            ]
        );

        if (!empty($file->id)) {
            Log::info('Google Drive upload success', [
                'file_id' => $file->id,
                'folder_id' => $folderId,
                'name' => $fileName,
            ]);
        }

        return $file->id ?? null;
    }
}
