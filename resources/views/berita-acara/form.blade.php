<div class="form-group">
    <label>Nama Vendor/Perusahaan</label>
    <input type="text" name="nama_pekerjaan" class="form-control" value="{{ $beritaAcara->nama_pekerjaan ?? '' }}"
        required>
</div>


<div class="form-group">
    <label>Jenis Berita Acara</label>
    <select name="jenis" class="form-control" required>
        <option value="">-- Pilih Jenis Berita Acara --</option>
        <option value="Barang Penumpang" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Barang Penumpang') ? 'selected' : '' }}>
            Barang Penumpang
        </option>
        <option value="Impor untuk dipakai" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Impor untuk dipakai') ? 'selected' : '' }}>
            Impor untuk dipakai
        </option>
        <option value="Impor sementara" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Impor sementara') ? 'selected' : '' }}>
            Impor sementara
        </option>
        <option value="Pemeriksaan Pabean" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Pemeriksaan Pabean') ? 'selected' : '' }}>
            Pemeriksaan Pabean
        </option>
        <option value="Barang kiriman" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Barang kiriman') ? 'selected' : '' }}>
            Barang kiriman
        </option>
        <option value="Barang pindahan" {{ (isset($beritaAcara) && $beritaAcara->jenis_berita_acara == 'Barang pindahan') ? 'selected' : '' }}>
            Barang pindahan
        </option>
    </select>
</div>


<div class="form-group">
    <label>Nominal Pembayaran</label>
    <input type="number" name="nominal_pembayaran" class="form-control"
        value="{{ $beritaAcara->nominal_pembayaran ?? '' }}" required>
</div>

<div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control" required>{{ $beritaAcara->keterangan ?? '' }}</textarea>
</div>

<div class="form-group">
    <label>Tanggal Penyelesaian</label>
    <input type="date" name="tanggal_penyelesaian" class="form-control"
        value="{{ $beritaAcara->tanggal_penyelesaian ?? '' }}" required>
</div>

<hr>
<h5>Daftar Produk</h5>

<div id="product-wrapper">

    @foreach($beritaAcara->productLists as $i => $product)
        <div class="row product-item mb-2">
            <div class="col-md-4">
                <input type="text" name="products[{{ $i }}][name]" class="form-control" value="{{ $product->name }}"
                    required>
            </div>

            <div class="col-md-3">
                <input type="number" name="products[{{ $i }}][quantity]" class="form-control"
                    value="{{ $product->quantity }}" required>
            </div>

            <div class="col-md-3">
                <input type="text" name="products[{{ $i }}][condition]" class="form-control"
                    value="{{ $product->condition }}" required>
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-product">
                    Hapus
                </button>
            </div>
        </div>
    @endforeach

</div>

<button type="button" class="btn btn-secondary btn-sm mt-2" id="add-product">
    + Tambah Produk
</button>



@push('js')
    <script>
        let index = {{ $beritaAcara->productLists->count() }};

        document.getElementById('add-product').addEventListener('click', function () {
            let html = `
                        <div class="row product-item mb-2">
                            <div class="col-md-4">
                                <input type="text" name="products[${index}][name]" placeholder="Nama" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="products[${index}][quantity]" placeholder="Jumlah" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="products[${index}][condition]" placeholder="Kondisi Produk" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-product">Hapus</button>
                            </div>
                        </div>`;
            document.getElementById('product-wrapper')
                .insertAdjacentHTML('beforeend', html);
            index++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-product')) {
                e.target.closest('.product-item').remove();
            }
        });
    </script>
@endpush