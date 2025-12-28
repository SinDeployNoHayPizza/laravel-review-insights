# Review Insights API

Sistema de análisis y clasificación de reviews de usuarios usando IA, construido con Laravel 12.

## 📚 Documentación Vibe Engineering

Este proyecto sigue la metodología **Vibe Engineering** para desarrollo asistido por IA. La documentación está estructurada para que los agentes de IA puedan entender y trabajar eficientemente en el proyecto.

### Archivos de Contexto

- **[Agents.MD](./docs/Agents.MD)** - Definición de los agentes de IA del sistema
- **[BUSINESS_RULES.MD](./docs/BUSINESS_RULES.MD)** - Reglas de negocio que gobiernan el sistema
- **[ARCHITECTURE.MD](./docs/ARCHITECTURE.MD)** - Arquitectura y estructura del proyecto
- **[EXECUTION_PLAN.MD](./docs/EXECUTION_PLAN.MD)** - Plan de ejecución por fases
- **[API_USAGE_EXAMPLES.MD](./docs/API_USAGE_EXAMPLES.MD)** - Ejemplos de uso de la API (curl/Postman)
- **[AGENT_PROMPT_TEMPLATE.MD](./docs/AGENT_PROMPT_TEMPLATE.MD)** - Template de prompts para agentes IA

### Archivos de Tareas (TASK*ID*\*)

Para cada tarea específica, se crean archivos siguiendo el patrón:

- **TASK_ID_FILES.MD** - Lista de archivos requeridos y relevantes
- **TASK_ID_PLAN.MD** - Plan detallado de ejecución de la tarea
- **TASK_ID_REFERENCE_OUTPUTS.MD** - Referencias de implementaciones previas

Ver plantillas en:

- [TASK_TEMPLATE_FILES.MD](./docs/TASK_TEMPLATE_FILES.MD)
- [TASK_TEMPLATE_PLAN.MD](./docs/TASK_TEMPLATE_PLAN.MD)
- [TASK_TEMPLATE_REFERENCE_OUTPUTS.MD](./docs/TASK_TEMPLATE_REFERENCE_OUTPUTS.MD)

## 🚀 Inicio Rápido

### Requisitos

- Docker y Docker Compose
- PHP 8.2+
- Composer

### Instalación

1. Clonar el repositorio
2. Instalar dependencias:

```bash
# Dependencias PHP
composer install

# Dependencias Node.js
npm install
```

3. Configurar entorno:

```bash
cp .env.example .env
php artisan key:generate
```

4. Compilar assets (si aplica):

```bash
npm install
npm run build
# o para desarrollo con watch
npm run dev
```

5. Iniciar con Laravel Sail:

```bash
./vendor/bin/sail up -d
```

6. Ejecutar migraciones y seeders:

```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed
```

## 🏗️ Stack Tecnológico

- **Framework**: Laravel 12
- **Lenguaje**: PHP 8.2+
- **Base de Datos**: PostgreSQL 15+
- **Autenticación**: Laravel Sanctum (JWT)
- **IA**: Google Gemini Laravel ([google-gemini-php/laravel](https://github.com/google-gemini-php/laravel))
- **Docker**: Laravel Sail
- **Code Quality**: GrumPHP
- **AI para uso con IDE**: Laravel Boost (MCP)

## 📋 Funcionalidades

### Agentes de IA

- **ReviewCollector**: Recolecta y almacena reviews
- **EmbeddingGenerator**: Genera embeddings vectoriales de reviews
- **InsightEvaluator**: Analiza reviews y genera insights (sentimiento, temas, resúmenes)

### Endpoints Principales

#### Autenticación

- `POST /v1/auth/register` - Registro de usuario
- `POST /v1/auth/login` - Login (retorna token)
- `POST /v1/auth/logout` - Logout

#### Reviews (Autenticado)

- `GET /v1/reviews` - Listar reviews
- `POST /v1/reviews` - Crear review
- `GET /v1/reviews/{id}` - Obtener review
- `POST /v1/reviews/search` - Búsqueda semántica

#### Embeddings (Autenticado)

- `GET /v1/embeddings` - Listar embeddings
- `PUT /v1/embeddings/{id}` - Actualizar embedding
- `POST /v1/embeddings/regenerate` - Regenerar embeddings

#### Insights (Autenticado)

- `GET /v1/insights` - Listar insights
- `GET /v1/insights/{id}` - Obtener insight
- `POST /v1/insights/generate` - Generar insight (síncrono)
- `POST /v1/insights/generate/stream` - Generar insight (streaming)
- `GET /v1/insights/summary` - Resumen ejecutivo

#### Públicos

- `POST /v1/public/analyze` - Análisis de texto (no almacena)
- `POST /v1/public/analyze/stream` - Análisis streaming (no almacena)

#### Sistema

- `GET /v1/health` - Health check

Ver [API_USAGE_EXAMPLES.MD](./docs/API_USAGE_EXAMPLES.MD) para ejemplos detallados.

## 🧪 Testing

```bash
# Ejecutar todos los tests
./vendor/bin/sail artisan test

# Tests específicos
./vendor/bin/sail artisan test --filter ReviewTest

# Con cobertura
./vendor/bin/sail artisan test --coverage
```

## 🔍 Code Quality

GrumPHP valida el código antes de cada commit:

```bash
# Ejecutar manualmente
./vendor/bin/grumphp run
```

Validaciones incluidas:

- PSR-12
- PHPStan (nivel 5+)
- Tests

## 📦 Build y Assets

El proyecto usa npm/npx para gestión de paquetes y build:

```bash
# Instalar dependencias
npm install

# Compilar para producción
npm run build

# Desarrollo con watch
npm run dev

# Watch mode
npm run watch
```

Los scripts de build están definidos en `package.json`.

## 📖 Uso con Agentes IA

Para usar agentes de IA (Cursor, Claude Code, Codex) en este proyecto:

1. Lee los documentos de contexto en `docs/`
2. Usa el template de prompt en [AGENT_PROMPT_TEMPLATE.MD](./docs/AGENT_PROMPT_TEMPLATE.MD)
3. Crea archivos TASK*ID*\* para tareas específicas
4. Sigue el plan de ejecución en [EXECUTION_PLAN.MD](./docs/EXECUTION_PLAN.MD)

## 📁 Estructura del Proyecto

```
review-insights/
├── app/
│   ├── Agents/              # Agentes de IA
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   ├── Requests/Api/V1/
│   │   └── Resources/Api/V1/
│   ├── Models/
│   ├── Services/
│   └── Jobs/
├── config/
│   ├── agents.php
│   └── gemini.php
├── package.json                   # Configuración npm y scripts de build
├── vite.config.js                # Configuración de Vite (si se usa)
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── docs/                    # Documentación Vibe Engineering
│   ├── Agents.MD
│   ├── BUSINESS_RULES.MD
│   ├── ARCHITECTURE.MD
│   ├── EXECUTION_PLAN.MD
│   ├── API_USAGE_EXAMPLES.MD
│   ├── AGENT_PROMPT_TEMPLATE.MD
│   └── TASK_*.MD
├── routes/
│   └── api.php
└── tests/
    ├── Unit/
    └── Feature/
```

## 🔐 Variables de Entorno

Configura las siguientes variables en `.env`:

```env
# Database
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_DATABASE=review_insights

# Google Gemini
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_MODEL_EMBEDDING=text-embedding-004
GEMINI_MODEL_ANALYSIS=gemini-2.0-flash
GEMINI_REQUEST_TIMEOUT=30

# Queue
QUEUE_CONNECTION=redis

# Cache
CACHE_DRIVER=redis
```

## 📝 Desarrollo

### Flujo de Trabajo

1. Crear rama para la fase: `git checkout -b phase-X-description`
2. Implementar funcionalidad atómicamente
3. Escribir tests
4. Validar con GrumPHP
5. Commit con mensaje descriptivo
6. Merge a main

### Principios

- **Implementación Atómica**: Funcionalidades pequeñas y testeables
- **Tests Primero**: Escribir tests antes o durante implementación
- **PSR-12**: Seguir estándar estrictamente
- **Documentación**: Mantener documentación actualizada

## 📄 Licencia

MIT

## 🤝 Contribución

[Instrucciones de contribución]

---

**Nota**: Este proyecto sigue la metodología Vibe Engineering. Lee [VIBE-ENGINEERING.MD](./VIBE-ENGINEERING.MD) para más información sobre el enfoque.
