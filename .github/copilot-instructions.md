# Copilot Instructions — Review Insights API

Propósito: dar a agentes de IA instrucciones concretas para ser productivos rápidamente en este repo Laravel (análisis de reviews con Gemini).

1) Primeros pasos (rápido)
- Levantar entorno: `./vendor/bin/sail up -d`
- Migrar y seed: `./vendor/bin/sail artisan migrate --seed`
- Instalar JS: `npm install` y desarrollo: `npm run dev`
- Ejecutar tests: `./vendor/bin/pest`

2) Arquitectura esencial (resumen)
- Backend: Laravel 12 + PHP 8.2, PostgreSQL, Redis (cache/queues).
- IA: `google-gemini-php/laravel` (facade `Gemini::`) usado a través de un wrapper: `app/Services/GeminiService.php`.
- Agentes en `app/Agents/`: `ReviewCollector`, `EmbeddingGenerator`, `InsightEvaluator` (leer `docs/Agents.MD`).
- Jobs asíncronos: `app/Jobs/GenerateEmbeddingJob.php`, `GenerateInsightJob.php`.

3) Workflows críticos y comandos útiles
- Desarrollo local: `./vendor/bin/sail up -d` → `./vendor/bin/sail artisan serve` (si hace falta).
- Worker de colas: `./vendor/bin/sail artisan queue:work --tries=3`
- Regenerar embeddings (endpoint): `POST /v1/embeddings/regenerate` o jobs via `GenerateEmbeddingJob`.
- Tests unitarios/feature: `./vendor/bin/pest --filter NameOfTest`.

4) Convenciones del proyecto (específicas)
- Rutas API: versionadas en `routes/api.php` bajo `/v1/` y endpoints públicos en `/v1/public/*`.
- Requests: usar `FormRequest` en `app/Http/Requests/Api/V1/`.
- Responses: usar `API Resources` en `app/Http/Resources/Api/V1/`.
- Lógica: poner orquestación en `app/Services/` y agentes en `app/Agents/` (Controllers deben ser thin).
- Validación de negocio: seguir `docs/BUSINESS_RULES.MD` (BR-XXX-XXX).

5) Integraciones y patrones de comunicación
- Gemini: use `Gemini::embeddingModel('text-embedding-004')` y `Gemini::generativeModel('gemini-2.0-flash')` desde `GeminiService`.
- Semantic search: `app/Services/SemanticSearchService.php` — genera embedding de query y realiza búsqueda por similitud (cosine).
- Cache: embeddings e insights cacheados (driver recomendado: Redis). Config en `config/agents.php`.

6) Testing y mocking específico
- Mockear Gemini en tests con `Gemini::fake()` (proveído por el paquete).
- Factories en `database/factories/` para crear `Review`, `Embedding`, `Insight`.
- Tests relevantes en `tests/Feature/Api/V1/` y `tests/Unit/Agents/`.

7) Errores y retries
- Gemini API: retry con backoff exponencial en `GeminiService`.
- Jobs: manejar reintentos y fallos en `queue` (usar `--tries` y monitorear `failed_jobs`).

8) Archivos clave para revisar al empezar
- `docs/ARCHITECTURE.MD`, `docs/Agents.MD`, `docs/BUSINESS_RULES.MD`, `docs/AGENT_PROMPT_TEMPLATE.MD`
- Código: `app/Agents/EmbeddingGenerator.php`, `app/Services/GeminiService.php`, `app/Jobs/GenerateEmbeddingJob.php`, `routes/api.php`, `config/agents.php`.

9) Qué evitar o no asumir
- No asumir que todos los endpoints almacenan datos: `/v1/public/analyze` es síncrono y NO almacena en BD.
- No cambiar el proveedor directamente: usar el wrapper `GeminiService` para abstraer proveedor.

10) Preguntas de aclaración que deberías hacer al comenzar una tarea
- ¿La tarea debe ser síncrona (respuesta inmediata) o asíncrona (job queued)?
- ¿Debe persistirse el resultado en BD o solo retornarse al cliente? (p. ej. `/v1/public/analyze` vs `/v1/insights/generate`)

Si quieres, genero un pull request con este archivo y ajusto texto según feedback.
