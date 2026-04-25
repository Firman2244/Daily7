# E-Wallet Pro
**Daily Project 7: Rekayasa Perangkat Lunak & Rekayasa Kebutuhan**

Aplikasi E-Wallet modern yang fokus pada manajemen keuangan pribadi dan kolaborasi transparan melalui fitur Kas Kontrakan.

---

## 🚀 Informasi Deployment
* **NIM:** 202310370311355
* **Nama:** Firman Maulana Bhagaskara
* **URL Publish:** [http://daily7.infinityfree.me](http://daily7.infinityfree.me)
* **Tech Stack:** Laravel 11, MySQL, Tailwind CSS, Axios.

---

## ✨ Fitur Utama (Implemented)

Berdasarkan rancangan pada Daily Project 6, berikut adalah fitur unggulan yang berhasil diimplementasikan sepenuhnya:

1.  **Shared Wallet (Dompet Patungan Transparan) - [CORE FEATURE]**
    * Saldo bersama untuk kebutuhan komunitas/rumah tangga.
    * **Multi-Signature Approval:** Setiap pencairan dana wajib disetujui anggota lain secara real-time di database sebelum transaksi diproses.
2.  **AI Spending Guardian**
    * Modul cerdas yang memantau ambang batas pengeluaran bulanan. Memberikan peringatan jika transaksi pengguna berpotensi melampaui budget yang ditetapkan.
3.  **Transaksi Dasar Terpadu**
    * Fungsionalitas inti: Login via No. HP, Transfer antar pengguna (dengan verifikasi nama), dan Riwayat Transaksi.

---

## 🛠️ Perubahan Rancangan & Fitur yang Dihapus

Dalam proses pengembangan dari rancangan (DP6) ke implementasi (DP7), dilakukan penghapusan fitur berikut:

### **Fitur: Auto-Sweep Micro-Investing (Investasi Mikro Otomatis)**
**Alasan Penghapusan:**
1.  **User Autonomy & Control:** Berdasarkan hasil evaluasi kebutuhan pengguna, fitur pembulatan otomatis dianggap dapat mengurangi kendali pengguna atas sisa saldo harian mereka. Penghapusan ini bertujuan agar pengguna dapat secara mandiri mengatur alokasi uang sisa tanpa "dipaksa" masuk ke instrumen investasi oleh sistem secara otomatis.
2.  **Complexity of Integration:** Implementasi fitur ini memerlukan integrasi API pihak ketiga dengan keamanan tinggi untuk manajemen instrumen investasi (seperti reksadana/emas) yang belum didukung oleh infrastruktur hosting saat ini.

### **Fitur: Subscription Manager**
**Alasan Penundaan:**
* Memerlukan akses *Cron Jobs* tingkat lanjut untuk deteksi otomatis transaksi berulang secara berkala, yang memiliki keterbatasan akses pada lingkungan *shared hosting* gratisan.

---

## 📊 Matriks Pengujian Kualitas

| ID | Aspek Kualitas | Skenario Pengujian | Status |
|:---|:---|:---|:---:|
| Q-01 | Functional Suitability | Login dan sinkronisasi saldo via nomor HP terdaftar. | ✅ PASSED |
| Q-02 | Security | Pencairan dana Kas Kontrakan menunggu persetujuan admin lain. | ✅ PASSED |
| Q-03 | Reliability | Penanganan input nomor HP yang tidak terdaftar pada sistem. | ✅ PASSED |
| Q-04 | Efficiency | Kecepatan load data riwayat transaksi di server production. | ✅ PASSED |

---

## 👤 Developer
**Firman Maulana Bhagaskara (202310370311355)** Teknik Informatika - Universitas Muhammadiyah Malang
