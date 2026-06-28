
<?php $__env->startSection('title', 'Detail Nilai'); ?>
<?php $__env->startSection('content'); ?>
<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Detail Data Nilai</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">NIM</th>
                    <td><?php echo e($nilai->mahasiswa->nim); ?></td>
                </tr>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <td><?php echo e($nilai->mahasiswa->nama); ?></td>
                </tr>
                <tr>
                    <th>Mata Kuliah</th>
                    <td><?php echo e($nilai->mata_kuliah); ?></td>
                </tr>
                <tr>
                    <th>Nilai</th>
                    <td><?php echo e($nilai->nilai); ?></td>
                </tr>
                <tr>
                    <th>Klasifikasi</th>
                    <td><?php echo e($nilai->klasifikasi); ?></td>
                </tr>
            </table>
            <div class="d-flex justify-content-between">
                <a href="<?php echo e(route('nilai.index')); ?>" class="btn btn-secondary">Kembali</a>
                <a href="<?php echo e(route('nilai.edit', $nilai->id)); ?>" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\DATABASE\htdocs\kuliah\SEM6\praktikum\resources\views/nilai/show.blade.php ENDPATH**/ ?>