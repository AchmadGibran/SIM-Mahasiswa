
<?php $__env->startSection('title', 'Detail Mahasiswa'); ?>
<?php $__env->startSection('page-title', 'Detail Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            Detail Mahasiswa
        </h2>
        <p class="text-muted mb-0">
            Informasi lengkap mahasiswa.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('mahasiswa.edit', $mahasiswa->id)); ?>" class="btn btn-warning text-white">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>


<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h4 class="fw-bold mb-1">
            <?php echo e($mahasiswa->nama); ?>

        </h4>
        <p class="text-muted mb-3">
            <?php echo e($mahasiswa->nim); ?>

        </p>
        <div class="row">
            <div class="col-md-3 fw-semibold text-muted">Program Studi</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->prodi->nama_prodi); ?>

            </div>
        </div>
    </div>
</div>


<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">
            Informasi Mahasiswa
        </h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">NIM</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->nim); ?>

            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">Nama</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->nama); ?>

            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">Jenis Kelamin</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->jenis_kelamin); ?>

            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">Tanggal Lahir</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('d-m-Y') : '-'); ?>

            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">Email</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->email ?? '-'); ?>

            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3 fw-semibold text-muted">Telepon</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->telepon ?? '-'); ?>

            </div>
        </div>

        <div class="row">
            <div class="col-md-3 fw-semibold text-muted">Alamat</div>
            <div class="col-md-9">
                <?php echo e($mahasiswa->alamat ?? '-'); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ACER NITRO\Documents\STITEK\PBF Kelompok\SIM Update\resources\views/mahasiswa/show.blade.php ENDPATH**/ ?>