# EdTech - Language Quiz

Language Quiz is a full-stack MVP to generate and manage English exams (Reading, Grammar, Listening) with AI-assisted content generation, PDF export, and audio assets.

## Stack
- Backend: Laravel (API, jobs, DB)
- AI service: FastAPI (exam + TTS)
- Frontend: Vite + Vue
- Infra: Postgres, Redis, Nginx, Docker

## Services
- backend-web (Nginx) -> Laravel API
- backend-fpm (PHP-FPM)
- worker (queue worker)
- ai-service (FastAPI)
- frontend (Vite dev server)
- postgres, redis

## Local setup
1) Copy env files and update keys/URLs as needed.
```
cp .env.example .env
cp backend/.env.example backend/.env
cp ai-service/.env.example ai-service/.env
cp frontend/.env.example frontend/.env
```

2) Start containers (example, adjust to your compose setup).
```
docker compose up -d
```

3) Install backend deps and run migrations.
```
docker exec edtech-backend-fpm sh -lc 'cd /var/www && composer install'
docker exec edtech-backend-fpm sh -lc 'cd /var/www && php artisan migrate'
```

4) Create storage link and permissions (PDF export needs write access).
```
docker exec edtech-backend-fpm sh -lc 'php artisan storage:link'
docker exec edtech-backend-fpm sh -lc 'mkdir -p /var/www/storage/fonts /var/www/storage/app/public/exams'
docker exec edtech-backend-fpm sh -lc 'chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache'
```

5) Install AI service deps.
```
docker exec edtech-ai sh -lc 'pip install -r /app/requirements.txt'
```

6) Install frontend deps and run dev server (if not already running).
```
docker exec edtech-frontend sh -lc 'cd /app && npm install'
```

## Key URLs
- Frontend: http://localhost:5173
- Backend API: http://localhost/api
- AI service: http://localhost:8000

## Notes
- The AI service uses `LLM_API_KEY` (or `OPENAI_API_KEY`) for OpenAI requests.
- PDF export writes to `storage/app/public/exams` and serves via `/storage`.

## Attribution
This project was developed by AI.
