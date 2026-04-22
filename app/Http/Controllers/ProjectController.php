<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Customer;
use App\Models\JenisHunian;
use App\Models\Kota;
use App\Models\Project;
use App\Models\Provinsi;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project = Project::all();
        return view('back-end.pages.project.index', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $provinsiList = Provinsi::all();
        $kotaList = Kota::all();
        $ruanganList = Ruangan::all();
        $jenisHunians = JenisHunian::all();

        return view('front-end.pages.detail-customer', compact('customer', 'provinsiList', 'kotaList', 'ruanganList', 'jenisHunians'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customer,id',
            'jenis_hunian_id' => 'required|exists:jenis_hunian,id',
            'provinsi_id' => 'required|exists:provinsi,id',
            'kota_id' => 'required|exists:kota,id',
        ]);

        $project = \App\Models\Project::create([
            'customer_id' => $request->customer_id,
            'jenis_hunian_id' => $request->jenis_hunian_id,
            'provinsi_id' => $request->provinsi_id,
            'kota_id' => $request->kota_id,
        ]);

        $customer = $project->customer;
        $provinsi = $project->provinsi;
        $kota = $project->kota;
        $jenis = $project->jenishunian;

        $ruanganList = \App\Models\Ruangan::all();
        $ruanganText = '';
        $rooms = [];

        foreach ($ruanganList as $ruangan) {
            $jumlah = $request->input("ruangan_{$ruangan->id}");
            if ($jumlah && $jumlah > 0) {
                $rooms[$ruangan->id] = ['jumlah' => $jumlah];
                $ruanganText .= "- {$ruangan->ruangan}: {$jumlah} ruang\n";
            }
        }

        $project->ruangans()->attach($rooms);

        // ==== >> TAMBAHAN UNTUK TIMELINE
        $timelines = \App\Models\Timeline::all();
        foreach ($timelines as $timeline) {
            \App\Models\TimelinesProject::create([
                'project_id' => $project->id,
                'timelines_id' => $timeline->id,
                'status' => 'Not Started',
            ]);
        }
        // ==== >> SELESAI

        $pesan = "Halo, saya *{$customer->panggilan} {$customer->name}* ingin konsultasi mengenai rumah impian saya.\n\n" . "*Kontak saya:*\n- Email: {$customer->email}\n- No HP: {$customer->no_telp}\n\n" . "*Jenis Hunian:* {$jenis->name}\n*Lokasi:* {$kota->nama_kota}, {$provinsi->nama_provinsi}\n\n" . "*Ruangan yang diinginkan:*\n{$ruanganText}";

        $pesanEncoded = urlencode($pesan);
        $nomorTujuan = '6281292806179';

        return response()->json([
            'success' => true,
            'whatsapp_url' => "https://wa.me/{$nomorTujuan}?text={$pesanEncoded}",
        ]);
    }

    public function chat($projectId)
    {
        $project = Project::with('chats')->findOrFail($projectId);
        return view('back-end.pages.project.chat', compact('project'));
    }

    public function sendChat(Request $request, $projectId)
    {
        $validated = $request->validate([
            'pesan' => 'required|string',
        ]);

        $project = Project::findOrFail($projectId);

        $chat = new Chat();
        $chat->project_id = $project->id;
        $chat->pengirim = auth('designer')->user()->name; // Admin yang membalas
        $chat->pesan = $request->pesan;
        $chat->save();

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
