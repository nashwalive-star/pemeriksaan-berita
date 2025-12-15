@extends('templates.admin')

@section('content')
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="card-title">Data Berita Acara</h4>
                        @if (auth()->user()->role == 'user')
                            <a href="{{ route('admin.berita-acara.create') }}" class="btn btn-primary btn-sm">
                                Tambah
                            </a>
                        @endif
                    </div>


                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No BA</th>
                                <th>No Kontrak</th>
                                <th>Vendor/Perusahaan</th>
                                <th>Nominal</th>
                                <th>Pengaju</th>
                                <th>Status</th>
                                <th>Jenis Berita Acara</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritaAcara as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nomor_berita_acara }}</td>
                                    <td>{{ $item->nomor_kontrak }}</td>
                                    <td>{{ $item->nama_pekerjaan }}</td>
                                    <td>Rp {{ number_format($item->nominal_pembayaran, 0, ',', '.') }}</td>
                                    <td>{{ $item->creator->name }}</td>
                                    <td>
                                        @php
                                            $badge = match ($item->status) {
                                                'draft' => 'secondary',
                                                'review' => 'warning',
                                                'approved' => 'info',
                                                'signed' => 'primary',
                                                'final' => 'success',
                                                default => 'dark'
                                            };
                                        @endphp

                                        <span class="badge badge-{{ $badge }}">
                                            {{ strtoupper($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">
                                            {{ strtoupper($item->jenis ?? '-') }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.berita-acara.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('admin.berita-acara.destroy', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                        </form>

                                        @if(auth()->user()->role === 'user' && $item->status == 'draft')
                                            <form action="{{ route('admin.berita-acara.submit', $item->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Ajukan Berita Acara untuk direview?')">
                                                @csrf
                                                <button class="btn btn-info btn-sm">
                                                    Ajukan
                                                </button>
                                            </form>
                                        @endif



                                        @if(auth()->user()->role === 'user' && $item->status == 'signed')
                                            <a href="{{ route('admin.berita-acara.download', $item->id) }}"
                                                class="btn btn-success btn-sm">
                                                Download Dokumen
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Data kosong</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection