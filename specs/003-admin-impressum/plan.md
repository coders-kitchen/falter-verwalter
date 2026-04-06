# Implementation Plan: Configurable Legal Notice

**Branch**: `003-admin-impressum` | **Date**: 2026-04-06 | **Spec**: [spec.md](./spec.md)
**Input**: Feature specification from `/specs/003-admin-impressum/spec.md`

## Summary

Add a single, site-wide Impressum that can be maintained in the existing Laravel 12 admin backend and rendered publicly at `/impressum`. The implementation will introduce a dedicated singleton-backed Eloquent model, one migration, a Livewire admin form page for editing structured legal fields, a public Blade page for display, and route/navigation updates that keep the legal notice reachable from the footer while limiting editing to true admins.

## Technical Context

**Language/Version**: PHP 8.2, Laravel 12  
**Primary Dependencies**: Laravel Framework, Eloquent ORM, Livewire, Volt/Flux starter stack, Blade  
**Storage**: Existing relational Laravel database via migrations and Eloquent  
**Testing**: Pest + Laravel feature tests + Livewire component tests  
**Target Platform**: Server-rendered web application for browser-based public pages and admin pages  
**Project Type**: Single Laravel web application with Blade views, Livewire components, and web routes  
**Performance Goals**: Public legal notice page must render within normal page-response expectations (<500ms server response under normal load); admin save flow should complete without perceptible delay for a single-record update  
**Constraints**: No generic settings framework in this iteration; exactly one active Impressum record; admin editing must be blocked for non-admin authenticated users; public page must stay safe when no record exists  
**Scale/Scope**: One new singleton content entity, two new routes, one admin Livewire form, one public page, navigation updates, and focused regression coverage

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

### Constitutional Principles Alignment

✅ **I. Benutzerfreundlichkeit**
- Admin editing uses a dedicated form page instead of a list UI because the feature manages exactly one configuration object.
- Public visitors get a clearly labeled legal notice page and a stable footer entry point.
- Validation messages remain field-specific and understandable for non-technical admins.

✅ **II. Datenintegrität**
- Required legal fields are validated in the Livewire component before persistence.
- Singleton behavior is enforced in application flow by editing the first record only and never exposing multi-record CRUD.
- The last valid persisted state remains public until a new valid save succeeds.

✅ **III. Wartbarkeit**
- The feature follows established Laravel patterns already used in the repo: migration, Eloquent model, web routes, Blade wrappers, and Livewire manager/page components.
- Scope stays intentionally narrow and avoids prematurely building a generic site-settings subsystem.
- Tests cover access control, singleton persistence, validation, and public rendering.

✅ **IV. Suchbarkeit & Filterung**
- Not directly applicable as a primary feature concern; no search behavior is introduced.
- Legal notice reachability is handled through a permanent footer link rather than search.

✅ **V. Dokumentation**
- Planning artifacts define data model, route contracts, and implementation quickstart.
- Public/admin behavior and testing expectations are documented for follow-up task generation.

✅ **Sicherheit & Datenschutz**
- Editing is limited to authenticated users with `isAdmin() === true`.
- Public rendering exposes only explicitly maintained legal notice data.
- No additional personal-data collection flow is introduced.

✅ **Performance & Skalierung**
- The feature reads and writes a single record and adds negligible load.
- No extra query complexity beyond one singleton lookup on the public page and admin form.

**GATE STATUS**: ✅ PASSED

## Project Structure

### Documentation (this feature)

```text
specs/003-admin-impressum/
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/
│   └── web-routes.md
└── tasks.md
```

### Source Code (repository root)

```text
app/
├── Livewire/
│   └── ImpressumManager.php
├── Models/
│   └── LegalNotice.php
└── Providers/
    └── AppServiceProvider.php

database/
└── migrations/
    └── *_create_legal_notices_table.php

resources/views/
├── admin/
│   └── impressum.blade.php
├── livewire/
│   └── impressum-manager.blade.php
├── layouts/
│   ├── app.blade.php
│   └── public.blade.php
└── public/
    └── impressum.blade.php

routes/
└── web.php

tests/Feature/
├── DashboardTest.php
├── ImpressumPageTest.php
└── Livewire/
    └── ImpressumManagerTest.php
```

**Structure Decision**: Use the existing single Laravel application structure already established in the repository. Public pages remain Blade views under `resources/views/public`, admin entry pages remain simple Blade wrappers under `resources/views/admin`, business state for the admin editor lives in a dedicated Livewire component, and authorization continues to be enforced in web routes and component logic.

## Complexity Tracking

No constitution violations expected. No additional complexity justification required.

---

## Phase 0 Research Output Summary

- Chosen implementation pattern: singleton Eloquent model plus dedicated Livewire page, not a generic settings framework.
- Chosen access model: `auth` middleware at route level plus explicit admin gate inside route closure/component.
- Chosen public integration: footer link only, no top-nav addition.
- Chosen persistence model: structured required fields for publisher name, street/house number, postal code, city, and email; optional phone and supplementary legal text.

## Phase 1 Design Output Summary

1. **research.md**
   - Captures the singleton storage approach, authorization strategy, public fallback behavior, and UI integration decisions.

2. **data-model.md**
   - Defines the `LegalNotice` entity, required/optional fields, singleton constraints, and validation rules.

3. **contracts/web-routes.md**
   - Documents the public and admin route contracts plus the expected admin form payload.

4. **quickstart.md**
   - Lists the implementation sequence, test commands, and acceptance checks for local verification.

5. **Agent context update**
   - `update-agent-context.sh codex` should be run after artifacts are generated to refresh agent context with the current stack.

## Post-Design Constitution Check

✅ Re-checked after design: the planned design still satisfies usability, integrity, maintainability, security, and documentation requirements without introducing unnecessary architecture.
