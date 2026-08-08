<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Peminjaman Barang</title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('images/unuja-logo.png')); ?>">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --biru-unuja: #0056A3;
            --biru-gradient: linear-gradient(135deg, #0056A3, #1e88e5);
            --biru-hover: #1e88e5;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            background: linear-gradient(135deg, #f3f6fb, #e6efff);
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }

            100% {
                transform: translateY(0) rotate(360deg);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }

        .login-box {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
            position: relative;
            z-index: 10;
        }

        .btn-login {
            background: var(--biru-gradient);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--biru-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .logo-circle {
            background: var(--biru-gradient);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .link-blue {
            color: var(--biru-unuja);
        }

        .link-blue:hover {
            color: var(--biru-hover);
        }

        .svg-floating {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: visible;
            z-index: 0;
        }

        .circle {
            fill: rgba(0, 86, 163, 0.15);
            animation: float 6s ease-in-out infinite;
        }

        .circle:nth-child(2) {
            animation-duration: 8s;
        }

        .circle:nth-child(3) {
            animation-duration: 10s;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 relative">

    <!-- SVG Background Animasi -->
    <svg class="svg-floating" xmlns="http://www.w3.org/2000/svg">
        <circle class="circle" cx="25%" cy="20%" r="90" />
        <circle class="circle" cx="75%" cy="50%" r="120" />
        <circle class="circle" cx="50%" cy="75%" r="70" />
    </svg>

    <div class="login-box w-full max-w-md p-10 animate-fade-in relative z-10">
        <!-- Header Login -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-5">
                <div class="logo-circle text-3xl rounded-full w-16 h-16 flex items-center justify-center">
                    🔐
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Login Akun</h1>
            <p class="text-gray-500 mt-1 text-sm">Masuk ke sistem peminjaman barang laboratorium</p>
        </div>

        <!-- Alert Error -->
        <?php if(session('error')): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-5 rounded-lg text-sm">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="contoh@domain.com">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <div class="relative mt-2">
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400 pr-10"
                        placeholder="••••••••">
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <!-- Default: Eye Open -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="remember" class="text-blue-500 rounded focus:ring-blue-400">
                    <span class="text-gray-600">Ingat saya</span>
                </label>
                <a href="#" class="text-sm link-blue hover:underline">Lupa Password?</a>
            </div>

            <button type="submit" class="w-full py-3 btn-login text-white font-semibold rounded-lg shadow-sm">
                Masuk
            </button>
        </form>

        <!-- Register Link Removed for Public Peminjaman System -->
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Ganti ikon menjadi mata dicoret (Eye Slash)
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
            } else {
                passwordInput.type = 'password';
                // Ganti ikon menjadi mata terbuka (Eye Open)
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
            }
        }
    </script>
</body>

</html>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\auth\login.blade.php ENDPATH**/ ?>