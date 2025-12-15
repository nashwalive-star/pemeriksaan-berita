<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BeritaAcara;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = auth()->user();


        if ($user->role === 'user') {
            $totalUser = 1; // hanya dirinya
            $totalBeritaAcara = BeritaAcara::where('created_by', $user->id)->count();
            $pengajuanCount = BeritaAcara::where('created_by', $user->id)
                ->whereIn('status', ['review', 'approved'])
                ->count();
            $selesaiCount = BeritaAcara::where('created_by', $user->id)
                ->whereIn('status', ['signed', 'final'])
                ->count();
        } else {
            $totalUser = User::count();
            $totalBeritaAcara = BeritaAcara::count();
            $pengajuanCount = BeritaAcara::whereIn('status', ['review', 'approved'])->count();
            $selesaiCount = BeritaAcara::whereIn('status', ['signed', 'final'])->count();
        }


        $users = collect();

        if ($user->role !== 'user') {
            $users = User::latest()->take(5)->get();
        }


        $beritaAcaraQuery = BeritaAcara::latest()->take(5);

        if ($user->role === 'user') {
            $beritaAcaraQuery->where('created_by', $user->id);
        }

        $beritaAcara = $beritaAcaraQuery->get();


        $pengajuanQuery = BeritaAcara::with('creator')
            ->where('status', '!=', 'draft')
            ->latest()
            ->take(5);

        if ($user->role === 'user') {
            $pengajuanQuery->where('created_by', $user->id);
        }

        if ($user->role === 'reviewer') {
            $pengajuanQuery->where('status', 'review');
        }

        if ($user->role === 'approver') {
            $pengajuanQuery->where('status', 'approved');
        }

        $pengajuanTerbaru = $pengajuanQuery->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalBeritaAcara',
            'pengajuanCount',
            'selesaiCount',
            'users',
            'beritaAcara',
            'pengajuanTerbaru'
        ));
    }

}
