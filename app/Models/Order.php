<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'notes',
        'design_link',
        'total',
        'status',
        'payment_status',
        'payment_method',
        'payment_proof_path',
    ];

    public static function paymentMethods(): array
    {
        return [
            'bank_transfer' => [
                'label' => 'Transfer Bank (BRI / BCA)',
                'icon' => 'bi-bank2',
                'title' => 'Transfer Rekening Bank',
                'primary_html' => '
                    <div class="mb-2">
                        <div class="fw-bold text-dark">BRI - JANU HERMAWAN</div>
                        <div class="fs-5 text-primary fw-bold font-monospace">6895-0100-9544-539</div>
                    </div>
                    <div class="mb-2 border-top pt-2">
                        <div class="fw-bold text-dark">BCA - HENDRI SETYAWAN</div>
                        <div class="fs-5 text-primary fw-bold font-monospace">1530565021</div>
                    </div>',
                'lines' => [
                    'Silakan transfer ke salah satu rekening di atas.',
                    'Pastikan nominal sesuai hingga 3 digit terakhir (jika ada).',
                ],
            ],
            'ewallet' => [
                'label' => 'E-Wallet (DANA)',
                'icon' => 'bi-wallet2',
                'title' => 'Pembayaran via DANA',
                'primary_html' => '
                    <div class="mb-2">
                        <div class="fw-bold text-dark">DANA - JANU HERMAWAN</div>
                        <div class="fs-5 text-primary fw-bold font-monospace">085642309015</div>
                    </div>
                    <div class="mb-2 border-top pt-2">
                        <div class="fw-bold text-dark">DANA - HENDRI SETYAWAN</div>
                        <div class="fs-5 text-primary fw-bold font-monospace">085799519079</div>
                    </div>',
                'lines' => [
                    'Kirim ke nomor DANA di atas.',
                    'Pastikan nama penerima sesuai sebelum konfirmasi.',
                ],
            ],
            'qris' => [
                'label' => 'QRIS',
                'icon' => 'bi-qr-code',
                'title' => 'Pembayaran via QRIS',
                'primary_html' => '<div class="mb-2"><img src="' . asset('img/qris.png') . '" alt="QRIS AqilaPrint" style="max-width:180px;border-radius:0.75rem;border:1px solid #e5e7eb;"></div>',
                'lines' => [
                    'Scan kode QRIS di atas menggunakan aplikasi bank atau e-wallet Anda.',
                    'Metode ini mendukung berbagai bank dan e-wallet.',
                ],
            ],
        ];
    }

    public function getPaymentMethodDataAttribute(): ?array
    {
        $methods = self::paymentMethods();

        if ($this->payment_method && isset($methods[$this->payment_method])) {
            return $methods[$this->payment_method];
        }

        return null;
    }

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
}
