# TASK_ID_FILES.MD - Plantilla

## Descripción

Este archivo lista los archivos relevantes y requeridos para la tarea `TASK_ID`. Reemplaza `TASK_ID` con el identificador de la tarea específica (ej: `PHASE_1_SETUP`, `PHASE_2_AUTH`, etc.).

---

## Archivos Requeridos

### Configuración
- [ ] `config/agents.php` - Configuración de agentes
- [ ] `config/gemini.php` - Configuración de Gemini (generado por el paquete)
- [ ] `.env.example` - Variables de entorno de ejemplo

### Migraciones
- [ ] `database/migrations/XXXX_XX_XX_XXXXXX_create_[table]_table.php`

### Modelos
- [ ] `app/Models/[Model].php`

### Controllers
- [ ] `app/Http/Controllers/Api/V1/[Controller].php`

### Requests (Validación)
- [ ] `app/Http/Requests/Api/V1/[Request].php`

### Resources (API Responses)
- [ ] `app/Http/Resources/Api/V1/[Resource].php`

### Services
- [ ] `app/Services/[Service].php`

### Agents
- [ ] `app/Agents/[Agent].php`

### Jobs
- [ ] `app/Jobs/[Job].php`

### Routes
- [ ] `routes/api.php` - Rutas API

### Tests
- [ ] `tests/Unit/[Test].php`
- [ ] `tests/Feature/Api/V1/[Test].php`

### Seeders
- [ ] `database/seeders/[Seeder].php`

---

## Archivos de Referencia

### Documentación
- [ ] `docs/Agents.MD` - Definición de agentes
- [ ] `docs/BUSINESS_RULES.MD` - Reglas de negocio
- [ ] `docs/ARCHITECTURE.MD` - Arquitectura del sistema
- [ ] `docs/EXECUTION_PLAN.MD` - Plan de ejecución

### Archivos Relacionados
- [ ] `app/Providers/AppServiceProvider.php` - Service providers
- [ ] `app/Providers/RouteServiceProvider.php` - Route providers

---

## Dependencias de Archivos

### Orden de Creación/Modificación
1. Migraciones
2. Modelos
3. Services/Agents
4. Jobs (si aplica)
5. Requests
6. Controllers
7. Resources
8. Routes
9. Tests
10. Seeders (si aplica)

---

## Notas

- Marca con [x] los archivos que ya existen y necesitan modificación
- Marca con [ ] los archivos que necesitan ser creados
- Actualiza este archivo según el progreso de la tarea

