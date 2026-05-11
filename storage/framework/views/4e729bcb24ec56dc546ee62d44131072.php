<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>Rekap Laporan Piket - PiketWay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <style>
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

        .animate-fade-slide {
            animation: fadeSlideUp 0.6s ease forwards;
        }

        @keyframes fadeSlideUpGlowGreen {
            0% {
                opacity: 0;
                transform: translateY(20px);
                box-shadow: 0 0 0px rgba(34, 197, 94, 0);
            }

            60% {
                box-shadow: 0 0 15px rgba(34, 197, 94, 0.6);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
                box-shadow: 0 0 0px rgba(34, 197, 94, 0);
            }
        }

        @keyframes fadeSlideUpGlowYellow {
            0% {
                opacity: 0;
                transform: translateY(20px);
                box-shadow: 0 0 0px rgba(234, 179, 8, 0);
            }

            60% {
                box-shadow: 0 0 15px rgba(234, 179, 8, 0.6);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
                box-shadow: 0 0 0px rgba(234, 179, 8, 0);
            }
        }

        @keyframes fadeSlideUpGlowRed {
            0% {
                opacity: 0;
                transform: translateY(20px);
                box-shadow: 0 0 0px rgba(239, 68, 68, 0);
            }

            60% {
                box-shadow: 0 0 15px rgba(239, 68, 68, 0.6);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
                box-shadow: 0 0 0px rgba(239, 68, 68, 0);
            }
        }

        .animate-glow-green {
            animation: fadeSlideUpGlowGreen 0.8s ease forwards;
        }

        .animate-glow-yellow {
            animation: fadeSlideUpGlowYellow 0.8s ease forwards;
        }

        .animate-glow-red {
            animation: fadeSlideUpGlowRed 0.8s ease forwards;
        }
    </style>
</head>

<body class="bg-[#111618] text-white font-[Plus Jakarta Sans] min-h-screen flex flex-col">

    <!-- Header -->
    <header class="relative flex items-center justify-between rounded-b-2xl bg-gradient-to-r from-blue-600 to-teal-500 p-4 shadow-lg">
        <a href="<?php echo e(route('dashboard.kelas')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-lg font-bold">Rekap Laporan Piket</h1>
        <br>
    </header>

    <main class="flex-grow p-6 space-y-4">
        <!-- Filter Form -->
        <form method="GET" action="<?php echo e(route('laporan.rekap')); ?>"
            class="mb-6 flex flex-wrap gap-4 items-end bg-[#1C2327] p-4 rounded-lg shadow">

            <div>
                <label class="block text-sm font-medium mb-1">Dari</label>
                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>"
                    class="border rounded-lg p-2 w-40 bg-[#111618] text-white border-[#2E3D47]">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sampai</label>
                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>"
                    class="border rounded-lg p-2 w-40 bg-[#111618] text-white border-[#2E3D47]">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Siswa</label>
                <select name="siswa_id" class="border rounded-lg p-2 w-48 bg-[#111618] text-white border-[#2E3D47]">
                    <option value="">Semua</option>
                    <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($siswa->id); ?>" <?php echo e(request('siswa_id') == $siswa->id ? 'selected' : ''); ?>>
                        <?php echo e($siswa->nama); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="border rounded-lg p-2 w-40 bg-[#111618] text-white border-[#2E3D47]">
                    <option value="">Semua</option>
                    <option value="Hadir" <?php echo e(request('status')=='Hadir' ? 'selected' : ''); ?>>Hadir</option>
                    <option value="Izin" <?php echo e(request('status')=='Izin' ? 'selected' : ''); ?>>Izin</option>
                    <option value="Tidak Hadir" <?php echo e(request('status')=='Tidak Hadir' ? 'selected' : ''); ?>>Tidak Hadir</option>
                </select>
            </div>

            <div>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <!-- List Rekap -->
        <?php $__empty_1 = true; $__currentLoopData = $laporans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="p-4 rounded-lg bg-[#1C2327] mb-4 shadow">
            <h2 class="font-bold text-lg text-white">
                <?php echo e(\Carbon\Carbon::parse($laporan->tanggal)->translatedFormat('l, d F Y')); ?>

            </h2>
            <p><strong>Ketua Hari:</strong> <?php echo e($laporan->ketuaHari->nama ?? '-'); ?></p>
            <p><strong>Catatan:</strong> <?php echo e($laporan->catatan ?? '-'); ?></p>

            <p class="mt-3 font-semibold">Kehadiran:</p>
            <ul class="mt-2 space-y-2">
                <?php $__currentLoopData = $laporan->absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $absen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex items-center justify-between p-2 rounded-md bg-[#1E2A32] border border-[#2E3D47] opacity-0
                    <?php echo e($absen->status == 'Hadir' ? 'animate-glow-green' : 
                    ($absen->status == 'Izin' ? 'animate-glow-yellow' : 'animate-glow-red')); ?>"
                    style="animation-delay: <?php echo e($index * 0.25); ?>s">

                    <div class="flex items-center space-x-2">
                        <?php if($absen->status == 'Hadir'): ?>
                        <span class="text-green-400">✔</span>
                        <?php elseif($absen->status == 'Izin'): ?>
                        <span class="text-yellow-400">⚠</span>
                        <?php else: ?>
                        <span class="text-red-400">❌</span>
                        <?php endif; ?>

                        <span class="font-medium text-white">
                            <?php echo e($absen->siswa->nama ?? $absen->nama_siswa ?? '-'); ?>

                        </span>

                        <span class="<?php echo e($absen->status == 'Hadir' ? 'text-green-400' : 
                            ($absen->status == 'Izin' ? 'text-yellow-400' : 'text-red-400')); ?> font-semibold ml-2">
                            <?php echo e($absen->status); ?>

                        </span>

                        <?php if($absen->alasan): ?>
                        <span class="ml-2 text-gray-400 italic text-sm">(<?php echo e($absen->alasan); ?>)</span>
                        <?php endif; ?>
                    </div>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-center text-gray-400">Tidak ada data ditemukan untuk filter ini.</p>
        <?php endif; ?>
    </main>
</body>
</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/laporan/rekap.blade.php ENDPATH**/ ?>