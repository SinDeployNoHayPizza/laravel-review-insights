# API Usage Examples - Review Insights API

Este documento contiene ejemplos de uso de la API usando curl y Postman.

## Autenticación

### Registro de Usuario

```bash
curl -X POST http://localhost/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "password": "password123"
  }'
```

### Login

```bash
curl -X POST http://localhost/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "juan@example.com",
    "password": "password123"
  }'
```

Respuesta:
```json
{
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  },
  "token": "1|abc123..."
}
```

## Reviews

### Crear Review

```bash
curl -X POST http://localhost/api/v1/reviews \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "business_id": 1,
    "text": "Excelente producto, muy satisfecho con la compra.",
    "rating": 5,
    "metadata": {
      "author": "Cliente Anónimo",
      "date": "2024-01-15"
    }
  }'
```

### Listar Reviews

```bash
curl -X GET "http://localhost/api/v1/reviews?per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Obtener Review Específico

```bash
curl -X GET http://localhost/api/v1/reviews/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Búsqueda Semántica

```bash
curl -X POST http://localhost/api/v1/reviews/search \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "query": "problemas con el servicio",
    "rating_min": 1,
    "rating_max": 3,
    "limit": 10
  }'
```

## Insights

### Generar Insight

```bash
curl -X POST http://localhost/api/v1/insights/generate \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "review_id": 1
  }'
```

### Listar Insights

```bash
curl -X GET "http://localhost/api/v1/insights?sentiment=positive&per_page=15" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Resumen Ejecutivo

```bash
curl -X GET http://localhost/api/v1/insights/summary \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Embeddings

### Listar Embeddings

```bash
curl -X GET "http://localhost/api/v1/embeddings?per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Regenerar Embeddings

```bash
curl -X POST http://localhost/api/v1/embeddings/regenerate \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "review_ids": [1, 2, 3]
  }'
```

## Endpoints Públicos

### Análisis de Texto

```bash
curl -X POST http://localhost/api/v1/public/analyze \
  -H "Content-Type: application/json" \
  -d '{
    "text": "Este es un review de ejemplo para analizar."
  }'
```

### Health Check

```bash
curl -X GET http://localhost/api/v1/health
```


