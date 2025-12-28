# Plan de Ejecución - Review Insights API

## Estado del Proyecto

**Última actualización**: [Fecha]
**Fase actual**: Fase 0 - Setup Inicial

---

## Fases de Desarrollo

### ✅ Fase 0: Setup Inicial y Contexto

- [x] Crear estructura de documentación Vibe Engineering
- [x] Generar archivos de contexto base (Agents.MD, BUSINESS_RULES.MD, ARCHITECTURE.MD)
- [ ] Configurar repositorio Git
- [ ] Crear base Laravel 12 (usuario lo creará)

### 🔄 Fase 1: Configuración Base del Proyecto

- [ ] Instalar Laravel API package (no incluido en v12)
- [ ] Configurar Laravel Sail con Docker
- [ ] Configurar PostgreSQL
- [ ] Instalar y configurar Laravel Sanctum
- [ ] Instalar Laravel Boost para MCP
- [ ] Instalar paquete Google Gemini Laravel: `composer require google-gemini-php/laravel`
- [ ] Instalar dependencias Node.js: `npm install`
- [ ] Configurar scripts de build en `package.json`
- [ ] Configurar GrumPHP para pre-commit
- [ ] Configurar estructura de tests

### 🔄 Fase 2: Autenticación y Usuarios

- [ ] Crear migraciones de usuarios y negocios
- [ ] Implementar endpoints de autenticación:
  - [ ] POST /v1/auth/register
  - [ ] POST /v1/auth/login
  - [ ] POST /v1/auth/logout
- [ ] Implementar middleware de autenticación JWT
- [ ] Crear seeders con usuarios de ejemplo:
  - [ ] Usuario 1: Negocio de productos electrónicos
  - [ ] Usuario 2: Hostel
  - [ ] Usuario 3: Delivery de comidas
- [ ] Tests unitarios de autenticación

### 🔄 Fase 3: Modelos y Base de Datos

- [ ] Crear modelo Review
- [ ] Crear modelo Business
- [ ] Crear modelo Embedding
- [ ] Crear modelo Insight
- [ ] Crear migraciones relacionadas
- [ ] Crear relaciones Eloquent
- [ ] Tests de modelos

### 🔄 Fase 4: Agentes IA - Embedding Generator

- [ ] Implementar servicio EmbeddingGenerator
- [ ] Integrar con Gemini Laravel para generar embeddings usando `Gemini::embeddingModel()`
- [ ] Crear job para procesamiento asíncrono
- [ ] Endpoint público: POST /v1/public/analyze (síncrono)
- [ ] Endpoint público: POST /v1/public/analyze/stream (streaming)
- [ ] Tests del agente

### 🔄 Fase 5: Agentes IA - Review Collector

- [ ] Implementar servicio ReviewCollector
- [ ] Endpoint: POST /v1/reviews (autenticado)
- [ ] Endpoint: GET /v1/reviews (autenticado, con paginación)
- [ ] Endpoint: GET /v1/reviews/{id} (autenticado)
- [ ] Integración con EmbeddingGenerator
- [ ] Tests del agente

### 🔄 Fase 6: Agentes IA - Insight Evaluator

- [ ] Implementar servicio InsightEvaluator
- [ ] Clasificación de sentimiento (positivo/negativo/neutral)
- [ ] Extracción de temas/categorías
- [ ] Generación de resúmenes
- [ ] Endpoint: POST /v1/insights/generate (autenticado)
- [ ] Endpoint: POST /v1/insights/generate/stream (streaming)
- [ ] Tests del agente

### 🔄 Fase 7: Búsqueda Semántica

- [ ] Implementar búsqueda por similitud semántica
- [ ] Endpoint: POST /v1/reviews/search (autenticado)
- [ ] Optimización de consultas vectoriales
- [ ] Tests de búsqueda

### 🔄 Fase 8: Endpoints de Embeddings

- [ ] Endpoint: GET /v1/embeddings (autenticado)
- [ ] Endpoint: PUT /v1/embeddings/{id} (autenticado)
- [ ] Endpoint: POST /v1/embeddings/regenerate (autenticado)
- [ ] Tests de endpoints

### 🔄 Fase 9: Endpoints de Insights

- [ ] Endpoint: GET /v1/insights (autenticado, con filtros)
- [ ] Endpoint: GET /v1/insights/{id} (autenticado)
- [ ] Endpoint: GET /v1/insights/summary (autenticado, resumen ejecutivo)
- [ ] Tests de endpoints

### 🔄 Fase 10: Health Check y Documentación

- [ ] Endpoint: GET /v1/health
- [ ] Documentación de API (ejemplos curl/Postman)
- [ ] README con instrucciones de uso
- [ ] Validación final con GrumPHP

### 🔄 Fase 11: Optimización y Refinamiento

- [ ] Optimización de queries
- [ ] Cache de embeddings frecuentes
- [ ] Rate limiting
- [ ] Logging y monitoreo
- [ ] Tests de integración completos

---

## Notas de Implementación

### Principios de Desarrollo

- **Implementación Atómica**: Cada fase debe ser completada y testeada antes de continuar
- **Commits por Fase**: Crear ramas y commits por cada fase completada
- **Tests Primero**: Escribir tests antes o durante la implementación
- **Documentación Continua**: Actualizar documentación según avance

### Estructura de Ramas Git

```
main
├── phase-1-setup
├── phase-2-auth
├── phase-3-models
├── phase-4-embedding-agent
├── phase-5-review-collector
├── phase-6-insight-evaluator
├── phase-7-semantic-search
├── phase-8-embeddings-endpoints
├── phase-9-insights-endpoints
├── phase-10-health-docs
└── phase-11-optimization
```

### Comandos Útiles

```bash
# Setup inicial
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed

# Build y Assets
npm install              # Instalar dependencias Node.js
npm run build           # Compilar assets para producción
npm run dev             # Compilar assets en modo desarrollo (watch)
npm run watch           # Watch mode para desarrollo

# Tests
./vendor/bin/sail artisan test
./vendor/bin/sail artisan test --filter ReviewTest

# Code Quality
./vendor/bin/grumphp run
```

---

## Checklist de Calidad por Fase

Antes de marcar una fase como completada, verificar:

- [ ] Todos los tests pasan
- [ ] GrumPHP no reporta errores
- [ ] Código sigue PSR-12
- [ ] Documentación actualizada
- [ ] Commits descriptivos realizados
- [ ] Merge a main realizado (si aplica)
