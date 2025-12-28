# API Usage Examples - Review Insights API

## Descripción

Este documento proporciona ejemplos prácticos de uso de la API Review Insights, incluyendo ejemplos con `curl` y configuraciones para Postman.

---

## Configuración Base

### Base URL
```
http://localhost/api/v1
```

### Headers Comunes
```bash
Content-Type: application/json
Accept: application/json
```

### Autenticación
Para endpoints autenticados, incluir el token JWT:
```bash
Authorization: Bearer {token}
```

---

## Autenticación

### 1. Registro de Usuario

**Endpoint**: `POST /v1/auth/register`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/auth/register`
- Headers:
  - `Content-Type: application/json`
- Body (raw JSON):
```json
{
  "name": "Juan Pérez",
  "email": "juan@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Respuesta**:
```json
{
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  },
  "token": "1|abcdef123456..."
}
```

---

### 2. Login

**Endpoint**: `POST /v1/auth/login`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "juan@example.com",
    "password": "password123"
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/auth/login`
- Body (raw JSON):
```json
{
  "email": "juan@example.com",
  "password": "password123"
}
```

**Respuesta**:
```json
{
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  },
  "token": "2|xyz789abc..."
}
```

**Guardar Token**: Copia el token de la respuesta para usarlo en requests autenticados.

---

### 3. Logout

**Endpoint**: `POST /v1/auth/logout`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/auth/logout \
  -H "Authorization: Bearer 2|xyz789abc..." \
  -H "Accept: application/json"
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/auth/logout`
- Headers:
  - `Authorization: Bearer {tu_token}`

**Respuesta**:
```json
{
  "message": "Logged out successfully"
}
```

---

## Endpoints Públicos

### 4. Análisis de Texto (Público, Síncrono)

**Endpoint**: `POST /v1/public/analyze`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/public/analyze \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "text": "Excelente producto, muy satisfecho con la compra. La calidad es superior a lo esperado.",
    "rating": 5
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/public/analyze`
- Body (raw JSON):
```json
{
  "text": "Excelente producto, muy satisfecho con la compra. La calidad es superior a lo esperado.",
  "rating": 5
}
```

**Respuesta**:
```json
{
  "sentiment": {
    "label": "positive",
    "score": 0.95,
    "confidence": 0.92
  },
  "themes": [
    {
      "name": "calidad",
      "relevance": 0.88,
      "mentions": ["calidad es superior"]
    },
    {
      "name": "satisfacción",
      "relevance": 0.85,
      "mentions": ["muy satisfecho"]
    }
  ],
  "summary": "Review positivo destacando la excelente calidad del producto y alta satisfacción del cliente.",
  "metrics": {
    "polarity": 0.95,
    "intensity": 0.90
  }
}
```

---

### 5. Análisis de Texto (Público, Streaming)

**Endpoint**: `POST /v1/public/analyze/stream`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/public/analyze/stream \
  -H "Content-Type: application/json" \
  -H "Accept: text/event-stream" \
  -d '{
    "text": "El servicio fue terrible, muy lento y la comida fría.",
    "rating": 2
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/public/analyze/stream`
- Headers:
  - `Accept: text/event-stream`
- Body (raw JSON):
```json
{
  "text": "El servicio fue terrible, muy lento y la comida fría.",
  "rating": 2
}
```

**Respuesta** (Server-Sent Events):
```
data: {"type":"sentiment","data":{"label":"negative","score":0.15}}

data: {"type":"themes","data":[{"name":"servicio","relevance":0.92}]}

data: {"type":"summary","data":"Review negativo sobre servicio lento y comida fría."}

data: {"type":"done","data":null}
```

---

## Reviews (Autenticado)

### 6. Crear Review

**Endpoint**: `POST /v1/reviews`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/reviews \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "business_id": 1,
    "text": "El hotel tiene una ubicación excelente, cerca del centro. Las habitaciones son limpias y cómodas.",
    "rating": 4,
    "metadata": {
      "author": "María García",
      "date": "2025-01-15"
    }
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/reviews`
- Headers:
  - `Authorization: Bearer {token}`
- Body (raw JSON):
```json
{
  "business_id": 1,
  "text": "El hotel tiene una ubicación excelente, cerca del centro. Las habitaciones son limpias y cómodas.",
  "rating": 4,
  "metadata": {
    "author": "María García",
    "date": "2025-01-15"
  }
}
```

**Respuesta**:
```json
{
  "id": 1,
  "business_id": 1,
  "text": "El hotel tiene una ubicación excelente, cerca del centro. Las habitaciones son limpias y cómodas.",
  "rating": 4,
  "metadata": {
    "author": "María García",
    "date": "2025-01-15"
  },
  "processed_at": null,
  "created_at": "2025-01-15T10:30:00.000000Z",
  "updated_at": "2025-01-15T10:30:00.000000Z"
}
```

---

### 7. Listar Reviews

**Endpoint**: `GET /v1/reviews`

**cURL** (con paginación):
```bash
curl -X GET "http://localhost/api/v1/reviews?page=1&per_page=10" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**cURL** (con filtros):
```bash
curl -X GET "http://localhost/api/v1/reviews?rating_min=4&sentiment=positive&page=1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Postman**:
- Method: `GET`
- URL: `http://localhost/api/v1/reviews?page=1&per_page=10`
- Headers:
  - `Authorization: Bearer {token}`

**Respuesta**:
```json
{
  "data": [
    {
      "id": 1,
      "business_id": 1,
      "text": "...",
      "rating": 4,
      "created_at": "2025-01-15T10:30:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost/api/v1/reviews?page=1",
    "last": "http://localhost/api/v1/reviews?page=5",
    "prev": null,
    "next": "http://localhost/api/v1/reviews?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "per_page": 10,
    "to": 10,
    "total": 50
  }
}
```

---

### 8. Obtener Review Específico

**Endpoint**: `GET /v1/reviews/{id}`

**cURL**:
```bash
curl -X GET http://localhost/api/v1/reviews/1 \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Postman**:
- Method: `GET`
- URL: `http://localhost/api/v1/reviews/1`
- Headers:
  - `Authorization: Bearer {token}`

**Respuesta**:
```json
{
  "id": 1,
  "business_id": 1,
  "text": "...",
  "rating": 4,
  "embedding": {
    "id": 1,
    "model": "text-embedding-3-small",
    "provider": "openai",
    "created_at": "2025-01-15T10:31:00.000000Z"
  },
  "insight": {
    "id": 1,
    "sentiment": {
      "label": "positive",
      "score": 0.85
    },
    "themes": [...],
    "summary": "..."
  },
  "created_at": "2025-01-15T10:30:00.000000Z"
}
```

---

### 9. Búsqueda Semántica

**Endpoint**: `POST /v1/reviews/search`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/reviews/search \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "query": "habitaciones limpias y cómodas",
    "limit": 10,
    "min_similarity": 0.7
  }'
```

**Postman**:
- Method: `POST`
- URL: `http://localhost/api/v1/reviews/search`
- Headers:
  - `Authorization: Bearer {token}`
- Body (raw JSON):
```json
{
  "query": "habitaciones limpias y cómodas",
  "limit": 10,
  "min_similarity": 0.7
}
```

**Respuesta**:
```json
{
  "query": "habitaciones limpias y cómodas",
  "results": [
    {
      "review": {
        "id": 1,
        "text": "...",
        "rating": 4
      },
      "similarity": 0.92
    },
    {
      "review": {
        "id": 5,
        "text": "...",
        "rating": 5
      },
      "similarity": 0.85
    }
  ],
  "total": 2
}
```

---

## Embeddings (Autenticado)

### 10. Listar Embeddings

**Endpoint**: `GET /v1/embeddings`

**cURL**:
```bash
curl -X GET "http://localhost/api/v1/embeddings?page=1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta**:
```json
{
  "data": [
    {
      "id": 1,
      "review_id": 1,
      "model": "text-embedding-3-small",
      "provider": "openai",
      "dimension": 1536,
      "created_at": "2025-01-15T10:31:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 10
  }
}
```

---

### 11. Regenerar Embeddings

**Endpoint**: `POST /v1/embeddings/regenerate`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/embeddings/regenerate \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "review_ids": [1, 2, 3],
    "model": "text-embedding-3-large"
  }'
```

**Respuesta**:
```json
{
  "message": "Regeneration queued for 3 reviews",
  "job_id": "abc123"
}
```

---

## Insights (Autenticado)

### 12. Generar Insight (Síncrono)

**Endpoint**: `POST /v1/insights/generate`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/insights/generate \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "review_id": 1
  }'
```

**Respuesta**:
```json
{
  "id": 1,
  "review_id": 1,
  "sentiment": {
    "label": "positive",
    "score": 0.85,
    "confidence": 0.90
  },
  "themes": [
    {
      "name": "ubicación",
      "relevance": 0.92,
      "mentions": ["ubicación excelente", "cerca del centro"]
    },
    {
      "name": "limpieza",
      "relevance": 0.88,
      "mentions": ["habitaciones son limpias"]
    }
  ],
  "summary": "Review positivo destacando excelente ubicación y habitaciones limpias y cómodas.",
  "metrics": {
    "polarity": 0.85,
    "intensity": 0.82
  },
  "created_at": "2025-01-15T10:32:00.000000Z"
}
```

---

### 13. Generar Insight (Streaming)

**Endpoint**: `POST /v1/insights/generate/stream`

**cURL**:
```bash
curl -X POST http://localhost/api/v1/insights/generate/stream \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -H "Accept: text/event-stream" \
  -d '{
    "review_id": 1
  }'
```

**Respuesta** (Server-Sent Events):
```
data: {"type":"sentiment","data":{"label":"positive","score":0.85}}

data: {"type":"themes","data":[{"name":"ubicación","relevance":0.92}]}

data: {"type":"summary","data":"Review positivo destacando..."}

data: {"type":"done","data":{"insight_id":1}}
```

---

### 14. Listar Insights

**Endpoint**: `GET /v1/insights`

**cURL** (con filtros):
```bash
curl -X GET "http://localhost/api/v1/insights?sentiment=positive&page=1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta**:
```json
{
  "data": [
    {
      "id": 1,
      "review_id": 1,
      "sentiment": {
        "label": "positive",
        "score": 0.85
      },
      "summary": "...",
      "created_at": "2025-01-15T10:32:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 20
  }
}
```

---

### 15. Resumen Ejecutivo

**Endpoint**: `GET /v1/insights/summary`

**cURL**:
```bash
curl -X GET "http://localhost/api/v1/insights/summary?business_id=1&date_from=2025-01-01&date_to=2025-01-31" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Respuesta**:
```json
{
  "period": {
    "from": "2025-01-01",
    "to": "2025-01-31"
  },
  "business_id": 1,
  "total_reviews": 50,
  "sentiment_distribution": {
    "positive": 35,
    "negative": 10,
    "neutral": 5
  },
  "average_rating": 4.2,
  "top_themes": [
    {
      "name": "calidad",
      "count": 25,
      "average_sentiment": 0.85
    },
    {
      "name": "servicio",
      "count": 20,
      "average_sentiment": 0.75
    }
  ],
  "executive_summary": "En el período analizado, se recibieron 50 reviews con un promedio de 4.2 estrellas. El 70% de los reviews fueron positivos, destacando temas como calidad y servicio..."
}
```

---

## Health Check

### 16. Health Check

**Endpoint**: `GET /v1/health`

**cURL**:
```bash
curl -X GET http://localhost/api/v1/health \
  -H "Accept: application/json"
```

**Respuesta**:
```json
{
  "status": "healthy",
  "timestamp": "2025-01-15T10:00:00.000000Z",
  "services": {
    "database": "connected",
    "cache": "connected",
    "queue": "connected",
    "ai_gateway": "available"
  }
}
```

---

## Manejo de Errores

### Ejemplo de Error de Validación

**Respuesta** (400 Bad Request):
```json
{
  "error": {
    "message": "The given data was invalid.",
    "code": "VALIDATION_ERROR",
    "details": {
      "text": [
        "The text field is required."
      ],
      "rating": [
        "The rating must be between 1 and 5."
      ]
    }
  }
}
```

### Ejemplo de Error de Autenticación

**Respuesta** (401 Unauthorized):
```json
{
  "error": {
    "message": "Unauthenticated.",
    "code": "UNAUTHENTICATED"
  }
}
```

### Ejemplo de Error de Autorización

**Respuesta** (403 Forbidden):
```json
{
  "error": {
    "message": "This action is unauthorized.",
    "code": "UNAUTHORIZED"
  }
}
```

---

## Colección de Postman

Para importar una colección completa en Postman, crea un archivo JSON con la siguiente estructura base:

```json
{
  "info": {
    "name": "Review Insights API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "variable": [
    {
      "key": "base_url",
      "value": "http://localhost/api/v1"
    },
    {
      "key": "token",
      "value": ""
    }
  ],
  "item": [
    {
      "name": "Auth",
      "item": [
        {
          "name": "Register",
          "request": {
            "method": "POST",
            "header": [],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"name\": \"Juan Pérez\",\n  \"email\": \"juan@example.com\",\n  \"password\": \"password123\",\n  \"password_confirmation\": \"password123\"\n}"
            },
            "url": {
              "raw": "{{base_url}}/auth/register",
              "host": ["{{base_url}}"],
              "path": ["auth", "register"]
            }
          }
        }
      ]
    }
  ]
}
```

---

## Notas Adicionales

- Todos los timestamps están en formato ISO 8601 (UTC)
- La paginación usa el sistema estándar de Laravel
- Los filtros pueden combinarse en queries
- El streaming usa Server-Sent Events (SSE)
- Los tokens JWT no expiran por defecto (configurable)

