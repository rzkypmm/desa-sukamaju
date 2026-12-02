<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotSetting extends Model
{
    protected $fillable = [
        'greeting_message',
        'default_reply',
        'floating_prompt',
        'is_active',
        'is_livechat_active',
        'livechat_operating_hours',
        'livechat_offline_message',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_livechat_active' => 'boolean',
    ];

    /**
     * Singleton helper to get active chatbot settings or create default.
     */
    public static function getSettings(): self
    {
        $setting = static::first();
        if (!$setting) {
            $setting = static::create([
                'greeting_message' => "Sampurasun! Saya <strong>Asisten Pelayanan Desa Sukamaju</strong>.<br><br>Saya dapat membantu Anda seputar:<br>• <strong>Jam Pelayanan Loket (Senin–Jumat 08.00–15.00 WIB)</strong><br>• <strong>Syarat & Alur Pengajuan Surat Online</strong><br>• <strong>Info Pengambilan Surat di Kantor Desa</strong><br><br>Silakan tanyakan atau pilih menu cepat di bawah!",
                'default_reply' => 'Maaf, saya belum memahami pertanyaan Anda secara spesifik.<br><br>Silakan pilih menu cepat di bawah atau ketik topik seperti: <em>"Jam Pelayanan"</em>, <em>"Syarat Domisili"</em>, <em>"SKTM"</em>, atau <em>"Alur Surat"</em>.',
                'floating_prompt' => 'Tanya seputar layanan surat desa? Klik di sini!',
                'is_active' => true,
                'is_livechat_active' => true,
                'livechat_operating_hours' => 'Senin - Jumat, 08.00 - 15.00 WIB',
                'livechat_offline_message' => 'Mohon maaf, layanan Live Chat Petugas Loket saat ini sedang tutup / off shift dan akan hadir kembali besok pada jam kerja operasional (Senin–Jumat, 08.00–15.00 WIB). Anda tetap dapat menanyakan berbagai informasi seputar pelayanan desa kepada Chatbot AI Sukamaju.',
            ]);
        }

        if (empty($setting->livechat_offline_message)) {
            $setting->livechat_offline_message = 'Mohon maaf, layanan Live Chat Petugas Loket saat ini sedang tutup / off shift dan akan hadir kembali besok pada jam kerja operasional (Senin–Jumat, 08.00–15.00 WIB). Anda tetap dapat menanyakan berbagai informasi seputar pelayanan desa kepada Chatbot AI Sukamaju.';
        }

        return $setting;
    }
}
