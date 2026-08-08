<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sistem Peminjaman Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        /* 🌊 WARNA UTAMA UNUJA */
        :root {
            --biru-unuja: #0056A3;
            --biru-gradient: linear-gradient(135deg, #0056A3, #1e88e5);
            --biru-hover: #1e88e5;
        }

        body {
            background: linear-gradient(135deg, #f3f6fb, #e6efff);
            font-family: 'Inter', sans-serif;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }

        .register-box {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        .btn-register {
            background: var(--biru-gradient);
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            background: var(--biru-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .link-blue {
            color: var(--biru-unuja);
        }
        .link-blue:hover {
            color: var(--biru-hover);
        }

        .logo-circle {
            background: var(--biru-gradient);
            color: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">

    <div class="register-box w-full max-w-md p-10 animate-fade-in">
        
        <div class="text-center mb-8">
            <div class="flex justify-center mb-5">
                <div class="logo-circle text-3xl rounded-full w-16 h-16 flex items-center justify-center">
                    📝
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h1>
            <p class="text-gray-500 mt-1 text-sm">Daftar untuk mengakses sistem peminjaman barang laboratorium</p>
        </div>

        
        <?php if($errors->any()): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-5 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        
        <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-6">
            <?php echo csrf_field(); ?>

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="Masukkan nama lengkap">
            </div>

            <div>
                <label for="nim" class="block text-sm font-semibold text-gray-700">NIM (Nomor Induk Mahasiswa)</label>
                <input id="nim" type="text" name="nim" value="<?php echo e(old('nim')); ?>" required
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="Masukkan NIM Anda">
            </div>

            <div>
                <label for="no_wa" class="block text-sm font-semibold text-gray-700">Nomor WhatsApp</label>
                <input id="no_wa" type="text" name="no_wa" value="<?php echo e(old('no_wa')); ?>" required
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="Contoh: 081234567890">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="contoh@domain.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="••••••••">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="mt-2 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition placeholder-gray-400"
                    placeholder="Ulangi password">
            </div>

            <button type="submit"
                class="w-full py-3 btn-register text-white font-semibold rounded-lg shadow-sm">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-8 text-sm text-gray-600">
            Sudah punya akun?
            <a href="<?php echo e(route('login')); ?>" class="font-semibold link-blue hover:underline">
                Masuk di sini
            </a>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\auth\register.blade.php ENDPATH**/ ?>