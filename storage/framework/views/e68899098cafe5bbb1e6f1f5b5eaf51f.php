<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <title>Jadwal Piket Mingguan - PiketWay</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fadeIn {
      animation: fadeIn 0.6s ease-out both;
    }

    .delay-100 {
      animation-delay: 0.1s;
    }

    .delay-200 {
      animation-delay: 0.2s;
    }

    .delay-300 {
      animation-delay: 0.3s;
    }

    .delay-400 {
      animation-delay: 0.4s;
    }
  </style>
</head>

<body class="bg-gray-100 dark:bg-[#0f172a] min-h-screen flex flex-col">

  <!-- Header -->
  <header class="relative bg-gradient-to-r from-blue-600 to-teal-500 text-white shadow-lg">
    <div class="relative flex justify-between items-center px-6 py-4">
      <a href="<?php echo e(auth()->user()->role === 'ketua_kelas' ? route('dashboard.kelas') : route('dashboard.hari')); ?>"
        class="p-2 rounded-full hover:bg-white/20 transition">
        <span class="material-symbols-outlined">arrow_back</span>
      </a>
      <h1 class="text-lg font-bold">Jadwal Piket Mingguan</h1>
      <br>
    </div>
  </header>
  <br>
  <div class="relative w-full h-48 rounded-xl overflow-hidden mb-6">
    <img
      alt="Header"
      class="absolute inset-0 w-full h-full object-cover"
      src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIhreQpDr09tj4k01SKeFEziZ0kzNLFne-RDZByPicefqqDZ7kwCded5gUYIO6h45-WxUZ5cz0NKeD1idCbT7OcVHN4Z31qfh8O1hN9PlVU6zQQjvXQbE-PsO0-c85I3mAMXeHs7U4phujrLeVU_xE65DgMkOWeQKhUCmMVFiFauVzP16dL0lEqyDzrhjnNqwIbc1tkRut7xvNzDExOSSdoXXCdbijEpf4nMoiHFX6Vu1ejqJVNQhT8xQ-cUdarYjN18_e-6NYyYU8"
      onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(to right, #1e3a8a, #3b82f6)';" />
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="absolute bottom-4 left-4 text-white">
      <h2 class="text-2xl font-bold">XII PPLG 1</h2>
      <p class="text-sm">Jadwal Piket Cuyy</p>
    </div>
  </div>

  <!-- Content -->
  <main class="flex-grow p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php
    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    ?>

    <?php $__currentLoopData = $hariList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
    // Cari jadwal langsung berdasarkan kolom 'hari'
    $jadwal = $jadwals->firstWhere('hari', $hari);
    ?>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 animate-fadeIn transition-transform duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl border-l-4 
    <?php if($hari === 'Senin'): ?> border-teal-500 
    <?php elseif($hari === 'Selasa'): ?> border-sky-500 
    <?php elseif($hari === 'Rabu'): ?> border-indigo-500 
    <?php elseif($hari === 'Kamis'): ?> border-purple-500 
    <?php elseif($hari === 'Jumat'): ?> border-pink-500 
    <?php else: ?> border-gray-400 <?php endif; ?>
    animate-fadeIn delay-<?php echo e($loop->index); ?>00">

      <h2 class="text-xl font-extrabold text-blue-600 dark:text-blue-400 mb-3"><?php echo e($hari); ?></h2>

      <?php if($jadwal): ?>
      <p class="text-gray-700 dark:text-gray-200">
        <span class="block font-semibold text-teal-600 dark:text-teal-400 flex items-center gap-1">
          👑 Ketua Hari: <?php echo e($jadwal->ketuaHari->nama ?? '-'); ?>

        </span>
      </p>

      <p class="mt-3 font-semibold text-green-500 dark:text-green-400">Siswa Bertugas:</p>
      <ul class="list-disc ml-6 mt-1 text-gray-700 dark:text-gray-300">
        <?php $__currentLoopData = $jadwal->siswaBawahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center gap-2 text-gray-800 dark:text-gray-200 text-green-600 dark:text-green-400">
          <span>📌</span>
          <span><?php echo e($siswa->nama); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
      <?php else: ?>
      <p class="text-gray-500 dark:text-gray-400 italic">Belum ada jadwal</p>
      <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </main>
</body>

</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/jadwal/mingguan.blade.php ENDPATH**/ ?>