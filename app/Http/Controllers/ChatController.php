<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\Product;
use App\Models\User;
use App\Services\OpenAiChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            abort(403);
        }

        $thread = ChatThread::firstOrCreate(
            ['customer_id' => $user->id],
            ['last_message_at' => null]
        );

        ChatMessage::where('thread_id', $thread->id)
            ->whereIn('sender_role', ['admin', 'ai'])
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = ChatMessage::with('sender')
            ->where('thread_id', $thread->id)
            ->orderBy('created_at')
            ->get();

        return view('messages.index', compact('thread', 'messages'));
    }

    public function json(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            abort(403);
        }

        $thread = ChatThread::firstOrCreate(
            ['customer_id' => $user->id],
            ['last_message_at' => null]
        );

        ChatMessage::where('thread_id', $thread->id)
            ->whereIn('sender_role', ['admin', 'ai'])
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = ChatMessage::where('thread_id', $thread->id)
            ->orderBy('created_at')
            ->get(['id', 'sender_role', 'body', 'created_at']);

        $unread = ChatMessage::where('thread_id', $thread->id)
            ->whereIn('sender_role', ['admin', 'ai'])
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'thread_id' => $thread->id,
            'unread' => $unread,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, OpenAiChatService $openAi)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        $thread = ChatThread::firstOrCreate(
            ['customer_id' => $user->id],
            ['last_message_at' => null]
        );

        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $user->id,
            'sender_role' => 'customer',
            'body' => $data['body'],
        ]);

        $thread->forceFill(['last_message_at' => now()])->save();

        $this->maybeAutoReply($thread, $openAi);

        return redirect()->route('messages.index')->with('success', 'Pesan berhasil dikirim.');
    }

    public function sendJson(Request $request, OpenAiChatService $openAi)
    {
        $user = $request->user();
        if ($user->role === 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        $thread = ChatThread::firstOrCreate(
            ['customer_id' => $user->id],
            ['last_message_at' => null]
        );

        $message = ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $user->id,
            'sender_role' => 'customer',
            'body' => $data['body'],
        ]);

        $thread->forceFill(['last_message_at' => now()])->save();

        $this->maybeAutoReply($thread, $openAi);

        return response()->json([
            'message' => $message->only(['id', 'sender_role', 'body', 'created_at']),
        ]);
    }

    private function maybeAutoReply(ChatThread $thread, OpenAiChatService $openAi): void
    {
        if (!filter_var(env('CHAT_AI_AUTO_REPLY', false), FILTER_VALIDATE_BOOL)) {
            return;
        }

        if (trim((string) config('services.openai.api_key')) === '') {
            return;
        }

        $admin = User::where('role', 'admin')->orderBy('id')->first();
        if (!$admin) {
            return;
        }

        $messages = ChatMessage::where('thread_id', $thread->id)
            ->orderByDesc('created_at')
            ->limit(15)
            ->get()
            ->reverse()
            ->values();

        $history = $messages->map(function (ChatMessage $m) {
            $role = match ($m->sender_role) {
                'admin' => 'Admin',
                'ai' => 'AI',
                default => 'Customer',
            };
            return $role . ': ' . trim($m->body);
        })->implode("\n");

        $catalog = $this->catalogContext();

        $prompt = "Kamu adalah customer service AqilaPrint. Balas sebagai admin dengan bahasa Indonesia yang sopan, singkat, dan jelas.\n";
        $prompt .= "Jika customer menanyakan harga produk yang ada di katalog, sebutkan angka harga tepat dari katalog. Jangan pakai placeholder seperti Rp XX.XXX dan jangan mengarang.\n";
        $prompt .= "Jika nama produk belum jelas, minta klarifikasi singkat (maks 2 pertanyaan). Jangan menyebut kamu AI.\n";
        $prompt .= "\nKatalog produk (sumber harga):\n" . $catalog . "\n";
        $prompt .= "\nRiwayat chat:\n" . $history . "\n\nBalasan Admin:";

        try {
            $reply = $openAi->chat($prompt);
        } catch (\Throwable) {
            return;
        }

        $reply = trim((string) $reply);
        if ($reply === '') {
            return;
        }

        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $admin->id,
            'sender_role' => 'ai',
            'body' => $reply,
        ]);

        $thread->forceFill(['last_message_at' => now()])->save();
    }

    private function catalogContext(): string
    {
        $products = Product::query()
            ->orderBy('name')
            ->limit(30)
            ->get(['name', 'description', 'price']);

        if ($products->isEmpty()) {
            return "- (Katalog kosong)\n";
        }

        return $products->map(function (Product $p) {
            $price = 'Rp ' . number_format((float) $p->price, 0, ',', '.');
            $desc = trim((string) ($p->description ?? ''));
            $desc = $desc !== '' ? ' — ' . $desc : '';
            return '- ' . $p->name . ': ' . $price . $desc;
        })->implode("\n");
    }
}
