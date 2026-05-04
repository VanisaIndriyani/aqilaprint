<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\Product;
use App\Services\OpenAiChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $threads = ChatThread::with(['customer', 'latestMessage'])
            ->withCount('unreadForAdminMessages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('admin.messages.index', compact('threads'));
    }

    public function show(ChatThread $thread)
    {
        $thread->load(['customer']);

        ChatMessage::where('thread_id', $thread->id)
            ->where('sender_role', 'customer')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = ChatMessage::with('sender')
            ->where('thread_id', $thread->id)
            ->orderBy('created_at')
            ->get();

        return view('admin.messages.show', compact('thread', 'messages'));
    }

    public function send(Request $request, ChatThread $thread)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        ChatMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => $request->user()->id,
            'sender_role' => 'admin',
            'body' => $data['body'],
        ]);

        $thread->forceFill(['last_message_at' => now()])->save();

        return redirect()->route('admin.messages.show', $thread)->with('success', 'Balasan berhasil dikirim.');
    }

    public function aiDraft(Request $request, ChatThread $thread, OpenAiChatService $openAi)
    {
        $data = $request->validate([
            'instruction' => ['nullable', 'string', 'max:1000'],
        ]);

        $messages = ChatMessage::where('thread_id', $thread->id)
            ->orderByDesc('created_at')
            ->limit(20)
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

        $instruction = trim((string) ($data['instruction'] ?? ''));
        $catalog = $this->catalogContext();

        $prompt = "Kamu adalah admin customer service AqilaPrint. Buatkan draft balasan yang sopan, jelas, singkat, dan berbahasa Indonesia.\n";
        $prompt .= "Jika customer menanyakan harga produk yang ada di katalog, sebutkan angka harga tepat dari katalog. Jangan pakai placeholder seperti Rp XX.XXX dan jangan mengarang.\n";
        $prompt .= "Balasan fokus pada membantu customer, boleh tanya 1-2 pertanyaan klarifikasi jika perlu.\n";
        if ($instruction !== '') {
            $prompt .= "Instruksi tambahan: " . $instruction . "\n";
        }
        $prompt .= "\nKatalog produk (sumber harga):\n" . $catalog . "\n";
        $prompt .= "\nRiwayat chat:\n" . $history . "\n\nBalasan Admin:";

        try {
            $reply = $openAi->chat($prompt);
            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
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
