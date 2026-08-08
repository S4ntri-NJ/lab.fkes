<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Berita</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <div class="container py-5">
        <a href="/laboratorium" class="btn btn-secondary px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Laboratorium
        </a>

        <h2>Judul Berita {{ $id }}</h2>
        <p class="text-muted">Diposting: 15 Nov 2023</p>

        <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd"
            class="img-fluid rounded mb-4">

        <p>
            Ini adalah isi lengkap berita dengan ID {{ $id }}.
        </p>
    </div>

</body>

</html>