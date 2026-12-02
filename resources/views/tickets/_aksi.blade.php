{{-- Panel tindakan pada halaman detail ticket. Tombol hanya tampil bila TicketPolicy mengizinkan. --}}
@php
    $input = 'mt-1 block w-full rounded-full border border-slate-300 bg-white px-4 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
    $area = 'mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
    $btn = 'rounded-full bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700';
    $btnLine = 'rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100';
    $btnDanger = 'rounded-full border border-red-300 bg-white px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50';
    $panel = 'rounded-xl border border-slate-200 bg-white';
    $judul = 'cursor-pointer select-none px-4 py-3 text-sm font-medium';
@endphp

@canany(['ambil', 'catatPenanganan', 'selesaikan', 'tunda', 'lanjutkan', 'batalkan', 'konfirmasi', 'tolak'], $ticket)
    <section class="mt-6 rounded-lg border border-indigo-200 bg-indigo-50/50 p-5">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-indigo-700">Tindakan</h2>

        <div class="mt-3 space-y-3">

            {{-- ================= TEKNISI ================= --}}
            @can('ambil', $ticket)
                <form method="POST" action="{{ route('teknisi.tickets.ambil', $ticket) }}">
                    @csrf
                    <button type="submit" class="{{ $btn }}">Ambil ticket ini</button>
                    <span class="ml-2 text-xs text-slate-500">Status berubah menjadi In Progress dan pelapor diberi tahu.</span>
                </form>
            @endcan

            @can('catatPenanganan', $ticket)
                <details class="{{ $panel }}" @if ($errors->penanganan->any()) open @endif>
                    <summary class="{{ $judul }}">Catat diagnosis dan tindakan perbaikan</summary>
                    <form method="POST" action="{{ route('teknisi.tickets.penanganan', $ticket) }}" class="space-y-3 border-t border-slate-100 px-4 py-4">
                        @csrf
                        <div>
                            <label for="diagnosis" class="block text-sm font-semibold">Hasil diagnosis <span class="text-red-500">*</span></label>
                            <textarea id="diagnosis" name="diagnosis" rows="3" maxlength="5000" required class="{{ $area }}">{{ old('diagnosis') }}</textarea>
                            @error('diagnosis', 'penanganan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tindakan_perbaikan" class="block text-sm font-semibold">Tindakan perbaikan</label>
                            <textarea id="tindakan_perbaikan" name="tindakan_perbaikan" rows="3" maxlength="5000" class="{{ $area }}">{{ old('tindakan_perbaikan') }}</textarea>
                            <p class="mt-1 text-xs text-slate-500">Boleh dikosongkan bila baru pemeriksaan. Untuk menyelesaikan ticket, minimal satu catatan harus memuat tindakan perbaikan.</p>
                            @error('tindakan_perbaikan', 'penanganan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end"><button type="submit" class="{{ $btn }}">Simpan catatan</button></div>
                    </form>
                </details>
            @endcan

            @can('selesaikan', $ticket)
                <details class="{{ $panel }}" @if ($errors->selesai->any()) open @endif>
                    <summary class="{{ $judul }}">Tandai masalah selesai (Resolved)</summary>
                    <form method="POST" action="{{ route('teknisi.tickets.selesai', $ticket) }}" class="space-y-3 border-t border-slate-100 px-4 py-4">
                        @csrf
                        <div>
                            <label for="catatan_selesai" class="block text-sm font-semibold">Catatan penutup <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input id="catatan_selesai" name="catatan" type="text" maxlength="200" value="{{ old('catatan') }}" class="{{ $input }}">
                            @error('catatan', 'selesai') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end"><button type="submit" class="{{ $btn }}">Tandai selesai</button></div>
                    </form>
                </details>
            @endcan

            @can('tunda', $ticket)
                <details class="{{ $panel }}" @if ($errors->tunda->any()) open @endif>
                    <summary class="{{ $judul }}">Tunda ticket (Delayed)</summary>
                    <form method="POST" action="{{ route('teknisi.tickets.tunda', $ticket) }}" class="space-y-3 border-t border-slate-100 px-4 py-4">
                        @csrf
                        <div>
                            <label for="kategori_alasan" class="block text-sm font-semibold">Alasan delay <span class="text-red-500">*</span></label>
                            <select id="kategori_alasan" name="kategori_alasan" required class="{{ $input }}">
                                <option value="">Pilih alasan</option>
                                @foreach (\App\Enums\KategoriAlasanDelay::cases() as $alasan)
                                    <option value="{{ $alasan->value }}" @selected(old('kategori_alasan') === $alasan->value)>{{ $alasan->label() }}</option>
                                @endforeach
                            </select>
                            @error('kategori_alasan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="catatan_alasan" class="block text-sm font-semibold">Catatan alasan <span class="text-red-500">*</span></label>
                            <textarea id="catatan_alasan" name="catatan_alasan" rows="3" maxlength="500" required
                                      placeholder="Contoh: Sedang mengerjakan instalasi jaringan kantor atas perintah atasan."
                                      class="{{ $area }}">{{ old('catatan_alasan') }}</textarea>
                            @error('catatan_alasan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="estimasi_dilanjutkan" class="block text-sm font-semibold">Estimasi dilanjutkan <span class="text-red-500">*</span></label>
                            <input id="estimasi_dilanjutkan" name="estimasi_dilanjutkan" type="datetime-local" required
                                   min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('estimasi_dilanjutkan') }}" class="{{ $input }}">
                            @error('estimasi_dilanjutkan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end"><button type="submit" class="{{ $btn }}">Tunda ticket</button></div>
                    </form>
                </details>
            @endcan

            @can('lanjutkan', $ticket)
                <form method="POST" action="{{ route('teknisi.tickets.lanjutkan', $ticket) }}">
                    @csrf
                    <button type="submit" class="{{ $btn }}">Lanjutkan pengerjaan</button>
                    <span class="ml-2 text-xs text-slate-500">Status kembali In Progress dan durasi delay dicatat.</span>
                </form>
            @endcan

            @can('batalkan', $ticket)
                <details class="{{ $panel }}" @if ($errors->batalkan->any()) open @endif>
                    <summary class="{{ $judul }} text-red-600">Batalkan ticket</summary>
                    <form method="POST" action="{{ route('teknisi.tickets.batalkan', $ticket) }}" class="space-y-3 border-t border-slate-100 px-4 py-4"
                          onsubmit="return confirm('Batalkan ticket {{ $ticket->nomor_ticket }}?')">
                        @csrf
                        <div>
                            <label for="alasan_batal" class="block text-sm font-semibold">Alasan pembatalan <span class="text-red-500">*</span></label>
                            <input id="alasan_batal" name="alasan" type="text" maxlength="200" required value="{{ old('alasan') }}" class="{{ $input }}">
                            @error('alasan', 'batalkan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end"><button type="submit" class="{{ $btnDanger }}">Batalkan ticket</button></div>
                    </form>
                </details>
            @endcan

            {{-- ================= KARYAWAN (PELAPOR) ================= --}}
            @can('konfirmasi', $ticket)
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    Teknisi menyatakan masalah sudah selesai. Periksa perangkat Anda, lalu konfirmasi atau tolak hasilnya.
                </div>

                <form method="POST" action="{{ route('karyawan.tickets.konfirmasi', $ticket) }}">
                    @csrf
                    <button type="submit" class="{{ $btn }}">Konfirmasi hasil perbaikan</button>
                </form>
            @endcan

            @can('tolak', $ticket)
                <details class="{{ $panel }}" @if ($errors->tolak->any()) open @endif>
                    <summary class="{{ $judul }}">Masalah belum teratasi? Tolak hasil</summary>
                    <form method="POST" action="{{ route('karyawan.tickets.tolak', $ticket) }}" class="space-y-3 border-t border-slate-100 px-4 py-4">
                        @csrf
                        <div>
                            <label for="alasan_tolak" class="block text-sm font-semibold">Alasan penolakan <span class="text-red-500">*</span></label>
                            <input id="alasan_tolak" name="alasan" type="text" maxlength="200" required
                                   placeholder="Contoh: Printer masih offline setelah diperbaiki."
                                   value="{{ old('alasan') }}" class="{{ $input }}">
                            @error('alasan', 'tolak') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end"><button type="submit" class="{{ $btnDanger }}">Tolak hasil</button></div>
                    </form>
                </details>
            @endcan
        </div>
    </section>
@endcanany
