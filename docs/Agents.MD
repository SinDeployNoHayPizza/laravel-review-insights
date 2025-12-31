# Agents - Review Insights API

## Descripción General

Este documento define los agentes de IA que forman parte del sistema Review Insights API. Cada agente tiene responsabilidades específicas en el procesamiento, análisis y generación de insights a partir de reviews de usuarios.

---

## Agentes del Sistema

### 1. Agent Review Collector

**Responsabilidad**: Recolectar, validar y almacenar reviews de usuarios.

**Funciones Principales**:

- Validar formato y contenido de reviews entrantes
- Normalizar datos de reviews (texto, calificación, metadata)
- Asociar reviews con negocios y usuarios
- Disparar procesamiento asíncrono de embeddings
- Almacenar reviews en base de datos

**Inputs**:

- Texto de review
- Calificación (1-5 estrellas)
- Metadata opcional (fecha, autor, etc.)
- ID de negocio
- ID de usuario (si está autenticado)

**Outputs**:

- Review almacenado con ID
- Estado de procesamiento
- Errores de validación (si aplica)

**Integraciones**:

- Base de datos (PostgreSQL)
- Queue system (Laravel Queues)
- Agent Embedding Generator (trigger)

**Endpoints Relacionados**:

- `POST /v1/reviews` (autenticado)
- `GET /v1/reviews` (autenticado)
- `GET /v1/reviews/{id}` (autenticado)

---

### 2. Agent Embedding Generator

**Responsabilidad**: Generar embeddings vectoriales de reviews usando modelos de IA.

**Funciones Principales**:

- Convertir texto de review a vector de embeddings
- Gestionar múltiples proveedores de IA (OpenAI, Gemini, etc.)
- Almacenar embeddings en base de datos
- Regenerar embeddings cuando sea necesario
- Optimizar uso de tokens y costos

**Inputs**:

- Texto de review
- Proveedor de IA preferido (opcional)
- Modelo específico (opcional)

**Outputs**:

- Vector de embeddings (array numérico)
- Metadata del modelo usado
- Timestamp de generación

**Integraciones**:

- Google Gemini Laravel (`google-gemini-php/laravel`)
- Base de datos (PostgreSQL)
- Agent Review Collector (trigger)
- Agent Insight Evaluator (datos)

**Modelo Usado**:

- Google Gemini: `text-embedding-004` (768 dimensiones)
- Acceso mediante: `Gemini::embeddingModel('text-embedding-004')`

**Endpoints Relacionados**:

- `POST /v1/public/analyze` (público, síncrono)
- `POST /v1/public/analyze/stream` (público, streaming)
- `GET /v1/embeddings` (autenticado)
- `PUT /v1/embeddings/{id}` (autenticado)
- `POST /v1/embeddings/regenerate` (autenticado)

**Notas de Implementación**:

- Los embeddings deben ser normalizados para comparación
- Cachear embeddings de textos idénticos
- Procesar en background para reviews almacenados
- Soportar regeneración cuando cambie el modelo

---

### 3. Agent Insight Evaluator

**Responsabilidad**: Analizar reviews y generar insights estructurados (sentimiento, temas, resúmenes).

**Funciones Principales**:

- Clasificar sentimiento (positivo/negativo/neutral)
- Extraer temas y categorías relevantes
- Generar resúmenes ejecutivos
- Identificar tendencias y patrones
- Calcular métricas agregadas

**Inputs**:

- Review(s) a analizar
- Embeddings asociados (opcional, para contexto)
- Configuración de análisis (profundidad, temas específicos)

**Outputs**:

- Clasificación de sentimiento con score de confianza
- Lista de temas/categorías identificados
- Resumen ejecutivo (texto)
- Métricas numéricas (polaridad, intensidad)
- Timestamp de análisis

**Integraciones**:

- Google Gemini Laravel (`google-gemini-php/laravel`)
- Base de datos (PostgreSQL)
- Agent Embedding Generator (contexto)
- Agent Review Collector (datos)

**Modelos Usados**:

- Google Gemini: `gemini-2.0-flash` (default, rápido y económico)
- Google Gemini: `gemini-2.5-pro` (para análisis más complejos)
- Acceso mediante: `Gemini::generativeModel('gemini-2.0-flash')`

**Endpoints Relacionados**:

- `POST /v1/insights/generate` (autenticado, síncrono)
- `POST /v1/insights/generate/stream` (autenticado, streaming)
- `GET /v1/insights` (autenticado)
- `GET /v1/insights/{id}` (autenticado)
- `GET /v1/insights/summary` (autenticado, resumen ejecutivo)

**Estructura de Insights**:

```json
{
  "sentiment": {
    "label": "positive|negative|neutral",
    "score": 0.0-1.0,
    "confidence": 0.0-1.0
  },
  "themes": [
    {
      "name": "string",
      "relevance": 0.0-1.0,
      "mentions": ["texto relevante"]
    }
  ],
  "summary": "texto resumen ejecutivo",
  "metrics": {
    "polarity": -1.0 to 1.0,
    "intensity": 0.0-1.0
  }
}
```

**Notas de Implementación**:

- Soportar análisis de review individual o batch
- Generar insights incrementales (no regenerar todo)
- Cachear insights para reviews sin cambios
- Streaming para análisis de grandes volúmenes

---

## Flujo de Procesamiento

### Flujo Completo de un Review

1. **Review Collector** recibe review

   - Valida y normaliza datos
   - Almacena en BD
   - Dispara job asíncrono

2. **Embedding Generator** (asíncrono)

   - Genera embedding del texto
   - Almacena embedding asociado al review

3. **Insight Evaluator** (asíncrono o bajo demanda)
   - Analiza review usando IA
   - Genera insights estructurados
   - Almacena insights asociados

### Flujo de Búsqueda Semántica

1. Usuario envía query de búsqueda
2. **Embedding Generator** genera embedding de la query
3. Sistema busca reviews con embeddings similares (cosine similarity)
4. Retorna reviews ordenados por relevancia

---

## Configuración de Agentes

### Variables de Entorno

```env
# Google Gemini
GEMINI_API_KEY=your_gemini_api_key_here
GEMINI_BASE_URL=https://generativelanguage.googleapis.com/v1beta/
GEMINI_REQUEST_TIMEOUT=30

# Modelos de Gemini
GEMINI_MODEL_EMBEDDING=text-embedding-004
GEMINI_MODEL_ANALYSIS=gemini-2.0-flash
GEMINI_MODEL_ANALYSIS_PRO=gemini-2.5-pro

# Configuración de Agentes
EMBEDDING_DIMENSION=768  # text-embedding-004 usa 768 dimensiones
INSIGHT_CACHE_TTL=3600
REVIEW_BATCH_SIZE=100
```

### Configuración por Agente

Cada agente debe tener su propia clase de configuración en `config/agents.php`:

```php
return [
    'review_collector' => [
        'validation_rules' => [...],
        'batch_size' => env('REVIEW_BATCH_SIZE', 100),
    ],
    'embedding_generator' => [
        'model' => env('GEMINI_MODEL_EMBEDDING', 'text-embedding-004'),
        'dimension' => env('EMBEDDING_DIMENSION', 768), // text-embedding-004 usa 768
        'cache_enabled' => true,
    ],
    'insight_evaluator' => [
        'model' => env('GEMINI_MODEL_ANALYSIS', 'gemini-2.0-flash'),
        'model_pro' => env('GEMINI_MODEL_ANALYSIS_PRO', 'gemini-2.5-pro'),
        'cache_ttl' => env('INSIGHT_CACHE_TTL', 3600),
        'streaming_enabled' => true,
    ],
];
```

---

## Manejo de Errores

Cada agente debe manejar errores de forma consistente:

- **Errores de Gemini API**: Retry con backoff exponencial
- **Errores de validación**: Retornar mensajes claros al usuario
- **Errores de procesamiento**: Loggear y notificar (opcional)
- **Timeouts**: Configurar timeouts apropiados por operación

---

## Testing de Agentes

Cada agente debe tener tests unitarios que cubran:

- Funcionalidad principal
- Manejo de errores
- Integraciones con otros agentes
- Casos límite
- Mocks de Gemini usando `Gemini::fake()` (proporcionado por el paquete)

---

## Referencias

- [ARCHITECTURE.MD](./ARCHITECTURE.MD) - Arquitectura del sistema
- [BUSINESS_RULES.MD](./BUSINESS_RULES.MD) - Reglas de negocio
- [EXECUTION_PLAN.MD](./EXECUTION_PLAN.MD) - Plan de ejecución
