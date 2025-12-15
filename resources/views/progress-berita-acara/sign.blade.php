@extends('templates.admin')

@section('content')
    <div class="row">

        <div class="col-md-12">

            @if($lastProgress)
                <div class="alert alert-info">
                    <strong>Progress Terakhir</strong><br>
                    <ul class="mb-0">
                        <li>
                            <strong>Status:</strong>
                            {{ strtoupper($lastProgress->status) }}
                        </li>
                        <li>
                            <strong>Oleh:</strong>
                            {{ $lastProgress->user->name }}
                        </li>
                        <li>
                            <strong>Waktu:</strong>
                            {{ $lastProgress->created_at->format('d-m-Y H:i') }}
                        </li>
                        @if($lastProgress->keterangan)
                            <li>
                                <strong>Catatan:</strong>
                                {{ $lastProgress->keterangan }}
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>



        {{-- DETAIL BERITA ACARA --}}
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
                            <th>Nama Pekerjaan</th>
                            <td>{{ $beritaAcara->nama_pekerjaan }}</td>
                        </tr>
                        <tr>
                            <th>Status Saat Ini</th>
                            <td>
                                <span class="badge badge-info">
                                    {{ strtoupper($beritaAcara->status) }}
                                </span>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>
        </div>

        {{-- FORM TANDA TANGAN --}}
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Tanda Tangan Digital</h4>

                    <form method="POST" action="{{ route('admin.progress-berita-acara.store', $beritaAcara->id) }}"
                        onsubmit="return submitSignature()">
                        @csrf

                        <input type="hidden" name="status" value="signed">
                        <input type="hidden" name="signature" id="signature">

                        <div class="form-group">
                            <label>Area Tanda Tangan</label>
                            <canvas id="signature-pad" class="border" width="400" height="200"
                                style="width:100%; height:200px;">
                            </canvas>
                            <small class="text-muted">
                                Gunakan mouse / touch untuk menandatangani
                            </small>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-warning btn-sm" onclick="clearSignature()">
                                Reset Tanda Tangan
                            </button>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control"
                                placeholder="Keterangan tanda tangan"></textarea>
                        </div>

                        <button class="btn btn-success">
                            Tanda Tangani
                        </button>

                        <a href="{{ route('admin.progress-berita-acara.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        const canvas = document.getElementById('signature-pad');
        const ctx = canvas.getContext('2d');

        let drawing = false;

        function resizeCanvas() {
            const ratio = window.devicePixelRatio || 1;
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            ctx.scale(ratio, ratio);
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#000';
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        function getMousePos(e) {
            const rect = canvas.getBoundingClientRect();
            return {
                x: e.clientX - rect.left,
                y: e.clientY - rect.top
            };
        }

        canvas.addEventListener('mousedown', (e) => {
            drawing = true;
            const pos = getMousePos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        });

        canvas.addEventListener('mousemove', (e) => {
            if (!drawing) return;
            const pos = getMousePos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
        });

        canvas.addEventListener('mouseup', () => drawing = false);
        canvas.addEventListener('mouseleave', () => drawing = false);

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        function submitSignature() {
            const signatureInput = document.getElementById('signature');

            if (ctx.getImageData(0, 0, canvas.width, canvas.height).data.every(v => v === 0)) {
                alert('Tanda tangan wajib diisi');
                return false;
            }

            signatureInput.value = canvas.toDataURL('image/png');
            return true;
        }
    </script>
@endpush