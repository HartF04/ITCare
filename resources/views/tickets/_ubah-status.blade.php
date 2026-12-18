{{--
    Tombol "Ubah Status" (menu) + jendela dialog untuk tindakan yang butuh isian.
    Hanya tampil jika pengguna punya setidaknya satu tindakan yang diizinkan TicketPolicy.
--}}
@php
    $pemakai = auth()->user();
    $bebanSvc = app(\App\Services\BebanTeknisiService::class);
    $batasAktif = $pemakai->isTeknisi() ? $bebanSvc->batas() : 0;
    $jumlahAktif = $pemakai->isTeknisi() ? $bebanSvc->aktif((int) $pemakai->id_user) : 0;
    $bebanPenuh = $pemakai->isTeknisi() && $jumlahAktif >= $batasAktif;
    $input = 'mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
    $btn = 'rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700';
    $btnLine = 'rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50';
    $btnDanger = 'rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700';
    $item = 'flex w-full flex-col items-start px-4 py-2.5 text-left text-sm text-slate-800 hover:bg-slate-50';
    $dialog = 'm-auto w-full max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-slate-900/40';
@endphp

@canany(['ambil', 'catatPenanganan', 'selesaikan', 'tunda', 'lanjutkan', 'batalkan', 'konfirmasi', 'tolak'], $ticket)
    <div>
        <details data-menu="mutlak" class="relative">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700 [&::-webkit-details-marker]:hidden">
                Ubah Status <x-icon name="chevron" class="h-4 w-4" />
            </summary>
            <div data-menu-panel class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                @can('ambil', $ticket)
                    @if ($bebanPenuh)
                        <div class="{{ $item }} cursor-not-allowed opacity-60">
                            <span class="font-medium">Ambil ticket</span>
                            <span class="text-xs text-red-500">Batas {{ $batasAktif }} ticket aktif tercapai</span>
                        </div>
                    @else
                        <button type="button" data-buka-modal="modal-ambil" class="{{ $item }}">
                            <span class="font-medium">Ambil ticket</span>
                            <span class="text-xs text-slate-500">Isi estimasi lama pengerjaan</span>
                        </button>
                    @endif
                @endcan
                @can('lanjutkan', $ticket)
                    <form method="POST" action="{{ route('teknisi.tickets.lanjutkan', $ticket) }}">
                        @csrf
                        <button type="submit" class="{{ $item }}">
                            <span class="font-medium">Lanjutkan pengerjaan</span>
                            <span class="text-xs text-slate-500">Kembali ke In Progress</span>
                        </button>
                    </form>
                @endcan
                @can('catatPenanganan', $ticket)
                    <button type="button" data-buka-modal="modal-penanganan" class="{{ $item }}">
                        <span class="font-medium">Catat diagnosis dan tindakan</span>
                        <span class="text-xs text-slate-500">Status tidak berubah</span>
                    </button>
                @endcan
                @can('selesaikan', $ticket)
                    <button type="button" data-buka-modal="modal-selesai" class="{{ $item }}">
                        <span class="font-medium">Tandai selesai</span>
                        <span class="text-xs text-slate-500">Menjadi Resolved</span>
                    </button>
                @endcan
                @can('tunda', $ticket)
                    <button type="button" data-buka-modal="modal-tunda" class="{{ $item }}">
                        <span class="font-medium">Tunda ticket</span>
                        <span class="text-xs text-slate-500">Menjadi Delayed, alasan wajib</span>
                    </button>
                @endcan
                @can('konfirmasi', $ticket)
                    <form method="POST" action="{{ route('karyawan.tickets.konfirmasi', $ticket) }}">
                        @csrf
                        <button type="submit" class="{{ $item }}">
                            <span class="font-medium">Konfirmasi hasil perbaikan</span>
                            <span class="text-xs text-slate-500">Menjadi Completed</span>
                        </button>
                    </form>
                @endcan
                @can('tolak', $ticket)
                    <button type="button" data-buka-modal="modal-tolak" class="{{ $item }}">
                        <span class="font-medium">Tolak hasil</span>
                        <span class="text-xs text-slate-500">Kembali ke In Progress</span>
                    </button>
                @endcan
                @can('batalkan', $ticket)
                    <button type="button" data-buka-modal="modal-batalkan" class="{{ $item }} border-t border-slate-100 text-red-600">
                        <span class="font-medium">Batalkan ticket</span>
                        <span class="text-xs text-red-400">Menjadi Cancelled</span>
                    </button>
                @endcan
            </div>
        </details>

        {{-- ============ DIALOG: ambil ticket ============ --}}
        @can('ambil', $ticket)
            @unless ($bebanPenuh)
                <dialog id="modal-ambil" class="{{ $dialog }}">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <h2 class="text-lg font-semibold">Ambil Ticket</h2>
                        <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                    </div>
                    <form method="POST" action="{{ route('teknisi.tickets.ambil', $ticket) }}" class="space-y-4 px-5 py-5">
                        @csrf
                        <p class="text-sm text-slate-600">
                            Isi perkiraan lama pengerjaan sebelum mengambil ticket ini. Pelapor akan melihat estimasi tersebut.
                        </p>
                        <div class="rounded-xl bg-slate-50 px-4 py-2.5 text-xs text-slate-600">
                            Ticket aktif Anda saat ini: <span class="font-semibold">{{ $jumlahAktif }} dari {{ $batasAktif }}</span>.
                            Ticket yang diambil akan berstatus In Progress.
                        </div>
                        <div>
                            <label for="durasi" class="block text-sm font-semibold">Estimasi lama pengerjaan <span class="text-red-500">*</span></label>
                            <div class="mt-1.5 flex gap-2">
                                <input id="durasi" name="durasi" type="number" min="1" max="999" required value="{{ old('durasi') }}" placeholder="Contoh: 2"
                                       class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <select name="satuan" required class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                    @foreach (['menit' => 'Menit', 'jam' => 'Jam', 'hari' => 'Hari'] as $nilai => $label)
                                        <option value="{{ $nilai }}" @selected(old('satuan', 'jam') === $nilai)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Minimal 5 menit, maksimal 30 hari.</p>
                            @error('durasi', 'ambil') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            @error('satuan', 'ambil') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" data-tutup-modal class="{{ $btnLine }}">Batal</button>
                            <button type="submit" class="{{ $btn }}">Ambil ticket</button>
                        </div>
                    </form>
                </dialog>
            @endunless
        @endcan

        {{-- ============ DIALOG: catat penanganan ============ --}}
        @can('catatPenanganan', $ticket)
            <dialog id="modal-penanganan" class="{{ $dialog }}">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-semibold">Catat Diagnosis dan Tindakan</h2>
                    <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <form method="POST" action="{{ route('teknisi.tickets.penanganan', $ticket) }}" class="space-y-4 px-5 py-5">
                    @csrf
                    <div>
                        <label for="diagnosis" class="block text-sm font-semibold">Hasil diagnosis <span class="text-red-500">*</span></label>
                        <textarea id="diagnosis" name="diagnosis" rows="3" maxlength="5000" required class="{{ $input }}">{{ old('diagnosis') }}</textarea>
                        @error('diagnosis', 'penanganan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tindakan_perbaikan" class="block text-sm font-semibold">Tindakan perbaikan</label>
                        <textarea id="tindakan_perbaikan" name="tindakan_perbaikan" rows="3" maxlength="5000" class="{{ $input }}">{{ old('tindakan_perbaikan') }}</textarea>
                        <p class="mt-1 text-xs text-slate-500">Boleh dikosongkan bila baru pemeriksaan. Untuk menyelesaikan ticket, minimal satu catatan harus memuat tindakan perbaikan.</p>
                        @error('tindakan_perbaikan', 'penanganan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-tutup-modal class="{{ $btnLine }}">Batal</button>
                        <button type="submit" class="{{ $btn }}">Simpan catatan</button>
                    </div>
                </form>
            </dialog>
        @endcan

        {{-- ============ DIALOG: tandai selesai ============ --}}
        @can('selesaikan', $ticket)
            <dialog id="modal-selesai" class="{{ $dialog }}">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-semibold">Tandai Masalah Selesai</h2>
                    <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <form method="POST" action="{{ route('teknisi.tickets.selesai', $ticket) }}" class="space-y-4 px-5 py-5">
                    @csrf
                    <p class="text-sm text-slate-600">Status akan menjadi Resolved dan pelapor diminta mengonfirmasi hasil perbaikan.</p>
                    <div>
                        <label for="catatan_selesai" class="block text-sm font-semibold">Catatan penutup <span class="font-normal text-slate-400">(opsional)</span></label>
                        <input id="catatan_selesai" name="catatan" type="text" maxlength="200" value="{{ old('catatan') }}" class="{{ $input }}">
                        @error('catatan', 'selesai') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-tutup-modal class="{{ $btnLine }}">Batal</button>
                        <button type="submit" class="{{ $btn }}">Tandai selesai</button>
                    </div>
                </form>
            </dialog>
        @endcan

        {{-- ============ DIALOG: tunda ============ --}}
        @can('tunda', $ticket)
            <dialog id="modal-tunda" class="{{ $dialog }}">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-semibold">Tunda Ticket</h2>
                    <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <form method="POST" action="{{ route('teknisi.tickets.tunda', $ticket) }}" class="space-y-4 px-5 py-5">
                    @csrf
                    <div>
                        <label for="id_alasan" class="block text-sm font-semibold">Alasan delay <span class="text-red-500">*</span></label>
                        <select id="id_alasan" name="id_alasan" required class="{{ $input }}">
                            <option value="">Pilih alasan</option>
                            @foreach (\App\Models\AlasanDelay::aktif()->orderBy('nama_alasan')->get() as $alasan)
                                <option value="{{ $alasan->id_alasan }}" @selected((string) old('id_alasan') === (string) $alasan->id_alasan)>{{ $alasan->nama_alasan }}</option>
                            @endforeach
                        </select>
                        @error('id_alasan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="catatan_alasan" class="block text-sm font-semibold">Catatan alasan <span class="text-red-500">*</span></label>
                        <textarea id="catatan_alasan" name="catatan_alasan" rows="3" maxlength="500" required
                                  placeholder="Contoh: Sedang mengerjakan instalasi jaringan kantor atas perintah atasan."
                                  class="{{ $input }}">{{ old('catatan_alasan') }}</textarea>
                        @error('catatan_alasan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="estimasi_dilanjutkan" class="block text-sm font-semibold">Estimasi dilanjutkan <span class="text-red-500">*</span></label>
                        <input id="estimasi_dilanjutkan" name="estimasi_dilanjutkan" type="datetime-local" required
                               min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('estimasi_dilanjutkan') }}" class="{{ $input }}">
                        @error('estimasi_dilanjutkan', 'tunda') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-tutup-modal class="{{ $btnLine }}">Batal</button>
                        <button type="submit" class="{{ $btn }}">Tunda ticket</button>
                    </div>
                </form>
            </dialog>
        @endcan

        {{-- ============ DIALOG: tolak hasil ============ --}}
        @can('tolak', $ticket)
            <dialog id="modal-tolak" class="{{ $dialog }}">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-semibold">Tolak Hasil Perbaikan</h2>
                    <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <form method="POST" action="{{ route('karyawan.tickets.tolak', $ticket) }}" class="space-y-4 px-5 py-5">
                    @csrf
                    <p class="text-sm text-slate-600">Ticket akan kembali ke In Progress dan teknisi diberi tahu alasannya.</p>
                    <div>
                        <label for="alasan_tolak" class="block text-sm font-semibold">Alasan penolakan <span class="text-red-500">*</span></label>
                        <input id="alasan_tolak" name="alasan" type="text" maxlength="200" required
                               placeholder="Contoh: Printer masih offline setelah diperbaiki."
                               value="{{ old('alasan') }}" class="{{ $input }}">
                        @error('alasan', 'tolak') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-tutup-modal class="{{ $btnLine }}">Batal</button>
                        <button type="submit" class="{{ $btnDanger }}">Tolak hasil</button>
                    </div>
                </form>
            </dialog>
        @endcan

        {{-- ============ DIALOG: batalkan ============ --}}
        @can('batalkan', $ticket)
            <dialog id="modal-batalkan" class="{{ $dialog }}">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-semibold">Batalkan Ticket</h2>
                    <button type="button" data-tutup-modal aria-label="Tutup" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100"><x-icon name="x" class="h-5 w-5" /></button>
                </div>
                <form method="POST" action="{{ route('teknisi.tickets.batalkan', $ticket) }}" class="space-y-4 px-5 py-5">
                    @csrf
                    <p class="text-sm text-slate-600">Ticket {{ $ticket->nomor_ticket }} akan menjadi Cancelled dan pelapor diberi tahu.</p>
                    <div>
                        <label for="alasan_batal" class="block text-sm font-semibold">Alasan pembatalan <span class="text-red-500">*</span></label>
                        <input id="alasan_batal" name="alasan" type="text" maxlength="200" required value="{{ old('alasan') }}" class="{{ $input }}">
                        @error('alasan', 'batalkan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-tutup-modal class="{{ $btnLine }}">Kembali</button>
                        <button type="submit" class="{{ $btnDanger }}">Batalkan ticket</button>
                    </div>
                </form>
            </dialog>
        @endcan
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-buka-modal]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    const menu = tombol.closest('details');
                    if (menu) { menu.open = false; }
                    const modal = document.getElementById(tombol.dataset.bukaModal);
                    if (modal) { modal.showModal(); }
                });
            });

            document.querySelectorAll('dialog [data-tutup-modal]').forEach(function (tombol) {
                tombol.addEventListener('click', function () { tombol.closest('dialog').close(); });
            });

            document.querySelectorAll('dialog').forEach(function (d) {
                d.addEventListener('click', function (e) { if (e.target === d) { d.close(); } });
            });

            @if (request()->boolean('ambil') && ! $bebanPenuh)
                @can('ambil', $ticket)
                    (function () { const m = document.getElementById('modal-ambil'); if (m) { m.showModal(); } })();
                @endcan
            @endif

            // Buka kembali dialog yang formnya gagal divalidasi.
            @foreach (['ambil' => 'modal-ambil', 'penanganan' => 'modal-penanganan', 'selesai' => 'modal-selesai', 'tunda' => 'modal-tunda', 'tolak' => 'modal-tolak', 'batalkan' => 'modal-batalkan'] as $kantong => $idModal)
                @if ($errors->getBag($kantong)->any())
                    (function () { const m = document.getElementById('{{ $idModal }}'); if (m) { m.showModal(); } })();
                @endif
            @endforeach
        })();
    </script>
@endcanany
