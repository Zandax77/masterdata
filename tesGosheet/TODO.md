# TODO - Pie Chart & Responsivitas

## Plan Status: SELESAI

### Steps:
- [x] 1. Menambahkan Chart.js CDN di index.php
- [x] 2. Membuat struktur HTML untuk pie chart (card Statistik)
- [x] 3. Menambahkan JavaScript untuk render pie chart
- [x] 4. Memperkuat CSS responsivitas untuk mobile/tablet
- [x] 5. Testing dan verifikasi

### Progress: 100% (5 dari 5 steps selesai)

## Plan Detail:

### 1. Menambahkan Chart.js
- Menggunakan Chart.js dari CDN (https://cdn.jsdelivr.net/npm/chart.js)

### 2. Struktur HTML Pie Chart
- Membuat card "Statistik Kepegawaian" di atas tab
- Menampilkan pie chart dengan perbandingan PNS vs PPPK
- Menampilkan total masing-masing kategori

### 3. JavaScript
- Mengambil jumlah PNS dan PPPK dari data yang sudah ada
- Render pie chart menggunakan Chart.js
- Update chart setiap kali data di-refresh

### 4. CSS Responsivitas
- Tablet (< 992px): Penyesuaian padding, font
- Mobile (< 576px): Nav tabs horizontal scroll, chart responsif
- Tablet (768px): Breakpoint tambahan
- Mobile (480px): Breakpoint untuk chart
