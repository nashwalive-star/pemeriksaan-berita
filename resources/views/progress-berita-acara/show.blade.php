@extends('templates.admin')

@section('content')
    <div class="row">



        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Daftar Produk</h4>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Produk</th>
                                <th width="15%">Jumlah</th>
                                <th width="25%">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritaAcara->productLists as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->condition }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Tidak ada data produk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>


        {{-- DATA BERITA ACARA --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Detail Berita Acara</h4>

                    <table class="table table-bordered">
                        <tr>
                            <th width="35%">Nomor Berita Acara</th>
                            <td>{{ $beritaAcara->nomor_berita_acara }}</td>
                        </tr>
                        <tr>
                            <th>Nomor Kontrak</th>
                            <td>{{ $beritaAcara->nomor_kontrak }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pekerjaan</th>
                            <td>{{ $beritaAcara->nama_pekerjaan }}</td>
                        </tr>
                        <tr>
                            <th>Nominal Pembayaran</th>
                            <td>
                                Rp {{ number_format($beritaAcara->nominal_pembayaran, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Penyelesaian</th>
                            <td>{{ $beritaAcara->tanggal_penyelesaian }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ $beritaAcara->keterangan }}</td>
                        </tr>
                        <tr>
                            <th>Status Terakhir</th>
                            <td>
                                @php
                                    $badge = match ($beritaAcara->status) {
                                        'draft' => 'secondary',
                                        'review' => 'warning',
                                        'approved' => 'info',
                                        'signed' => 'primary',
                                        'final' => 'success',
                                        default => 'dark'
                                    };
                                @endphp
                                <span class="badge badge-{{ $badge }}">
                                    {{ strtoupper($beritaAcara->status) }}
                                </span>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>


        {{-- RIWAYAT PROGRESS --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Riwayat Progress</h4>

                    <ul class="list-group">
                        @forelse($beritaAcara->progresses->sortBy('created_at') as $progress)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ strtoupper($progress->status) }}</strong>
                                    <small class="text-muted">
                                        {{ $progress->created_at->format('d-m-Y H:i') }}
                                    </small>
                                </div>

                                <small class="text-muted">
                                    Oleh: {{ $progress->user->name }}
                                </small>

                                @if($progress->keterangan)
                                    <p class="mb-0 mt-2">
                                        {{ $progress->keterangan }}
                                    </p>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-center">
                                Belum ada riwayat progress
                            </li>
                        @endforelse
                    </ul>

                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12">
            <a href="{{ route('admin.progress-berita-acara.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
@endsection