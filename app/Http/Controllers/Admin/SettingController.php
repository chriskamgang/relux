<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class SettingController extends Controller
{
    private array $kpayKeys = [
        'kpay_api_key',
        'kpay_secret_key',
        'kpay_webhook_secret',
    ];

    public function index()
    {
        $settings = [];
        foreach ($this->kpayKeys as $key) {
            $encrypted = Setting::get($key);
            $settings[$key] = $encrypted ? $this->decrypt($encrypted) : '';
        }

        $kpayMode = Setting::get('kpay_mode', 'test');
        $commission = Setting::get('sales_commission', '5');

        return view('admin.settings.index', compact('settings', 'kpayMode', 'commission'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'kpay_api_key' => 'nullable|string|max:500',
            'kpay_secret_key' => 'nullable|string|max:500',
            'kpay_webhook_secret' => 'nullable|string|max:500',
            'kpay_mode' => 'required|in:test,live',
            'sales_commission' => 'nullable|numeric|min:0|max:50',
        ]);

        foreach ($this->kpayKeys as $key) {
            $value = $validated[$key] ?? '';
            if ($value !== '') {
                Setting::set($key, Crypt::encryptString($value));
            }
        }

        Setting::set('kpay_mode', $validated['kpay_mode']);
        Setting::set('sales_commission', $validated['sales_commission'] ?? '5');

        return back()->with('success', 'Configuration mise a jour.');
    }

    public function testConnection()
    {
        $apiKey = $this->getDecryptedSetting('kpay_api_key');
        $secretKey = $this->getDecryptedSetting('kpay_secret_key');

        if (!$apiKey || !$secretKey) {
            return back()->with('error', 'Veuillez d\'abord configurer les cles API.');
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-API-Key' => $apiKey,
                'X-Secret-Key' => $secretKey,
            ])->get('https://admin.kpay.site/api/v1/payments/me');

            if ($response->successful()) {
                $data = $response->json();
                $appName = $data['application']['name'] ?? 'N/A';
                $env = $data['environment'] ?? 'N/A';
                return back()->with('success', "Connexion reussie ! Application: {$appName} | Environnement: {$env}");
            }

            return back()->with('error', 'Echec de connexion: ' . ($response->json()['message'] ?? 'Erreur inconnue'));
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur de connexion: ' . $e->getMessage());
        }
    }

    private function getDecryptedSetting(string $key): ?string
    {
        $encrypted = Setting::get($key);
        return $encrypted ? $this->decrypt($encrypted) : null;
    }

    private function decrypt(string $value): string
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value;
        }
    }
}
