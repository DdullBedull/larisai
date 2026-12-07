<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index(Request $request)
    {
        $menus = $request->user()->menus()->orderBy('name')->get(['id', 'name', 'price']);

        return view('content.index', compact('menus'));
    }

    public function generate(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer'],
            'platform' => ['required', 'in:Instagram,WhatsApp,TikTok'],
            'tone' => ['required', 'in:Santai,Gaul,Formal'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $user = $request->user();
        $menu = $user->menus()->find($data['menu_id']);
        if (! $menu) {
            return response()->json(['message' => 'Menu tidak ditemukan.'], 422);
        }

        $toneDesc = [
            'Santai' => 'santai dan ramah',
            'Gaul' => 'gaul ala anak muda, boleh slang ringan',
            'Formal' => 'sopan dan profesional',
        ][$data['tone']];

        $platformRule = $data['platform'] === 'WhatsApp'
            ? 'Tanpa hashtag, nada personal seperti pesan broadcast ke pelanggan.'
            : 'Tutup dengan 3 sampai 5 hashtag yang relevan.';

        $prompt = "Kamu adalah copywriter media sosial untuk UMKM kuliner di Indonesia.\n"
            . "Tulis 1 caption {$data['platform']} untuk menu \"{$menu->name}\" "
            . 'seharga Rp ' . number_format($menu->price, 0, ',', '.')
            . " dari kedai \"{$user->shop_name}\".\n"
            . "Gaya bahasa: {$toneDesc}.\n"
            . ($data['note'] ? "Info promo yang harus disebut: {$data['note']}.\n" : '')
            . "Aturan: bahasa Indonesia, maksimal 60 kata, 2 sampai 3 emoji, akhiri dengan ajakan membeli. {$platformRule}\n"
            . 'Tulis hanya captionnya saja, tanpa penjelasan tambahan.';

        try {
            $caption = $gemini->generate($prompt);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => 'AI sedang sibuk: ' . $e->getMessage()], 502);
        }

        return response()->json(['caption' => $caption]);
    }
}