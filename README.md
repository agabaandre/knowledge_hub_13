# Africa CDC Knowledge Hub — Laravel 13

Modular rebuild of the Knowledge Hub at `http://localhost/knowledge_hub/` using Laravel 13, Docker, event-driven modules, Tailwind CSS, and Vue 3 (CDN).

## Stack

- **Laravel 13** (PHP 8.4+)
- **Docker**: PHP-FPM 8.4, Nginx, Redis, Meilisearch, queue worker, scheduler
- **Database**: Existing MySQL `knowledge_hub` (schema preserved — no new migrations required for foundation)
- **Search**: Laravel Scout + Meilisearch
- **AI**: Laravel AI SDK (`laravel/ai`) — chunk, embed, vectorize via queue
- **Frontend**: Tailwind CSS CDN + Vue 3 CDN + Axios (no Vite/SPA build)

## Modular architecture

Inspired by [saeedvir/laravel-modular](https://github.com/saeedvir/laravel-modular) and Sevalla-style module boundaries. Upstream `saeedvir/laravel-modular` currently supports Laravel 11–12 only; this project uses a **compatible L13 modular bootstrap** (`app/Modular/`) with the same conventions (composer merge plugin, `modules/*/composer.json`, auto-discovered providers).

| Module | Responsibility |
|--------|----------------|
| **Admin** | Dashboard, AI model configuration UI |
| **Publications** | Publication CRUD, document upload events |
| **Search** | Hero search, faceted API, Scout integration |
| **Settings** | `setting` table repository, AI config persistence |
| **AI_Processing** | Listens for upload events → chunk + embed jobs |

Modules communicate via **contracts** (`app/Contracts/`) and **domain events** (`app/Events/`) — not direct cross-module calls.

### Event flow example

```
Publications: POST /publications/{id}/documents
    → PublicationDocumentUploaded
        → AI_Processing: VectorizePublicationDocument (queue)
            → Laravel AI Embeddings

Admin: PUT /admin/ai-settings
    → AiSettingsUpdateRequested
        → Settings: PersistAiSettings
            → SettingsUpdated
                → Search / AI_Processing: refresh cached config
```

## Quick start (Docker)

```bash
cp .env.example .env
docker compose up -d --build
```

Open: **http://localhost:8082/knowledge_hub/**

> Port **80** is often already used by Apache (e.g. Homebrew `http://localhost/knowledge_hub/`). Docker defaults to **8082** instead. Override with `APP_PORT=8083 docker compose up -d` if needed.

### Local MySQL (host)

Default `.env` connects to host MySQL:

```env
DB_HOST=127.0.0.1
DB_DATABASE=knowledge_hub
DB_USERNAME=root
DB_PASSWORD=password
APP_URL=http://localhost/knowledge_hub
```

Inside Docker, `DB_HOST=host.docker.internal` is set automatically.

## Layouts

| Layout | Use |
|--------|-----|
| `layouts/admin` | Sidebar + topbar admin panel |
| `layouts/search` | Hero search + faceted navigation |
| `layouts/minimal` | Technical reading / guidelines |
| `layouts/dashboard` | Logged-in user dashboard |

## Reusable UI components

- `components/ui/button-primary`
- `components/ui/button-secondary`
- `components/ui/lookup-field`
- `components/publications/search-card`
- `components/publications/detail-card`

## Enterprise optimisations

Docker PHP-FPM pool, OPcache, Redis cache/sessions/queues, and Nginx security headers follow the [wordpress_server_optimisation_enterprise](https://github.com/agabaandre/PHP_laravel_Codeigniter_wordpress_server_optimisation_enterprise) baseline.

## Key routes

| Route | Module |
|-------|--------|
| `/` | Home dashboard |
| `/records/search` | Search landing |
| `/publications` | Publications index |
| `/admin` | Admin dashboard |
| `/admin/ai-settings` | AI model configuration |

## Next steps

- Port remaining legacy admin features (storage management, federation, communities)
- Wire Laravel AI FileSearch / vector store to MySQL or pgvector
- Add auth middleware + Spatie permissions for admin routes
- Publish `saeedvir/laravel-modular` L13 support when available
