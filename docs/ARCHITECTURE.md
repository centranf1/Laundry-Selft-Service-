# Arsitektur

## Alur pembayaran dan sesi

```text
QR mesin → tarif server → transaksi pending → gateway QRIS
                                      ↓ webhook terverifikasi
                                transaksi paid
                                      ↓ queue
                  sesi pending_activation → perintah Smart Plug ON
                                      ↓ sukses
                         sesi aktif dengan ends_at
                                      ↓ scheduler
                      sesi ending → perintah Smart Plug OFF
                                      ↓ sukses
                              sesi expired
```

Provider pembayaran dan perangkat dipisahkan lewat kontrak adapter agar logika bisnis tidak bergantung langsung pada layanan eksternal. Pembayaran dianggap sah hanya setelah verifikasi backend; webhook dideduplikasi dan status transaksi dikunci di database.

`ends_at` menggunakan waktu server tersimpan di database, bukan jam browser. Sisa waktu yang ditampilkan pelanggan berasal dari endpoint server. Penambahan waktu menggunakan row lock pada mesin/sesi supaya pembayaran berurutan tidak menimpa timer.

Satu mesin hanya memiliki satu Smart Plug melalui unique foreign key. Status konektivitas dan status daya berbeda. Sesi baru tetap `pending_activation` sampai perintah ON berhasil; jika perangkat gagal, sesi menampilkan status kegagalan dan tidak dianggap aktif.

## Pelaporan

Pendapatan dan jumlah transaksi pada dashboard serta laporan dihitung dari transaksi berstatus dibayar dalam rentang `paid_at` yang dipilih. Rekap harian dan ekspor CSV memakai agregasi yang sama. Daftar transaksi terpisah memakai rentang waktu pembuatan transaksi agar transaksi yang belum dibayar tetap dapat dicari.

## Integrasi

- Midtrans memakai sandbox/production endpoint resmi dan kredensial yang disimpan terenkripsi.
- Kredensial Tuya disimpan terenkripsi di koneksi database. Integrasi Cloud aktual tetap terblokir sampai kredensial dan endpoint wilayah akun tersedia.
- Perintah perangkat berjalan melalui queue, dicatat, dan dicoba ulang dengan backoff.
