{{-- Variabel: $pengguna (User|null), $action, $method, $judulForm, $subjudul, $tombol, $peran (hanya saat membuat) --}}
@php
    $edit = $pengguna !== null;
    $input = 'mt-1.5 block w-full rounded-xl border bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    $roleNilai = old('role', $pengguna?->role?->value);
@endphp

<form method="POST" action="{{ $action }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="border-b border-slate-100 pb-4">
        <h1 class="text-lg font-semibold">{{ $judulForm }}</h1>
        <p class="text-xs text-slate-500">{{ $subjudul }}</p>
    </div>

    <div class="mt-5 space-y-5">
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nama" class="block text-sm font-semibold">Nama lengkap <span class="text-red-500">*</span></label>
                <input id="nama" name="nama" type="text" value="{{ old('nama', $pengguna?->nama) }}" maxlength="100" required
                       class="{{ $input }} {{ $errors->has('nama') ? 'border-red-500' : 'border-slate-300' }}">
                @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold">Email <span class="text-red-500">*</span></label>
                <input id="email" name="email" type="email" value="{{ old('email', $pengguna?->email) }}" maxlength="100" required autocomplete="off"
                       class="{{ $input }} {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="role" class="block text-sm font-semibold">Peran <span class="text-red-500">*</span></label>
            @if ($edit)
                <input type="text" value="{{ $pengguna->role->label() }}" disabled class="{{ $input }} border-slate-200 bg-slate-50 text-slate-500">
                <p class="mt-1 text-xs text-slate-500">Peran tidak dapat diubah setelah akun dibuat.</p>
                <input type="hidden" id="role" value="{{ $pengguna->role->value }}">
            @else
                <select id="role" name="role" required class="{{ $input }} {{ $errors->has('role') ? 'border-red-500' : 'border-slate-300' }}">
                    <option value="">Pilih peran</option>
                    @foreach ($peran as $r)
                        <option value="{{ $r->value }}" @selected($roleNilai === $r->value)>{{ $r->label() }}</option>
                    @endforeach
                </select>
                @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @endif
        </div>

        {{-- Data khusus karyawan --}}
        <div id="grup-karyawan" class="hidden">
            <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="nip" class="block text-sm font-semibold">NIP <span class="text-red-500">*</span></label>
                <input id="nip" name="nip" type="text" value="{{ old('nip', $pengguna?->karyawan?->nip) }}" maxlength="30"
                       class="{{ $input }} {{ $errors->has('nip') ? 'border-red-500' : 'border-slate-300' }}">
                @error('nip') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="departemen" class="block text-sm font-semibold">Departemen <span class="text-red-500">*</span></label>
                <input id="departemen" name="departemen" type="text" value="{{ old('departemen', $pengguna?->karyawan?->departemen) }}" maxlength="100"
                       class="{{ $input }} {{ $errors->has('departemen') ? 'border-red-500' : 'border-slate-300' }}">
                @error('departemen') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
        </div>

        {{-- Data khusus teknisi --}}
        <div id="grup-teknisi" class="hidden">
            <label for="spesialisasi" class="block text-sm font-semibold">Spesialisasi</label>
            <input id="spesialisasi" name="spesialisasi" type="text" value="{{ old('spesialisasi', $pengguna?->teknisi?->spesialisasi) }}" maxlength="100"
                   placeholder="Contoh: Jaringan dan perangkat keras"
                   class="{{ $input }} border-slate-300">
            @error('spesialisasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="block text-sm font-semibold">
                    {{ $edit ? 'Password baru' : 'Password' }} @unless ($edit)<span class="text-red-500">*</span>@endunless
                </label>
                <input id="password" name="password" type="password" autocomplete="new-password" @unless ($edit) required @endunless
                       class="{{ $input }} {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                <p class="mt-1 text-xs text-slate-500">
                    {{ $edit ? 'Kosongkan jika tidak ingin mengubah password. ' : '' }}Minimal 8 karakter, kombinasi huruf dan angka.
                </p>
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold">Konfirmasi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="{{ $input }} border-slate-300">
            </div>
        </div>

        @if ($edit)
            <div>
                <input type="hidden" name="is_aktif" value="0">
                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $pengguna->is_aktif ? '1' : '0') === '1') class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                    <span><span class="font-semibold">Akun aktif</span> <span class="text-slate-500">(akun nonaktif tidak dapat masuk)</span></span>
                </label>
                @error('is_aktif') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        @endif
    </div>

    <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('admin.pengguna.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">{{ $tombol }}</button>
    </div>
</form>

<script>
    (function () {
        const role = document.getElementById('role');
        const karyawan = document.getElementById('grup-karyawan');
        const teknisi = document.getElementById('grup-teknisi');

        function terapkan() {
            karyawan.classList.toggle('hidden', role.value !== 'karyawan');
            teknisi.classList.toggle('hidden', role.value !== 'teknisi');
        }

        role.addEventListener('change', terapkan);
        terapkan();
    })();
</script>
