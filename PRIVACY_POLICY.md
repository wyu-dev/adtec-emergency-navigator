# Dasar Privasi — EvacNav ADTEC Kuantan

**Tarikh Kemas Kini Terakhir:** 18 Disember 2026

Aplikasi **EvacNav ADTEC** dibangunkan untuk kegunaan warga dan penghuni asrama **ADTEC JTM Kampus Kuantan** bagi tujuan navigasi pengungsian kecemasan dan latihan kebakaran (*fire drill*).

---

## 1. Maklumat Yang Dikumpul

Aplikasi ini hanya mengumpul maklumat minimum yang diperlukan untuk keselamatan penghuni:

1. **Lokasi (GPS):**
   - Digunakan secara masa nyata (*real-time*) di dalam peranti anda untuk mengira jarak dan arah ke Zon Berkumpul (*Assembly Point*).
   - Koordinat lokasi anda **hanya dihantar ke server** apabila anda menekan butang **Sahkan Keselamatan (Check-In)**.
2. **Maklumat Check-In Keselamatan:**
   - Nama penghuni/pelajar, No. Kad Pengenalan/Matrik (pilihan), status keselamatan (*Selamat*, *Cedera Ringan*, atau *Perlu Bantuan*), serta ID peranti rawak (`device_id`) yang dijana secara automatik.
   - Maklumat ini digunakan oleh warden keselamatan ADTEC Kuantan untuk rekod bancian (*headcount*) semasa kecemasan.
3. **Token Notifikasi (Firebase Cloud Messaging / Web Push):**
   - Token peranti yang dijana oleh perkhidmatan Google Firebase Cloud Messaging (FCM) disimpan di server supaya amaran kecemasan dan siren dapat dihantar ke telefon anda walaupun aplikasi ditutup atau skrin terkunci.
4. **Sensor Peranti (Kompas):**
   - Data kompas (*magnetometer/accelerometer*) diproses sepenuhnya di dalam telefon anda bagi memaparkan arah anak panah dan **tidak dihantar** ke server.

---

## 2. Kebenaran Peranti (Permissions)

Aplikasi Android mungkin meminta kebenaran berikut:
- **Lokasi (`ACCESS_FINE_LOCATION` / `ACCESS_COARSE_LOCATION`):** Untuk navigasi arah ke zon berkumpul.
- **Notifikasi (`POST_NOTIFICATIONS`) & Full-Screen Intent:** Untuk memaparkan amaran kecemasan segera.
- **Pengecualian Bateri & Audio/Getaran:** Untuk memastikan siren amaran dapat berbunyi dengan kuat walaupun telefon dalam mod senyap atau penjimatan bateri.

---

## 3. Perkongsian & Penyimpanan Data

- Data check-in dan token notifikasi disimpan di server rasmi sistem EvacNav ADTEC Kuantan.
- Kami **tidak menjual, menyewa, atau berkongsi** data peribadi anda dengan pihak ketiga untuk tujuan pengiklanan atau komersial.
- Perkhidmatan pihak ketiga yang digunakan hanyalah **Google Firebase Cloud Messaging (FCM)** bagi tujuan penghantaran notifikasi kecemasan.

---

## 4. Hubungi Kami

Sekiranya terdapat sebarang pertanyaan mengenai dasar privasi ini atau permintaan pemadaman rekod, sila hubungi pihak pengurusan keselamatan / pentadbir sistem **ADTEC JTM Kampus Kuantan**.
