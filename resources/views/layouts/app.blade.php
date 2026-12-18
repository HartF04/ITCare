<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ITCare') | ITCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
@auth
    @php
        $pengguna = auth()->user();
        $belumDibaca = $pengguna->notifikasi()->where('sudah_dibaca', false)->count();
        $perusahaan = 'PT Thredio Engineering';
        $latar = file_exists(public_path('images/login-bg.jpg')) ? asset('images/login-bg.jpg') : null;

        // [label, ikon, nama rute, pola rute aktif]
        $menu = match (true) {
            $pengguna->isSuperadmin() => [
                ['Dashboard', 'home', 'admin.dashboard', 'admin.dashboard'],
                ['Semua Ticket', 'ticket', 'admin.tickets.index', 'admin.tickets.*'],
                ['Teknisi', 'wrench', 'admin.teknisi.index', 'admin.teknisi.*'],
                ['Pengguna', 'users', 'admin.pengguna.index', 'admin.pengguna.*'],
                ['Perangkat', 'laptop', 'admin.perangkat.index', 'admin.perangkat.*'],
                ['Kategori', 'tag', 'admin.kategori.index', 'admin.kategori.*'],
                ['Alasan Delay', 'clock', 'admin.alasan.index', 'admin.alasan.*'],
                ['Log Aktivitas', 'history', 'admin.log.index', 'admin.log.*'],
                ['Pengaturan', 'cog', 'akun.index', 'akun.*'],
            ],
            $pengguna->isTeknisi() => [
                ['Dashboard', 'home', 'teknisi.dashboard', 'teknisi.dashboard'],
                ['Ticket Masuk', 'inbox', 'teknisi.tickets.masuk', 'teknisi.tickets.masuk'],
                ['Ticket Saya', 'ticket', 'teknisi.tickets.saya', 'teknisi.tickets.saya'],
                ['Pengaturan', 'cog', 'akun.index', 'akun.*'],
            ],
            default => [
                ['Dashboard', 'home', 'karyawan.dashboard', 'karyawan.dashboard'],
                ['Ticket Saya', 'ticket', 'karyawan.tickets.index', 'karyawan.tickets.index'],
                ['Teknisi', 'users', 'karyawan.teknisi.index', 'karyawan.teknisi.*'],
                ['Pengaturan', 'cog', 'akun.index', 'akun.*'],
            ],
        };
    @endphp

    <div class="min-h-screen lg:flex">
        {{-- ================= SIDEBAR ================= --}}
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col overflow-hidden bg-gradient-to-b from-[#0b2a6b] via-[#0a2257] to-[#071a44] text-white transition-transform duration-200 lg:translate-x-0">
            @if ($latar)
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-cover bg-center opacity-25" style="background-image: url('{{ $latar }}')"></div>
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#071a44] to-transparent"></div>
            @endif

            <div class="relative flex items-center gap-3 px-5 py-6">
                <x-logo class="h-10 w-10" />
                <div class="leading-tight">
                    <div class="text-xl font-semibold">ITCare</div>
                    <div class="text-[11px] text-blue-100/80">{{ $perusahaan }}</div>
                </div>
            </div>

            <nav class="relative mt-2 space-y-1 px-3">
                @foreach ($menu as [$label, $ikon, $rute, $pola])
                    @php $aktif = request()->routeIs($pola); @endphp
                    <a href="{{ route($rute) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ $aktif ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30' : 'text-blue-100/90 hover:bg-white/10' }}">
                        <x-icon :name="$ikon" class="h-5 w-5" />
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="relative mt-auto px-6 pb-6">
                <div class="mb-3 h-px w-8 bg-white/60"></div>
                <div class="text-lg font-semibold leading-snug">Let&rsquo;s Talk<br>Solutions.</div>
                <div class="mt-6 text-[11px] leading-snug text-blue-100/70">
                    &copy; {{ now()->year }} ITCare<br>{{ $perusahaan }}
                </div>
            </div>
        </aside>

        <div id="overlay" class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>

        {{-- ================= ISI ================= --}}
        <div class="min-h-screen min-w-0 flex-1 lg:pl-60">
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 backdrop-blur">
                <div class="flex items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <button type="button" id="buka-sidebar" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>

                    <form id="form-cari" method="GET" action="{{ route('dashboard') }}" role="search" class="relative max-w-xl flex-1">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="cari-global" name="q" type="search" value="{{ request('q') }}" autocomplete="off"
                               placeholder="Cari ticket, pelapor, atau kata kunci..."
                               class="block w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-11 pr-20 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        <kbd class="pointer-events-none absolute inset-y-0 right-3 my-auto hidden h-6 items-center rounded-md bg-slate-100 px-2 text-[11px] text-slate-500 sm:inline-flex">Ctrl + K</kbd>
                    </form>

                    <div class="ml-auto flex items-center gap-2 sm:gap-4">
                        <a href="{{ route('notifikasi.index') }}" class="relative rounded-full p-2 text-slate-600 hover:bg-slate-100" aria-label="Notifikasi">
                            <x-icon name="bell" class="h-6 w-6" />
                            @if ($belumDibaca > 0)
                                <span class="absolute right-0.5 top-0 inline-flex min-w-[18px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-semibold leading-[18px] text-white">{{ $belumDibaca }}</span>
                            @endif
                        </a>

                        <details data-menu="mutlak" class="relative">
                            <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl px-1 py-1 hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#0b2a6b] text-sm font-semibold text-white">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($pengguna->nama, 0, 1)) }}
                                </span>
                                <span class="hidden text-left leading-tight sm:block">
                                    <span class="block text-sm font-semibold">{{ $pengguna->nama }}</span>
                                    <span class="block text-xs text-slate-500">{{ $pengguna->role->label() }}</span>
                                </span>
                                <x-icon name="chevron" class="hidden h-4 w-4 text-slate-500 sm:block" />
                            </summary>
                            <div data-menu-panel class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-xl">
                                <div class="border-b border-slate-100 px-4 py-3">
                                    <div class="text-sm font-semibold text-slate-900">{{ $pengguna->nama }}</div>
                                    <div class="truncate text-xs text-slate-500">{{ $pengguna->email }}</div>
                                    <span class="mt-1.5 inline-block rounded-full bg-indigo-50 px-2 py-0.5 text-[11px] font-medium text-indigo-700">{{ $pengguna->role->label() }}</span>
                                </div>
                                <a href="{{ route('akun.index') }}#profil" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                    <x-icon name="user" class="h-4 w-4 text-slate-500" /> Profil Saya
                                </a>
                                <a href="{{ route('akun.index') }}#password" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                    <x-icon name="lock" class="h-4 w-4 text-slate-500" /> Ubah Password
                                </a>
                                <a href="{{ route('notifikasi.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                    <x-icon name="bell" class="h-4 w-4 text-slate-500" /> Notifikasi
                                    @if ($belumDibaca > 0)
                                        <span class="ml-auto rounded-full bg-red-600 px-1.5 text-[11px] font-semibold leading-[18px] text-white">{{ $belumDibaca }}</span>
                                    @endif
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-red-600 hover:bg-red-50">
                                        <x-icon name="logout" class="h-4 w-4" /> Keluar
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            const buka = document.getElementById('buka-sidebar');

            function tampilkanSidebar(tampil) {
                sidebar.classList.toggle('-translate-x-full', !tampil);
                overlay.classList.toggle('hidden', !tampil);
            }
            buka.addEventListener('click', function () { tampilkanSidebar(true); });
            overlay.addEventListener('click', function () { tampilkanSidebar(false); });

            // Menu dropdown: posisi tetap supaya tidak terpotong tabel.
            function tutupSemua(kecuali) {
                document.querySelectorAll('details[data-menu][open]').forEach(function (d) {
                    if (d !== kecuali) { d.open = false; }
                });
            }
            document.addEventListener('toggle', function (e) {
                const d = e.target;
                if (!(d instanceof HTMLDetailsElement) || !d.matches('[data-menu]') || !d.open) { return; }
                tutupSemua(d);
                if (d.dataset.menu !== 'tetap') { return; }
                const panel = d.querySelector('[data-menu-panel]');
                const kotak = d.querySelector('summary').getBoundingClientRect();
                panel.style.position = 'fixed';
                panel.style.top = (kotak.bottom + 4) + 'px';
                panel.style.left = Math.max(8, kotak.right - panel.offsetWidth) + 'px';
            }, true);
            document.addEventListener('click', function (e) {
                if (!e.target.closest('details[data-menu]')) { tutupSemua(null); }
            });
            window.addEventListener('scroll', function () { tutupSemua(null); }, true);
            window.addEventListener('resize', function () { tutupSemua(null); });

            // Ctrl + K memfokuskan kotak pencarian.
            const cari = document.getElementById('cari-global');
            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    cari.focus();
                    cari.select();
                }
            });

            // Di halaman yang memiliki tabel ticket, pencarian memfilter tabel langsung.
            document.getElementById('form-cari').addEventListener('submit', function (e) {
                if (document.getElementById('tabel-ticket')) { e.preventDefault(); }
            });
        })();
    </script>
@else
    <main>@yield('content')</main>
@endauth
</body>
</html>
