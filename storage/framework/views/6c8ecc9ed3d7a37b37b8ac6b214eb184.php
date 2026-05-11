<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PiketWay - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .slide-up {
            transition: all 0.5s ease-in-out;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Container -->
    <div class="relative min-h-screen flex flex-col justify-between bg-gray-100">

        <!-- Background foto + overlay -->
        <div class="relative flex flex-col items-center justify-center flex-1 z-0">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIhreQpDr09tj4k01SKeFEziZ0kzNLFne-RDZByPicefqqDZ7kwCded5gUYIO6h45-WxUZ5cz0NKeD1idCbT7OcVHN4Z31qfh8O1hN9PlVU6zQQjvXQbE-PsO0-c85I3mAMXeHs7U4phujrLeVU_xE65DgMkOWeQKhUCmMVFiFauVzP16dL0lEqyDzrhjnNqwIbc1tkRut7xvNzDExOSSdoXXCdbijEpf4nMoiHFX6Vu1ejqJVNQhT8xQ-cUdarYjN18_e-6NYyYU8"

                alt="Foto Kelas"
                class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40"></div>

            <!-- Logo + Judul -->
            <div class="relative z-10 text-center">
                <div class="flex justify-center mb-3">
                    <img src="https://img.icons8.com/fluency/96/school.png" alt="Logo" class="w-20 h-20">
                </div>
                <h1 class="text-4xl font-extrabold text-white">PiketWay</h1>
                <p class="text-white/90 mt-2 max-w-md mx-auto">
                    Aplikasi pengelolaan piket untuk membuat kelas lebih bersih, rapi, dan teratur.
                </p>
            </div>
        </div>

        <div id="overlay"
            class="fixed inset-0 bg-black/50 opacity-0 pointer-events-none transition duration-500 z-10"></div>
        <!-- Panel Login -->
        <div id="login-panel"
            class="fixed bottom-0 left-0 right-0 bg-blue-600 text-white rounded-t-3xl slide-up z-20 h-24 flex flex-col items-center">

            <div id="login-handle"
                class="relative -top-6 bg-blue-600 px-8 py-2 rounded-lg text-center cursor-pointer select-none">
                <span class="font-bold tracking-wide">LOGIN</span>
            </div>

            <?php if($errors->any()): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <!-- Form Login -->
            <div id="login-form" class="hidden w-full px-6 mt-4 opacity-0 transition-opacity duration-500">
                <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400">🆔</span>
                        <input type="text" name="nis" placeholder="Masukkan NIS"
                            class="w-full pl-10 pr-3 py-2 rounded-md text-gray-800 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400">🔒</span>
                        <input type="password" name="password" placeholder="Password"
                            class="w-full pl-10 pr-3 py-2 rounded-md text-gray-800 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            required>
                    </div>
                    <div>
                        <button type="submit"
                            class="w-full bg-white text-blue-600 font-bold py-2 rounded-lg hover:bg-gray-200 transition flex items-center justify-center gap-2">
                            LOGIN <span>→</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        const loginHandle = document.getElementById('login-handle');
        const loginPanel = document.getElementById('login-panel');
        const loginForm = document.getElementById('login-form');
        const overlay = document.getElementById('overlay');

        // Buka panel
        loginHandle?.addEventListener('click', () => {
            loginPanel.classList.remove('h-24');
            loginPanel.classList.add('h-[65vh]');
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            overlay.classList.add('opacity-100');

            setTimeout(() => {
                loginForm.classList.remove('hidden');
                loginForm.classList.add('opacity-100');
            }, 300);
        });

        // Tutup panel
        overlay?.addEventListener('click', () => {
            loginPanel.classList.remove('h-[65vh]');
            loginPanel.classList.add('h-24');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            loginForm.classList.add('hidden');
            loginForm.classList.remove('opacity-100');
        });
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/auth/login.blade.php ENDPATH**/ ?>