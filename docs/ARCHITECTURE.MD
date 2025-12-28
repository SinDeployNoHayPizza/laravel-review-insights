# Architecture - Review Insights API

## Descripción General

Este documento describe la arquitectura del sistema Review Insights API, un sistema basado en Laravel 12 que utiliza IA para analizar y clasificar reviews de usuarios.

---

## Stack Tecnológico

### Backend

- **Framework**: Laravel 12
- **Lenguaje**: PHP 8.2+
- **Base de Datos**: PostgreSQL 15+
- **Autenticación**: Laravel Sanctum (JWT tokens)
- **API**: Laravel API Package (instalado manualmente en v12)

### Herramientas de Desarrollo

- **Docker**: Laravel Sail
- **Code Quality**: GrumPHP (pre-commit hooks)
- **Testing**: PHPUnit
- **IDE Integration**: Laravel Boost (MCP)

### Gestión de Paquetes y Build

- **Gestor de Paquetes**: npm / npx
- **Build Tools**: npm scripts para compilación y optimización de assets
- **Node.js**: Requerido para herramientas de build y desarrollo

### Servicios de IA

- **Paquete**: [google-gemini-php/laravel](https://github.com/google-gemini-php/laravel)
- **Proveedor**: Google Gemini API
- **Modelos**:
  - Embeddings: `text-embedding-004`
  - Análisis: `gemini-2.0-flash`, `gemini-2.5-pro`, `gemini-1.5-pro`

---

## Estructura del Proyecto

```
review-insights/
├── app/
│   ├── Agents/                    # Agentes de IA
│   │   ├── ReviewCollector.php
│   │   ├── EmbeddingGenerator.php
│   │   └── InsightEvaluator.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── V1/
│   │   │   │   │   ├── AuthController.php
│   │   │   │   │   ├── ReviewController.php
│   │   │   │   │   ├── EmbeddingController.php
│   │   │   │   │   ├── InsightController.php
│   │   │   │   │   └── PublicAnalysisController.php
│   │   │   │   └── HealthController.php
│   │   │   └── ...
│   │   ├── Requests/
│   │   │   └── Api/V1/
│   │   │       ├── StoreReviewRequest.php
│   │   │       ├── SearchReviewRequest.php
│   │   │       └── ...
│   │   └── Resources/
│   │       └── Api/V1/
│   │           ├── ReviewResource.php
│   │           ├── InsightResource.php
│   │           └── ...
│   ├── Models/
│   │   ├── User.php
│   │   ├── Business.php
│   │   ├── Review.php
│   │   ├── Embedding.php
│   │   └── Insight.php
│   ├── Services/
│   │   ├── GeminiService.php          # Wrapper para Gemini Laravel
│   │   ├── SemanticSearchService.php
│   │   └── ...
│   ├── Jobs/
│   │   ├── GenerateEmbeddingJob.php
│   │   ├── GenerateInsightJob.php
│   │   └── ...
│   └── ...
├── config/
│   ├── agents.php                 # Configuración de agentes
│   ├── gemini.php                # Configuración de Gemini (del paquete)
│   └── ...
├── package.json                   # Configuración npm y scripts de build
├── vite.config.js                # Configuración de Vite (si se usa)
├── database/
│   ├── migrations/
│   ├── seeders/
│   │   ├── UserSeeder.php
│   │   ├── BusinessSeeder.php
│   │   └── ReviewSeeder.php
│   └── factories/
├── routes/
│   ├── api.php                    # Rutas API v1
│   └── ...
├── tests/
│   ├── Unit/
│   │   ├── Agents/
│   │   ├── Services/
│   │   └── Models/
│   ├── Feature/
│   │   ├── Api/
│   │   │   └── V1/
│   │   └── ...
│   └── ...
└── docs/                          # Documentación Vibe Engineering
    ├── Agents.MD
    ├── BUSINESS_RULES.MD
    ├── ARCHITECTURE.MD
    ├── EXECUTION_PLAN.MD
    └── TASK_*.MD                  # Archivos de tareas específicas
```

---

## Arquitectura de Capas

### 1. Capa de Presentación (Controllers)

- **Responsabilidad**: Manejar requests HTTP, validación, respuestas
- **Componentes**: Controllers, Form Requests, API Resources
- **Principios**: Thin controllers, lógica en servicios

### 2. Capa de Servicios

- **Responsabilidad**: Lógica de negocio, orquestación
- **Componentes**: Services, Agents
- **Principios**: Single Responsibility, Dependency Injection

### 3. Capa de Datos

- **Responsabilidad**: Acceso a datos, persistencia
- **Componentes**: Models, Eloquent, Migrations
- **Principios**: Active Record pattern, relaciones bien definidas

### 4. Capa de Infraestructura

- **Responsabilidad**: Integraciones externas, jobs, cache
- **Componentes**: Jobs, Services externos, Cache
- **Principios**: Abstracción de dependencias externas

---

## Modelos de Datos

### User

```php
- id (bigint)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string, hashed)
- created_at, updated_at
```

**Relaciones**:

- `hasMany(Business::class)`
- `hasMany(Review::class)` (a través de Business)

### Business

```php
- id (bigint)
- user_id (bigint, foreign)
- name (string)
- type (enum: electronics|hostel|delivery|other)
- description (text, nullable)
- created_at, updated_at
```

**Relaciones**:

- `belongsTo(User::class)`
- `hasMany(Review::class)`

### Review

```php
- id (bigint)
- business_id (bigint, foreign)
- text (text)
- rating (integer, 1-5)
- metadata (json, nullable) // fecha, autor, etc.
- processed_at (timestamp, nullable)
- created_at, updated_at
- deleted_at (timestamp, nullable) // soft delete
```

**Relaciones**:

- `belongsTo(Business::class)`
- `hasOne(Embedding::class)`
- `hasOne(Insight::class)`

### Embedding

```php
- id (bigint)
- review_id (bigint, foreign, unique)
- vector (array/json) // vector de embeddings
- model (string) // modelo usado
- provider (string) // proveedor de IA
- dimension (integer) // dimensión del vector
- created_at, updated_at
```

**Relaciones**:

- `belongsTo(Review::class)`

**Índices**:

- Índice en `review_id` (unique)
- Considerar índice GIN para búsqueda vectorial (PostgreSQL)

### Insight

```php
- id (bigint)
- review_id (bigint, foreign, unique)
- sentiment (json) // {label, score, confidence}
- themes (json) // array de temas
- summary (text)
- metrics (json) // {polarity, intensity}
- model (string)
- provider (string)
- created_at, updated_at
```

**Relaciones**:

- `belongsTo(Review::class)`

**Índices**:

- Índice en `review_id` (unique)
- Índice en `sentiment->label` (para filtros)

---

## Flujo de Datos

### Flujo de Creación de Review

```
1. Cliente → POST /v1/reviews
2. ReviewController → StoreReviewRequest (validación)
3. ReviewController → ReviewCollector Agent
4. ReviewCollector → Valida y almacena Review
5. ReviewCollector → Dispara GenerateEmbeddingJob (async)
6. GenerateEmbeddingJob → EmbeddingGenerator Agent
7. EmbeddingGenerator → GeminiService → Gemini::embeddingModel() → Genera embedding
8. EmbeddingGenerator → Almacena Embedding
9. (Opcional) GenerateInsightJob → InsightEvaluator Agent
10. Respuesta → ReviewResource → Cliente
```

### Flujo de Búsqueda Semántica

```
1. Cliente → POST /v1/reviews/search
2. ReviewController → SearchReviewRequest (validación)
3. ReviewController → SemanticSearchService
4. SemanticSearchService → GeminiService → Gemini::embeddingModel() → Genera embedding de query (cache si existe)
5. SemanticSearchService → Query PostgreSQL con cosine similarity
6. SemanticSearchService → Ordena por relevancia
7. Respuesta → ReviewResource (paginated) → Cliente
```

### Flujo de Análisis Público

```
1. Cliente → POST /v1/public/analyze
2. PublicAnalysisController → Validación básica
3. PublicAnalysisController → InsightEvaluator Agent (síncrono)
4. InsightEvaluator → GeminiService → Gemini::generativeModel() → Análisis de IA
5. Respuesta → JSON con insights → Cliente
   (NO se almacena en BD)
```

---

## Endpoints de la API

### Autenticación

- `POST /v1/auth/register` - Registro de usuario
- `POST /v1/auth/login` - Login (retorna token)
- `POST /v1/auth/logout` - Logout (invalida token)

### Reviews (Autenticado)

- `GET /v1/reviews` - Listar reviews (paginated, filtros)
- `POST /v1/reviews` - Crear review
- `GET /v1/reviews/{id}` - Obtener review específico
- `POST /v1/reviews/search` - Búsqueda semántica

### Embeddings (Autenticado)

- `GET /v1/embeddings` - Listar embeddings (paginated)
- `PUT /v1/embeddings/{id}` - Actualizar embedding
- `POST /v1/embeddings/regenerate` - Regenerar embeddings

### Insights (Autenticado)

- `GET /v1/insights` - Listar insights (paginated, filtros)
- `GET /v1/insights/{id}` - Obtener insight específico
- `POST /v1/insights/generate` - Generar insight (síncrono)
- `POST /v1/insights/generate/stream` - Generar insight (streaming)
- `GET /v1/insights/summary` - Resumen ejecutivo agregado

### Públicos

- `POST /v1/public/analyze` - Análisis de texto (síncrono, no almacena)
- `POST /v1/public/analyze/stream` - Análisis de texto (streaming, no almacena)

### Sistema

- `GET /v1/health` - Health check

---

## Integraciones Externas

### Google Gemini Laravel

- **Paquete**: `google-gemini-php/laravel`
- **Instalación**: `composer require google-gemini-php/laravel`
- **Facade**: `Gemini::` (disponible globalmente)
- **Operaciones**:
  - Generación de embeddings: `Gemini::embeddingModel('text-embedding-004')`
  - Análisis de texto: `Gemini::generativeModel('gemini-2.0-flash')`
  - Streaming: `->streamGenerateContent()`
- **Configuración**: Variables de entorno + `config/gemini.php` (generado por el paquete)

### Laravel Queues

- **Propósito**: Procesamiento asíncrono
- **Jobs**:
  - `GenerateEmbeddingJob`
  - `GenerateInsightJob`
- **Driver**: Redis o Database (configurable)

### Cache

- **Propósito**: Optimizar operaciones costosas
- **Uso**:
  - Cache de embeddings de textos idénticos
  - Cache de insights (TTL configurable)
  - Cache de resultados de búsqueda frecuentes
- **Driver**: Redis (recomendado) o File

---

## Seguridad

### Autenticación

- Laravel Sanctum con tokens JWT
- Middleware `auth:sanctum` en rutas protegidas
- Tokens pueden tener expiración configurable

### Autorización

- Usuarios solo acceden a sus propios datos
- Validación en controllers y policies
- Middleware de autorización personalizado si es necesario

### Validación

- Laravel Form Requests para validación
- Sanitización de inputs
- Rate limiting en endpoints públicos y de IA

---

## Testing

### Estructura

- **Unit Tests**: Agents, Services, Models
- **Feature Tests**: Endpoints API, Flujos completos
- **Integration Tests**: Jobs, Queue processing

### Cobertura

- Objetivo: 80%+ cobertura
- Mínimo: 70% cobertura

### Mocks

- Usar `Gemini::fake()` para mockear respuestas de Gemini en tests
- El paquete proporciona `Gemini\Testing\ClientFake` para testing
- Mock de servicios externos
- Factories para datos de prueba

---

## Performance

### Optimizaciones

- **Eager Loading**: Evitar N+1 queries
- **Indexación**: Índices en columnas de búsqueda
- **Caching**: Embeddings y insights frecuentes
- **Queue Processing**: Operaciones costosas en background
- **Paginación**: Todas las listas paginadas

### Búsqueda Vectorial

- PostgreSQL con extensión `pgvector` (opcional, para optimización)
- Cosine similarity para comparación de embeddings
- Índices GIN para búsquedas rápidas

---

## Configuración

### Variables de Entorno

```env
# App
APP_NAME="Review Insights API"
APP_ENV=local
APP_DEBUG=true

# Database
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=review_insights
DB_USERNAME=sail
DB_PASSWORD=password

# Sanctum
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1

# Google Gemini
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_BASE_URL=https://generativelanguage.googleapis.com/v1beta/
GEMINI_REQUEST_TIMEOUT=30

# Modelos de Gemini
GEMINI_MODEL_EMBEDDING=text-embedding-004
GEMINI_MODEL_ANALYSIS=gemini-2.0-flash
GEMINI_MODEL_ANALYSIS_PRO=gemini-2.5-pro

# Queue
QUEUE_CONNECTION=redis

# Cache
CACHE_DRIVER=redis

# Agents
EMBEDDING_DIMENSION=768  # text-embedding-004 usa 768 dimensiones
INSIGHT_CACHE_TTL=3600
REVIEW_BATCH_SIZE=100
```

---

## Despliegue

### Docker (Laravel Sail)

- Servicios: app, pgsql, redis, queue worker
- Comandos: `./vendor/bin/sail up -d`
- Migraciones: `./vendor/bin/sail artisan migrate`
- Seeders: `./vendor/bin/sail artisan db:seed`

### Build y Assets

- Gestor de paquetes: npm / npx
- Instalación: `npm install`
- Build producción: `npm run build`
- Desarrollo: `npm run dev` o `npm run watch`
- Configuración: `package.json` y `vite.config.js` (si aplica)

### Code Quality

- GrumPHP ejecuta en pre-commit
- Validaciones: PSR-12, PHPStan, Tests
- No permite commit si fallan validaciones

---

## Referencias

- [Agents.MD](./Agents.MD) - Definición de agentes
- [BUSINESS_RULES.MD](./BUSINESS_RULES.MD) - Reglas de negocio
- [EXECUTION_PLAN.MD](./EXECUTION_PLAN.MD) - Plan de ejecución

---

## Decisiones Arquitectónicas

### DA-001: Separación de Endpoints Públicos

- **Decisión**: Endpoints públicos (`/v1/public/*`) separados de endpoints autenticados
- **Razón**: Claridad, seguridad, y facilidad de mantenimiento
- **Impacto**: Estructura de rutas y controllers separados

### DA-002: Procesamiento Asíncrono

- **Decisión**: Embeddings e insights se generan en background
- **Razón**: No bloquear respuestas HTTP, mejor UX
- **Impacto**: Uso de Laravel Queues y Jobs

### DA-003: Streaming Separado

- **Decisión**: Endpoints de streaming separados (`/stream`)
- **Razón**: Claridad en la API, diferentes formatos de respuesta
- **Impacto**: Controllers y lógica de streaming separados

### DA-004: Soft Delete en Reviews

- **Decisión**: Reviews usan soft delete
- **Razón**: Preservar integridad de datos históricos
- **Impacto**: Uso de `SoftDeletes` trait en modelo Review

### DA-005: Google Gemini como Proveedor de IA

- **Decisión**: Usar específicamente el paquete `google-gemini-php/laravel`
- **Razón**: Integración nativa con Laravel, soporte oficial, fácil de usar
- **Impacto**:
  - Uso de facade `Gemini::` en lugar de servicio genérico
  - Configuración mediante `config/gemini.php`
  - Modelos específicos de Gemini (text-embedding-004, gemini-2.0-flash, etc.)

---

## Notas de Implementación

- La arquitectura debe seguir principios SOLID
- Usar Dependency Injection para servicios
- Crear `GeminiService` como wrapper del facade `Gemini::` para mejor testabilidad
- Usar `Gemini::fake()` en tests para mockear respuestas
- Documentar decisiones arquitectónicas importantes
- Mantener código testeable y mantenible
- Consultar [documentación del paquete](https://github.com/google-gemini-php/laravel) para ejemplos de uso
