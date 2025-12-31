# Documentación Vibe Engineering - Review Insights API

Este directorio contiene toda la documentación estructurada para el desarrollo asistido por IA del proyecto Review Insights API.

## 📋 Archivos de Contexto Base

Estos archivos deben leerse antes de comenzar cualquier tarea:

1. **[Agents.MD](./Agents.MD)** - Define los 3 agentes de IA del sistema:

   - Agent ReviewCollector
   - Agent EmbeddingGenerator
   - Agent InsightEvaluator

2. **[BUSINESS_RULES.MD](./BUSINESS_RULES.MD)** - Reglas de negocio organizadas por categorías:

   - BR-AUTH-XXX: Autenticación y autorización
   - BR-REV-XXX: Reglas de reviews
   - BR-AI-XXX: Reglas de procesamiento con IA
   - BR-SEARCH-XXX: Reglas de búsqueda
   - BR-DATA-XXX: Reglas de datos
   - BR-API-XXX: Reglas de API
   - BR-QUAL-XXX: Reglas de calidad
   - BR-PERF-XXX: Reglas de performance
   - BR-SEC-XXX: Reglas de seguridad
   - BR-BIZ-XXX: Reglas de negocio específicas

3. **[ARCHITECTURE.MD](./ARCHITECTURE.MD)** - Arquitectura completa del sistema:

   - Stack tecnológico
   - Estructura del proyecto
   - Modelos de datos
   - Flujos de datos
   - Endpoints de la API
   - Integraciones externas
   - Decisiones arquitectónicas (DA-XXX)

4. **[EXECUTION_PLAN.MD](./EXECUTION_PLAN.MD)** - Plan de ejecución por fases:
   - 11 fases de desarrollo
   - Checklist de calidad por fase
   - Estructura de ramas Git
   - Comandos útiles

## 📖 Documentación de Uso

5. **[API_USAGE_EXAMPLES.MD](./API_USAGE_EXAMPLES.MD)** - Ejemplos prácticos:

   - Ejemplos con curl
   - Configuraciones para Postman
   - Todos los endpoints documentados
   - Manejo de errores

6. **[AGENT_PROMPT_TEMPLATE.MD](./AGENT_PROMPT_TEMPLATE.MD)** - Template de prompts:
   - Prompt base para agentes IA
   - Ejemplos de uso
   - Variaciones para diferentes tipos de tareas
   - Checklist para agentes

## 📝 Plantillas para Tareas

Para cada tarea específica, crea archivos siguiendo estas plantillas:

7. **[TASK_TEMPLATE_FILES.MD](./TASK_TEMPLATE_FILES.MD)** - Lista de archivos requeridos
8. **[TASK_TEMPLATE_PLAN.MD](./TASK_TEMPLATE_PLAN.MD)** - Plan detallado de ejecución
9. **[TASK_TEMPLATE_REFERENCE_OUTPUTS.MD](./TASK_TEMPLATE_REFERENCE_OUTPUTS.MD)** - Referencias de implementaciones

### Cómo Usar las Plantillas

Para una tarea específica (ej: `PHASE_2_AUTH`):

1. Copia las plantillas:

   ```bash
   cp TASK_TEMPLATE_FILES.MD PHASE_2_AUTH_FILES.MD
   cp TASK_TEMPLATE_PLAN.MD PHASE_2_AUTH_PLAN.MD
   cp TASK_TEMPLATE_REFERENCE_OUTPUTS.MD PHASE_2_AUTH_REFERENCE_OUTPUTS.MD
   ```

2. Completa los archivos con información específica de la tarea
3. Actualiza según el progreso
4. Referencia estos archivos cuando uses agentes IA

## 🔄 Flujo de Trabajo Recomendado

### Para Desarrolladores

1. **Antes de comenzar una tarea**:

   - Lee Agents.MD, BUSINESS_RULES.MD, ARCHITECTURE.MD
   - Revisa EXECUTION_PLAN.MD para ver la fase actual
   - Crea archivos TASK*ID*\* para la tarea

2. **Durante el desarrollo**:

   - Sigue las reglas de BUSINESS_RULES.MD
   - Respeta la arquitectura en ARCHITECTURE.MD
   - Actualiza los archivos TASK*ID*\* según progreso
   - Escribe tests según BR-QUAL-001

3. **Antes de commitear**:
   - Verifica que GrumPHP pasa (BR-QUAL-002)
   - Todos los tests pasan
   - Documentación actualizada

### Para Agentes IA

1. **Usa el prompt template**:

   - Copia el contenido de AGENT_PROMPT_TEMPLATE.MD
   - Agrega la tarea específica
   - Incluye referencias a los documentos relevantes

2. **Referencia los documentos**:

   - Siempre menciona qué reglas de BUSINESS_RULES.MD aplican
   - Verifica que sigues ARCHITECTURE.MD
   - Consulta Agents.MD para agentes involucrados

3. **Sigue el plan**:
   - Revisa EXECUTION_PLAN.MD para contexto
   - Usa archivos TASK*ID*\* si existen para la tarea

## 📚 Referencias Externas

- [VIBE-ENGINEERING.MD](../VIBE-ENGINEERING.MD) - Metodología base
- [README.md](../README.md) - Documentación general del proyecto

## 🎯 Objetivo

Esta documentación está diseñada para:

- **Mejorar resultados de agentes IA**: Contexto estructurado y claro
- **Consistencia**: Todos siguen las mismas reglas y arquitectura
- **Eficiencia**: Menos tiempo en clarificaciones, más en desarrollo
- **Calidad**: Reglas explícitas que se pueden validar

---

**Nota**: Esta documentación debe actualizarse según evoluciona el proyecto. Mantén los documentos sincronizados con el código.

