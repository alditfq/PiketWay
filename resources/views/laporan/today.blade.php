<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>Rekap Laporan Piket - PiketWay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <style>
        /* Animasi fade-in + slide-up */
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-page {
            animation: fadeSlideUp 0.8s ease-out forwards;
        }
    </style>
</head>

<body class="bg-[#111618] text-white font-[Plus Jakarta Sans] min-h-screen flex flex-col">
    <header class="relative flex items-center justify-between rounded-b-2xl bg-gradient-to-r from-blue-600 to-teal-500 p-4 shadow-lg">
        <a href="{{ route('dashboard.kelas') }}" class="p-2 rounded-full hover:bg-white/20 transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-lg font-bold">Laporan Hari Ini</h1>
        <br>
    </header>

    <main class="flex-grow p-6 space-y-4 animate-page" style="animation-delay: .2s;">
        @forelse($riwayat as $lap)
        <div class="bg-white dark:bg-[#1C2327] shadow rounded-lg p-4 animate-page" style="animation-delay: .3s;">
            <h2 class="text-blue-600 dark:text-blue-400 font-semibold text-lg">
                {{ \Carbon\Carbon::parse($lap->tanggal)->translatedFormat('l, d F Y') }}
            </h2>
            <p class="mt-2 text-gray-600 dark:text-gray-300"><strong>Catatan:</strong> {{ $lap->catatan }}</p>
            <ul class="mt-2 space-y-1">
                @foreach($lap->absensis as $abs)
                <li class="text-sm">
                    <span class="font-semibold">{{ $abs->nama_siswa }}</span> :
                    <span
                        class="{{ $abs->status === 'Hadir' ? 'text-green-500' : ($abs->status === 'Izin' ? 'text-yellow-400' : 'text-red-500') }}">
                        {{ $abs->status }}
                    </span>
                    ({{ $abs->alasan ?? 'Tanpa alasan' }})
                </li>
                @endforeach
            </ul>
        </div>
        @empty
        <p class="text-gray-500 italic animate-page" style="animation-delay: .4s;">Belum ada laporan.</p>
        @endforelse
    </main>
</body>
</html>