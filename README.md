# 🎬 MediaGrabber

<p align="center">
  <strong>High-Performance Social Video &amp; Audio Downloader</strong><br>
  Built with Laravel 12, yt-dlp, FFmpeg, Tailwind CSS, and Docker.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/yt--dlp-Latest-red?style=for-the-badge&logo=youtube&logoColor=white" alt="yt-dlp">
  <img src="https://img.shields.io/badge/FFmpeg-Muxing-007808?style=for-the-badge&logo=ffmpeg&logoColor=white" alt="FFmpeg">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Ready">
</p>

---

## 🌟 Key Features

### 1. ⚡ Non-Blocking Asynchronous Background Pipeline
- **Zero Server Stalls**: Download requests dispatch detached background Artisan workers (`php artisan app:process-download {id}`) immediately, whether served via `php artisan serve`, Apache, or PHP-FPM (`PHP_BINDIR` CLI resolution).
- Multiple concurrent users and live progress polling remain responsive without blocking HTTP worker threads.

### 2. 📊 Live Progress & Transfer Speed Tracker
- Real-time percentage (`0%` → `100%`), live network speed (`MiB/s`), download stages (`initializing`, `downloading`, `transcoding`, `completed`), and monotonic progress protection that never slips backwards.

### 3. 🛡️ YouTube 403 Bypass, Cookies & JavaScript Challenge Solver
- Injects native **Node.js** and **Deno** runtimes into the child execution `PATH` to solve YouTube's modern JavaScript `n-sig` challenge.
- Multi-client fallback sequence (`web,web_embedded,android` for video and `web_creator,mweb,web,android` for audio) when running unauthenticated, and automatic cookie-compatible client selection when cookies are configured.
- Optional **cookies** (`YT_DLP_COOKIES_B64`, `YT_DLP_COOKIES`, `YT_DLP_COOKIES_PATH`) and **proxy** (`YT_DLP_PROXY`) support via `App\Support\YtDlpOptions` to handle cloud/datacenter IP bot checks.
- Fresh session isolation (`--no-cache-dir`) prevents signature expiration across rapid back-to-back downloads.

### 4. 🚀 IDM & Multi-Segment Download Manager Support
- Direct binary file streaming with `Accept-Ranges: bytes` headers ensures Internet Download Manager (IDM), Free Download Manager (FDM), and browser download managers download smoothly without session expiration or probe disconnects.
- Automated background garbage collection cleans temporary files older than 30 minutes.

### 5. 🎚️ Multi-Resolution Video & High-Bitrate Audio
- **Video (MP4)**: Best available or selectable resolutions (`1080p`, `720p`, `480p`, `360p`) with audio track muxing and embedded metadata via FFmpeg (`--embed-metadata`).
- **Audio (MP3)**: Selectable bitrates up to 320kbps (`320k`, `256k`, `192k`, `128k`, `64k`) with automatic **HD Cover Art** embedding (`--embed-thumbnail` / `ID3v2 APIC`) and Artist/Title/Album ID3 metadata tags (`--embed-metadata`).

### 6. 🛠️ Extra Media Utilities
- **HD Thumbnail Downloader**: One-click extraction of the highest-resolution cover image (`.JPG` / `.WebP`) with custom filename support.
- **Subtitles & Captions Extractor**: Interactive language track selector for official and auto-generated captions, downloadable as `.SRT` or `.VTT`.

### 7. 🕒 Recent Downloads History Tray
- **Format-Segregated Records**: Video and Audio downloads of the same media link are preserved as separate distinct entries.
- **Category Filter Tabs**: Switch between **All**, **Videos**, and **Audios** with real-time counters.
- **Metadata Cards**: Displays high-res thumbnail preview rectangle, platform badge (YouTube, TikTok, Instagram, Twitter/X, Facebook, Reddit, SoundCloud, Vimeo), duration timestamp, quality pill, and relative time (`Just now`, `5m ago`).
- **One-Click Actions**: "Download Again" (prefills form and scrolls to top), "Copy URL" (with animated toast), and "Remove".

---

## 📋 System Requirements

| Dependency | Minimum Version | Notes |
| :--- | :--- | :--- |
| **PHP** | `^8.2` | With `pdo_sqlite`, `mbstring`, `xml`, `zip`, `bcmath`, `curl`, `fileinfo`, `openssl` |
| **Composer** | `^2.0` | PHP dependency management |
| **Node.js** or **Deno** | Node `^18.0` / Deno `^1.30` | Required for frontend asset builds & `yt-dlp` JavaScript `n-challenge` solving |
| **yt-dlp** | Latest | Installed globally in `PATH`, WinGet Links, `/usr/local/bin`, or via `YT_DLP_PATH` |
| **FFmpeg & FFprobe** | `^5.0` | Required for video/audio muxing, MP3 transcoding, and cover art embedding |

---

## 🚀 Quick Start Guide (Local)

### 1. Clone & Install Dependencies
```bash
git clone https://github.com/JrUchsas/MediaGrabber.git
cd MediaGrabber

# Install PHP dependencies
composer install

# Install Frontend dependencies
npm install
```

### 2. Environment & Database Configuration
```bash
cp .env.example .env
php artisan key:generate

# Create SQLite database (if needed) and run migrations for sessions/cache/jobs
php artisan migrate
```

Ensure `yt-dlp` and `ffmpeg` are reachable in your system `PATH` (or WinGet / `/usr/local/bin`), or configure custom paths in `.env`:

```env
YT_DLP_PATH=/usr/local/bin/yt-dlp
FFMPEG_PATH=/usr/bin
```

### 3. Build Assets & Start Server
```bash
# Build frontend assets
npm run build

# Start Laravel development server
php artisan serve
```

> Or run the combined dev stack (server, queue listener, and Vite hot reload) with `composer run dev`.

Visit [`http://127.0.0.1:8000`](http://127.0.0.1:8000) in your web browser.

---

## 🐳 Docker & Render Deployment

MediaGrabber ships with a production multi-stage [`Dockerfile`](Dockerfile), startup script [`docker/start.sh`](docker/start.sh), and Render Blueprint [`render.yaml`](render.yaml) bundled with **PHP 8.2 + Apache**, **Node.js 22**, **FFmpeg**, **Python 3**, **yt-dlp**, and **SQLite**. Proxy headers are trusted via `$middleware->trustProxies(at: '*')` in `bootstrap/app.php`.

### Run Locally with Docker
```bash
docker build -t mediagrabber .
docker run --rm -p 10000:10000 -e APP_KEY="base64:$(openssl rand -base64 32)" mediagrabber
```
Then open [`http://localhost:10000`](http://localhost:10000).

### Deploy on Render
1. Push this repository to GitHub.
2. In the Render Dashboard, create a **New → Blueprint** (or **New → Web Service** using **Docker** on the **Free** plan) pointing to this repository.
3. Render reads [`render.yaml`](render.yaml), builds the `Dockerfile`, exposes port `10000`, and monitors `/up` for health checks (no external database service is required; SQLite runs inside the container).
4. Set a persistent `APP_KEY` environment variable in Render's service settings (generate with `php artisan key:generate --show`; if omitted, `docker/start.sh` generates an ephemeral key on boot).
5. *(Required for YouTube on cloud IPs)* Cloud/datacenter IPs (including Render) are commonly flagged by YouTube's `"Sign in to confirm you're not a bot"` check. To authenticate `yt-dlp` on Render:
   - Export `cookies.txt` from a **secondary/throwaway** Google account (do not use your main account).
   - Base64-encode it:
     - PowerShell: `[Convert]::ToBase64String([IO.File]::ReadAllBytes("cookies.txt"))`
     - macOS/Linux: `base64 -w 0 cookies.txt`
   - Set `YT_DLP_COOKIES_B64` in Render's **Environment** variables (or configure `YT_DLP_PROXY` if routing through a residential proxy).

### Environment Variables Reference

| Variable | Purpose | Default / Example |
| :--- | :--- | :--- |
| `APP_KEY` | Laravel encryption key | `base64:...` |
| `APP_URL` | Public site URL | `https://your-app.onrender.com` |
| `YT_DLP_PATH` | Path to `yt-dlp` binary | `/usr/local/bin/yt-dlp` |
| `FFMPEG_PATH` | Directory containing `ffmpeg` & `ffprobe` | `/usr/bin` |
| `YT_DLP_COOKIES_B64` | Base64-encoded Netscape `cookies.txt` | *(optional)* |
| `YT_DLP_COOKIES` | Inline `cookies.txt` content | *(optional)* |
| `YT_DLP_COOKIES_PATH` | Local path to a `cookies.txt` file | *(optional)* |
| `YT_DLP_PROXY` | HTTP/SOCKS5 proxy URL for `yt-dlp` | *(optional)* |

---

## 🏗️ Architecture & Request Flow

```
[ User Browser ]
       │
       ├─► 1. POST /info (AJAX Preview) ──────────► [ DownloaderController@info ] ──► (yt-dlp --dump-single-json)
       │
       ├─► 2. POST /download (Start Download) ─────► [ DownloaderController@download ]
       │                                                      │
       │                                                      ├─► Dispatches Detached Background Worker:
       │                                                      │   `php artisan app:process-download {id}`
       │                                                      ▼
       ├─► 3. GET /progress/{id} (Polling) ───────► [ DownloaderController@progress ] ◄── [ Cache (download_progress_{id}) ]
       │                                                                                             ▲
       │                                                                                             │ (Streams live %)
       │                                                                                             ▼
       ├─► 4. GET /download/file/{id} ────────────► [ DownloaderController@file ] ◄────────── [ Temp Storage ]
       │
       ├─► 5. POST /download/thumbnail ───────────► [ DownloaderController@downloadThumbnail ]
       │
       └─► 6. POST /download/subtitles ───────────► [ DownloaderController@downloadSubtitles ]
```

---

## 🧪 Testing & Code Quality

MediaGrabber includes a **Pest** test suite covering UI rendering, validation, format restrictions, info fetching, background processing, progress caching, and range requests:

```bash
# Run tests
php artisan test

# Run tests in compact mode
php artisan test --compact

# Code styling via Laravel Pint
vendor/bin/pint
```

---

## 🔒 Legal Disclaimer

MediaGrabber is developed strictly for educational, personal, and archival purposes. Please respect copyright laws and the terms of service of any third-party media platforms.
