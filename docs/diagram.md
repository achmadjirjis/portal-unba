# Diagram Sistem — Portal UNBA

Diagram ditulis dalam Mermaid (tampil otomatis di GitHub). Versi gambar ada di `docs/diagram/`.

## 1. Arsitektur dan deployment

```mermaid
flowchart LR
    U[Pengunjung / Admin / Editor<br/>Browser 360–1366 px] -->|HTTPS| V[Vercel<br/>runtime vercel-php · PHP 8.4]
    V --> A[api/index.php<br/>→ public/index.php]
    A --> L[Laravel 13<br/>Route · Middleware · Controller · Blade]
    L -->|PDO pgsql · Session pooler :5432 · SSL| DB[(Supabase PostgreSQL)]
    L -->|S3 API · disk supabase| ST[(Supabase Storage<br/>bucket: uploads)]
    U -->|gambar publik| ST
    G[GitHub repo] -->|push = deploy otomatis| V
    subgraph Lokal
        D[Laptop: Laravel + MySQL<br/>OpenCode · Antigravity · Stitch MCP]
    end
    D -->|git push| G
    D -->|migrate --seed --env=production| DB
```

## 2. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ ACADEMIC_EVENTS : membuat
    USERS ||--o{ NEWS : menulis
    USERS ||--o{ ANNOUNCEMENTS : menulis

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | editor"
    }
    ACADEMIC_EVENTS {
        bigint id PK
        string title
        string slug UK
        string category "perkuliahan|ujian|registrasi|libur|wisuda|kegiatan"
        string semester "ganjil|genap|pendek"
        string academic_year "2026/2027"
        date start_date
        date end_date "nullable"
        string location
        text description
        boolean is_published
        bigint user_id FK
    }
    NEWS {
        bigint id PK
        string title
        string slug UK
        string excerpt
        text body
        string image_path
        boolean is_published
        timestamp published_at
        bigint user_id FK
    }
    ANNOUNCEMENTS {
        bigint id PK
        string title
        string slug UK
        text body
        boolean is_important
        boolean is_published
        timestamp published_at
        bigint user_id FK
    }
    STUDY_PROGRAMS {
        bigint id PK
        string name
        string slug UK
        string degree "D3|D4|S1|S2|S3"
        string faculty
        string accreditation
        string head_name
        string image_path
    }
    FACILITIES {
        bigint id PK
        string name
        string slug UK
        text description
        string image_path
        int sort_order
    }
    SETTINGS {
        bigint id PK
        string key UK
        text value
    }
```

## 3. Alur filter kalender akademik (modul khusus)

```mermaid
flowchart TD
    S([GET /kalender-akademik?tahun&semester&kategori]) --> P[currentPeriod: tahun & semester berjalan]
    P --> T{tahun valid?}
    T -- tidak --> T2[pakai tahun berjalan]
    T -- ya --> SM
    T2 --> SM{semester valid?<br/>ganjil/genap/pendek/semua}
    SM -- tidak --> SM2[pakai semester berjalan]
    SM -- ya --> Q
    SM2 --> Q[query: published + filter tahun, semester]
    Q --> C[hitung jumlah per kategori]
    Q --> K{kategori dipilih?}
    K -- ya --> K2[where category]
    K -- tidak --> O
    K2 --> O[orderBy start_date → paginate 12 → withQueryString]
    O --> GR[kelompokkan per bulan]
    GR --> V([Blade: tab semester, ringkasan, daftar + Alpine x-collapse])
```

## 4. Hak akses peran

```mermaid
flowchart LR
    R[Request /admin/...] --> AU{auth?}
    AU -- belum login --> LG[redirect /login]
    AU -- login --> M{modul}
    M -->|academic-events · news · announcements| E{role:admin,editor}
    M -->|study-programs · facilities · settings · users| AD{role:admin}
    E -->|admin / editor| OK1[200 OK]
    AD -->|admin| OK2[200 OK]
    AD -->|editor| F[403 Akses ditolak]
```
