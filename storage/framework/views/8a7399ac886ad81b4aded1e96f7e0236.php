<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .judul { text-align: center; margin-bottom: 5px; }
        .subjudul { text-align: center; font-size: 11px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; text-align: center; }
    </style>
</head>
<body>

<div class="judul">
    <h3>LAPORAN DATA PEMINJAMAN BARANG</h3>
</div>

<div class="subjudul">
    Laboratorium / Inventaris Kampus
</div>

<table>
    <thead>
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>NIM</th>
            <th>PRODI</th>
            <th>TANGGAL</th>
            <th>SEMESTER</th>
            <th>DOSEN</th>
            <th>MATA KULIAH</th>
            <th>BARANG</th>
            <th>JUMLAH</th>
            <th>STATUS</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $peminjamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $batch_id => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $first = $items->first();
            
            // Menggabungkan nama barang dengan kondisi/keterangannya jika sudah dikembalikan
            $daftar_barang = $items->map(function($item) {
                $teks = $item->nama_barang . ' (' . $item->jumlah . ')';
                if ($item->status === 'returned') {
                    $ket = $item->kondisi_kembali !== 'baik' ? "Kondisi: " . ucfirst($item->kondisi_kembali) : "";
                    if ($item->keterangan_kembali) {
                        $ket .= $ket ? ", Ket: " . $item->keterangan_kembali : "Ket: " . $item->keterangan_kembali;
                    }
                    if ($item->is_terlambat) {
                        $ket .= $ket ? " (Terlambat)" : "(Terlambat)";
                    }
                    if ($ket) {
                        $teks .= ' [' . $ket . ']';
                    }
                }
                return $teks;
            })->implode('<br>');
            
            // Total item
            $total_jumlah = $items->sum('jumlah');
            
            // Status batch
            $hasPending = $items->contains('status', 'pending');
            $hasApproved = $items->contains('status', 'approved');
            $hasReturned = $items->contains('status', 'returned');
            $hasRejected = $items->contains('status', 'rejected');
            
            if ($hasApproved) {
                $status_batch = 'Sedang Dipinjam';
            } elseif ($hasPending) {
                $status_batch = 'Menunggu';
            } elseif ($hasReturned) {
                $status_batch = 'Dikembalikan';
            } elseif ($hasRejected) {
                $status_batch = 'Ditolak';
            } else {
                $status_batch = 'Menunggu';
            }
        ?>
        <tr>
            <td align="center"><?php echo e($loop->iteration); ?></td>
            <td><?php echo e($first->peminjam_nama); ?></td>
            <td><?php echo e($first->peminjam_nim); ?></td>
            <td><?php echo e($first->peminjam_prodi); ?></td>
            <td align="center"><?php echo e(\Carbon\Carbon::parse($first->tanggal)->format('d-m-Y')); ?></td>
            <td align="center"><?php echo e($first->peminjam_semester); ?></td>
            <td><?php echo e($first->dosen ?? '-'); ?></td>
            <td><?php echo e($first->mata_kuliah ?? '-'); ?></td>
            <td><?php echo $daftar_barang; ?></td>
            <td align="center"><?php echo e($total_jumlah); ?></td>
            <td align="center"><?php echo e($status_batch); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<br><br>

</body>
</html>
<?php /**PATH C:\laragon\www\lab-peminjaman\resources\views/peminjaman/laporan.blade.php ENDPATH**/ ?>