
<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h4 class="fw-bold mb-4">Edit Mahasiswa</h4>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <strong>Periksa kembali input kamu:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('mahasiswa/update/'.$mahasiswa['id']); ?>"
                      method="post">

                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim"
                               class="form-control"
                               value="<?= esc(old('nim', $mahasiswa['nim'])); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama"
                               class="form-control"
                               value="<?= esc(old('nama', $mahasiswa['nama'])); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="<?= esc(old('email', $mahasiswa['email'])); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <input type="text" name="prodi"
                               class="form-control"
                               value="<?= esc(old('prodi', $mahasiswa['prodi'])); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Angkatan</label>
                        <input type="number" name="angkatan"
                               class="form-control"
                               value="<?= esc(old('angkatan', $mahasiswa['angkatan'])); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">IPK</label>
                        <input type="number" name="ipk"
                               class="form-control"
                               min="0" max="4" step="0.01"
                               value="<?= esc(old('ipk', $mahasiswa['ipk'])); ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="<?= base_url('mahasiswa'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection(); ?>
