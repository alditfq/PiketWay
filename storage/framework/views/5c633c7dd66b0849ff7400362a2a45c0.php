<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Riwayat Aktivitas - PiketWay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <style>
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade { animation: fadeSlideUp 0.6s ease forwards; }
    </style>
</head>
<body class="bg-[#111618] text-white font-[Plus Jakarta Sans] min-h-screen flex flex-col">

    <!-- Header -->
    <header class="relative flex items-center justify-between rounded-b-2xl bg-gradient-to-r from-blue-600 to-teal-500 p-4 shadow-lg">
        <a href="<?php echo e(route('dashboard.kelas')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-lg font-bold">Riwayat Aktivitas</h1>
        <button id="darkModeToggle" class="p-2 rounded-full hover:bg-white/20 transition">
            <span id="darkModeIcon" class="material-symbols-outlined">dark_mode</span>
        </button>
    </header>

    <!-- Content -->
    <main class="flex-grow p-6 space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-4 rounded-lg bg-[#1C2327] shadow animate-fade">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-white">
                            <?php echo e($activity->aksi); ?>

                        </p>
                        <p class="text-sm text-gray-400">
                            <?php echo e($activity->deskripsi ?? '-'); ?>

                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            Oleh: <?php echo e($activity->user->name ?? 'User tidak diketahui'); ?>

                        </p>
                    </div>
                    <span class="text-sm text-gray-400">
                        <?php echo e($activity->created_at->diffForHumans()); ?>

                    </span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center text-gray-400">Belum ada aktivitas</p>
        <?php endif; ?>

        <div class="mt-4">
            <?php echo e($activities->links()); ?>

        </div>
    </main>

    <!-- Dark mode toggle -->
    <script>
        const toggleBtn = document.getElementById("darkModeToggle");
        const icon = document.getElementById("darkModeIcon");
        toggleBtn.addEventListener("click", () => {
            document.documentElement.classList.toggle("dark");
            if (document.documentElement.classList.contains("dark")) {
                icon.textContent = "light_mode";
                localStorage.setItem("theme", "dark");
            } else {
                icon.textContent = "dark_mode";
                localStorage.setItem("theme", "light");
            }
        });
        if (localStorage.getItem("theme") === "dark") {
            document.documentElement.classList.add("dark");
            icon.textContent = "light_mode";
        }
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/aktifitas/log.blade.php ENDPATH**/ ?>