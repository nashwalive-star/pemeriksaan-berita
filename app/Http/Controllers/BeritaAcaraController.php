<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcara;
use App\Models\ProgressBeritaAcara;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BeritaAcaraController extends Controller
{
    //


    public function index()
    {
        $user = Auth::user();

        $query = BeritaAcara::with('creator')->latest();

        if ($user->role === 'user') {
            $query->where('created_by', $user->id);
        }

        $beritaAcara = $query->get();

        return view('berita-acara.index', compact('beritaAcara'));
    }

    public function create()
    {
        $beritaAcara = new BeritaAcara();
        $beritaAcara->setRelation('productLists', collect());
        return view('berita-acara.create', compact('beritaAcara'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pekerjaan' => 'required',
            'nominal_pembayaran' => 'required|numeric',
            'keterangan' => 'required',
            'tanggal_penyelesaian' => 'required',

            'products.*.name' => 'required|string',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.condition' => 'required|string',
            'jenis' => 'required'
        ]);

        DB::transaction(function () use ($request) {

            $beritaAcara = BeritaAcara::create([
                'nomor_berita_acara' => $request->nomor_berita_acara,
                'nomor_kontrak' => $request->nomor_kontrak,
                'nama_pekerjaan' => $request->nama_pekerjaan,
                'nominal_pembayaran' => $request->nominal_pembayaran,
                'keterangan' => $request->keterangan,
                'tanggal_penyelesaian' => $request->tanggal_penyelesaian,
                'status' => 'draft',
                'created_by' => Auth::id(),
                'jenis' => $request->jenis
            ]);

            foreach ($request->products as $product) {
                $beritaAcara->productLists()->create($product);
            }
        });

        return redirect()
            ->route('admin.berita-acara.index')
            ->with('success', 'Berita Acara berhasil dibuat');
    }
    public function edit(BeritaAcara $beritaAcara)
    {
        if (Auth::user()->role === 'user' && $beritaAcara->created_by !== Auth::id()) {
            abort(403);
        }

        return view('berita-acara.edit', compact('beritaAcara'));
    }

    public function update(Request $request, BeritaAcara $beritaAcara)
    {
        if (auth()->user()->role === 'user' && $beritaAcara->created_by !== auth()->id()) {
            abort(403, 'KAMU TIDAK BOLEH EDIT INI');
        }

        $request->validate([
            'nama_pekerjaan' => 'required',
            'nominal_pembayaran' => 'required|numeric',
            'keterangan' => 'required',
            'tanggal_penyelesaian' => 'required',

            'products' => 'required|array|min:1',
            'products.*.name' => 'required|string',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.condition' => 'required|string',
            'jenis' => 'required'
        ]);

        DB::transaction(function () use ($request, $beritaAcara) {

            $beritaAcara->update([
                'nama_pekerjaan' => $request->nama_pekerjaan,
                'nominal_pembayaran' => $request->nominal_pembayaran,
                'keterangan' => $request->keterangan,
                'tanggal_penyelesaian' => $request->tanggal_penyelesaian,
                'jenis' => $request->jenis
            ]);

            $beritaAcara->productLists()->delete();

            foreach ($request->products as $product) {
                $beritaAcara->productLists()->create([
                    'name' => $product['name'],
                    'quantity' => $product['quantity'],
                    'condition' => $product['condition'],
                ]);
            }
        });

        return redirect()
            ->route('admin.berita-acara.index')
            ->with('success', 'Berita Acara & Produk berhasil diperbarui');
    }
    public function destroy(BeritaAcara $beritaAcara)
    {
        if (Auth::user()->role === 'user' && $beritaAcara->created_by !== Auth::id()) {
            abort(403);
        }

        $beritaAcara->delete();

        return redirect()
            ->route('admin.berita-acara.index')
            ->with('success', 'Berita Acara berhasil dihapus');
    }


    public function submit(BeritaAcara $beritaAcara)
    {
        if (
            auth()->user()->role !== 'user' ||
            $beritaAcara->created_by !== auth()->id()
        ) {
            abort(403);
        }

        if ($beritaAcara->status !== 'draft') {
            return back()->with('error', 'Berita Acara sudah diajukan');
        }

        $beritaAcara->update([
            'status' => 'review'
        ]);

        ProgressBeritaAcara::create([
            'berita_acara_id' => $beritaAcara->id,
            'keterangan' => 'Pengajuan oleh user',
            'created_by' => auth()->id(),
            'status' => 'review'
        ]);

        return redirect()
            ->route('admin.berita-acara.index')
            ->with('success', 'Berita Acara berhasil diajukan untuk review');
    }

    public function download(BeritaAcara $beritaAcara)
    {
        if (
            Auth::user()->role === 'user' &&
            $beritaAcara->created_by !== Auth::id()
        ) {
            abort(403);
        }

        if ($beritaAcara->status !== 'signed') {
            abort(403, 'Dokumen belum ditandatangani');
        }

        $signature = ProgressBeritaAcara::where('berita_acara_id', $beritaAcara->id)
            ->where('status', 'signed')
            ->latest()
            ->first();

        $beritaAcara->load(['productLists']);

        $pdf = Pdf::loadView('pdf.berita-acara', [
            'beritaAcara' => $beritaAcara,
            'signature' => $signature,
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'Berita_Acara_' . $beritaAcara->nomor_berita_acara . '.pdf'
        );
    }


}
