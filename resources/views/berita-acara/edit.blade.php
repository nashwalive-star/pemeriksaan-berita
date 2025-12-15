@extends('templates.admin')

@section('content')
    <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Berita Acara</h4>

                    <form action="{{ route('admin.berita-acara.update', $beritaAcara->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @include('berita-acara.form', ['beritaAcara' => $beritaAcara])

                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.berita-acara.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection