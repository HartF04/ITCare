{{--
    Dipakai oleh create dan edit.
    Variabel: $ticket (Ticket|null), $action, $method (POST|PUT), $judulForm, $subjudul, $tombol,
              $kategori, $prioritas, $perangkat
--}}
@php
    $input = 'mt-1.5 block w-full rounded-full border bg-white px-5 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
    $ticket = $ticket ?? null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      class="mt-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
        <div>
            <h1 class="text-lg font-semibold">{{ $judulForm }}</h1>
            <p class="text-xs text-slate-500">{{ $subjudul }}</p>
        </div>
        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">ITCare</span>
    </div>

    <div class="mt-5 space-y-5">
        <div>
            <label for="judul" class="block text-sm font-semibold">Judul masalah <span class="text-red-500">*</span></label>
            <input id="judul" name="judul" type="text" value="{{ old('judul', $ticket?->judul) }}" maxlength="150" required
                   placeholder="Contoh: Laptop tidak bisa terhubung WiFi"
                   class="{{ $input }} {{ $errors->has('judul') ? 'border-red-500' : 'border-slate-300' }}">
            @error('judul') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="id_kategori" class="block text-sm font-semibold">Kategori <span class="text-red-500">*</span></label>
                <select id="id_kategori" name="id_kategori" required
                        class="{{ $input }} {{ $errors->has('id_kategori') ? 'border-red-500' : 'border-slate-300' }}">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id_kategori }}" @selected((string) old('id_kategori', $ticket?->id_kategori) === (string) $item->id_kategori)>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="prioritas" class="block text-sm font-semibold">Prioritas <span class="text-red-500">*</span></label>
                <select id="prioritas" name="prioritas" required
                        class="{{ $input }} {{ $errors->has('prioritas') ? 'border-red-500' : 'border-slate-300' }}">
                    <option value="">Pilih prioritas</option>
                    @foreach ($prioritas as $item)
                        <option value="{{ $item->value }}" @selected(old('prioritas', $ticket?->prioritas?->value) === $item->value)>
                            {{ $item->label() }}
                        </option>
                    @endforeach
                </select>
                @error('prioritas') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="id_perangkat" class="block text-sm font-semibold">Perangkat yang bermasalah</label>
                <a href="{{ route('karyawan.perangkat.create') }}" class="text-xs text-indigo-600 hover:underline">+ Tambah perangkat</a>
            </div>
            <select id="id_perangkat" name="id_perangkat"
                    class="{{ $input }} {{ $errors->has('id_perangkat') ? 'border-red-500' : 'border-slate-300' }}">
                <option value="">Pilih perangkat</option>
                @foreach ($perangkat as $item)
                    <option value="{{ $item->id_perangkat }}" @selected((string) old('id_perangkat', $ticket?->id_perangkat) === (string) $item->id_perangkat)>
                        {{ $item->nama_perangkat }} ({{ $item->jenis->label() }})
                    </option>
                @endforeach
            </select>
            @error('id_perangkat') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @if ($perangkat->isEmpty())
                <p class="mt-1 text-xs text-slate-500">Belum ada perangkat terdaftar. Kosongkan jika masalah tidak terkait perangkat tertentu.</p>
            @endif
        </div>

        <div>
            <label for="lokasi_gangguan" class="block text-sm font-semibold">Lokasi gangguan</label>
            <input id="lokasi_gangguan" name="lokasi_gangguan" type="text" value="{{ old('lokasi_gangguan', $ticket?->lokasi_gangguan) }}" maxlength="150"
                   placeholder="Contoh: Lantai 2 - Ruang Finance"
                   class="{{ $input }} {{ $errors->has('lokasi_gangguan') ? 'border-red-500' : 'border-slate-300' }}">
            @error('lokasi_gangguan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-semibold">Deskripsi gangguan <span class="text-red-500">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="5000" required
                      placeholder="Jelaskan kronologi masalah dan langkah yang sudah dicoba..."
                      class="mt-1.5 block w-full rounded-2xl border bg-white px-5 py-3 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-slate-300' }}">{{ old('deskripsi', $ticket?->deskripsi) }}</textarea>
            @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <span class="block text-sm font-semibold">Lampiran pendukung</span>

            @if ($ticket && $ticket->lampiran->isNotEmpty())
                <ul class="mt-1.5 space-y-1 rounded-2xl border border-slate-200 px-4 py-3 text-sm">
                    @foreach ($ticket->lampiran as $item)
                        <li class="flex items-center justify-between gap-3">
                            <a href="{{ route('tickets.lampiran', [$ticket, $item]) }}" class="truncate text-indigo-600 hover:underline">{{ $item->nama_file }}</a>
                            <label class="flex shrink-0 items-center gap-1.5 text-xs text-red-600">
                                <input type="checkbox" name="hapus_lampiran[]" value="{{ $item->id_lampiran }}"
                                       @checked(in_array((string) $item->id_lampiran, array_map('strval', (array) old('hapus_lampiran', [])), true))>
                                Hapus
                            </label>
                        </li>
                    @endforeach
                </ul>
            @endif

            <label id="dropzone" for="lampiran"
                   class="mt-1.5 flex cursor-pointer flex-col items-center justify-center gap-1 rounded-2xl border border-dashed border-slate-300 px-4 py-7 text-center hover:border-indigo-400 hover:bg-slate-50">
                <svg class="h-5 w-5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                </svg>
                <span class="text-sm font-semibold">Upload screenshot atau foto error</span>
                <span class="text-xs text-slate-500">JPG, PNG, PDF &mdash; Maks. 5 MB</span>
            </label>
            <input id="lampiran" name="lampiran[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf" class="sr-only">
            <ul id="daftar-lampiran" class="mt-2 space-y-1 text-sm text-slate-600"></ul>
            <p class="mt-1 text-xs text-slate-500">Opsional. Total maksimal 3 file.</p>
            @foreach (collect($errors->get('lampiran.*'))->flatten()->unique() as $pesan)
                <p class="mt-1 text-sm text-red-600">{{ $pesan }}</p>
            @endforeach
            @error('lampiran') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-4">
        <a href="{{ route('karyawan.dashboard') }}" class="rounded-full border border-slate-300 px-5 py-2 text-sm text-slate-700 hover:bg-slate-100">Batal</a>
        <button type="submit" class="rounded-full bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700">{{ $tombol }}</button>
    </div>
</form>

<script>
    (function () {
        const input = document.getElementById('lampiran');
        const zone = document.getElementById('dropzone');
        const list = document.getElementById('daftar-lampiran');

        function tampilkan() {
            list.innerHTML = '';
            Array.from(input.files).forEach(function (f) {
                const li = document.createElement('li');
                li.textContent = f.name + ' (' + (f.size / 1048576).toFixed(2) + ' MB)';
                if (f.size > 5 * 1048576) {
                    li.className = 'text-red-600';
                    li.textContent += ' - melebihi 5 MB';
                }
                list.appendChild(li);
            });
        }

        input.addEventListener('change', tampilkan);
        ['dragenter', 'dragover'].forEach(function (nama) {
            zone.addEventListener(nama, function (e) { e.preventDefault(); zone.classList.add('border-indigo-500'); });
        });
        ['dragleave', 'drop'].forEach(function (nama) {
            zone.addEventListener(nama, function (e) { e.preventDefault(); zone.classList.remove('border-indigo-500'); });
        });
        zone.addEventListener('drop', function (e) {
            if (e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                tampilkan();
            }
        });
    })();
</script>
