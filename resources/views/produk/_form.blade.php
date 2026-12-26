<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="kode_produk">Kode Produk</label>
        <input
            id="kode_produk"
            name="kode_produk"
            class="form-control @error('kode_produk') is-invalid @enderror"
            value="{{ old('kode_produk', $produk->kode_produk ?? '') }}"
            placeholder="Contoh: OB001 atau AK001"
            maxlength="50"
            required
        >
        @error('kode_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div id="status-kode" class="form-text" aria-live="polite">
            Kode harus unik dan tidak boleh sama dengan produk lain.
        </div>

        @if(!isset($produk))
            <div class="mt-2 p-3 border rounded bg-light">
                <label for="prefix_kode" class="form-label">Buat kode otomatis</label>
                <div class="input-group">
                    <input
                        type="text"
                        id="prefix_kode"
                        class="form-control"
                        maxlength="10"
                        placeholder="Awalan, misalnya OB atau AK"
                    >
                    <button type="button" id="buat-kode" class="btn btn-outline-primary">
                        Buat saran
                    </button>
                </div>
                <div id="info-saran-kode" class="form-text">
                    Masukkan awalan kode, lalu klik Buat saran.
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label" for="nama_produk">Nama Produk</label>
        <input
            id="nama_produk"
            name="nama_produk"
            class="form-control"
            value="{{ old('nama_produk', $produk->nama_produk ?? '') }}"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label" for="id_kategori">Kategori</label>
        <select id="id_kategori" name="id_kategori" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach(($kategori ?? collect()) as $item)
                <option
                    value="{{ $item->id_kategori }}"
                    @selected(old('id_kategori', $produk->id_kategori ?? '') == $item->id_kategori)
                >
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="satuan">Satuan</label>
        <select
            id="satuan"
            name="satuan"
            class="form-select @error('satuan') is-invalid @enderror"
            required
        >
            <option value="">Pilih satuan</option>

            @foreach(['Pcs', 'Strip', 'Box', 'Botol', 'Tube', 'Sachet', 'Pack', 'Set', 'Roll'] as $satuan)
                <option
                    value="{{ $satuan }}"
                    @selected(old('satuan', $produk->satuan ?? '') == $satuan)
                >
                    {{ $satuan }}
                </option>
            @endforeach
        </select>
        @error('satuan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Pilih satuan sesuai kemasan yang dijual. Satu produk menggunakan satu satuan tetap.
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="harga_jual">Harga Jual (Rp)</label>
        <input
            id="harga_jual"
            type="text"
            inputmode="numeric"
            name="harga_jual"
            class="form-control @error('harga_jual') is-invalid @enderror"
            value="{{ old('harga_jual') !== null
                ? number_format((float) old('harga_jual'), 0, ',', '.')
                : (isset($produk) ? number_format((float) $produk->harga_jual, 0, ',', '.') : '') }}"
            placeholder=" "
            autocomplete="off"
            required
        >
        @error('harga_jual')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Masukkan harga tanpa titik. Format ribuan akan muncul otomatis.
        </div>
    </div>

    @if(isset($produk))
        <div class="col-md-6">
            <label class="form-label">Stok saat ini</label>
            <input class="form-control" value="{{ $produk->stok }}" disabled>
            <div class="form-text">
                Stok diubah melalui menu Stok Masuk atau Penjualan.
            </div>
        </div>
    @endif
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-green">
        <i class="bi bi-check-lg me-1"></i>
        {{ $buttonLabel ?? 'Simpan' }}
    </button>
    <a href="{{ route('produk.index') }}" class="btn btn-light border">Batal</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Format harga dengan pemisah ribuan Indonesia.
    const hargaInput = document.getElementById('harga_jual');

    function formatRupiah(angka) {
        const angkaBersih = angka.replace(/\D/g, '');

        if (!angkaBersih) {
            return '';
        }

        return angkaBersih.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    hargaInput.addEventListener('input', function () {
        this.value = formatRupiah(this.value);
    });

    // Hapus titik sebelum data dikirim ke Laravel.
    hargaInput.form.addEventListener('submit', function () {
        hargaInput.value = hargaInput.value.replace(/\./g, '');
    });

    @if(!isset($produk))
        const kodeInput = document.getElementById('kode_produk');
        const prefixInput = document.getElementById('prefix_kode');
        const tombolSaran = document.getElementById('buat-kode');
        const statusKode = document.getElementById('status-kode');
        const infoSaran = document.getElementById('info-saran-kode');

        let timerPemeriksaan = null;

        tombolSaran.addEventListener('click', async function () {
            const prefix = prefixInput.value.trim().toUpperCase();

            if (!/^[A-Z]{1,10}$/.test(prefix)) {
                infoSaran.textContent = 'Awalan hanya boleh berisi huruf, misalnya OB atau AK.';
                infoSaran.className = 'form-text text-danger';
                prefixInput.focus();
                return;
            }

            tombolSaran.disabled = true;
            infoSaran.textContent = 'Sedang mencari nomor kode berikutnya...';
            infoSaran.className = 'form-text';

            try {
                const url = new URL(
                    @json(route('produk.kode.saran')),
                    window.location.origin
                );

                url.searchParams.set('prefix', prefix);

                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil saran kode.');
                }

                const data = await response.json();

                kodeInput.value = data.kode;
                kodeInput.dispatchEvent(new Event('input', { bubbles: true }));

                infoSaran.textContent = data.nomor_terakhir
                    ? 'Kode terakhir: ' + data.nomor_terakhir + '. Saran berikutnya: ' + data.kode + '.'
                    : 'Belum ada kode dengan awalan ' + prefix + '. Saran pertama: ' + data.kode + '.';

                infoSaran.className = 'form-text text-success';
            } catch (error) {
                infoSaran.textContent = error.message;
                infoSaran.className = 'form-text text-danger';
            } finally {
                tombolSaran.disabled = false;
            }
        });

        async function periksaKode() {
            const kode = kodeInput.value.trim();

            kodeInput.classList.remove('is-valid', 'is-invalid');

            if (!kode) {
                statusKode.textContent = 'Kode harus unik dan tidak boleh sama dengan produk lain.';
                statusKode.className = 'form-text';
                return;
            }

            try {
                const url = new URL(
                    @json(route('produk.kode.cek')),
                    window.location.origin
                );

                url.searchParams.set('kode', kode);

                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Pemeriksaan kode tidak tersedia.');
                }

                const data = await response.json();

                if (data.available) {
                    kodeInput.classList.add('is-valid');
                    statusKode.textContent = 'Kode tersedia dan belum digunakan.';
                    statusKode.className = 'form-text text-success';
                } else {
                    kodeInput.classList.add('is-invalid');
                    statusKode.textContent = 'Kode sudah digunakan oleh produk ' +
                        data.nama_produk + '. Silakan gunakan kode lain.';
                    statusKode.className = 'form-text text-danger';
                }
            } catch (error) {
                statusKode.textContent = error.message;
                statusKode.className = 'form-text text-danger';
            }
        }

        kodeInput.addEventListener('input', function () {
            clearTimeout(timerPemeriksaan);
            timerPemeriksaan = setTimeout(periksaKode, 350);
        });

        kodeInput.form.addEventListener('submit', function (event) {
            if (kodeInput.classList.contains('is-invalid')) {
                event.preventDefault();
                kodeInput.focus();
            }
        });
    @endif
});
</script>
