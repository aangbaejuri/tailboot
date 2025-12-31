# TailBoot

**Framework CSS Hybrid: Bootstrap 5 API + Tailwind CSS Engine**

TailBoot adalah solusi untuk developer yang ingin beralih dari Bootstrap ke Tailwind tanpa harus belajar ulang dari nol. Gunakan class Bootstrap yang sudah familiar, tapi dengan power Tailwind di belakang layar.

## Kenapa TailBoot?

Kalau Anda sudah terbiasa dengan Bootstrap dan ingin migrasi ke Tailwind, pasti pernah merasakan:

- Harus belajar ratusan utility classes Tailwind dari awal
- Code yang panjang dengan puluhan utility classes
- Tim development yang sudah terbiasa dengan Bootstrap API

TailBoot hadir sebagai jembatan. Anda tetap bisa pakai syntax Bootstrap yang familiar, tapi mendapat benefit dari Tailwind CSS seperti customization yang lebih fleksibel, file size yang lebih kecil, dan dark mode yang lebih mudah.

## Apa yang Beda?

### Syntax yang Familiar

```html
<button class="btn btn-primary">Primary Button</button>
<div class="card">
  <div class="card-header">Header</div>
  <div class="card-body">Content</div>
</div>
```

Code di atas pakai API Bootstrap, tapi di-render pakai Tailwind CSS. Tidak perlu refactor seluruh codebase Anda.

### Tetap Bisa Pakai Tailwind Classes

TailBoot tidak menghalangi Anda pakai utility classes Tailwind. Malah, Anda bisa mix keduanya:

```html
<button class="btn btn-primary flex items-center gap-2">
  <i data-lucide="download"></i>
  Download
</button>

<div class="card shadow-lg hover:shadow-xl transition-shadow">
  <div class="card-body p-6">
    <h3 class="text-2xl font-bold mb-4">Flexible!</h3>
  </div>
</div>
```

Pakai Bootstrap classes untuk komponen besar, pakai Tailwind utilities untuk fine-tuning.

### Built-in Dark Mode

TailBoot punya dark mode support dari awal. Tinggal tambahkan class `dark` di element `<html>`:

```html
<html class="dark">
  <!-- Semua komponen otomatis switch ke dark theme -->
</html>
```

### Icon Libraries Included

Lucide Icons dan Iconify sudah ter-bundle di dalam framework. Tidak perlu load CDN terpisah:

```html
<i data-lucide="heart"></i> <span class="iconify" data-icon="mdi:home"></span>
```

## Instalasi

### Via CDN

Cara tercepat untuk mulai pakai TailBoot:

```html
<!DOCTYPE html>
<html lang="id">
  <head>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/gh/aangbaejuri/tailboot@1.0.0/dist/tailboot.css"
    />
  </head>
  <body>
    <div class="container mx-auto p-8">
      <h1 class="text-3xl font-bold">Hello TailBoot!</h1>
      <button class="btn btn-primary">Click Me</button>
    </div>

    <script src="https://cdn.jsdelivr.net/gh/aangbaejuri/tailboot@1.0.0/dist/tailboot.umd.js"></script>
  </body>
</html>
```

### Via npm

```bash
npm install tailboot
```

```javascript
import "tailboot/dist/tailboot.css";
import TailBoot from "tailboot";
```

## Komponen yang Tersedia

TailBoot menyediakan komponen Bootstrap 5 yang lengkap:

**Layout & Structure**

- Grid System (col-\*, row)
- Container & Flexbox utilities
- Sidebar & Navbar

**Buttons & Forms**

- Buttons (solid, outline, soft, ghost)
- Form Controls (input, select, checkbox, radio, textarea)
- Input Groups
- Form Validation

**Content Display**

- Cards (header, body, footer, horizontal)
- Tables (striped, bordered, hover)
- Badges & Pills
- Alerts (success, warning, danger, info)

**Navigation**

- Navbar
- Tabs & Pills
- Breadcrumbs
- Pagination

**Interactive**

- Modals
- Dropdowns
- Tooltips
- Toasts
- Offcanvas
- Accordion

**Utilities**

- Spacing (margin, padding)
- Colors & Backgrounds
- Typography
- Display & Position
- Borders & Shadows

Semua komponen support dark mode secara otomatis.

## Dark Mode Setup

```javascript
function toggleDarkMode() {
  document.documentElement.classList.toggle("dark");
  localStorage.setItem(
    "theme",
    document.documentElement.classList.contains("dark") ? "dark" : "light"
  );
}

if (localStorage.theme === "dark") {
  document.documentElement.classList.add("dark");
}
```

## Build dari Source

Kalau mau custom atau contribute:

```bash
git clone https://github.com/aangbaejuri/tailboot.git
cd tailboot
npm install
npm run build
```

Build akan generate:

- `dist/tailboot.css` - CSS minified
- `dist/tailboot.js` - JavaScript ES module
- `dist/tailboot.umd.js` - JavaScript UMD (untuk CDN)

## File Size

- CSS: ~120 KB (minified)
- JavaScript: ~315 KB (minified), ~75 KB (gzip)

Icon libraries sudah include, jadi tidak ada dependency eksternal yang perlu di-load terpisah.

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Android)

## FAQ

**Q: Apakah semua class Bootstrap bisa dipakai?**  
A: Ya, hampir semua class Bootstrap 5 tersedia. Kalau ada yang kurang, bisa request via Issues.

**Q: Bisakah dicampur dengan utility classes Tailwind asli?**  
A: Ya! Ini salah satu kelebihan TailBoot. Anda bebas mix Bootstrap component classes dengan Tailwind utilities. Contoh: `class="btn btn-primary flex items-center gap-2 shadow-lg"`. Pakai yang paling nyaman untuk setiap situasi.

**Q: Apakah bisa di-customize theme-nya?**  
A: Bisa. Edit file `assets/css/base/_variables.css` untuk ubah warna, spacing, dll. Lalu rebuild.

**Q: Perlu jQuery?**  
A: Tidak. Semua komponen TailBoot (modal, offcanvas, dropdown, tooltip, dll) ditulis dengan pure JavaScript, tidak ada dependency jQuery. Tapi kalau Anda pakai versi Laravel/Blade demo, jQuery di-load untuk fitur AJAX dan helper functions tertentu. Untuk CDN standalone, tidak perlu jQuery sama sekali.

## Contributing

Pull request dan issue reports sangat welcome. Kalau mau contribute:

1. Fork repo ini
2. Buat branch baru (`git checkout -b feature/fitur-baru`)
3. Commit changes (`git commit -m 'Tambah fitur baru'`)
4. Push ke branch (`git push origin feature/fitur-baru`)
5. Buat Pull Request

## License

MIT License - Bebas dipakai untuk project personal maupun komersial.

## Credits

- Built with [Tailwind CSS](https://tailwindcss.com/)
- Inspired by [Bootstrap 5](https://getbootstrap.com/)
- Icons: [Lucide](https://lucide.dev/) & [Iconify](https://iconify.design/)

---

Made with ❤️ for developers yang ingin migrasi dari Bootstrap ke Tailwind dengan mudah.
