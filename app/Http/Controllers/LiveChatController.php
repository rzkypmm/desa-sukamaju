<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\ChatbotSetting;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class LiveChatController extends Controller
{
    /**
     * Get operational shift status of Live Chat service.
     */
    public function getServiceStatus()
    {
        $setting = ChatbotSetting::getSettings();

        return response()->json([
            'is_active'       => (bool) $setting->is_livechat_active,
            'operating_hours' => $setting->livechat_operating_hours ?? 'Senin - Jumat, 08.00 - 15.00 WIB',
            'offline_message' => $setting->livechat_offline_message,
        ]);
    }

    /**
     * Citizen requests to enter the live chat queue.
     */
    public function initiate(Request $request)
    {
        $setting = ChatbotSetting::getSettings();
        if (!$setting->is_livechat_active) {
            return response()->json([
                'success'    => false,
                'is_offline' => true,
                'message'    => $setting->livechat_offline_message ?: 'Mohon maaf, layanan Live Chat Petugas Loket saat ini sedang tutup / off shift dan akan hadir kembali besok pada jam kerja operasional.',
            ], 403);
        }

        $validated = $request->validate([
            'citizen_name'     => 'required|string|max:100',
            'citizen_whatsapp' => 'nullable|string|max:25',
            'citizen_nik'      => 'nullable|string|max:20',
            'purpose'          => 'nullable|string|max:255',
        ]);

        $citizenId = Session::get('citizen_id', null);
        if ($citizenId) {
            $validated['citizen_id'] = $citizenId;
            if (empty($validated['citizen_nik'])) {
                $validated['citizen_nik'] = Session::get('citizen_nik', null);
            }
            if (empty($validated['citizen_whatsapp'])) {
                $validated['citizen_whatsapp'] = Session::get('citizen_whatsapp', null);
            }
        }

        $queueData = LiveChatSession::nextQueue();

        $session = LiveChatSession::create([
            'session_code'     => $queueData['session_code'],
            'queue_number'     => $queueData['queue_number'],
            'queue_code'       => $queueData['queue_code'],
            'citizen_id'       => $validated['citizen_id'] ?? null,
            'citizen_name'     => $validated['citizen_name'],
            'citizen_whatsapp' => $validated['citizen_whatsapp'] ?? null,
            'citizen_nik'      => $validated['citizen_nik'] ?? null,
            'purpose'          => $validated['purpose'] ?? 'Konsultasi Pelayanan Desa',
            'status'           => 'queued',
            'queued_at'        => Carbon::now(),
        ]);

        // First system message
        LiveChatMessage::create([
            'session_id'  => $session->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem Antrean Loket',
            'message'     => 'Tiket permohonan ' . $session->queue_code . ' berhasil dibuat. Mohon menunggu sebentar, operator loket desa akan segera menyapa Anda.',
        ]);

        return response()->json([
            'success'        => true,
            'session_code'   => $session->session_code,
            'queue_code'     => $session->queue_code,
            'queue_position' => $session->queue_position,
            'status'         => $session->status,
        ]);
    }

    /**
     * Poll current status and messages for citizen.
     * Dilindungi ownership check: hanya citizen yang punya session boleh lihat.
     */
    public function checkStatus($sessionCode)
    {
        $session = LiveChatSession::where('session_code', $sessionCode)->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan'], 404);
        }

        // Ownership check: hanya citizen yang punya session tersebut yang boleh lihat status
        $citizenId = Session::get('citizen_id');
        $citizenNik = Session::get('citizen_nik');

        if ($citizenId || $citizenNik) {
            $isOwner = ($citizenId && $session->citizen_id == $citizenId)
                || ($citizenNik && $session->citizen_nik === $citizenNik);

            if (!$isOwner) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak akses ke sesi ini.'], 403);
            }
        }

        $messages = $session->messages()->get()->map(function ($msg) {
            return [
                'id'          => $msg->id,
                'sender_type' => $msg->sender_type,
                'sender_name' => $msg->sender_name,
                'message'     => $msg->message,
                'time'        => $msg->created_at->format('H:i'),
            ];
        });

        return response()->json([
            'success'        => true,
            'session_code'   => $session->session_code,
            'queue_code'     => $session->queue_code,
            'queue_position' => $session->queue_position,
            'status'         => $session->status,
            'operator_name'  => $session->operator_name,
            'purpose'        => $session->purpose,
            'messages'       => $messages,
        ]);
    }

    /**
     * Citizen sends a message.
     * Dilindungi ownership check: hanya citizen yang punya session boleh mengirim.
     */
    public function sendMessage(Request $request, $sessionCode)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Pesan tidak boleh kosong.'], 422);
        }

        $session = LiveChatSession::where('session_code', $sessionCode)->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 404);
        }

        if ($session->status === 'closed' || $session->status === 'cancelled') {
            return response()->json(['success' => false, 'message' => 'Sesi telah berakhir.'], 400);
        }

        $citizenId = Session::get('citizen_id');
        $citizenNik = Session::get('citizen_nik');

        if ($citizenId || $citizenNik) {
            $isOwner = ($citizenId && $session->citizen_id == $citizenId)
                || ($citizenNik && $session->citizen_nik === $citizenNik);

            if (!$isOwner) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak akses ke sesi ini.'], 403);
            }
        }

        $msg = LiveChatMessage::create([
            'session_id'  => $session->id,
            'sender_type' => 'citizen',
            'sender_name' => $session->citizen_name,
            'message'     => $request->input('message'),
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id'          => $msg->id,
                'sender_type' => $msg->sender_type,
                'sender_name' => $msg->sender_name,
                'message'     => $msg->message,
                'time'        => $msg->created_at->format('H:i'),
            ],
        ]);
    }

    /**
     * Citizen cancels or closes the session.
     * Dilindungi ownership check: hanya citizen yang punya session boleh menutup.
     */
    public function closeSession($sessionCode)
    {
        $session = LiveChatSession::where('session_code', $sessionCode)->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan'], 404);
        }

        // Ownership check: hanya citizen yang punya session boleh menutup
        $citizenId = Session::get('citizen_id');
        $citizenNik = Session::get('citizen_nik');

        if ($citizenId || $citizenNik) {
            $isOwner = ($citizenId && $session->citizen_id == $citizenId)
                || ($citizenNik && $session->citizen_nik === $citizenNik);

            if (!$isOwner) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak akses ke sesi ini.'], 403);
            }
        }

        if (in_array($session->status, ['queued', 'active'])) {
            $newStatus = $session->status === 'queued' ? 'cancelled' : 'closed';
            $session->update([
                'status'    => $newStatus,
                'closed_at' => Carbon::now(),
            ]);

            LiveChatMessage::create([
                'session_id'  => $session->id,
                'sender_type' => 'system',
                'sender_name' => 'Sistem Antrean Loket',
                'message'     => 'Sesi obrolan telah diakhiri oleh pemohon.',
            ]);
        }

        return response()->json(['success' => true]);
    }
}
