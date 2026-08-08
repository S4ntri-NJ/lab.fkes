

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Edit Jadwal</h2>

        <div class="card">
            <div class="card-body">
                <form action="<?php echo e(route('jadwal.update', $jadwal->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Hari</label>
                            <select name="hari" class="form-control">
                                <?php $__currentLoopData = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($hari); ?>" <?php echo e($jadwal->hari == $hari ? 'selected' : ''); ?>>
                                        <?php echo e($hari); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Jam</label>
                            <input type="text" name="jam" class="form-control" value="<?php echo e($jadwal->jam); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Kode MK</label>
                            <input type="text" name="kode_mk" class="form-control" value="<?php echo e($jadwal->kode_mk); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Semester</label>
                            <select name="semester" class="form-control">
                                <?php for($i = 1; $i <= 8; $i++): ?>
                                    <option value="<?php echo e($i); ?>" <?php echo e($jadwal->semester == $i ? 'selected' : ''); ?>>
                                        Semester <?php echo e($i); ?>

                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mata Kuliah</label>
                            <input type="text" name="mata_kuliah" class="form-control"
                                value="<?php echo e($jadwal->mata_kuliah); ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Nama Dosen</label>
                            <input type="text" name="nama_dosen" class="form-control" value="<?php echo e($jadwal->nama_dosen); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>SKS</label>
                            <input type="number" name="sks" class="form-control" value="<?php echo e($jadwal->sks); ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Prodi</label>
                            <input type="text" name="prodi" class="form-control" value="<?php echo e($jadwal->prodi); ?>">
                        </div>
                    </div>

                    <button class="btn btn-primary">Update</button>
                    <a href="<?php echo e(route('jadwal.index')); ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\lab-peminjaman\resources\views\jadwal\edit.blade.php ENDPATH**/ ?>