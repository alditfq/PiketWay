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
        <a href="<?php echo e(route('dashboard.kelas')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-lg font-bold">Laporan Hari Ini</h1>
        <br>
    </header>

    <main class="flex-grow p-6 space-y-4 animate-page" style="animation-delay: .2s;">
        <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white dark:bg-[#1C2327] shadow rounded-lg p-4 animate-page" style="animation-delay: .3s;">
            <h2 class="text-blue-600 dark:text-blue-400 font-semibold text-lg">
                <?php echo e(\Carbon\Carbon::parse($lap->tanggal)->translatedFormat('l, d F Y')); ?>

            </h2>
            <p class="mt-2 text-gray-600 dark:text-gray-300"><strong>Catatan:</strong> <?php echo e($lap->catatan); ?></p>
            <ul class="mt-2 space-y-1">
                <?php $__currentLoopData = $lap->absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $abs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="text-sm">
                    <span class="font-semibold"><?php echo e($abs->nama_siswa); ?></span> :
                    <span
                        class="<?php echo e($abs->status === 'Hadir' ? 'text-green-500' : ($abs->status === 'Izin' ? 'text-yellow-400' : 'text-red-500')); ?>">
                        <?php echo e($abs->status); ?>

                    </span>
                    (<?php echo e($abs->alasan ?? 'Tanpa alasan'); ?>)
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-500 italic animate-page" style="animation-delay: .4s;">Belum ada laporan.</p>
        <?php endif; ?>
    </main>
</body>
</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/laporan/today.blade.php ENDPATH**/ ?>