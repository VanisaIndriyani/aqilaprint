<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Google\Client as GoogleClient;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    public function index()
    {
        $tokenPath = storage_path('app/private/google_token.json');
        $settingsPath = storage_path('app/private/google_settings.json');
        
        $isConnected = file_exists($tokenPath);
        
        $currentFolderId = config('services.google.drive_folder_id');
        if (file_exists($settingsPath)) {
            $settings = json_decode(file_get_contents($settingsPath), true);
            $currentFolderId = $settings['folder_id'] ?? $currentFolderId;
        }

        return view('admin.google.index', compact('isConnected', 'currentFolderId'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'folder_id' => 'required|string',
        ]);

        $settingsPath = storage_path('app/private/google_settings.json');
        $settings = ['folder_id' => $request->folder_id];
        
        file_put_contents($settingsPath, json_encode($settings));

        return redirect()->back()->with('success', 'Google Drive Folder ID berhasil disimpan!');
    }

    public function logout()
    {
        $tokenPath = storage_path('app/private/google_token.json');
        if (file_exists($tokenPath)) {
            unlink($tokenPath);
        }
        return redirect()->back()->with('success', 'Akun Google berhasil diputuskan.');
    }

    public function redirect()
    {
        $client = $this->getClient();
        $authUrl = $client->createAuthUrl();
        return redirect()->away($authUrl);
    }

    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal login Google: Kode tidak ditemukan.');
        }

        try {
            $client = $this->getClient();
            $token = $client->fetchAccessTokenWithAuthCode($request->code);

            if (isset($token['error'])) {
                throw new \Exception($token['error_description'] ?? 'Error fetching token');
            }

            // Simpan token ke file
            $tokenPath = storage_path('app/private/google_token.json');
            file_put_contents($tokenPath, json_encode($token));

            return redirect()->route('admin.dashboard')->with('success', 'Berhasil terhubung dengan Google Drive!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal login Google: ' . $e->getMessage());
        }
    }

    private function getClient()
    {
        $client = new GoogleClient();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect_uri'));
        $client->setScopes([\Google\Service\Drive::DRIVE_FILE]);
        $client->setAccessType('offline'); // Penting untuk dapat refresh token
        $client->setPrompt('select_account consent'); // Paksa user setuju lagi biar dapat refresh token

        return $client;
    }
}
