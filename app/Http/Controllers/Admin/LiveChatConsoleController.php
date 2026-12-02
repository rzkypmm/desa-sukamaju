<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Models\ChatbotSetting;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class LiveChatConsoleController extends Controller
{
    /**
     * Operator Live Chat & Queue Console View.
     */
    public function index()
    {
        $operatorName = Session::get('admin_name', 'Operator Loket');
        $operatorId   = Session::get('admin_id', 1);

        $initialQueued = LiveChatSession::where('status', 'queued')->orderBy('id', 'asc')->get();
        $initialActive = LiveChatSession::where('status', 'active')->orderBy('updated_at', 'desc')->get();
        $setting       = ChatbotSetting::getSettings();

        return view('admin.livechat.index', compact('operatorName', 'operatorId', 'initialQueued', 'initialActive', 'setting'));
    }

    /**
     * Toggle operator live chat shift status (On Shift vs Off Shift).
     */
    public function toggleShift(Request $request)
    {
        $setting = ChatbotSetting::getSettings();
        $newStatus = $request->has('is_active') 
            ? $request->boolean('is_active') 
            : !$setting->is_livechat_active;

        $updates = ['is_livechat_active' => $newStatus];
        if ($request->filled('offline_message')) {
            $updates['livechat_offline_message'] = $request->input('offline_message');
        }

        $setting->update($updates);
        Cache::forget('chatbot_setting_data');

        return response()->json([
            'success'         => true,
            'is_active'       => (bool) $setting->is_livechat_active,
            'offline_message' => $setting->livechat_offline_message,
            'operating_hours' => $setting->livechat_operating_hours,
            'message'         => $setting->is_livechat_active 
                ? 'Shift Live Chat berhasil DIAKTIFKAN. Warga dapat kembali meminta nomor antrean dan berkonsultasi.' 
                : 'Shift Live Chat berhasil DIMATIKAN (Off Shift). Warga yang menghubungi akan diberi tahu bahwa loket sedang tutup.',
        ]);
    }

    /**
     * Polling endpoint to fetch queues, active chats, and counts.
     */
    public function fetchData(Request $request)
    {
        $queued = LiveChatSession::where('status', 'queued')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($s) {
                return [
                    'id'               => $s->id,
                    'session_code'     => $s->session_code,
                    'queue_code'       => $s->queue_code,
                    'citizen_name'     => $s->citizen_name,
                    'citizen_whatsapp' => $s->citizen_whatsapp ?? '-',
                    'citizen_nik'      => $s->citizen_nik ?? '-',
                    'purpose'          => $s->purpose ?? 'Konsultasi Layanan Desa',
                    'wait_time'        => $s->queued_at ? $s->queued_at->diffForHumans() : '-',
                ];
            });

        $active = LiveChatSession::where('status', 'active')
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($s) {
                $lastMsg = $s->messages()->latest()->first();
                return [
                    'id'               => $s->id,
                    'session_code'     => $s->session_code,
                    'queue_code'       => $s->queue_code,
                    'citizen_name'     => $s->citizen_name,
                    'citizen_whatsapp' => $s->citizen_whatsapp ?? '-',
                    'operator_name'    => $s->operator_name,
                    'purpose'          => $s->purpose ?? 'Konsultasi Layanan Desa',
                    'last_message'     => $lastMsg ? $lastMsg->message : 'Belum ada pesan',
                    'last_time'        => $lastMsg ? $lastMsg->created_at->format('H:i') : '',
                ];
            });

        $closedQuery = LiveChatSession::where('status', 'closed');

        if ($request->filled('date')) {
            $closedQuery->whereDate('closed_at', $request->date);
        }

        $sortOrder = $request->query('sort', 'desc') === 'asc' ? 'asc' : 'desc';

        $closed = $closedQuery
            ->orderBy('closed_at', $sortOrder)
            ->take(60)
            ->get()
            ->map(function ($s) {
                $lastMsg = $s->messages()->latest()->first();
                return [
                    'id'               => $s->id,
                    'session_code'     => $s->session_code,
                    'queue_code'       => $s->queue_code,
                    'citizen_name'     => $s->citizen_name,
                    'citizen_whatsapp' => $s->citizen_whatsapp ?? '-',
                    'operator_name'    => $s->operator_name,
                    'purpose'          => $s->purpose ?? 'Konsultasi Layanan Desa',
                    'last_message'     => $lastMsg ? $lastMsg->message : 'Sesi obrolan selesai',
                    'closed_time'      => $s->closed_at ? $s->closed_at->translatedFormat('d M Y H:i') : '-',
                    'closed_date_raw'  => $s->closed_at ? $s->closed_at->format('Y-m-d') : $s->created_at->format('Y-m-d'),
                    'closed_timestamp' => $s->closed_at ? $s->closed_at->timestamp : $s->created_at->timestamp,
                ];
            });

        $setting = ChatbotSetting::getSettings();

        return response()->json([
            'queued'                   => $queued,
            'active'                   => $active,
            'closed'                   => $closed,
            'queued_count'             => $queued->count(),
            'active_count'             => $active->count(),
            'is_livechat_active'       => (bool) $setting->is_livechat_active,
            'livechat_operating_hours' => $setting->livechat_operating_hours,
            'livechat_offline_message' => $setting->livechat_offline_message,
        ]);
    }

    /**
     * Operator accepts / claims a queued session to serve.
     */
    public function acceptSession(LiveChatSession $session)
    {
        if ($session->status !== 'queued') {
            return response()->json(['success' => false, 'message' => 'Sesi sudah dilayani oleh petugas lain.'], 400);
        }

        $operatorName = Session::get('admin_name', 'Operator Loket');
        $operatorId   = Session::get('admin_id', 1);

        $session->update([
            'status'        => 'active',
            'operator_id'   => $operatorId,
            'operator_name' => $operatorName,
            'started_at'    => Carbon::now(),
        ]);

        LiveChatMessage::create([
            'session_id'  => $session->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem Antrean',
            'message'     => "Petugas loket ({$operatorName}) telah terhubung dan siap melayani Anda.",
        ]);

        return response()->json([
            'success' => true,
            'session' => $session,
        ]);
    }

    /**
     * Fetch conversation messages for a specific session.
     */
    public function fetchMessages(LiveChatSession $session)
    {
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
            'session'  => [
                'id'               => $session->id,
                'session_code'     => $session->session_code,
                'queue_code'       => $session->queue_code,
                'citizen_name'     => $session->citizen_name,
                'citizen_whatsapp' => $session->citizen_whatsapp ?? '-',
                'citizen_nik'      => $session->citizen_nik ?? '-',
                'purpose'          => $session->purpose,
                'status'           => $session->status,
                'operator_name'    => $session->operator_name,
                'started_time'     => $session->started_at ? $session->started_at->format('H:i') : '-',
                'closed_time'      => $session->closed_at ? $session->closed_at->translatedFormat('d M Y H:i') : '-',
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Operator sends a message to the citizen.
     */
    public function sendOperatorMessage(Request $request, LiveChatSession $session)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        if ($session->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Sesi tidak dalam status aktif.'], 400);
        }

        $operatorName = Session::get('admin_name', 'Operator Loket');

        $msg = LiveChatMessage::create([
            'session_id'  => $session->id,
            'sender_type' => 'operator',
            'sender_name' => $operatorName,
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
     * Resolve / close the session.
     */
    public function resolveSession(LiveChatSession $session)
    {
        $session->update([
            'status'    => 'closed',
            'closed_at' => Carbon::now(),
        ]);

        LiveChatMessage::create([
            'session_id'  => $session->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem Antrean',
            'message'     => 'Sesi pelayanan telah selesai. Terima kasih telah menghubungi loket pelayanan Desa Sukamaju.',
        ]);

        return response()->json(['success' => true]);
    }
}
