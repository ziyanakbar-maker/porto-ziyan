# Laporan Praktikum Pertemuan 12 — Memanfaatkan API Pihak Ketiga dan Membangun REST API

- **Nama:** Ziyan Akbar Ramadhan
- **NIM:** 125103088
- **Mata Kuliah:** Pemrograman Web
- **Proyek Laravel:** `porto-ziyan` (Portofolio & Roster #08 SHARKS Paramadina)
- **Repositori GitHub:** https://github.com/ziyanakbar-maker/porto-ziyan
- **Postman Collection:** [`postman/porto-ziyan-api.postman_collection.json`](postman/porto-ziyan-api.postman_collection.json)

---

## 1. Tujuan Praktikum

1. Mengintegrasikan API pihak ketiga (tanpa API key) ke dalam aplikasi Laravel menggunakan `Illuminate\Support\Facades\Http` lengkap dengan penanganan error/timeout (`fallback`).
2. Membangun REST API berbasis Eloquent menggunakan `Route::apiResource`, `JsonResource`, validasi input, dan status code HTTP yang tepat (`200`, `201`, `204`, `404`, `422`).
3. Menambahkan fitur pencarian dinamis (`?search=`) pada endpoint koleksi API.
4. Menguji seluruh endpoint, mendokumentasikannya ke dalam Postman Collection (`.json`), dan mengunggah kode ke GitHub tanpa menyertakan berkas `.env`.

---

## 2. Unit 1: Memanfaatkan API Pihak Ketiga

### 2.1 Banner Cuaca Jakarta (Open-Meteo API)

Pada `app/Http/Controllers/PortfolioController.php`, method `home()` mengambil data suhu dan kecepatan angin Jakarta dari endpoint `https://api.open-meteo.com/v1/forecast` (`latitude=-6.21`, `longitude=106.85`) dengan timeout 5 detik dan blok `try / catch` agar aplikasi tetap berjalan normal ketika API tidak dapat dijangkau.

**Cuplikan `app/Http/Controllers/PortfolioController.php`:**

```php
$suhu = null;
$kecepatanAngin = null;

try {
    $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
        'latitude' => -6.21,
        'longitude' => 106.85,
        'current' => 'temperature_2m,wind_speed_10m',
    ]);

    if ($res->successful()) {
        $suhu = $res->json('current.temperature_2m');
        $kecepatanAngin = $res->json('current.wind_speed_10m');
    }
} catch (Throwable) {
    $suhu = null;
    $kecepatanAngin = null;
}
```

**Cuplikan `resources/views/portfolio/home.blade.php`:**

```blade
@if ($suhu !== null)
    <div class="p-3.5 rounded-xl bg-sharks-teal/10 border border-sharks-teal/35 text-chalk-white flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-mono">
        <div class="flex items-center gap-2.5">
            <span class="inline-block w-2.5 h-2.5 rounded-full bg-sharks-teal animate-pulse"></span>
            <span>Cuaca Jakarta saat ini: <strong class="text-sharks-teal">{{ $suhu }} &deg;C</strong></span>
            @if ($kecepatanAngin !== null)
                <span class="text-court-muted">&bull;</span>
                <span class="text-court-slate">Angin {{ $kecepatanAngin }} km/j</span>
            @endif
        </div>
        <span class="text-[11px] text-court-muted">Open-Meteo API</span>
    </div>
@else
    <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-court-slate flex items-center justify-between gap-2 text-xs font-mono">
        <span>Info Cuaca Jakarta: Data cuaca sementara tidak tersedia (mode fallback).</span>
        <span class="text-[11px] text-court-muted">Open-Meteo API</span>
    </div>
@endif
```

**Screenshot Landing Page dengan Banner Cuaca:**

![Landing Page Banner Cuaca](docs/screenshots/01-landing-cuaca.png)

---

### 2.2 Form Pesanan Bertingkat Provinsi & Kota (API Wilayah Indonesia)

`app/Http/Controllers/PesananController.php` menyediakan halaman `/pesan` untuk memuat daftar provinsi dari `provinces.json` dan endpoint `/pesan/kota/{id}` yang mengembalikan JSON daftar kota/kabupaten dari `regencies/{id}.json`.

**Cuplikan `app/Http/Controllers/PesananController.php`:**

```php
class PesananController extends Controller
{
    private string $baseUrl = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    public function create(): View
    {
        $provinsi = [];
        $apiError = false;

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/provinces.json");
            if ($res->successful() && is_array($res->json())) {
                $provinsi = $res->json();
            } else {
                $apiError = true;
            }
        } catch (Throwable) {
            $apiError = true;
        }

        return view('pesan', [
            'pribadi' => Profile::current(),
            'provinsi' => $provinsi,
            'apiError' => $apiError,
        ]);
    }

    public function kota(string $idProvinsi): JsonResponse
    {
        if (! preg_match('/^\d+$/', $idProvinsi)) {
            return response()->json([]);
        }

        try {
            $res = Http::timeout(5)->get("{$this->baseUrl}/regencies/{$idProvinsi}.json");

            return response()->json(
                $res->successful() && is_array($res->json()) ? $res->json() : []
            );
        } catch (Throwable) {
            return response()->json([]);
        }
    }
}
```

**Route di `routes/web.php`:**

```php
Route::get('/pesan', [PesananController::class, 'create'])->name('pesan.create');
Route::get('/pesan/kota/{id}', [PesananController::class, 'kota'])->name('pesan.kota');
```

**Screenshot Halaman `/pesan` dengan Provinsi & Kota Terpilih:**

![Form Pesanan Wilayah](docs/screenshots/02-form-pesan-wilayah.png)

---

## 3. Unit 2 & Unit 3: Membangun REST API dengan Eloquent & Pencarian

Pada proyek `porto-ziyan`, model utama yang digunakan adalah `Project` (`tbl_portofolio`), dan sebagai tantangan opsional turut dibangun API untuk model `Skill` (`tbl_skill`) dengan pola yang sama.

### 3.1 Konfigurasi Routing API (`bootstrap/app.php` & `routes/api.php`)

```php
// routes/api.php
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\SkillApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::apiResource('projects', ProjectApiController::class);
    Route::apiResource('skills', SkillApiController::class);
});
```

### 3.2 API Resource (`app/Http/Resources/ProjectResource.php`)

```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'nama' => $this->nama,
        'singkatan' => $this->singkatan,
        'kategori' => $this->kategori,
        'meta' => $this->meta,
        'deskripsi' => $this->deskripsi,
        'teknologi' => $this->teknologi ?? [],
        'peran' => $this->peran,
        'status' => $this->status,
        'tahun' => $this->tahun,
        'is_featured' => (bool) $this->is_featured,
        'urutan' => $this->urutan,
    ];
}
```

### 3.3 Controller REST API & Pencarian `?search=` (`app/Http/Controllers/Api/ProjectApiController.php`)

- `index(Request $request)`: mendukung `?search=` pada kolom `nama`, `kategori`, dan `deskripsi`. Jika tidak ada kecocokan, tetap mengembalikan status `200` dengan `{"data": []}`.
- `store(Request $request)`: validasi input dan mengembalikan status `201 Created`.
- `show(Project $project)`: mengembalikan detail item (`200`) atau `404` otomatis jika ID tidak ditemukan.
- `update(Request $request, Project $project)`: validasi parsial (`sometimes|required`) dan mengembalikan status `200`.
- `destroy(Project $project)`: menghapus data dan mengembalikan status `204 No Content`.

---

## 4. Hasil Pengujian Endpoint API & Automated Tests

| No | Request | Status Code | Hasil Pengujian |
| :--- | :--- | :---: | :--- |
| 1 | `GET /api/projects` | `200 OK` | Daftar proyek tampil dalam kunci `data` |
| 2 | `GET /api/projects/1` | `200 OK` | Menampilkan satu data proyek |
| 3 | `GET /api/projects/9999` | `404 Not Found` | Mengembalikan pesan error JSON |
| 4 | `POST /api/projects` (body valid) | `201 Created` | Data baru tersimpan beserta `id` |
| 5 | `POST /api/projects` (body tidak valid) | `422 Unprocessable` | Pesan error validasi JSON per field |
| 6 | `PUT /api/projects/{id}` | `200 OK` | Field `status` berhasil diperbarui |
| 7 | `DELETE /api/projects/{id}` | `204 No Content` | Data terhapus tanpa body |
| 8 | `GET /api/projects?search=SHARKS` | `200 OK` | Menampilkan proyek yang cocok |
| 9 | `GET /api/skills` & `?search=Laravel` | `200 OK` | Endpoint opsional berjalan sesuai pola |

**Screenshot Checkpoint 2 (200, 404, 422):**

![Checkpoint 2 API 200 404 422](docs/screenshots/03-api-checkpoint2-200-404-422.png)

**Screenshot Pengujian CRUD (201, 200, 204), Pencarian `?search=`, dan `Skill` API:**

![API CRUD dan Search](docs/screenshots/04-api-crud-search.png)

**Automated Test (`php artisan test`):**
Seluruh 21 test case (146 assertions) pada `PortfolioTest`, `AdminControlPanelTest`, dan `ApiPraktikumTest` lulus (`passed`).

---

## 5. Kesimpulan

1. Integrasi API pihak ketiga (Open-Meteo dan Wilayah Indonesia) berhasil diterapkan pada halaman beranda (`/`) dan form pesanan (`/pesan`, `/pesan/kota/{id}`) dengan mekanisme timeout dan fallback saat jaringan terputus.
2. Lima endpoint REST API (`index`, `store`, `show`, `update`, `destroy`) beserta fitur pencarian `?search=` berhasil dibangun pada `ProjectApiController` dan `SkillApiController` menggunakan `JsonResource` dan status code HTTP yang sesuai.
3. Seluruh endpoint telah terdokumentasi di [`postman/porto-ziyan-api.postman_collection.json`](postman/porto-ziyan-api.postman_collection.json) dan terverifikasi melalui pengujian otomatis (`php artisan test`).
