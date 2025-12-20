# Update Sidebar Admin Panel - 20 Desember 2025

## Perubahan yang Dilakukan

Telah dilakukan konsistensi sidebar di seluruh halaman admin panel untuk mengikuti design dari `dashboard.php` dan `manage-messages.php`.

## File yang Diperbarui

### 1. admin/manage-categories.php ✅
- Update struktur sidebar dengan div wrapper `px-3 mb-4`
- Menambahkan subtitle "Admin Panel"
- Mengubah icon dari `bi-star` ke `bi-chat-quote` untuk testimoni
- Menambahkan spacing `me-2` pada semua icon
- Menambahkan separator `<hr class="text-white">`
- Menambahkan link "Lihat Website" yang membuka di tab baru
- Update CSS: padding sidebar dari `20px` ke `20px 0`
- Update CSS: hover effect dari `rgba(255,255,255,0.2)` ke `rgba(255,255,255,0.1)`

### 2. admin/manage-courses.php ✅
- Update struktur sidebar dengan div wrapper `px-3 mb-4`
- Menambahkan subtitle "Admin Panel"
- Mengubah icon dari `bi-star` ke `bi-chat-quote` untuk testimoni
- Menambahkan spacing `me-2` pada semua icon
- Menambahkan separator `<hr class="text-white">`
- Menambahkan link "Lihat Website" yang membuka di tab baru
- Update CSS: padding sidebar dari `20px` ke `20px 0`
- Update CSS: hover effect dari `rgba(255,255,255,0.2)` ke `rgba(255,255,255,0.1)`
- Menghapus CSS yang tidak perlu (card border-radius, table margin, btn-action)

### 3. admin/manage-testimonials.php ✅
- Update struktur sidebar dengan div wrapper `px-3 mb-4`
- Menambahkan subtitle "Admin Panel"
- Mengubah icon dari `bi-star` ke `bi-chat-quote` untuk testimoni
- Menambahkan spacing `me-2` pada semua icon
- Menambahkan separator `<hr class="text-white">`
- Menambahkan link "Lihat Website" yang membuka di tab baru
- Update CSS: padding sidebar dari `20px` ke `20px 0`
- Update CSS: hover effect dari `rgba(255,255,255,0.2)` ke `rgba(255,255,255,0.1)`
- Menghapus CSS yang tidak perlu (card border-radius, table margin, btn-action)

### 4. admin/manage-faqs.php ✅
- Update struktur sidebar dengan div wrapper `px-3 mb-4`
- Menambahkan subtitle "Admin Panel"
- Mengubah icon dari `bi-star` ke `bi-chat-quote` untuk testimoni
- Menambahkan spacing `me-2` pada semua icon
- Menambahkan separator `<hr class="text-white">`
- Menambahkan link "Lihat Website" yang membuka di tab baru
- Update CSS: padding sidebar dari `20px` ke `20px 0`
- Update CSS: hover effect dari `rgba(255,255,255,0.2)` ke `rgba(255,255,255,0.1)`
- Menghapus CSS yang tidak perlu (card border-radius, table margin, btn-action)

## Konsistensi yang Dicapai

### Struktur Sidebar
```html
<div class="sidebar">
  <div class="px-3 mb-4">
    <h4 class="mb-0">Wahana Edukasi</h4>
    <small>Admin Panel</small>
  </div>
  
  <nav class="nav flex-column">
    <!-- Menu items with me-2 spacing on icons -->
    <hr class="text-white">
    <!-- Secondary menu items -->
  </nav>
</div>
```

### Icon Mapping yang Konsisten
- Dashboard: `bi-speedometer2`
- Kelola Kursus: `bi-book`
- Kelola Kategori: `bi-folder`
- Kelola Testimoni: `bi-chat-quote` (bukan `bi-star`)
- Kelola FAQ: `bi-question-circle`
- Pesan Kontak: `bi-envelope`
- Lihat Website: `bi-globe`
- Logout: `bi-box-arrow-right`

### CSS Style yang Konsisten
```css
.sidebar {
  padding: 20px 0;  /* Bukan 20px */
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
  background: rgba(255,255,255,0.1);  /* Bukan 0.2 */
}
```

## Fitur Tambahan
- Link "Lihat Website" dengan `target="_blank"` untuk preview website
- Separator visual antara menu utama dan menu sekunder
- Hover effect yang lebih subtle

## Testing
✅ Semua halaman admin memiliki sidebar yang konsisten
✅ Active state sesuai dengan halaman yang sedang dibuka
✅ Icon dan spacing konsisten di semua halaman
✅ Link "Lihat Website" berfungsi dengan baik

## Catatan
- Tidak ada perubahan pada file `dashboard.php` dan `manage-messages.php` karena sudah konsisten
- Semua perubahan bersifat visual dan tidak mengubah functionality
- Backward compatible dengan struktur database yang ada
