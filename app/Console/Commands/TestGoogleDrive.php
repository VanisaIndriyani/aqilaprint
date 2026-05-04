<?php

namespace App\Console\Commands;

use App\Services\GoogleDriveService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TestGoogleDrive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'drive:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test upload file kecil ke Google Drive untuk memastikan koneksi berhasil';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai tes koneksi ke Google Drive...');

        // 1. Cek Config
        $jsonPath = storage_path('app/private/' . env('GOOGLE_SERVICE_ACCOUNT_JSON'));
        $folderId = config('services.google.drive_folder_id');

        $this->comment("Path JSON: " . ($jsonPath ?: '(KOSONG)'));
        $this->comment("Folder ID: " . ($folderId ?: '(KOSONG)'));

        if (!$jsonPath || !file_exists($jsonPath)) {
            $this->error("ERROR: File JSON credentials tidak ditemukan di path tersebut!");
            return 1;
        }

        if (!$folderId) {
            $this->warn("WARNING: Folder ID kosong. File akan diupload ke root drive Service Account (bukan folder admin).");
        }

        // 2. Buat file dummy
        $testFileName = 'test_koneksi_' . time() . '.txt';
        $testFilePath = storage_path('app/' . $testFileName);
        File::put($testFilePath, 'Ini adalah file tes dari AqilaPrint pada ' . now());

        try {
            // 3. Coba Upload
            $this->info("Mencoba upload file: $testFileName ...");
            
            $driveService = new GoogleDriveService();
            $fileId = $driveService->uploadDesign($testFilePath, $testFileName);

            if ($fileId) {
                $this->info("SUKSES! File berhasil diupload.");
                $this->info("File ID di Google Drive: $fileId");
                $this->info("Silakan cek folder Google Drive kamu sekarang.");
            } else {
                $this->error("GAGAL: Upload tidak mengembalikan ID (mungkin file lokal tidak terbaca).");
            }

        } catch (\Exception $e) {
            $this->error("TERJADI ERROR SAAT UPLOAD:");
            $this->error($e->getMessage());
            $this->line("Tips: Pastikan email Service Account sudah dijadikan Editor di folder tujuan.");
        } finally {
            // Bersihkan file tes
            if (file_exists($testFilePath)) {
                unlink($testFilePath);
            }
        }

        return 0;
    }
}
