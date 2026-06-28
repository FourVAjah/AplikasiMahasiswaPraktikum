<?php $__env->startSection('title', 'Detail Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Detail Data Mahasiswa</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">NIM</th>
                    <td><?php echo e($mahasiswa->nim); ?></td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td><?php echo e($mahasiswa->nama); ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?php echo e($mahasiswa->jenis_kelamin); ?></td>
                </tr>
                <tr>
                    <th>Tempat, Tanggal Lahir</th>
                    <td><?php echo e($mahasiswa->tempat_lahir); ?>, <?php echo e($mahasiswa->tanggal_lahir); ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?php echo e($mahasiswa->alamat); ?></td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td><?php echo e($mahasiswa->jurusan); ?></td>
                </tr>
                <?php if($mahasiswa->foto): ?>
                <tr>
                    <th>Foto</th>
                    <td><img src="<?php echo e(asset('storage/'.$mahasiswa->foto)); ?>" alt="Foto" class="img-thumbnail" width="150"></td>
                </tr>
                <?php endif; ?>
            </table>
            <div class="d-flex justify-content-between">
                <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Kembali</a>
                <a href="<?php echo e(route('mahasiswa.edit', $mahasiswa->id)); ?>" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\DATABASE\htdocs\kuliah\SEM6\praktikum\resources\views/mahasiswa/show.blade.php ENDPATH**/ ?>