<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
      <h3>Data Mahasiswa</h3>
      <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">
        Tambah Mahasiswa
      </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc(session()->getFlashdata('success')); ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
      <div class="alert alert-danger">
        <?php foreach ((array) session()->getFlashdata('errors') as $error): ?>
          <div><?= esc($error); ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>NO</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>IPK</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (! empty($mahasiswa)): ?>
            <?php $no = 1; ?>
            <?php foreach ($mahasiswa as $mhs): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= esc($mhs['nim']); ?></td>
                <td><?= esc($mhs['nama']); ?></td>
                <td><?= esc($mhs['prodi']); ?></td>
                <td><?= esc($mhs['ipk']); ?></td>
                <td class="text-nowrap">
                  <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>"
                     class="btn btn-warning btn-sm">Edit</a>

                  <form action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>"
                        method="post"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus?')">
                    <?= csrf_field(); ?>
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center">Belum ada data mahasiswa</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>