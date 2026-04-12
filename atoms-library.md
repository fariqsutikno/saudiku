# Atoms Library - Saudiku

## 1.1 Typography System

Sistem tipografi Saudiku menggunakan kombinasi font **DM Serif Display** untuk elemen judul (Heading) dan **Plus Jakarta Sans** untuk teks isi (Body).

### `resources/views/components/heading.blade.php`

### Heading Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai              | Deskripsi                                             |
| :-------- | :------- | :-------- | :---------------------- | :---------------------------------------------------- |
| `level`   | `string` | `1`       | `1`, `2`, `3`, `4`      | Tingkatan heading (H1-H3: Serif, H4: Sans).           |
| `intent`  | `string` | `neutral` | `neutral`, `primary`, `gradient` | Pilihan warna judul. |

### `resources/views/components/text.blade.php`

### Text Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai                             | Deskripsi                                             |
| :-------- | :------- | :-------- | :------------------------------------- | :---------------------------------------------------- |
| `variant` | `string` | `normal`  | `normal`, `large`, `small`, `quote`, `highlight` | Gaya variasi teks body atau elemen spesial.           |

---

### Contoh Pemakaian Typography

#### 1. Berbagai Level Heading

```php
<x-heading level="1">H1 - Saudiku Portal</x-heading>
<x-heading level="2" intent="primary">H2 - Jelajah Beasiswa</x-heading>
<x-heading level="4">H4 - Detail Informasi</x-heading>

{{-- Heading dengan Gradasi Brand --}}
<x-heading level="3" intent="gradient">Teks Gradasi Brand</x-heading>
```

#### 2. Body Text Variations

```php
<x-text variant="large">Ini adalah Body Large untuk intro.</x-text>
<x-text>Ini adalah Body Normal standar.</x-text>
<x-text variant="small">SUB-HEADING / LABEL</x-text>
```

#### 3. Styling Spesial (Highlight & Quote)

```php
<x-text variant="highlight">Highlight Unik</x-text>

<x-text variant="quote">
    "Menuntut ilmu adalah jalan menuju surga."
</x-text>
```

---

## 2.1 Button Component

### `resources/views/components/button.blade.php`

Komponen atom utama untuk interaksi user. Mendukung berbagai intent warna, varian visual, dan integrasi otomatis dengan *loading state* Livewire.

### Props Button (Parameters)

| Parameter  | Tipe     | Default   | Opsi Nilai                                      | Deskripsi                                             |
| :--------- | :------- | :-------- | :---------------------------------------------- | :---------------------------------------------------- |
| `intent`   | `string` | `primary` | `primary`, `danger`, `success`, `secondary`, `neutral` | Menentukan skema warna tombol sesuai desain Saudiku.  |
| `variant`  | `string` | `solid`   | `solid`, `outline`, `ghost`                     | Menentukan gaya visual (Blok, Garis, atau Tanpa Background). |
| `size`     | `string` | `md`      | `sm`, `md`, `lg`, `xl`                          | Menentukan dimensi padding dan ukuran font.           |
| `type`     | `string` | `button`  | `button`, `submit`, `reset`                     | Atribut tipe standar HTML button.                     |
| `href`     | `string` | `null`    | URL string                                      | Jika diisi, komponen akan dirender sebagai tag `<a>`. |
| `disabled` | `boolean`| `false`   | `true`, `false`                                 | Menonaktifkan fungsi dan mengubah opasitas visual.    |
| `icon`     | `slot`   | `null`    | SVG / Blade Component                           | Slot untuk menampilkan icon di sisi kiri teks.        |

---

### Contoh Pemakaian Button

#### 1. Varian Dasar (Intent & Variant)

```php
{{-- Button Primary Solid (Default) --}}
<x-button>
    Simpan Perubahan
</x-button>

{{-- Button Danger Outline --}}
<x-button intent="danger" variant="outline">
    Hapus Data
</x-button>

{{-- Button Success Ghost --}}
<x-button intent="success" variant="ghost">
    Selesai
</x-button>
```

#### 2. Ukuran (Size)

```php
<x-button size="sm">Kecil (SM)</x-button>
<x-button size="md">Medium (MD)</x-button>
<x-button size="lg">Besar (LG)</x-button>
<x-button size="xl">Hero CTA (XL)</x-button>
```

#### 3. Integrasi Livewire & Icon

Komponen ini secara cerdas mendeteksi `wire:click`. Saat proses *request* berlangsung, tombol otomatis akan masuk ke state *disabled* dan menampilkan *loading spinner*.

```php
<x-button wire:click="exportData" intent="primary">
    <x-slot name="icon">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
    </x-slot>
    Download Laporan
</x-button>
```

#### 4. Sebagai Link Navigasi

Gunakan prop `href` untuk mengubah tombol menjadi link navigasi yang tetap memiliki look & feel tombol Saudiku.

```php
<x-button href="[https://saudiku.com/dashboard](https://saudiku.com/dashboard)" variant="outline" intent="neutral">
    Kembali ke Dashboard
</x-button>
```

#### 5. State Disabled

```php
<x-button disabled>
    Tombol Tidak Aktif
</x-button>
```

---

## 2.2 Icon Button Component

### `resources/views/components/icon-button.blade.php`

Komponen tombol khusus untuk menampung icon tanpa label teks. Sangat efektif untuk aksi cepat di area yang terbatas.

### Props Icon Button (Parameters)

| Parameter  | Tipe     | Default   | Opsi Nilai                                      | Deskripsi                                             |
| :--------- | :------- | :-------- | :---------------------------------------------- | :---------------------------------------------------- |
| `intent`   | `string` | `primary` | `primary`, `danger`, `success`, `secondary`, `neutral` | Menentukan skema warna.                               |
| `variant`  | `string` | `solid`   | `solid`, `outline`, `ghost`                     | Menentukan gaya visual tombol.                        |
| `shape`    | `string` | `circle`  | `circle`, `square`                              | `circle` (bulat), `square` (kotak rounded-xl).        |
| `size`     | `string` | `md`      | `sm`, `md`, `lg`                                | `sm` (32px), `md` (40px), `lg` (48px).                |
| `href`     | `string` | `null`    | URL string                                      | Jika diisi, akan dirender sebagai tag `<a>`.          |
| `disabled` | `boolean`| `false`   | `true`, `false`                                 | Menonaktifkan fungsi dan interaksi visual.            |

---

### Contoh Pemakaian Icon Button

#### 1. Perbedaan Bentuk (Shape)

```php
{{-- Bentuk Bulat (Default) --}}
<x-icon-button>
    <svg>...</svg>
</x-icon-button>

{{-- Bentuk Kotak --}}
<x-icon-button shape="square">
    <svg>...</svg>
</x-icon-button>
```

#### 2. Varian & Intent

```php
{{-- Danger Outline --}}
<x-icon-button intent="danger" variant="outline">
    <svg>...</svg>
</x-icon-button>

{{-- Neutral Ghost (Favorit Style) --}}
<x-icon-button intent="neutral" variant="ghost">
    <svg>...</svg>
</x-icon-button>
```

#### 3. Ukuran (Size)

Ukuran icon di dalam tombol akan menyesuaikan secara otomatis berdasarkan prop `size`.

```php
<x-icon-button size="sm"> ... </x-icon-button>
<x-icon-button size="md"> ... </x-icon-button>
<x-icon-button size="lg"> ... </x-icon-button>
```

---

## 2.3 Badge Component

### `resources/views/components/badge.blade.php`

Komponen dekoratif untuk menampilkan label status, kategori, atau tingkatan pendidikan (S1/S2).

### Badge Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai                                      | Deskripsi                                             |
| :-------- | :------- | :-------- | :---------------------------------------------- | :---------------------------------------------------- |
| `intent`  | `string` | `primary` | `primary`, `danger`, `success`, `secondary`, `neutral` | Skema warna dasar badge.                              |
| `variant` | `string` | `light`   | `solid`, `light`, `outline`                     | Gaya visual background dan border.                    |
| `shape`   | `string` | `pill`    | `pill`, `square`                                | `pill` (bulat sempurna), `square` (rounded-md).       |
| `size`    | `string` | `md`      | `sm`, `md`                                      | Ukuran teks dan padding.                              |
| `icon`    | `slot`   | `null`    | SVG / Icon Component                            | Slot icon kecil di sisi kiri teks.                   |

---

### Contoh Pemakaian Badge

#### 1. Varian Status (Light & Square)

Sangat cocok untuk status beasiswa seperti di UI Saudiku.

```php
<x-badge intent="success" variant="outline" shape="square">
    <x-slot name="icon">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"></path></svg>
    </x-slot>
    Aktif
</x-badge>

<x-badge intent="danger" variant="outline" shape="square">
    Ditutup
</x-badge>
```

#### 2. Varian Kategori (Light Pill)

Biasanya digunakan untuk kategori pendidikan atau tagar.

```php
<x-badge intent="primary" variant="light">
    S1 / S2
</x-badge>

<x-badge intent="secondary" variant="light">
    Partial
</x-badge>
```

#### 3. Varian Solid (Small)

```php
<x-badge intent="primary" variant="solid" size="sm">
    New
</x-button>
```

---

## 2.4 Avatar Component

### `resources/views/components/avatar.blade.php`

Komponen visual untuk representasi identitas user, baik menggunakan foto profil maupun inisial teks.

### Avatar Props (Parameters)

| Parameter  | Tipe      | Default   | Opsi Nilai                                      | Deskripsi                                             |
| :--------- | :-------- | :-------- | :---------------------------------------------- | :---------------------------------------------------- |
| `src`      | `string`  | `null`    | URL Image                                       | Sumber gambar profil. Jika kosong, inisial akan muncul. |
| `initials` | `string`  | `??`      | Max 2 Char                                      | Inisial nama (contoh: "RI", "AM").                    |
| `size`     | `string`  | `md`      | `xs`, `sm`, `md`, `lg`, `xl`                    | Skala ukuran dari 24px (xs) sampai 96px (xl).         |
| `intent`   | `string`  | `primary` | `primary`, `danger`, `success`, `secondary`, `neutral` | Warna background inisial atau warna ring/outline.     |
| `border`   | `boolean` | `false`   | `true`, `false`                                 | Mengaktifkan ring/outline di sekitar avatar.          |

---

### Contoh Pemakaian Avatar

#### 1. Inisial dengan Berbagai Ukuran

Sistem inisial akan otomatis menggunakan warna dari `intent`.

```php
<x-avatar initials="RI" size="xs" />
<x-avatar initials="RI" size="sm" />
<x-avatar initials="RI" size="md" />
<x-avatar initials="RI" size="lg" />
<x-avatar initials="RI" size="xl" />
```

#### 2. Foto Profil dengan Ring/Outline

Gunakan prop `border` dan `intent` untuk memberikan penekanan warna pada border luar.

```php
{{-- Avatar dengan Ring Hijau (Primary) --}}
<x-avatar 
    src="[https://ui-avatars.com/api/?name=Saudiku](https://ui-avatars.com/api/?name=Saudiku)" 
    border="true" 
    intent="primary" 
/>

{{-- Avatar dengan Ring Merah (Danger) --}}
<x-avatar 
    src="[https://ui-avatars.com/api/?name=User](https://ui-avatars.com/api/?name=User)" 
    border="true" 
    intent="danger" 
/>
```

#### 3. Variasi Warna Inisial (Tanpa Gambar)

```php
<x-avatar initials="AM" intent="success" />
<x-avatar initials="JS" intent="neutral" />
```

Wah, bener banget, Bos! Sori, sori. Tadi gue kurang teliti pas nyusun list props-nya jadi agak mencar-mencar. Ini bahaya buat dokumentasi tim, bisa bikin bingung pas implementasi.

Gue udah **satukan semua kebutuhan lo** jadi satu skema props yang solid dan konsisten antara **Kode Blade** dan **Dokumentasi Markdown**. Semuanya sekarang satu pintu.

---

## 2.5 Input Component

### `resources/views/components/input.blade.php`

Komponen input teks universal dengan dukungan multi-validation state (Error, Success, Warning) dan slot untuk afiks dekoratif.

### Input Props (Parameters)

| Parameter     | Tipe      | Default | Deskripsi                                                                 |
| :------------ | :-------- | :------ | :------------------------------------------------------------------------ |
| `label`       | `string`  | `null`  | Judul input di atas field.                                                |
| `name`        | `string`  | `null`  | Nama field untuk data binding & deteksi error otomatis.                   |
| `type`        | `string`  | `text`  | Tipe HTML input (`email`, `password`, `tel`, dkk).                        |
| `placeholder` | `string`  | `null`  | Teks bantuan sementara di dalam field.                                     |
| `helper`      | `string`  | `null`  | Pesan instruksi kecil di bawah field.                                     |
| `state`       | `string`  | `null`  | Kondisi validasi manual: `success`, `warning`, `error`.                   |
| `message`     | `string`  | `null`  | Pesan feedback untuk state success/warning.                               |
| `required`    | `boolean` | `false` | Menampilkan indikator asterisk (*) merah.                                 |
| `disabled`    | `boolean` | `false` | Menonaktifkan interaksi field.                                            |
| `id`          | `string`  | `null`  | ID unik elemen (otomatis dari `name` jika kosong).                        |

### Input Slots

| Slot Name     | Deskripsi                                                                 |
| :------------ | :------------------------------------------------------------------------ |
| `prefix`      | Elemen di sisi kiri (biasanya icon pencarian atau kode negara).           |
| `suffix`      | Elemen di sisi kanan (biasanya icon password-eye atau satuan unit).        |

---

### Contoh Pemakaian Input

#### 1. Penggunaan Dasar & Otomatis Error

Komponen akan mendeteksi `$errors` berdasarkan `name` secara otomatis.

```php
<x-input 
    label="Email Pengguna" 
    name="email" 
    type="email" 
    placeholder="Contoh: user@saudiku.com" 
    required="true" 
/>
```

#### 2. Manual State (Success/Warning)

Gunakan prop `state` dan `message` untuk feedback kustom selain error.

```php
<x-input 
    label="ID Referral" 
    name="ref_id" 
    state="success" 
    message="Kode referral valid!" 
/>
```

#### 3. Dengan Prefix & Suffix

```php

<x-input label="Harga" name="price">
    <x-slot name="prefix"><span class="text-xs font-bold">Rp</span></x-slot>
    <x-slot name="suffix"><span class="text-xs text-neutral-400">/Bulan</span></x-slot>
</x-input>
```

Sikat, Bos! Kita masuk ke komponen **Checkbox**. Komponen ini krusial buat *Term & Conditions* atau filter kategori beasiswa.

Karena di HTML lo tadi ada *custom UI* (pake SVG buat centangnya), gue bikin komponen ini supaya tetep *accessible* tapi tampilannya cakep sesuai desain Saudiku.

## 2.6 Checkbox Component

### `resources/views/components/checkbox.blade.php`

Komponen seleksi tunggal atau jamak dengan tampilan custom yang tetap mempertahankan aksesibilitas standar browser.

### Checkbox Props (Parameters)

| Parameter  | Tipe      | Default | Deskripsi                                                                 |
| :--------- | :-------- | :------ | :------------------------------------------------------------------------ |
| `label`    | `string`  | `null`  | Teks label di samping checkbox.                                           |
| `name`     | `string`  | `null`  | Nama field untuk data binding & deteksi error otomatis.                   |
| `id`       | `string`  | `null`  | ID unik elemen (otomatis dari `name` jika kosong).                        |
| `helper`   | `string`  | `null`  | Pesan instruksi kecil di bawah label.                                     |
| `state`    | `string`  | `null`  | Kondisi validasi manual: `success`, `error`.                              |
| `message`  | `string`  | `null`  | Pesan feedback untuk state validasi.                                      |
| `required` | `boolean` | `false` | Menampilkan indikator asterisk (*) merah.                                 |
| `disabled` | `boolean` | `false` | Menonaktifkan interaksi checkbox.                                         |

---

### Contoh Pemakaian Checkbox

#### 1. Penggunaan Dasar (Syarat & Ketentuan)

Komponen akan otomatis mendeteksi error jika validasi `accepted` pada Laravel gagal.

```php
<x-checkbox 
    label="Saya menyetujui syarat dan ketentuan yang berlaku" 
    name="terms" 
    required="true" 
/>
```

#### 2. Dengan Helper Text

Digunakan untuk memberikan konteks tambahan pada pilihan user.

```php
<x-checkbox 
    label="Mode Anonim" 
    name="is_anonymous" 
    helper="Identitas Anda tidak akan ditampilkan di daftar donatur publik." 
/>
```

#### 3. State Success (Manual)

```php
<x-checkbox 
    label="Pilihan Terverifikasi" 
    name="verified" 
    state="success" 
    message="Pilihan ini telah diverifikasi oleh sistem." 
/>
```

#### 4. State Disabled

```php
<x-checkbox label="Opsi Tidak Tersedia" disabled="true" />
```

---

## 2.7 Toggle Component

### `resources/views/components/toggle.blade.php`

Komponen switch biner untuk mengaktifkan atau menonaktifkan pengaturan secara instan.

### Toggle Props (Parameters)

| Parameter  | Tipe      | Default | Deskripsi                                                                 |
| :--------- | :-------- | :------ | :------------------------------------------------------------------------ |
| `label`    | `string`  | `null`  | Deskripsi pengaturan di samping toggle.                                   |
| `name`     | `string`  | `null`  | Nama field untuk data binding & deteksi error otomatis.                   |
| `id`       | `string`  | `null`  | ID unik elemen (otomatis dari `name` jika kosong).                        |
| `helper`   | `string`  | `null`  | Pesan instruksi tambahan di bawah toggle.                                 |
| `state`    | `string`  | `null`  | Kondisi validasi manual: `success`, `error`.                              |
| `message`  | `string`  | `null`  | Pesan feedback untuk state validasi.                                      |
| `disabled` | `boolean` | `false` | Menonaktifkan interaksi toggle.                                           |
| `required` | `boolean` | `false` | Menampilkan indikator asterisk (*) merah.                                 |

---

### Contoh Pemakaian Toggle

#### 1. Penggunaan Dasar (Pengaturan)

Biasanya digunakan dalam form profil atau pengaturan aplikasi.

```php
<x-toggle 
    label="Terima Notifikasi Email" 
    name="email_notifications" 
    checked 
/>
```

#### 2. Dengan Helper & State Error

Contoh penggunaan saat ada validasi yang mewajibkan toggle tertentu aktif.

```php
<x-toggle 
    label="Mode Privat" 
    name="private_mode" 
    helper="Profil Anda tidak akan muncul di hasil pencarian beasiswa." 
    required="true"
/>
```

#### 3. State Disabled

```php
<x-toggle 
    label="Fitur Premium (Terkunci)" 
    disabled="true" 
/>
```

## 2.8 Loader Component

### `resources/views/components/loader.blade.php`

Komponen indikator progres untuk memberikan feedback visual selama proses loading atau pengambilan data.

### Loader Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai                   | Deskripsi                                      |
| :-------- | :------- | :-------- | :--------------------------- | :--------------------------------------------- |
| `type`    | `string` | `spinner` | `spinner`, `spinner-track`, `dots` | Gaya visual animasi loader.                   |
| `size`    | `string` | `md`      | `sm`, `md`, `lg`             | Skala ukuran (Small, Medium, Large).          |
| `intent`  | `string` | `primary` | `primary`, `neutral`, `white` | Skema warna loader.                           |

---

### Contoh Pemakaian Loader

#### 1. Spinner Varian

Digunakan untuk loading di dalam area konten atau tombol.

```php
{{-- Default Spinner --}}
<x-loader type="spinner" size="md" intent="primary" />

{{-- Spinner dengan Track --}}
<x-loader type="spinner-track" size="lg" />
```

#### 2. Bouncing Dots (Pulse)

Cocok digunakan untuk loading teks atau status "sedang mengetik".

```php
<x-loader type="dots" intent="neutral" />
```

#### 3. Integrasi dengan Livewire

Komponen ini sangat efektif dipadukan dengan direktif `wire:loading`.

```php
<div class="relative">
    <button wire:click="loadMore">Muat Data</button>
    
    <div wire:loading wire:target="loadMore" class="mt-4">
        <x-loader type="spinner" size="sm" />
        <span class="text-xs text-neutral-500 ml-2">Mengambil data beasiswa...</span>
    </div>
</div>
```

#### 4. Overlay Loader (White Intent)

Gunakan warna `white` saat loader ditempatkan di atas background gelap atau tombol solid.

```php
<div class="bg-primary-500 p-4 rounded-lg">
    <x-loader type="spinner" intent="white" size="sm" />
</div>
```

---

## 2.9 Skeleton Component

### `resources/views/components/skeleton.blade.php`

Komponen primitif yang digunakan sebagai placeholder visual saat data sedang dimuat, memberikan kesan aplikasi yang lebih cepat dan responsif.

### Skeleton Props (Parameters)

| Parameter | Tipe      | Default  | Opsi Nilai              | Deskripsi                                             |
| :-------- | :-------- | :------- | :---------------------- | :---------------------------------------------------- |
| `type`    | `string`  | `line`   | `circle`, `line`, `block`| Bentuk dasar skeleton (Avatar, Teks, atau Gambar).    |
| `count`   | `integer` | `1`      | Angka                   | Jumlah elemen yang ingin dirender sekaligus.          |
| `width`   | `string`  | `w-full` | Tailwind Width Classes  | Lebar skeleton (e.g., `w-1/2`, `w-32`).               |
| `height`  | `string`  | `null`   | Tailwind Height Classes | Tinggi skeleton (e.g., `h-20`, `h-4`).                |
| `animate` | `string`  | `pulse`  | `pulse`, `none`         | Mengaktifkan atau menonaktifkan efek animasi.         |

---

### Contoh Pemakaian Skeleton

#### 1. Placeholder Avatar (Circle)

```php
<x-skeleton type="circle" height="w-12 h-12" />
```

#### 2. Placeholder Artikel (Multiple Lines)

Ideal untuk meniru tampilan paragraf teks. Baris terakhir akan otomatis memiliki lebar acak (random) untuk kesan lebih natural.

```php
<div class="space-y-4 w-full">
    <x-skeleton type="line" width="w-3/4" height="h-6" /> {{-- Judul --}}
    <x-skeleton type="line" count="3" /> {{-- Deskripsi --}}
</div>
```

#### 3. Placeholder Image/Card (Block)

```php
<x-skeleton type="block" height="h-48" width="w-full" />
```

#### 4. Kompleks Layout (Contoh User List)

Kombinasikan beberapa skeleton untuk meniru komponen asli.

```php
<div class="flex items-center gap-4 p-4 bg-white rounded-xl">
    <x-skeleton type="circle" />
    <div class="flex-1">
        <x-skeleton type="line" width="w-1/2" class="mb-2" />
        <x-skeleton type="line" width="w-1/4" />
    </div>
</div>
```

---

## 2.10 Divider Component

### `resources/views/components/divider.blade.php`

Komponen visual untuk memisahkan bagian konten atau memberikan jeda antar elemen informasi agar hirarki visual tetap terjaga.

### Divider Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai           | Deskripsi                                             |
| :-------- | :------- | :-------- | :------------------- | :---------------------------------------------------- |
| `label`   | `string` | `null`    | Teks bebas           | Menampilkan teks di tengah garis pemisah.             |
| `type`    | `string` | `solid`   | `solid`, `dashed`    | Gaya garis (lurus utuh atau putus-putus).             |
| `intent`  | `string` | `neutral` | `neutral`, `primary` | Menentukan warna garis (Abu-abu atau Hijau Saudiku).  |
| `size`    | `string` | `md`      | `sm`, `md`           | Gaya tipografi label (SM untuk style 'End of Content').|

---

### Contoh Pemakaian Divider

#### 1. Garis Solid Sederhana (Default)

Garis pemisah standar untuk memecah bagian konten dalam satu halaman.

```php
<x-divider />
```

#### 2. Divider dengan Label (Social Login Style)

Biasanya digunakan untuk memisahkan opsi input seperti "atau masuk dengan".

```php
<x-divider label="atau masuk dengan" />
```

#### 3. Garis Putus-putus (Dashed)

Cocok digunakan untuk pemisah yang sifatnya lebih dekoratif atau opsional.

```php
<x-divider type="dashed" />
```

#### 4. Style "End of Content" (Small Uppercase)

Gunakan kombinasi `size="sm"` untuk tampilan teks yang kecil, tebal, dan memiliki spasi lebar (tracking).

```php
<x-divider label="End of Content" size="sm" />
```

#### 5. Custom Intent (Primary)

```php
<x-divider intent="primary" label="Penting" />
```

Sikat, Bos! Kita eksekusi komponen **Radio Button**. Secara logika hampir mirip sama checkbox, tapi bedanya di bentuk (bulat) dan fungsi seleksinya yang eksklusif (cuma bisa pilih satu dalam satu `name`).

Gue udah terapin trik `peer` lagi biar visual titik tengahnya bisa *smooth* pas muncul.

---

## 2.11 Radio Component

### `resources/views/components/radio.blade.php`

Komponen untuk memilih satu opsi dari sekumpulan pilihan yang tersedia dalam satu grup.

### Radio Props (Parameters)

| Parameter  | Tipe      | Default | Deskripsi                                                                 |
| :--------- | :-------- | :------ | :------------------------------------------------------------------------ |
| `label`    | `string`  | `null`  | Teks label di samping radio button.                                       |
| `name`     | `string`  | `null`  | Nama grup (wajib sama untuk opsi dalam satu kategori).                    |
| `value`    | `string`  | `null`  | Nilai yang dikirim saat opsi dipilih.                                     |
| `id`       | `string`  | `null`  | ID unik elemen (otomatis generate jika kosong).                           |
| `helper`   | `string`  | `null`  | Pesan instruksi kecil di bawah label.                                     |
| `state`    | `string`  | `null`  | Kondisi validasi manual: `success`, `error`.                              |
| `message`  | `string`  | `null`  | Pesan feedback untuk state validasi.                                      |
| `required` | `boolean` | `false` | Menampilkan indikator asterisk (*) merah.                                 |
| `disabled` | `boolean` | `false` | Menonaktifkan interaksi radio button.                                     |

---

### Contoh Pemakaian Radio

#### 1. Penggunaan dalam Grup (Gender)

Pastikan prop `name` sama agar fungsi seleksi tunggal berjalan.

```php
<div class="space-y-3">
    <x-radio label="Laki-laki" name="gender" value="male" checked="true" />
    <x-radio label="Perempuan" name="gender" value="female" />
</div>
```

#### 2. Dengan State Error (Otomatis)

Mendeteksi error validasi Laravel berdasarkan prop `name`.

```php
<x-radio 
    label="Setuju" 
    name="agreement" 
    value="yes" 
    required="true" 
/>
```

#### 3. State Disabled Radio

```php
<x-radio label="Pilihan Tidak Tersedia" disabled="true" />
```

---

## 2.12 Standard Ikon (Decorative Icons)

### `resources/views/components/icon.blade.php`

Komponen atom pembungkus untuk menstandarisasi ukuran dan warna dekoratif pada ikon SVG sesuai standar desain Saudiku.

### Icon Props (Parameters)

| Parameter | Tipe     | Default   | Opsi Nilai                                      | Deskripsi                                             |
| :-------- | :------- | :-------- | :---------------------------------------------- | :---------------------------------------------------- |
| `size`    | `string` | `sm`      | `xs`, `sm`, `md`, `lg`                          | Menentukan skala ukuran ikon (16px sampai 48px).      |
| `intent`  | `string` | `primary` | `primary`, `danger`, `success`, `secondary`, `neutral`, `inherit` | Menentukan warna ikon. `inherit` mengikuti warna teks parent. |

---

### Contoh Pemakaian Ikon

#### 1. Berbagai Ukuran (Size)

Ikon SVG diletakkan di dalam slot komponen.

```php
{{-- XS (16px) --}}
<x-icon size="xs">
    <svg fill="none" ...> <path ... /> </svg>
</x-icon>

{{-- LG (48px) --}}
<x-icon size="lg">
    <svg fill="none" ...> <path ... /> </svg>
</x-icon>
```

#### 2. Berbagai Warna (Intent)

```php
{{-- Primary (Hijau - Default) --}}
<x-icon> ... </x-icon>

{{-- Danger (Merah) --}}
<x-icon intent="danger"> ... </x-icon>

{{-- Neutral (Abu-abu) --}}
<x-icon intent="neutral"> ... </x-icon>
```

#### 3. Pemakaian di Dalam Komponen Lain (Inherit)

Gunakan `intent="inherit"` agar warna ikon otomatis mengikuti warna tombol atau badge tempat ia berada.

```php
{{-- Icon otomatis jadi putih mengikuti teks tombol --}}
<x-button variant="danger">
    <x-icon intent="inherit" size="xs">
        <svg>...</svg>
    </x-icon>
    Hapus Data
</x-button>
```

---

## 2.13 Datepicker Component

### `resources/views/components/datepicker.blade.php`

Komponen input tanggal dengan antarmuka native browser yang telah disesuaikan dengan skema warna dan gaya desain Saudiku.

### Datepicker Props (Parameters)

| Parameter  | Tipe      | Default | Deskripsi                                                                 |
| :--------- | :-------- | :------ | :------------------------------------------------------------------------ |
| `label`    | `string`  | `null`  | Judul input tanggal.                                                      |
| `name`     | `string`  | `null`  | Nama field untuk data binding & deteksi error otomatis.                   |
| `helper`   | `string`  | `null`  | Pesan instruksi kecil (contoh: "Format: DD/MM/YYYY").                     |
| `state`    | `string`  | `null`  | Kondisi validasi manual: `success`, `warning`, `error`.                   |
| `message`  | `string`  | `null`  | Pesan feedback untuk state validasi.                                      |
| `required` | `boolean` | `false` | Menampilkan indikator asterisk (*) merah.                                 |
| `disabled` | `boolean` | `false` | Menonaktifkan interaksi pada input tanggal.                               |

---

### Contoh Pemakaian Datepicker

#### 1. Penggunaan Dasar (Tanggal Lahir)

Secara otomatis akan mendeteksi error validasi dari Laravel berdasarkan atribut `name`.

```php
<x-datepicker 
    label="Tanggal Lahir" 
    name="birth_date" 
    helper="Format: DD/MM/YYYY" 
    required="true" 
/>
```

#### 2. Manual State Success

```php
<x-datepicker 
    label="Pilih Jadwal Wawancara" 
    name="interview_date" 
    state="success" 
    message="Jadwal tersedia untuk dipilih." 
/>
```

#### 3. State Disabled (Datepicker)

```php
<x-datepicker label="Deadline (Terkunci)" disabled="true" />
```

---

## 2.19 Rating System

### `resources/views/components/rating.blade.php`

Komponen untuk menampilkan skor penilaian secara visual atau menyediakan input interaktif untuk ulasan pengguna.

### Rating Props (Parameters)

| Parameter  | Tipe      | Default   | Deskripsi                                                                 |
| :--------- | :-------- | :-------- | :------------------------------------------------------------------------ |
| `value`    | `float`   | `0`       | Nilai rating saat ini (1.0 - 5.0).                                        |
| `max`      | `int`     | `5`       | Jumlah maksimal bintang.                                                  |
| `reviews`  | `int`     | `null`    | Jumlah total ulasan untuk ditampilkan di samping skor.                    |
| `readonly` | `boolean` | `true`    | `true` untuk mode tampilan, `false` untuk mode input (radio).             |
| `name`     | `string`  | `rating`  | Nama input field (digunakan saat `readonly="false"`).                     |
| `badge`    | `string`  | `null`    | Teks untuk badge spesial (e.g., "Top Rated", "Editor Choice").            |
| `size`     | `string`  | `md`      | Ukuran ikon bintang: `sm`, `md`, `lg`.                                    |

---

### Contoh Pemakaian Rating

#### 1. Display Rating (Katalog Beasiswa)

Cocok untuk diletakkan di card atau halaman detail untuk menunjukkan popularitas.

```php
<x-rating 
    value="4.5" 
    reviews="120" 
    badge="Top Rated" 
/>
```

#### 2. Interactive Rating (Form Ulasan)

Gunakan `readonly="false"` untuk mengaktifkan mode input. Mendukung `wire:model` secara langsung.

```php
<x-rating 
    readonly="false" 
    name="user_score" 
    wire:model="rating_input" 
/>
```

#### 3. Small Variation

Gunakan `size="sm"` untuk tampilan minimalis tanpa angka skor dan teks ulasan.

```php
<x-rating value="4" size="sm" />
```
