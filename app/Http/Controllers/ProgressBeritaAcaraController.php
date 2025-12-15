<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\Notification;
use App\Models\ProgressBeritaAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressBeritaAcaraController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user = auth()->user();

        $query = BeritaAcara::with(['creator', 'progresses.user'])
            ->where('status', '!=', 'draft')
            ->latest();

        if ($user->role === 'user') {
            $query->where('created_by', $user->id);
        }

        if ($user->role === 'reviewer') {
            $query->where('status', 'review');
        }

        if ($user->role === 'approver') {
            $query->where('status', 'approved');
        }

        $beritaAcara = $query->get();

        return view('progress-berita-acara.index', compact('beritaAcara'));
    }


    public function show(BeritaAcara $beritaAcara)
    {
        if (
            Auth::user()->role === 'user' &&
            $beritaAcara->created_by !== Auth::id()
        ) {
            abort(403);
        }

        $beritaAcara->load(['progresses.user', 'productLists']);

        return view('progress-berita-acara.show', compact('beritaAcara'));
    }

    public function review(BeritaAcara $beritaAcara)
    {
        if (Auth::user()->role !== 'reviewer') {
            abort(403);
        }

        if ($beritaAcara->status !== 'review') {
            abort(403, 'Status tidak valid untuk direview');
        }

        return view('progress-berita-acara.review', compact('beritaAcara'));
    }


    public function sign(BeritaAcara $beritaAcara)
    {
        if (auth()->user()->role !== 'approver') {
            abort(403);
        }

        if ($beritaAcara->status !== 'approved') {
            abort(403, 'Belum bisa ditandatangani');
        }

        $beritaAcara->load(['progresses.user']);

        $lastProgress = $beritaAcara->progresses->sortByDesc('created_at')->first();

        return view('progress-berita-acara.sign', compact('beritaAcara', 'lastProgress'));
    }


    public function store(Request $request, BeritaAcara $beritaAcara)
    {
        $request->validate([
            'status' => 'required|in:review,approved,signed',
            'keterangan' => 'nullable|string',
        ]);

        $user = Auth::user();

        if ($request->status === 'review' && $user->role !== 'reviewer') {
            abort(403);
        }

        if ($request->status === 'approved' && $user->role !== 'reviewer') {
            abort(403);
        }


        if ($request->status === 'signed' && $beritaAcara->status !== 'approved') {
            abort(403, 'Belum approved');
        }

        if ($request->status === 'signed' && $user->role !== 'approver') {
            abort(403);
        }

        $beritaAcara->update([
            'status' => $request->status
        ]);

        if ($request->status === 'signed') {
            $request->validate([
                'signature' => 'required|string',
            ]);
        }


        $signaturePath = null;

        if ($request->status === 'signed') {
            $signature = $request->signature;

            // decode base64
            $signature = str_replace('data:image/png;base64,', '', $signature);
            $signature = base64_decode($signature);

            $fileName = 'signature_' . $beritaAcara->id . '_' . time() . '.png';
            $path = 'signatures/' . $fileName;

            \Storage::disk('public')->put($path, $signature);

            $signaturePath = $path;
        }


        if ($request->status === 'signed') {
            Notification::create([
                'user_id' => $beritaAcara->created_by,
                'title' => 'Berita Acara Telah Ditandatangani',
                'message' => 'Berita Acara nomor ' . $beritaAcara->nomor_berita_acara . ' telah selesai ditandatangani.',
                'type' => 'berita_acara_signed',
                'url' => route('admin.berita-acara.download', $beritaAcara->id),
            ]);
        }

        ProgressBeritaAcara::create([
            'berita_acara_id' => $beritaAcara->id,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'created_by' => $user->id,
            'signature_path' => $signaturePath ?? null
        ]);


        return redirect()
            ->route('admin.progress-berita-acara.index')
            ->with('success', 'Progress berhasil disimpan');
    }
}
