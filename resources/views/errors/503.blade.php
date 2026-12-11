<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Dalam Pemeliharaan - {{ $profile?->nama_kantor ?? 'Kecamatan Mallusetasi' }}</title>
    @php $favVer = @filemtime(public_path('favicon/favicon.ico')) ?: '20261212'; @endphp
    <link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}?v={{ $favVer }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}?v={{ $favVer }}">
    <link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}?v={{ $favVer }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}?v={{ $favVer }}">
    <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}?v={{ $favVer }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @vite(['resources/css/app.css'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen font-sans antialiased flex items-center justify-center p-4 sm:p-6" style="background-color: #F4F8FD; color: #0F172A;">
    @php
        $settings = $profile?->settings ?? [];
        $appName = $settings['app_name'] ?? ($profile?->nama_kantor ?? 'Kecamatan Mallusetasi');
        $contactEmail = $settings['contact_email'] ?? ($profile?->email_kantor ?? 'kecmaltas@gmail.com');
        $contactPhone = $settings['contact_phone'] ?? ($profile?->telepon_kantor ?? '-');

        $tz = config('app.timezone', 'Asia/Makassar');
        try {
            $startAt = !empty($settings['maintenance_start_at'])
                ? \Carbon\Carbon::parse($settings['maintenance_start_at'], $tz)
                : now($tz);
        } catch (\Throwable $e) {
            $startAt = now($tz);
        }

        try {
            $endAt = !empty($settings['maintenance_end_at'])
                ? \Carbon\Carbon::parse($settings['maintenance_end_at'], $tz)
                : $startAt->copy()->addHours(2);
        } catch (\Throwable $e) {
            $endAt = $startAt->copy()->addHours(2);
        }

        $startAt->locale('id');
        $endAt->locale('id');
        $endIso = $endAt->toIso8601String();
    @endphp

    <main class="w-full max-w-xl">
        <div class="bg-white border border-slate-200 rounded-3xl shadow-xl overflow-hidden">
            <!-- Header Navy Resmi -->
            <div class="px-6 py-7 sm:px-10 sm:py-8 text-center text-white" style="background: linear-gradient(135deg, #030D1B 0%, #0B2247 60%, #071D3E 100%);">
                <div class="flex flex-col items-center gap-3">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Lambang Kabupaten Barru" class="h-16 w-auto object-contain drop-shadow-lg">
                    <div class="text-[11px] font-extrabold uppercase tracking-widest" style="color: #7DD3FC;">
                        PORTAL LAYANAN DIGITAL KECAMATAN MALLUSETASI
                    </div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold tracking-wider uppercase" style="background-color: rgba(245, 158, 11, 0.2); border: 1px solid rgba(252, 211, 77, 0.35); color: #FDE68A;">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span>Mode Pemeliharaan</span>
                    </span>
                </div>
            </div>

            <!-- Body Konten -->
            <div class="p-6 sm:p-8 text-center space-y-5">
                <div class="space-y-2">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: #0F172A;">
                        Portal Sedang Dalam Pemeliharaan
                    </h1>
                    <p class="text-sm leading-relaxed" style="color: #475569;">
                        Kami sedang melakukan pembaruan dan peningkatan layanan pada portal digital <strong style="color: #0F172A;">{{ $appName }}</strong>. Silakan kunjungi kembali setelah pemeliharaan selesai.
                    </p>
                </div>

                <!-- Countdown Timer (Cooldown) -->
                <div class="rounded-2xl p-4 sm:p-5 border border-blue-200 space-y-3" style="background-color: #EEF4FB;">
                    <div class="text-[11px] font-extrabold uppercase tracking-widest" style="color: #1D4ED8;">
                        <i class="fa-regular fa-hourglass-half mr-1"></i> Estimasi Hitung Mundur Selesai
                    </div>
                    <div id="maintenance-countdown" class="grid grid-cols-4 gap-2 sm:gap-3 max-w-sm mx-auto">
                        <div class="bg-white border border-blue-100 rounded-xl py-2.5 px-2 shadow-2xs">
                            <div id="cd-days" class="text-xl sm:text-2xl font-black font-mono" style="color: #0B2247;">00</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Hari</div>
                        </div>
                        <div class="bg-white border border-blue-100 rounded-xl py-2.5 px-2 shadow-2xs">
                            <div id="cd-hours" class="text-xl sm:text-2xl font-black font-mono" style="color: #0B2247;">00</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Jam</div>
                        </div>
                        <div class="bg-white border border-blue-100 rounded-xl py-2.5 px-2 shadow-2xs">
                            <div id="cd-minutes" class="text-xl sm:text-2xl font-black font-mono" style="color: #0B2247;">00</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Menit</div>
                        </div>
                        <div class="bg-white border border-blue-100 rounded-xl py-2.5 px-2 shadow-2xs">
                            <div id="cd-seconds" class="text-xl sm:text-2xl font-black font-mono" style="color: #2563EB;">00</div>
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Detik</div>
                        </div>
                    </div>
                    <div id="cd-status" class="hidden text-xs font-bold" style="color: #059669;">
                        Pemeliharaan telah melewati estimasi selesai. Silakan klik Muat Ulang.
                    </div>
                </div>

                <!-- Jadwal Mulai & Selesai -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-left text-xs rounded-2xl p-4 border border-slate-200" style="background-color: #F8FAFC;">
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5" style="background-color: #FEF3C7; color: #D97706;">
                            <i class="fa-regular fa-calendar-check text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Waktu Mulai</div>
                            <div class="font-extrabold" style="color: #0F172A;">{{ $startAt->translatedFormat('d F Y') }}</div>
                            <div class="text-[11px] font-semibold" style="color: #475569;">Pukul {{ $startAt->format('H:i') }} WITA</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 mt-0.5" style="background-color: #D1FAE5; color: #059669;">
                            <i class="fa-regular fa-clock text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Estimasi Selesai</div>
                            <div class="font-extrabold" style="color: #0F172A;">{{ $endAt->translatedFormat('d F Y') }}</div>
                            <div class="text-[11px] font-semibold" style="color: #475569;">Pukul {{ $endAt->format('H:i') }} WITA</div>
                        </div>
                    </div>
                </div>

                <!-- Kontak Resmi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-left text-xs rounded-2xl p-4 border border-blue-100" style="background-color: #F4F8FD;">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" style="background-color: #DBEAFE; color: #2563EB;">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Email Resmi</div>
                            <div class="font-bold truncate" style="color: #0F172A;">{{ $contactEmail }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0" style="background-color: #D1FAE5; color: #059669;">
                            <i class="fa-solid fa-phone text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider" style="color: #64748B;">Kontak Layanan</div>
                            <div class="font-bold truncate" style="color: #0F172A;">{{ $contactPhone }}</div>
                        </div>
                    </div>
                </div>

                <div class="pt-1 flex flex-wrap items-center justify-center gap-3 text-xs">
                    <a href="{{ url()->current() }}" class="px-5 py-3 rounded-xl font-bold transition-colors inline-flex items-center gap-2 shadow-sm" style="background-color: #2563EB; color: #FFFFFF;">
                        <i class="fa-solid fa-rotate-right"></i>
                        <span>Muat Ulang</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const targetTime = new Date(@json($endIso)).getTime();
            const daysEl = document.getElementById('cd-days');
            const hoursEl = document.getElementById('cd-hours');
            const minutesEl = document.getElementById('cd-minutes');
            const secondsEl = document.getElementById('cd-seconds');
            const statusEl = document.getElementById('cd-status');

            function pad(n) {
                return String(Math.max(0, n)).padStart(2, '0');
            }

            function updateCountdown() {
                const now = Date.now();
                const diff = targetTime - now;

                if (isNaN(targetTime) || diff <= 0) {
                    daysEl.textContent = '00';
                    hoursEl.textContent = '00';
                    minutesEl.textContent = '00';
                    secondsEl.textContent = '00';
                    if (statusEl) statusEl.classList.remove('hidden');
                    return;
                }

                const totalSeconds = Math.floor(diff / 1000);
                const days = Math.floor(totalSeconds / 86400);
                const hours = Math.floor((totalSeconds % 86400) / 3600);
                const minutes = Math.floor((totalSeconds % 3600) / 60);
                const seconds = totalSeconds % 60;

                daysEl.textContent = pad(days);
                hoursEl.textContent = pad(hours);
                minutesEl.textContent = pad(minutes);
                secondsEl.textContent = pad(seconds);
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        })();
    </script>
</body>
</html>
