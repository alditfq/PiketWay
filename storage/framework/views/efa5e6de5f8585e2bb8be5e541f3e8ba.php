<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Piket Harian - PiketWay</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <style>
    .card-animate {
      position: relative;
      overflow: hidden;
      transition: background 0.5s ease, border 0.5s ease;
    }

    /* Gradient merambat dari kanan ke kiri */
    .card-animate::before {
      content: "";
      position: absolute;
      inset: 0;
      background: inherit;
      transform: translateX(100%);
      transition: transform 0.7s ease;
      z-index: 0;
    }

    .card-animate.active::before {
      transform: translateX(0);
    }

    .card-animate>* {
      position: relative;
      z-index: 1;
    }

    /* Glow warna */
    @keyframes glow-green {
      0% {
        box-shadow: 0 0 0px rgba(34, 197, 94, 0);
      }

      50% {
        box-shadow: 0 0 15px rgba(34, 197, 94, 0.9);
      }

      100% {
        box-shadow: 0 0 0px rgba(34, 197, 94, 0);
      }
    }

    @keyframes glow-yellow {
      0% {
        box-shadow: 0 0 0px rgba(234, 179, 8, 0);
      }

      50% {
        box-shadow: 0 0 15px rgba(234, 179, 8, 0.9);
      }

      100% {
        box-shadow: 0 0 0px rgba(234, 179, 8, 0);
      }
    }

    @keyframes glow-red {
      0% {
        box-shadow: 0 0 0px rgba(239, 68, 68, 0);
      }

      50% {
        box-shadow: 0 0 15px rgba(239, 68, 68, 0.9);
      }

      100% {
        box-shadow: 0 0 0px rgba(239, 68, 68, 0);
      }
    }

    @keyframes fadeInOut {
      0% {
        opacity: 0;
        transform: translateY(-10px);
      }

      10%,
      90% {
        opacity: 1;
        transform: translateY(0);
      }

      100% {
        opacity: 0;
        transform: translateY(-10px);
      }
    }

    .animate-fade-in {
      animation: fadeInOut 3s ease forwards;
    }
  </style>
</head>

<body class="bg-[#111618] text-white font-[Plus Jakarta Sans] min-h-screen flex flex-col">
  <header class="relative bg-gradient-to-r from-blue-600 to-teal-500 text-white shadow-lg">
    <div class="relative flex justify-between items-center px-6 py-4">
      <a href="<?php echo e(route('dashboard.hari')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
        <span class="material-symbols-outlined">arrow_back</span>
      </a>
      <h1 class="text-lg font-bold">Laporan Piket Harian</h1>
      <br>
    </div>
  </header>

  <?php if(session('success')): ?>
  <div id="alert-success"
    class="mx-4 mt-4 rounded-lg bg-green-500 text-white px-4 py-3 shadow-lg animate-fade-in">
    <?php echo e(session('success')); ?>

  </div>
  <?php endif; ?>

  <main class="flex-grow p-4 space-y-6">
    <!-- Absensi -->
    <section>
      <h2 class="mb-4 text-lg font-semibold">Daftar Kehadiran Siswa</h2>
      <form method="POST" action="<?php echo e(route('laporan.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sw): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div id="card-<?php echo e($sw->id); ?>" class="rounded-lg bg-[#1C2327] p-3 flex items-center justify-between mb-3 border border-[#3B4B54] card-animate">
          <div class="flex items-center gap-4">
            <div class="h-12 w-12 flex items-center justify-center rounded-full bg-[#0d73a5] text-white font-bold">
              <?php echo e(substr($sw->nama,0,1)); ?>

            </div>
            <div>
              <p class="font-medium"><?php echo e($sw->nama); ?></p>
              <p id="status-<?php echo e($sw->id); ?>" class="text-sm text-gray-400">Belum dipilih</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <button type="button" class="btn-hadir rounded-full bg-green-500/20 p-2 text-green-400" data-id="<?php echo e($sw->id); ?>">
              <span class="material-symbols-outlined">check</span>
            </button>
            <button type="button" class="btn-izin rounded-full bg-yellow-500/20 p-2 text-yellow-400" data-id="<?php echo e($sw->id); ?>" data-nama="<?php echo e($sw->nama); ?>">
              <span class="material-symbols-outlined">schedule</span>
            </button>
            <button type="button" class="btn-tidak rounded-full bg-red-500/20 p-2 text-red-400" data-id="<?php echo e($sw->id); ?>">
              <span class="material-symbols-outlined">close</span>
            </button>
          </div>
        </div>
        <!-- Hidden input -->
        <input type="hidden" name="status[<?php echo e($sw->id); ?>]" id="input-status-<?php echo e($sw->id); ?>">
        <input type="hidden" name="alasan[<?php echo e($sw->id); ?>]" id="input-alasan-<?php echo e($sw->id); ?>">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        <!-- Catatan -->
        <section class="mt-6">
          <h2 class="mb-2 text-lg font-semibold">Catatan Umum Piket</h2>
          <textarea name="catatan" rows="4"
            class="w-full rounded-lg border border-[#3B4B54] bg-[#1C2327] p-3 placeholder:text-[#9DB0B9] focus:border-[#0D72A5] focus:ring-0"
            placeholder="Kelas sudah bersih."></textarea>
        </section>

        <!-- Tombol -->
        <div class="flex gap-4 mt-6">
          <button type="submit" class="flex-1 rounded-lg bg-[#0d73a5] py-3 font-bold">Simpan Laporan</button>
        </div>
      </form>
    </section>

    <!-- Riwayat -->
    <?php if($riwayat->count() > 0): ?>
    <section>
      <h2 class="mb-4 text-lg font-semibold">Riwayat Laporan Piket</h2>
      <div class="flex flex-col gap-3">
        <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <details class="group rounded-lg bg-[#1C2327]">
          <summary class="flex cursor-pointer items-center justify-between p-4 font-medium">
            <?php echo e(\Carbon\Carbon::parse($lap->tanggal)->translatedFormat('l, d F Y')); ?>

            <span class="material-symbols-outlined transform transition-transform group-open:rotate-180">expand_more</span>
          </summary>
          <div class="border-t border-[#3B4B54] p-4 text-[#9DB0B9]">
            <p><strong>Catatan:</strong> <?php echo e($lap->catatan); ?></p>
            <ul class="mt-2">
              <?php $__currentLoopData = $lap->absensis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $abs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <li>
                - <?php echo e(optional($abs->siswa)->nama ?? 'Siswa tidak ditemukan'); ?> :
                <?php echo e($abs->status); ?>

                (<?php echo e($abs->alasan ?? 'Tanpa alasan'); ?>)
              </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        </details>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
    <?php endif; ?>
  </main>

  <!-- Modal Alasan -->
  <div id="modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50">
    <div class="bg-[#1C2327] p-6 rounded-lg w-96 shadow-lg">
      <h2 class="text-lg font-bold mb-4">Alasan Tidak Hadir</h2>
      <p id="modal-siswa" class="mb-2 text-sm text-gray-300"></p>
      <textarea id="modal-input" rows="3" placeholder="Masukkan alasan..."
        class="w-full rounded-lg border border-[#3B4B54] bg-[#111618] p-3 mb-4"></textarea>
      <div class="flex justify-end gap-2">
        <button onclick="closeModal()" class="px-4 py-2 rounded bg-gray-600">Batal</button>
        <button onclick="saveAlasan()" class="px-4 py-2 rounded bg-[#0d73a5]">Simpan</button>
      </div>
    </div>
  </div>

  <script>
    let currentId = null;

    function setStatus(id, status, alasan = null) {
      const card = document.getElementById('card-' + id);
      const statusEl = document.getElementById('status-' + id);
      const inputStatus = document.getElementById('input-status-' + id);
      const inputAlasan = document.getElementById('input-alasan-' + id);

      // Update teks status
      statusEl.textContent = status + (alasan ? ` (${alasan})` : '');
      statusEl.className =
        "text-sm font-semibold " +
        (status === "Hadir" ?
          "text-green-600" :
          status === "Izin" ?
          "text-yellow-600" :
          "text-red-600");

      // Update hidden input
      inputStatus.value = status;
      inputAlasan.value = alasan ?? "";

      // Reset style
      card.className =
        "rounded-lg p-3 flex items-center justify-between mb-3 border transition card-animate";
      card.style.backgroundImage = "none";
      card.style.animation = "none";
      void card.offsetWidth;

      // Terapkan warna + animasi
      if (status === "Hadir") {
        card.style.backgroundImage =
          "linear-gradient(to left, rgba(34,197,94,0.5), rgba(34,197,94,0.1))";
        card.style.animation = "glow-green 1s ease";
        card.classList.add("border-green-500");
      } else if (status === "Izin") {
        card.style.backgroundImage =
          "linear-gradient(to left, rgba(234,179,8,0.5), rgba(234,179,8,0.1))";
        card.style.animation = "glow-yellow 1s ease";
        card.classList.add("border-yellow-500");
      } else if (status === "Tidak Hadir") {
        card.style.backgroundImage =
          "linear-gradient(to left, rgba(239,68,68,0.5), rgba(239,68,68,0.1))";
        card.style.animation = "glow-red 1s ease";
        card.classList.add("border-red-500");
      } else {
        card.classList.add("bg-[#1C2327]", "border-[#3B4B54]");
      }

      // Animasi gradasi
      requestAnimationFrame(() => {
        card.classList.remove("active");
        void card.offsetWidth; // reset
        card.classList.add("active");
      });
    }

    function openModal(id, nama) {
      currentId = id;
      document.getElementById("modal-siswa").textContent = "Siswa: " + nama;
      document.getElementById("modal").classList.remove("hidden");
      document.getElementById("modal").classList.add("flex");
    }

    function closeModal() {
      document.getElementById("modal").classList.add("hidden");
      document.getElementById("modal").classList.remove("flex");
      currentId = null;
      document.getElementById("modal-input").value = ""; // reset textarea
    }

    function saveAlasan() {
      if (currentId) {
        const alasan = document.getElementById("modal-input").value.trim();
        if (alasan !== "") {
          setStatus(currentId, "Izin", alasan);
        }
      }
      closeModal();
    }

    // Event tombol hadir
    document.querySelectorAll(".btn-hadir").forEach((btn) => {
      btn.addEventListener("click", function() {
        setStatus(this.dataset.id, "Hadir");
      });
    });

    // Event tombol izin
    document.querySelectorAll(".btn-izin").forEach((btn) => {
      btn.addEventListener("click", function() {
        openModal(this.dataset.id, this.dataset.nama);
      });
    });

    // Event tombol tidak hadir
    document.querySelectorAll(".btn-tidak").forEach((btn) => {
      btn.addEventListener("click", function() {
        setStatus(this.dataset.id, "Tidak Hadir");
      });
    });

    document.addEventListener("DOMContentLoaded", () => {
      const alert = document.getElementById("alert-success");
      if (alert) {
        setTimeout(() => {
          alert.style.display = "none";
        }, 2000);
      }
    });
  </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/laporan/harian.blade.php ENDPATH**/ ?>