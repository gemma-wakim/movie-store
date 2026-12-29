# Movie Streaming Website

A movie streaming web application built with **Laravel 7**. Visitors can browse and watch movies in multiple qualities, and admins manage the whole catalog from a dashboard. Uploaded videos are converted to **HLS** in a background queue job using FFmpeg.

## Features

### Website
- Home page with latest and top-rated movies
- Movie page with an HLS video player (Playerjs) and quality selection
- Browse by genre and country
- Pages for actors, directors and writers
- Live search (AJAX)
- Ratings, favorites, comments and replies
- Comment reporting
- Movie download and social media sharing
- Registration and login

### Admin dashboard
- Statistics overview
- Movie upload with a progress bar for both upload and processing
- CRUD for movies, genres, countries, actors, directors, writers and users
- Ban and unban users
- Review reported comments
- Role-based access control (Laratrust)

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 7.2.5+, Laravel 7 |
| Database | MySQL |
| Frontend | Blade, Bootstrap, jQuery |
| Video processing | FFmpeg, `pbmedia/laravel-ffmpeg` |
| Images | Intervention Image |
| Roles and permissions | `santigarcor/laratrust` |
| Ratings | `willvincent/laravel-rateable` |
| Sharing | `jorenvanhocht/laravel-share` |

## How video processing works

1. The admin uploads a video file.
2. A `StreamMovie` job is pushed to the queue.
3. FFmpeg converts the video to HLS with 10-second segments at three bitrates (100, 250 and 500 kbps).
4. The job updates the progress percentage, which the dashboard displays.
5. The player streams the generated `.m3u8` playlists.

## Installation

### Requirements
- PHP 7.2.5 or a later 7.x version, with the GD or Imagick extension
- Composer
- MySQL
- Node.js and npm
- FFmpeg and FFprobe

### Steps

```bash
git clone <repository-url>
cd <project-folder>

composer install
npm install && npm run dev

cp .env.example .env
php artisan key:generate
```

Create a MySQL database, then update `.env`:

```env
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

QUEUE_CONNECTION=database

# Only needed if FFmpeg is not in your system PATH
FFMPEG_BINARIES=/path/to/ffmpeg
FFPROBE_BINARIES=/path/to/ffprobe
```

Then run:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

In a second terminal, start the queue worker:

```bash
php artisan queue:work --timeout=3600
```

The app runs at `http://localhost:8000`, and the dashboard at `http://localhost:8000/admin/dashboard`.

> For large videos, increase `upload_max_filesize` and `post_max_size` in `php.ini`, and set `retry_after` in `config/queue.php` higher than the longest processing time.

## Demo accounts

Created by the seeder, for local development only:

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@movies.com` | `admin` |
| User | `user@movies.com` | `user` |

The seeded movies are sample data with placeholder descriptions. Their posters and video files must exist under `storage/app/public` to display and play.
