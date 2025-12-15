@extends('templates.admin')

@section('content')
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Progress Berita Acara</h4>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Berita Acara</th>
                                <th>Pekerjaan</th>
                                <th>Pengaju</th>
                                <th>Status Terakhir</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritaAcara as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nomor_berita_acara }}</td>
                                    <td>{{ $item->nama_pekerjaan }}</td>
                                    <td>{{ $item->creator->name }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ strtoupper($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- USER --}}
                                        @if(auth()->user()->role === 'user')
                                            <a href="{{ route('admin.progress-berita-acara.show', $item->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Detail
                                            </a>
                                        @endif

                                        {{-- REVIEWER --}}
                                        @if(auth()->user()->role === 'reviewer')
                                            <a href="{{ route('admin.progress-berita-acara.review', $item->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Review
                                            </a>
                                        @endif

                                        {{-- APPROVER --}}
                                        @if(auth()->user()->role === 'approver')
                                            <a href="{{ route('admin.progress-berita-acara.sign', $item->id) }}"
                                                class="btn btn-sm btn-success">
                                                Tanda Tangan
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada pengajuan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection