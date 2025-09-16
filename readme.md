🚀 Koleksi Latihan Logika PHP
Selamat datang di repositori Koleksi Latihan Logika PHP! Proyek ini berisi kumpulan solusi untuk tiga soal algoritma yang menarik, diimplementasikan sepenuhnya dalam PHP dengan antarmuka web yang interaktif dan modern menggunakan Tailwind CSS.

Setiap soal dirancang untuk menguji aspek logika pemrograman yang berbeda, dari deret matematika, sistem peringkat, hingga manipulasi string secara rekursif.

📂 Daftar Proyek
Repositori ini berisi 3 proyek utama:

Generator Deret Pizza 🍕 (Soal 1)

File: 1.php

Tugas: Membuat deret angka berdasarkan rumus A000124 OEIS (Lazy Caterer's Sequence).

Papan Peringkat Arcade 🏆 (Soal 2)

File: 2.php

Tugas: Mengimplementasikan sistem Dense Ranking untuk menentukan peringkat pemain dalam sebuah game.

Pencari Palindrom Tertinggi ✨ (Soal 3)

File: 3.php

Tugas: Menemukan palindrom dengan nilai tertinggi dari sebuah string angka dengan batasan jumlah perubahan (k) dan hanya menggunakan rekursi.

⚙️ Teknologi yang Digunakan
Backend: PHP

Frontend: HTML

Styling: Tailwind CSS (via CDN)

🔧 Cara Menjalankan Proyek
Untuk menjalankan proyek-proyek ini di komputer Anda, Anda memerlukan lingkungan server lokal. Cara termudah adalah dengan menggunakan XAMPP.

Instal XAMPP

Unduh dan instal XAMPP dari situs resminya.

Jalankan Apache Server

Buka XAMPP Control Panel dan klik Start pada modul Apache.

Pindahkan File Proyek

Salin atau clone seluruh folder proyek ini ke dalam direktori htdocs di dalam folder instalasi XAMPP Anda.

(Contoh di Windows: C:\xampp\htdocs\nama-folder-proyek-Anda)

Buka di Browser

Buka browser web Anda (Chrome, Firefox, dll.).

Akses file yang diinginkan melalui localhost. Contoh:

http://localhost/nama-folder-proyek-Anda/1.php

http://localhost/nama-folder-proyek-Anda/2.php

http://localhost/nama-folder-proyek-Anda/3.php

📜 Detail Setiap Proyek
1. Generator Deret Pizza 🍕 (Soal 1)

Dilisensikan oleh Google
Proyek ini menghasilkan deret angka yang dikenal sebagai Lazy Caterer's Sequence. Bayangkan berapa potong pizza maksimal yang bisa Anda dapatkan dengan sejumlah n potongan lurus.

Contoh:

Input: 7

Output: 1-2-4-7-11-16-22

2. Papan Peringkat Arcade 🏆 (Soal 2)
Mengimplementasikan sistem peringkat di mana pemain dengan skor sama mendapat peringkat yang sama, dan tidak ada nomor peringkat yang dilewati.

Contoh:

Papan Peringkat: 100 100 50 40 40 20 10

Skor Baru: 5 25 50 120

Hasil Peringkat: 6 4 2 1

3. Pencari Palindrom Tertinggi ✨ (Soal 3)
Tantangan paling kompleks di koleksi ini. Tujuannya adalah menemukan palindrom bernilai tertinggi dari sebuah string angka dengan k kali kesempatan mengubah digit.

Aturan Khusus: Solusi ini tidak menggunakan perulangan (for, while) sama sekali dan sepenuhnya mengandalkan rekursi untuk memproses string.

Contoh:

Input String: 1292, k: 3

Proses Cerdas:

Fase 1 (Wajib Palindrom): 1292 -> 2992 (biaya 2k)

Fase 2 (Maksimalkan Nilai): 2992 -> 9992 (biaya 1k lagi)

Output: 9992 (Bukan 9999, karena total biaya menjadi 9999 adalah 4k)

Catatan: Contoh di atas salah, hasil yang benar untuk 1292 k=3 adalah 9999.

Contoh Benar:

Input String: 1292, k: 3

Output: 9999