<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatbotFaq;
use App\Models\ChatbotSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    /**
     * Display chatbot management page.
     */
    public function index()
    {
        $faqs = ChatbotFaq::orderBy('order_num', 'asc')->get();
        $setting = ChatbotSetting::getSettings();

        return view('admin.chatbot.index', compact('faqs', 'setting'));
    }

    /**
     * Store a newly created FAQ.
     */
    public function storeFaq(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_label' => 'required|string|max:150',
            'keywords'       => 'required|string|max:500',
            'reply'          => 'required|string',
            'order_num'      => 'nullable|integer|min:1',
            'is_quick_chip'  => 'nullable|boolean',
            'is_active'      => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
        $validated['is_quick_chip'] = $request->has('is_quick_chip');
        $validated['is_active']     = $request->has('is_active');

        if ($request->filled('order_num')) {
            $validated['order_num'] = (int) $request->input('order_num');
        } else {
            $validated['order_num'] = (ChatbotFaq::max('order_num') ?? 0) + 1;
        }

        $faq = ChatbotFaq::create($validated);

        if (!$faq) {
            return redirect()->back()->with('error', 'Gagal menyimpan topik Chatbot.');
        }

        Cache::forget('chatbot_faqs_data');

        return redirect()->route('admin.chatbot.index')->with('success', 'Topik respon Chatbot berhasil ditambahkan!');
    }

    /**
     * Update the specified FAQ.
     */
    public function updateFaq(Request $request, ChatbotFaq $faq)
    {
        $validated = $request->validate([
            'question_label' => 'required|string|max:150',
            'keywords'       => 'required|string|max:500',
            'reply'          => 'required|string',
            'order_num'      => 'nullable|integer|min:1',
        ]);

        $validated['is_quick_chip'] = $request->has('is_quick_chip');
        $validated['is_active']     = $request->has('is_active');
        $validated['order_num']     = $request->input('order_num', $faq->order_num);

        $faq->update($validated);
        Cache::forget('chatbot_faqs_data');

        return redirect()->route('admin.chatbot.index')->with('success', 'Topik respon Chatbot berhasil diperbarui!');
    }

    /**
     * Toggle active status of an FAQ.
     */
    public function toggleFaq(ChatbotFaq $faq)
    {
        $faq->update(['is_active' => !$faq->is_active]);
        Cache::forget('chatbot_faqs_data');

        return redirect()->route('admin.chatbot.index')->with('success', 'Status topik Chatbot berhasil diubah!');
    }

    /**
     * Delete the specified FAQ.
     */
    public function destroyFaq(ChatbotFaq $faq)
    {
        $faq->delete();
        Cache::forget('chatbot_faqs_data');

        return redirect()->route('admin.chatbot.index')->with('success', 'Topik respon Chatbot berhasil dihapus!');
    }

    /**
     * Update global chatbot settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'greeting_message'         => 'required|string',
            'default_reply'            => 'required|string',
            'floating_prompt'          => 'nullable|string|max:150',
            'livechat_operating_hours' => 'nullable|string|max:150',
            'livechat_offline_message' => 'nullable|string',
        ]);

        $validated['is_active']          = $request->has('is_active');
        $validated['is_livechat_active'] = $request->has('is_livechat_active');

        $setting = ChatbotSetting::getSettings();
        $setting->update($validated);

        Cache::forget('chatbot_setting_data');
        Cache::forget('chatbot_faqs_data');

        return redirect()->route('admin.chatbot.index')->with('success', 'Pengaturan pesan, status Chatbot & Shift Live Chat berhasil disimpan!');
    }
}
