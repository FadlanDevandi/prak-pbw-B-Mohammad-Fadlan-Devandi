# LAPORAN PRAKTIKUM
# PEMROGRAMAN BERBASIS WEB

---

# TUGAS 8

Modul mahasiswa sederhana dengan CodeIgniter 4: daftar data, tambah, ubah, dan hapus, dengan validasi input memakai validation rules CI4.

## Daftar data

![Daftar data](ss/daftardata.png)

## Tambah data

![Tambah data 1](ss/tambahdata.png)

![Tambah data 2](ss/tambahdata2.png)

## Validasi gagal Edit

![Edit 1](ss/gagaledit.png)

![Edit 2](ss/gagaledit2.png)

## Validasi Gagal hapus

![Gagal hapus](ss/gagalhapus.png)

Penyebabnya: tombol Hapus di view daftar Anda (`mahasiswa/index.php`) masih berupa link GET ke `mahasiswa/delete/11`, sedangkan route yang terdaftar adalah POST ke `mahasiswa/hapus/(:num)`. Karena URL dan metodenya tidak cocok, CodeIgniter menjawab 404.

Perbaikan: di `app/Views/mahasiswa/index.php`, cari tombol Hapus yang lama, kira-kira seperti ini:

```php
<a href="<?= base_url('mahasiswa/delete/' . $mhs['id']); ?>" class="btn btn-danger btn-sm">Hapus</a>
```

Ganti dengan form POST (sama seperti di `dashboard.php`):

```php
<form action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>"
      method="post"
      class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus?')">
    <?= csrf_field(); ?>
    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
</form>
```

Pastikan variabel loop di view Anda memang `$mhs` (sesuaikan kalau namanya lain).

Cek juga link Edit di view yang sama. Route-nya adalah `mahasiswa/edit/ID`, jadi harus berbentuk:

```php
<a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
```

Supaya pesan hasil hapus tampil, tambahkan juga blok flash ini di atas tabel pada `index.php`:

```php
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session()->getFlashdata('errors') as $error): ?>
            <div><?= esc($error); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
```

## Hapus berhasil

![Hapus berhasil 1](ss/hapusberhasil.png)

![Hapus berhasil 2](ss/hapusberhasil2.png)

## Agar edit di bagian email dan Angkatan berhasil

`app/Models/MahasiswaModel.php`

Pastikan seperti ini:

```php
protected $allowedFields = ['nim', 'nama', 'email', 'prodi', 'angkatan', 'ipk'];
```

## Berhasil diedit

![Berhasil diedit](ss/editberhasil.png)
![Berhasil diedit](ss/editberhasil2.png)
