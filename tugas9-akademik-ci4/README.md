# LAPORAN PRAKTIKUM
# PEMROGRAMAN BERBASIS WEB

---

# TUGAS 9

buat model dengan model tampilan berbeda-beda seperti model desktop, tablet, smartphone.

## Daftar data laptop
![Daftar data laptop](ss/daftardatalaptop.png)

## Edit data laptop
![Edit data laptop](ss/editlaptop.png)

## Daftar data mobile
![Daftar data mobile](ss/daftardatamobile.png)

## Edit data mobile
![Edit data mobile](ss/editmobile.png)

## Daftar data tablet
![Daftar data tablet](ss/daftardatatablet.png)

## Edit data tablet
![Edit data tablet](ss/edittablet.png)

---

## Penjelasan Source Code Responsive

Pengaturan responsive dilakukan menggunakan CSS Media Query untuk menyesuaikan tampilan website berdasarkan ukuran layar perangkat.

```css
/* Mengatur ukuran elemen dan tampilan dasar halaman */
* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: Arial, sans-serif;
}

/* Mengatur lebar konten dan posisi di tengah */
.container {
  width: 90%;
  margin: auto;
  padding: 20px 0;
}

/* Tampilan smartphone */
.dashboard {
  display: grid;
  grid-template-columns: 1fr;
  gap: 15px;
}

/* Mengatur tampilan card */
.card {
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
}

/* Tampilan tablet */
@media (min-width: 600px) {
  .dashboard {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Tampilan desktop */
@media (min-width: 1000px) {
  .dashboard {
    grid-template-columns: repeat(4, 1fr);
  }
}
```
