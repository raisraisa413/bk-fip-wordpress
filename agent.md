# Agent Guidelines — BK FIP WordPress Theme

- **Commit & Push Otomatis**: Setelah menyelesaikan perubahan kode dan memverifikasi hasilnya (mis. `php -l`), selalu lakukan `git add`, `git commit`, dan `git push` ke remote `origin`.
- **Sinkronisasi Modul Plugin**: Pastikan file di `inc/ppb-admin-*.php` tetap sinkron dengan modul utama di `bk-connect-core`.
- **Standar UI `shadcn/ui` Global** (ref: `https://ui.shadcn.com/docs/skills`): Seluruh antarmuka Admin dan komponen baru wajib mengikuti sistem token semantik `--shadcn-*` serta pola komposisi `shadcn/ui` (`Card`, `Field`, `Badge`, `Button`, `Input`, `Select`, `Alert`).
