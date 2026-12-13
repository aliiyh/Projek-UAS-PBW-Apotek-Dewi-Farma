
<div class="row g-3">

    {{-- Username --}}
    <div class="col-md-6">
        <label for="username" class="form-label">
            Username
        </label>

        <input
            type="text"
            id="username"
            name="username"
            class="form-control @error('username') is-invalid @enderror"
            maxlength="50"
            placeholder="Masukkan username"
            value="{{ old('username', $pengguna->username ?? '') }}"
            autocomplete="username"
            required
        >

        @error('username')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <label for="email" class="form-label">
            Email
        </label>

        <input
            type="email"
            id="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="contoh@email.com"
            value="{{ old('email', $pengguna->email ?? '') }}"
            autocomplete="email"
            required
        >

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Role --}}
    <div class="col-md-6">
        <label for="role" class="form-label">
            Role
        </label>

        <select
            id="role"
            name="role"
            class="form-select @error('role') is-invalid @enderror"
            required
        >
            <option value="admin"
                @selected(old('role', strtolower($pengguna->role ?? 'admin')) === 'admin')>
                Admin
            </option>

            <option value="owner"
                @selected(old('role', strtolower($pengguna->role ?? '')) === 'owner')>
                Owner
            </option>
        </select>

        @error('role')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6">
        <label for="password" class="form-label">
            Password
            @if(isset($pengguna))
                <small class="text-muted">(Kosongkan jika tidak diubah)</small>
            @endif
        </label>

        <div class="input-group">
            <input
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Minimal 8 karakter"
                minlength="8"
                autocomplete="new-password"
                {{ isset($pengguna) ? '' : 'required' }}
            >

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="togglePassword('password', this)"
                aria-label="Tampilkan password"
            >
                <i class="bi bi-eye"></i>
            </button>
        </div>

        @error('password')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">
            Konfirmasi Password
        </label>

        <div class="input-group">
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                minlength="8"
                autocomplete="new-password"
                {{ isset($pengguna) ? '' : 'required' }}
            >

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="togglePassword('password_confirmation', this)"
                aria-label="Tampilkan konfirmasi password"
            >
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

</div>

{{-- Tombol aksi --}}
<div class="d-flex flex-wrap gap-2 mt-4">

    <button type="submit" class="btn btn-green">
        <i class="bi bi-save me-1"></i>
        Simpan
    </button>

    <a href="{{ route('pengguna.index') }}" class="btn btn-light border">
        <i class="bi bi-x-lg me-1"></i>
        Batal
    </a>

</div>

{{-- Fungsi tampil/sembunyikan password --}}
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>
