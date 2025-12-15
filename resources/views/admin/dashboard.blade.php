@extends('templates.admin')

@section('content')

    {{-- SUMMARY CARDS --}}
    <div class="row">

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total User</h5>
                    <h2 class="font-weight-bold">{{ $totalUser }}</h2>
                    <p class="mb-0">User terdaftar</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Data Berita Acara</h5>
                    <h2 class="font-weight-bold">{{ $totalBeritaAcara }}</h2>
                    <p class="mb-0">Total dokumen</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Pengajuan</h5>
                    <h2 class="font-weight-bold">{{ $pengajuanCount }}</h2>
                    <p class="mb-0">Dalam proses</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Selesai</h5>
                    <h2 class="font-weight-bold">{{ $selesaiCount }}</h2>
                    <p class="mb-0">Berita Acara selesai</p>
                </div>
            </div>
        </div>

    </div>

    {{-- DATA USER & DATA BERITA ACARA --}}
    <div class="row">

        {{-- DATA USER --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data User</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge badge-info text-capitalize">
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            Data user kosong
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        {{-- DATA BERITA ACARA --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data Berita Acara</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No Kontrak</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($beritaAcara as $item)
                                    <tr>
                                        <td>{{ $item->nomor_kontrak }}</td>
                                        <td>
                                            Rp {{ number_format($item->nominal_pembayaran, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="badge badge-secondary">
                                                {{ strtoupper($item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            Data Berita Acara kosong
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection