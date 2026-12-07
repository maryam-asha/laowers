# Lawyers Website Backend

Laravel 10 API for a multilingual (AR / EN / TR) lawyers website: posts, members, laws, Q&A, settings, and admin panel.

Auth uses **Laravel Passport** (Admin + User guards). End users sign in with **Google OAuth**.

---

## Requirements

- PHP **8.1+**
- Composer
- MySQL **8+** (or MariaDB)
- Node.js + npm (optional, only for Vite assets)
- OpenSSL / PHP extensions: `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`

---

## How to run

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Environment

```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env` and set the database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laowers
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the MySQL database first (example name: `laowers`).

Optional Google login (user auth):

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://localhost:8000/api/user/google/callback
```

### 3. Passport + storage + migrate

```bash
php artisan migrate
php artisan passport:install
php artisan storage:link
php artisan db:seed
```

Seed notes:

- `PermissionSeeder` runs by default (admin permissions).
- To create a default admin and settings, enable these lines in `database/seeders/DatabaseSeeder.php`, then seed again:

```php
$this->call(AdminSeeder::class);
$this->call(SettingSeeder::class);
```

Default admin (from `AdminSeeder`):

| Field    | Value             |
|----------|-------------------|
| email    | `admin@gmail.com` |
| password | `password`        |

### 4. Start the server

```bash
php artisan serve
```

API base URL: `http://127.0.0.1:8000`

Optional frontend assets:

```bash
npm install
npm run dev
```

### Auth header

Protected routes need:

```http
Authorization: Bearer {access_token}
```

- Admin login: `POST /api/admin/login`
- User login: Google → `GET /google` then callback `GET /api/user/google/callback`

---

## Route map (routers)

Routes are registered in `app/Providers/RouteServiceProvider.php`:

| File               | Prefix         | Purpose              |
|--------------------|----------------|----------------------|
| `routes/api.php`   | `/api`         | Generic API          |
| `routes/admin.php` | `/api/admin`   | Admin dashboard API  |
| `routes/user.php`  | `/api/user`    | Public + user API    |
| `routes/web.php`   | `/`            | Google redirect      |

---

### Admin API — `/api/admin`

#### Public

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/login` | Admin login |

#### Auth: `auth:Admin` + `scope:Admin`

**Categories**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_category` | Create |
| POST | `/update_one_category/{id}` | Update |
| POST | `/close_open_category/{id}` | Toggle open |
| DELETE | `/delete_one_category/{id}` | Delete |
| GET | `/get_categories` | List |
| GET | `/get_one_category/{id}` | Show |

**Posts**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_post` | Create |
| POST | `/update_one_post/{id}` | Update |
| POST | `/close_open_post/{id}` | Toggle open |
| DELETE | `/delete_one_post/{id}` | Delete |
| GET | `/get_posts` | List (paginated) |
| GET | `/get_one_post/{id}` | Show |
| GET | `/get_post_comments/{id}` | Post comments |
| GET | `/get_locations` | Locations list |

**Settings**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_setting` | Create |
| POST | `/update_logo` | Update logo |
| POST | `/update_about_us` | Update about us |
| POST | `/update_short_about_us` | Update short about |
| GET | `/get_settings` | List |
| DELETE | `/delete_setting/{id}` | Delete |

**Comments**

| Method | Endpoint | Action |
|--------|----------|--------|
| DELETE | `/delete_post_comment/{id}` | Delete comment |

**Members**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_member` | Create |
| POST | `/update_one_member/{id}` | Update |
| DELETE | `/delete_one_member/{id}` | Delete |
| GET | `/get_members` | List (paginated) |
| GET | `/get_one_member/{id}` | Show |
| POST | `/close_open_member/{id}` | Toggle open |
| GET | `/get_positions` | Positions list |

`create_member` accepts `type`: `member` (default), `council` (عضو مجلس), `committee` (عضو لجنة).

Level is multilingual: `level_ar`, `level_en`, `level_tr`.

Council member also needs `council_id`. `member_at` must fall inside that council’s `start_date` / `end_date`. `status` is `current` (حالي) while the council period includes today, and `former` (سابق) after it ends.

List filters: `type`, `status` (`current`|`former`), `council_id`.

**Councils** (same permission as members)

Council name is optional (auto label from dates). Create requires president + secretary from existing members; extra members optional now or later.

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_council` | Create: `start_date`, `end_date`, `president_id`, `secretary_id`, optional `member_ids[]` |
| POST | `/update_one_council/{id}` | Update dates / optionally attach president, secretary, members |
| POST | `/assign_council_members/{id}` | Attach existing members later: `members:[{member_id, position_id?}]` |
| POST | `/detach_council_member/{id}` | Detach member: `member_id` |
| POST | `/close_open_council/{id}` | Toggle open |
| DELETE | `/delete_one_council/{id}` | Delete (blocked while members exist) |
| GET | `/get_councils` | List (paginated). Filter `period=current\|former` |
| GET | `/get_one_council/{id}` | Show with members, president, secretary |

**Laws**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_law` | Create |
| POST | `/update_one_law/{id}` | Update |
| POST | `/close_open_law/{id}` | Toggle open |
| DELETE | `/delete_one_law/{id}` | Delete |
| GET | `/get_laws` | List (paginated) |
| GET | `/get_one_law/{id}` | Show |

**Questions**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/create_question` | Create |
| POST | `/close_open_question/{id}` | Toggle open |
| DELETE | `/delete_one_question/{id}` | Delete |
| GET | `/get_questions` | List (paginated) |

**Sub-admins**

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/logout` | Logout |
| POST | `/create_sub_admin` | Create sub-admin |
| POST | `/update_one_sub_admin/{id}` | Update |
| POST | `/close_open_sub_admin/{id}` | Toggle open |
| DELETE | `/delete_one_sub_admin/{id}` | Delete |
| GET | `/get_sub_admins` | List |
| GET | `/get_one_sub_admin/{id}` | Show |
| GET | `/get_sub_admin_permissions/{id}` | Get permissions |
| POST | `/update_sub_admin_permissions/{id}` | Update permissions |

**Notes / Permissions / Users**

| Method | Endpoint | Action |
|--------|----------|--------|
| GET | `/get_all_notes` | Notes (paginated) |
| GET | `/get_all_permissions` | Permissions list |
| GET | `/get_users` | Users (paginated) |
| DELETE | `/delete_one_user/{id}` | Delete user |
| POST | `/close_open_user/{id}` | Toggle user open |

---

### User API — `/api/user`

#### Public (no auth)

| Method | Endpoint | Action |
|--------|----------|--------|
| GET | `/get_categories` | Categories |
| GET | `/get_posts` | Posts (paginated) |
| GET | `/get_one_post/{id}` | Post detail |
| GET | `/get_post_comments/{id}` | Comments |
| GET | `/get_members` | Members |
| GET | `/get_one_member/{id}` | Member detail |
| GET | `/get_councils` | Public councils (open only). Filters: `period=current\|former`, `from_date`, `to_date`, `sort=desc\|asc`. Header `perPage=0` returns all |
| GET | `/get_one_council/{id}` | Council details with members + positions (newest/role ordered) |
| GET | `/get_laws` | Laws |
| GET | `/get_one_law/{id}` | Law detail |
| GET | `/get_settings` | Site settings |
| GET | `/search` | Search |
| GET | `/google/callback` | Google OAuth callback |
| POST | `/create_question` | Create question |
| POST | `/close_open_question/{id}` | Toggle question |
| DELETE | `/delete_one_question/{id}` | Delete question |

#### Auth: `auth:User` + `scope:User`

| Method | Endpoint | Action |
|--------|----------|--------|
| POST | `/logout` | Logout |
| POST | `/create_comment` | Add comment |
| POST | `/create_note` | Contact note |
| POST | `/create_user_answer` | Submit Q&A answer |
| GET | `/get_questions` | Questions list |

#### Web (Google start)

| Method | Endpoint | Action |
|--------|----------|--------|
| GET | `/google` | Redirect to Google login |

---

## Database

Connection: **MySQL** via `.env` (`DB_*`).

Schema is defined in `database/migrations/`.

### Tables overview

| Table | Purpose |
|-------|---------|
| `users` | End users (Google login) |
| `admins` | Admins / sub-admins |
| `categories` | Post categories (AR/EN/TR) |
| `locations` | Post locations |
| `posts` | Articles / news |
| `post_categories` | Post ↔ category |
| `media` | Post media files |
| `comments` | User comments on posts |
| `positions` | Member job titles |
| `councils` | Syndicate councils (`start_date`, `end_date`) |
| `members` | Members. `type`: `member`, `council`, `committee`. Council members have `council_id` and `status` (`current` / `former`) |
| `laws` | Law documents + file |
| `questions` | Q&A questions |
| `answers` | Answers for questions |
| `user_answers` | User selected answers |
| `notes` | User contact notes |
| `settings` | Site settings (logo, about…) |
| `permissions` / `roles` / pivots | Spatie permissions |
| `oauth_*` | Passport tokens (after `passport:install`) |
| `personal_access_tokens` | Sanctum (scaffold) |
| `password_reset_tokens` | Password resets |
| `failed_jobs` | Failed queue jobs |

### Main relations

```
locations 1───* posts *───* categories  (via post_categories)
posts 1───* media
posts 1───* comments *───1 users

positions 1───* members
councils 1───* members   (type = council)

questions 1───* answers
users *───* questions/answers  (via user_answers)

users 1───* notes
```

### Multilingual fields

Many content tables store three locales:

- `*_ar` — Arabic  
- `*_en` — English  
- `*_tr` — Turkish  

Examples: `name_ar/en/tr`, `title_ar/en/tr`, `description_ar/en/tr`.

### Soft deletes

Used on: `admins`, `categories`, `posts`, `comments`, `media`, `post_categories`, `members`, `councils`, `laws`, `questions`, `answers`, `settings`.

### Seeders (`database/seeders/`)

| Seeder | What it creates |
|--------|-----------------|
| `PermissionSeeder` | Admin permissions matching frontend: `User`, `Member`, `Post`, `Category`, `Law`, `Question`, `Admin`, `Note`, `Setting` |
| `AdminSeeder` | `admin@gmail.com` / `password` with **all** permissions |
| `SettingSeeder` | logo + about_us / short_about_us AR/EN/TR |
| `LocationSeeder` | Cities / locations |
| `CategorySeeder` | Post categories |
| `PositionSeeder` | Member positions |
| `CouncilSeeder` | Current + former bar councils |
| `MemberSeeder` | Regular, committee, current, and former council members |
| `PostSeeder` | Sample posts + categories + media |
| `LawSeeder` | Sample laws |
| `QuestionSeeder` | Sample questions + answers |
| `UserSeeder` | Demo users |
| `CommentSeeder` / `NoteSeeder` | Sample comment and note |

Run all seed data:

```bash
php artisan db:seed
```

---

## Project structure (short)

```
app/
  Http/Controllers/   # Admin, Auth, Category, Post, Law, Member, …
  Models/             # Eloquent models
  Providers/          # RouteServiceProvider loads route files
database/
  migrations/         # Schema
  seeders/            # Permissions, admin, settings
routes/
  admin.php           # /api/admin/*
  user.php            # /api/user/*
  api.php             # /api/*
  web.php             # /google
```

---

## Useful artisan commands

```bash
php artisan serve
php artisan migrate
php artisan migrate:fresh --seed
php artisan passport:install
php artisan route:list
php artisan storage:link
```

List all routes:

```bash
php artisan route:list --path=api
```

---

## Stack

- Laravel 10  
- Laravel Passport (Admin / User API tokens)  
- Laravel Socialite (Google)  
- Spatie Laravel Permission  
- Propaganistas Laravel Phone  
