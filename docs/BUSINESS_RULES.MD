# Business Rules - Review Insights API

## Descripción General

Este documento define las reglas de negocio que gobiernan el comportamiento del sistema Review Insights API. Estas reglas deben ser respetadas en toda implementación y actualización del sistema.

---

## Reglas de Autenticación y Autorización

### BR-AUTH-001: Autenticación JWT

- **Regla**: Todos los endpoints productivos (excepto `/v1/public/*` y `/v1/health`) requieren autenticación mediante tokens JWT generados por Laravel Sanctum.
- **Aplicación**: Middleware `auth:sanctum` en rutas protegidas.
- **Excepciones**: Endpoints públicos explícitamente marcados.

### BR-AUTH-002: Registro de Usuarios

- **Regla**: Los usuarios pueden registrarse sin restricciones, pero deben proporcionar email único y contraseña válida (mínimo 8 caracteres).
- **Validación**: Email debe ser formato válido y no existir en BD.

### BR-AUTH-003: Sesiones de Usuario

- **Regla**: Un usuario puede tener múltiples tokens activos simultáneamente.
- **Regla**: Los tokens expiran según configuración de Sanctum (default: sin expiración, pero recomendado configurar TTL).

### BR-AUTH-004: Logout

- **Regla**: El logout invalida el token actual del usuario.
- **Regla**: No afecta otros tokens activos del mismo usuario.

---

## Reglas de Reviews

### BR-REV-001: Creación de Reviews

- **Regla**: Los reviews pueden ser creados por usuarios autenticados asociados a un negocio.
- **Regla**: Un usuario solo puede crear reviews para sus propios negocios.
- **Validación**: El texto del review debe tener entre 10 y 5000 caracteres.
- **Validación**: La calificación debe ser un entero entre 1 y 5.

### BR-REV-002: Reviews Públicos (Análisis)

- **Regla**: Los endpoints `/v1/public/analyze*` permiten análisis de texto sin autenticación.
- **Regla**: Los análisis públicos NO se almacenan en base de datos.
- **Regla**: Los análisis públicos NO generan embeddings persistentes.
- **Propósito**: Permitir pruebas y análisis rápidos sin registro.

### BR-REV-003: Almacenamiento de Reviews

- **Regla**: Solo los reviews creados por usuarios autenticados se almacenan permanentemente.
- **Regla**: Cada review almacenado debe tener asociado un negocio.
- **Regla**: Los reviews almacenados generan embeddings automáticamente (procesamiento asíncrono).

### BR-REV-004: Tipos de Negocios

- **Regla**: El sistema soporta múltiples tipos de negocios (productos electrónicos, hostel, delivery, etc.).
- **Regla**: Cada tipo de negocio puede tener reglas de análisis específicas (configurables).
- **Implementación**: Usar enum o tabla de tipos de negocio.

---

## Reglas de Procesamiento con IA

### BR-AI-001: Generación de Embeddings

- **Regla**: Los embeddings se generan automáticamente para todos los reviews almacenados.
- **Regla**: Los embeddings se generan de forma asíncrona (no bloquean la respuesta HTTP).
- **Regla**: Si falla la generación de embedding, se debe reintentar hasta 3 veces con backoff exponencial.
- **Regla**: Los embeddings de textos idénticos deben ser cacheados (no regenerar).

### BR-AI-002: Análisis de Insights

- **Regla**: Los insights se pueden generar de forma síncrona o asíncrona según el endpoint.
- **Regla**: Los insights generados se almacenan asociados al review.
- **Regla**: Los insights pueden ser regenerados si el review es actualizado.
- **Regla**: Los insights deben incluir sentimiento, temas y resumen mínimo.

### BR-AI-003: Streaming de Respuestas

- **Regla**: Los endpoints que procesan con IA deben soportar modo streaming.
- **Regla**: El streaming se activa mediante parámetro `?stream=true` o endpoint separado `/stream`.
- **Regla**: El formato de streaming debe ser Server-Sent Events (SSE) o JSON streaming.
- **Implementación**: Usar endpoint separado para claridad (`/analyze/stream`).

### BR-AI-004: Proveedor de IA

- **Regla**: El sistema usa específicamente Google Gemini mediante el paquete `google-gemini-php/laravel`.
- **Regla**: El modelo se configura mediante variables de entorno (`GEMINI_MODEL_EMBEDDING`, `GEMINI_MODEL_ANALYSIS`).
- **Regla**: Los embeddings usan el modelo `text-embedding-004` (768 dimensiones).
- **Regla**: El análisis de texto usa modelos `gemini-2.0-flash` o `gemini-2.5-pro` según configuración.

---

## Reglas de Búsqueda

### BR-SEARCH-001: Búsqueda Semántica

- **Regla**: La búsqueda semántica usa embeddings y cosine similarity.
- **Regla**: Solo usuarios autenticados pueden realizar búsquedas en sus propios reviews.
- **Regla**: La búsqueda retorna resultados ordenados por relevancia (score de similitud).
- **Regla**: La búsqueda debe soportar paginación (default: 10 resultados por página).

### BR-SEARCH-002: Filtros de Búsqueda

- **Regla**: La búsqueda debe permitir filtrar por:
  - Rango de fechas
  - Rango de calificaciones
  - Sentimiento (positivo/negativo/neutral)
  - Tipo de negocio
- **Regla**: Los filtros se aplican ANTES de la búsqueda semántica para optimizar.

---

## Reglas de Datos y Almacenamiento

### BR-DATA-001: Propiedad de Datos

- **Regla**: Los usuarios solo pueden acceder a sus propios datos (reviews, insights, embeddings).
- **Regla**: Los administradores (si se implementan) pueden acceder a todos los datos.
- **Validación**: Middleware de autorización en todos los endpoints de datos.

### BR-DATA-002: Integridad de Datos

- **Regla**: Los reviews no pueden ser eliminados físicamente (soft delete recomendado).
- **Regla**: Los embeddings deben mantenerse sincronizados con sus reviews asociados.
- **Regla**: Si un review es actualizado, sus embeddings e insights deben ser regenerados.

### BR-DATA-003: Seeders y Datos de Ejemplo

- **Regla**: El sistema debe incluir seeders con al menos 3 usuarios de ejemplo:
  - Usuario 1: Negocio de productos electrónicos (mínimo 10 reviews)
  - Usuario 2: Hostel (mínimo 10 reviews)
  - Usuario 3: Delivery de comidas (mínimo 10 reviews)
- **Regla**: Los reviews de ejemplo deben ser realistas y variados en sentimiento.

---

## Reglas de API y Endpoints

### BR-API-001: Versionado

- **Regla**: Todos los endpoints deben estar bajo el prefijo `/v1/`.
- **Regla**: Cambios breaking deben incrementar la versión (`/v2/`).

### BR-API-002: Endpoints Públicos

- **Regla**: Solo los siguientes endpoints son públicos:
  - `POST /v1/public/analyze` (análisis síncrono)
  - `POST /v1/public/analyze/stream` (análisis streaming)
  - `GET /v1/health` (health check)
- **Regla**: Todos los demás endpoints requieren autenticación.

### BR-API-003: Formato de Respuestas

- **Regla**: Todas las respuestas deben ser JSON.
- **Regla**: Las respuestas de error deben seguir formato estándar:

```json
{
  "error": {
    "message": "Descripción del error",
    "code": "ERROR_CODE",
    "details": {}
  }
}
```

### BR-API-004: Rate Limiting

- **Regla**: Los endpoints públicos deben tener rate limiting más estricto.
- **Regla**: Los endpoints de IA deben tener rate limiting para controlar costos.
- **Implementación**: Usar Laravel rate limiting middleware.

---

## Reglas de Calidad de Código

### BR-QUAL-001: Tests Unitarios

- **Regla**: Todo código nuevo debe incluir tests unitarios.
- **Regla**: Cobertura mínima: 70% (objetivo: 80%+).
- **Regla**: Los tests deben ejecutarse en CI/CD.

### BR-QUAL-002: Validación Pre-Commit

- **Regla**: GrumPHP debe validar código antes de cada commit.
- **Regla**: Validaciones incluyen: PSR-12, PHPStan (nivel 5+), tests.
- **Regla**: No se permite commit si las validaciones fallan.

### BR-QUAL-003: Estándares de Código

- **Regla**: El código debe seguir PSR-12.
- **Regla**: Usar type hints estrictos (PHP 8+).
- **Regla**: Documentar métodos públicos con PHPDoc.

---

## Reglas de Performance

### BR-PERF-001: Procesamiento Asíncrono

- **Regla**: Operaciones costosas (generación de embeddings, análisis de IA) deben ser asíncronas cuando sea posible.
- **Regla**: Usar Laravel Queues para procesamiento en background.

### BR-PERF-002: Caching

- **Regla**: Los embeddings de textos idénticos deben ser cacheados.
- **Regla**: Los insights pueden ser cacheados con TTL configurable.
- **Regla**: Usar Laravel Cache para implementación.

### BR-PERF-003: Optimización de Queries

- **Regla**: Usar eager loading para evitar N+1 queries.
- **Regla**: Indexar columnas usadas en búsquedas (texto, fechas, calificaciones).
- **Regla**: Usar paginación en todas las listas.

---

## Reglas de Seguridad

### BR-SEC-001: Validación de Input

- **Regla**: Todos los inputs deben ser validados usando Laravel Form Requests.
- **Regla**: Sanitizar inputs de texto para prevenir XSS.
- **Regla**: Validar tipos y rangos de datos numéricos.

### BR-SEC-002: Exposición de Datos

- **Regla**: No exponer información sensible en respuestas de error.
- **Regla**: No exponer estructura interna de base de datos.
- **Regla**: Limitar información en respuestas públicas.

### BR-SEC-003: Logs y Monitoreo

- **Regla**: Registrar errores y operaciones críticas.
- **Regla**: No registrar información sensible (tokens, contraseñas).
- **Regla**: Implementar logging estructurado.

---

## Reglas de Negocio Específicas

### BR-BIZ-001: Clasificación de Sentimiento

- **Regla**: El sentimiento debe clasificarse en: positivo, negativo, neutral.
- **Regla**: El score de confianza debe estar entre 0.0 y 1.0.
- **Regla**: Sentimiento "neutral" cuando el score de confianza < 0.6.

### BR-BIZ-002: Extracción de Temas

- **Regla**: Los temas deben extraerse automáticamente del texto.
- **Regla**: Mínimo 1 tema, máximo 10 temas por review.
- **Regla**: Los temas deben ordenarse por relevancia (score).

### BR-BIZ-003: Resúmenes Ejecutivos

- **Regla**: Los resúmenes deben ser concisos (máximo 500 caracteres).
- **Regla**: Los resúmenes deben capturar los puntos clave del review.
- **Regla**: Los resúmenes pueden generarse para reviews individuales o agregados.

---

## Referencias

- [ARCHITECTURE.MD](./ARCHITECTURE.MD) - Arquitectura del sistema
- [Agents.MD](./Agents.MD) - Definición de agentes
- [EXECUTION_PLAN.MD](./EXECUTION_PLAN.MD) - Plan de ejecución

---

## Notas de Implementación

- Estas reglas deben ser validadas en tests.
- Las reglas pueden evolucionar, pero los cambios deben documentarse.
- Las excepciones a las reglas deben ser justificadas y documentadas.
