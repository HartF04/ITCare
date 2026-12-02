<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | ITCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    @php
        $perusahaan = 'PT Thredio Engineering';
        // Letakkan foto latar di public/images/login-bg.jpg (opsional).
        $latar = file_exists(public_path('images/login-bg.jpg')) ? asset('images/login-bg.jpg') : null;
    @endphp

    <div class="flex min-h-screen">

        {{-- ============ PANEL KIRI (hanya layar lebar) ============ --}}
        <section class="relative hidden w-[54%] flex-col justify-between overflow-hidden bg-[#0a1c44] p-14 text-white lg:flex xl:p-20">
            @if ($latar)
                <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ $latar }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-blue-900/50 via-[#0a1c44]/75 to-[#07142f]/95"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-blue-800 via-[#0a1c44] to-[#050e24]"></div>
            @endif

            {{-- hiasan diagonal --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-56 w-56 rotate-45 bg-gradient-to-br from-indigo-400/50 to-transparent"></div>
            <div class="pointer-events-none absolute -bottom-48 -left-28 h-[28rem] w-44 -rotate-45 rounded-3xl bg-gradient-to-t from-indigo-700/50 to-blue-900/0"></div>
            <div class="pointer-events-none absolute -bottom-56 left-24 h-[28rem] w-20 -rotate-45 rounded-3xl bg-gradient-to-t from-blue-600/30 to-blue-900/0"></div>

            <div class="relative z-10 flex items-center gap-4">
                <x-logo class="h-16 w-16" />
                <div class="leading-tight">
                    <div class="text-4xl font-semibold tracking-tight">ITCare</div>
                    <div class="mt-0.5 text-sm text-blue-100/90">{{ $perusahaan }}</div>
                </div>
            </div>

            <div class="relative z-10 max-w-xl">
                <h2 class="text-4xl font-semibold leading-tight">
                    Sistem Ticketing dan<br>Manajemen <span class="text-sky-200">Layanan IT</span>
                </h2>
                <p class="mt-5 max-w-md text-lg leading-relaxed text-blue-50/90">
                    Solusi cepat dan terintegrasi untuk mendukung kelancaran operasional perusahaan.
                </p>

                <div class="mt-10 grid grid-cols-3 gap-6">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <x-icon name="shield" class="h-5 w-5 text-white" />
                        </span>
                        <div>
                            <div class="text-sm font-semibold">Cepat</div>
                            <div class="mt-0.5 text-xs leading-snug text-blue-100/80">Respon lebih cepat untuk setiap kendala</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <x-icon name="cog" class="h-5 w-5 text-white" />
                        </span>
                        <div>
                            <div class="text-sm font-semibold">Terintegrasi</div>
                            <div class="mt-0.5 text-xs leading-snug text-blue-100/80">Semua layanan IT dalam satu platform</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15">
                            <x-icon name="users" class="h-5 w-5 text-white" />
                        </span>
                        <div>
                            <div class="text-sm font-semibold">Profesional</div>
                            <div class="mt-0.5 text-xs leading-snug text-blue-100/80">Didukung oleh tim IT yang berpengalaman</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center gap-4 text-sm">
                <span>Let&rsquo;s Talk Solutions.</span>
                <span class="h-px w-16 bg-white/60"></span>
            </div>
        </section>

        {{-- ============ PANEL KANAN (form) ============ --}}
        <section class="relative flex w-full items-center justify-center overflow-hidden px-6 py-10 lg:w-[46%]">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rotate-45 rounded-[3rem] bg-gradient-to-br from-indigo-100 to-transparent"></div>
            <div class="pointer-events-none absolute -bottom-32 -right-16 h-72 w-72 rotate-45 rounded-[3rem] bg-gradient-to-tl from-blue-100/70 to-transparent"></div>

            <div class="relative w-full max-w-md rounded-2xl bg-white p-8 shadow-xl shadow-slate-200/70 sm:p-10">
                <div class="flex items-center gap-3">
                    <x-logo class="h-11 w-11" />
                    <div class="leading-tight">
                        <div class="text-2xl font-semibold tracking-tight text-slate-900">ITCare</div>
                        <div class="text-xs text-slate-500">{{ $perusahaan }}</div>
                    </div>
                </div>

                <h1 class="mt-8 text-3xl font-bold tracking-tight text-slate-900">Masuk ke ITCare</h1>
                <p class="mt-1.5 text-sm text-slate-500">Sistem ticketing dan penanganan gangguan IT.</p>

                @if (session('status'))
                    <div class="mt-5 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-800">Email</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username" placeholder="Masukkan email Anda"
                                   class="block w-full rounded-lg border bg-white py-3 pl-12 pr-4 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500">
                                <x-icon name="lock" class="h-5 w-5" />
                            </span>
                            <input id="password" name="password" type="password"
                                   required autocomplete="current-password" placeholder="Masukkan password Anda"
                                   class="block w-full rounded-lg border bg-white py-3 pl-12 pr-12 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                            <button type="button" id="toggle-password" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-500 hover:text-slate-700">
                                <span id="ikon-lihat"><x-icon name="eye" class="h-5 w-5" /></span>
                                <span id="ikon-sembunyi" class="hidden"><x-icon name="eye-off" class="h-5 w-5" /></span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Masuk <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="mt-7 flex items-center gap-3 text-xs text-slate-500">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span>Butuh bantuan?</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <div class="mt-4 flex items-start gap-3 rounded-lg bg-indigo-50 px-4 py-3 text-xs text-slate-600">
                    <x-icon name="headset" class="mt-0.5 h-6 w-6 shrink-0 text-indigo-600" />
                    @env('local')
                        <div class="leading-relaxed">
                            <div class="font-semibold text-indigo-700">Akun contoh (hanya tampil di lokal)</div>
                            <div>Karyawan: farhan@itcare.test</div>
                            <div>Teknisi: budi@itcare.test</div>
                            <div>Password: password</div>
                        </div>
                    @else
                        <div class="leading-relaxed">
                            <div class="font-semibold text-indigo-700">Lupa password atau belum punya akun?</div>
                            <div>Hubungi tim IT perusahaan Anda untuk bantuan akses.</div>
                        </div>
                    @endenv
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const input = document.getElementById('password');
            const tombol = document.getElementById('toggle-password');
            const lihat = document.getElementById('ikon-lihat');
            const sembunyi = document.getElementById('ikon-sembunyi');

            tombol.addEventListener('click', function () {
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                lihat.classList.toggle('hidden', tampil);
                sembunyi.classList.toggle('hidden', !tampil);
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
