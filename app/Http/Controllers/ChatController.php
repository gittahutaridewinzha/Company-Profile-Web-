<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Project;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function sendMessage(Request $request, $projectId)
    {
        // Validasi pesan
        $validated = $request->validate([
            'pesan' => 'required|string',
        ]);

        // Temukan proyek berdasarkan ID
        $project = Project::findOrFail($projectId);

        // Simpan pesan baru
        $chat = new Chat();
        $chat->project_id = $project->id;
        $chat->pengirim = auth('customer')->user()->name; // Mengambil nama pengirim dari customer
        $chat->pesan = $request->pesan;
        $chat->save();

        // ⮕ CEK jika request dari AJAX (fetch API)
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'pengirim' => ucfirst($chat->pengirim),
                'pesan' => $chat->pesan,
            ]);
        }

        // Jika bukan AJAX, normal redirect
        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
