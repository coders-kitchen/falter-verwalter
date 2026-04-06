---

description: "Task list for configurable legal notice implementation"

---

# Tasks: Configurable Legal Notice

**Input**: Design documents from `/specs/003-admin-impressum/`  
**Prerequisites**: plan.md (required), spec.md (required), research.md, data-model.md, contracts/, quickstart.md

**Tests**: Tests are included because the plan explicitly requires feature coverage for public rendering, auth rules, validation, and singleton behavior.

**Organization**: Tasks are grouped by user story to enable independent implementation and testing of each story.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story this task belongs to (e.g. `US1`, `US2`, `US3`)
- Every task includes the exact file path to change

## Path Conventions

- Laravel application code: `app/`, `routes/`, `database/`, `resources/views/`
- Feature tests: `tests/Feature/`
- Livewire tests: `tests/Feature/Livewire/`
- Spec artifacts: `specs/003-admin-impressum/`

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Prepare the feature scaffolding and align naming/entry points with the current Laravel app structure.

- [x] T001 Review the feature artifacts in `specs/003-admin-impressum/spec.md`, `specs/003-admin-impressum/plan.md`, and `specs/003-admin-impressum/data-model.md`
- [x] T002 [P] Review existing admin/public route and layout patterns in `routes/web.php`, `resources/views/layouts/app.blade.php`, and `resources/views/layouts/public.blade.php`
- [x] T003 [P] Review current admin authorization behavior in `app/Models/User.php` and `tests/Feature/DashboardTest.php`

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Add the shared domain object, persistence, routing hooks, and base authorization flow required by all user stories.

**⚠️ CRITICAL**: No user story work should begin until this phase is complete.

- [x] T004 Create the legal notice migration in `database/migrations/*_create_legal_notices_table.php`
- [x] T005 [P] Create the singleton-backed Eloquent model in `app/Models/LegalNotice.php`
- [x] T006 Update public and admin route registration in `routes/web.php` for `impressum.index` and `admin.impressum.index`
- [x] T007 Create the admin page wrapper in `resources/views/admin/impressum.blade.php`
- [x] T008 Create the public page view shell in `resources/views/public/impressum.blade.php`
- [x] T009 Create the admin Livewire component class in `app/Livewire/ImpressumManager.php`
- [x] T010 Create the admin Livewire component view in `resources/views/livewire/impressum-manager.blade.php`
- [x] T011 Add explicit admin-only access enforcement for the new admin page in `routes/web.php` and `app/Livewire/ImpressumManager.php`

**Checkpoint**: Migration, model, routes, and admin page skeleton exist so user stories can be implemented safely.

---

## Phase 3: User Story 1 - Maintain Legal Notice Content (Priority: P1) 🎯 MVP

**Goal**: Admins can create and update the single site-wide Impressum from the backend without a deployment.

**Independent Test**: Sign in as an admin, open `/admin/impressum`, save a valid legal notice, reopen the page, and confirm the form is prefilled and the persisted content updates instead of creating duplicates.

### Tests for User Story 1

- [x] T012 [P] [US1] Add admin route access tests for the Impressum page in `tests/Feature/DashboardTest.php`
- [x] T013 [P] [US1] Create Livewire save/create/update tests in `tests/Feature/Livewire/ImpressumManagerTest.php`

### Implementation for User Story 1

- [x] T014 [US1] Implement fillable fields, casts, and singleton lookup helpers in `app/Models/LegalNotice.php`
- [x] T015 [US1] Implement form state loading, save logic, and success notifications in `app/Livewire/ImpressumManager.php`
- [x] T016 [US1] Build the admin Impressum form with required and optional fields in `resources/views/livewire/impressum-manager.blade.php`
- [x] T017 [US1] Mount the Livewire Impressum manager on the admin page in `resources/views/admin/impressum.blade.php`
- [x] T018 [US1] Add the admin sidebar navigation entry for the Impressum page in `resources/views/layouts/app.blade.php`

**Checkpoint**: Admins can maintain one persisted Impressum record end-to-end.

---

## Phase 4: User Story 2 - View Legal Notice on the Public Site (Priority: P2)

**Goal**: Visitors can reliably open and read the current legal notice from the public site.

**Independent Test**: Open `/impressum` as a guest, verify the page renders successfully, then save content as an admin and confirm the public page shows the updated legal notice with optional fields rendered only when present.

### Tests for User Story 2

- [x] T019 [P] [US2] Create public page rendering and fallback tests in `tests/Feature/ImpressumPageTest.php`
- [x] T020 [P] [US2] Extend public page tests in `tests/Feature/ImpressumPageTest.php` to cover optional phone and supplementary text visibility

### Implementation for User Story 2

- [x] T021 [US2] Implement public route rendering and fallback data loading in `routes/web.php`
- [x] T022 [US2] Build the public Impressum page content blocks and empty-state fallback in `resources/views/public/impressum.blade.php`
- [x] T023 [US2] Add the footer link to the public layout in `resources/views/layouts/public.blade.php`

**Checkpoint**: The public Impressum page is always reachable and correctly reflects the latest saved record.

---

## Phase 5: User Story 3 - Prevent Incomplete Publication (Priority: P3)

**Goal**: Invalid or incomplete Impressum edits are rejected with clear feedback, while the last valid public version remains unchanged.

**Independent Test**: As an admin, submit the Impressum form with missing required fields or an invalid email, confirm inline validation errors appear, and verify the public page still shows the previously saved valid content.

### Tests for User Story 3

- [x] T024 [P] [US3] Add validation failure coverage for required fields and invalid email in `tests/Feature/Livewire/ImpressumManagerTest.php`
- [x] T025 [P] [US3] Add persisted-state protection coverage after invalid submit in `tests/Feature/Livewire/ImpressumManagerTest.php`

### Implementation for User Story 3

- [x] T026 [US3] Add validation rules, custom messages, and field attribute labels in `app/Livewire/ImpressumManager.php`
- [x] T027 [US3] Add inline validation error rendering and required/optional field hints in `resources/views/livewire/impressum-manager.blade.php`
- [x] T028 [US3] Ensure invalid submissions do not overwrite persisted content in `app/Livewire/ImpressumManager.php`

**Checkpoint**: The admin form blocks incomplete publication and protects the last valid public content.

---

## Phase 6: Polish & Cross-Cutting Concerns

**Purpose**: Finish regression coverage, consistency, and local verification across all stories.

- [x] T029 [P] Add route-name and access regression assertions for non-admin authenticated users in `tests/Feature/DashboardTest.php` and `tests/Feature/Livewire/ImpressumManagerTest.php`
- [x] T030 [P] Verify local developer instructions still match implementation in `specs/003-admin-impressum/quickstart.md`
- [x] T031 Run and fix the focused feature test suite from `tests/Feature/DashboardTest.php`, `tests/Feature/ImpressumPageTest.php`, and `tests/Feature/Livewire/ImpressumManagerTest.php`

---

## Dependencies & Execution Order

### Phase Dependencies

- **Phase 1: Setup** has no dependencies and can start immediately.
- **Phase 2: Foundational** depends on Setup and blocks all user-story implementation.
- **Phase 3: US1** depends on Foundational completion.
- **Phase 4: US2** depends on Foundational and benefits from US1 because public rendering needs persisted content to validate the happy path.
- **Phase 5: US3** depends on US1 because validation protections apply to the admin editor introduced there.
- **Phase 6: Polish** depends on the desired user stories being complete.

### User Story Dependencies

- **US1 (P1)**: No story dependency after Foundational; this is the MVP.
- **US2 (P2)**: Can start after Foundational, but full validation of updated public content depends on US1 save flow.
- **US3 (P3)**: Builds directly on the US1 admin form and should follow it.

### Within Each User Story

- Tests should be written before or alongside the implementation they verify.
- Model and route behavior should be in place before finishing page rendering.
- Livewire validation must be added before final regression verification.

---

## Parallel Opportunities

- `T002` and `T003` can run in parallel during setup.
- `T005`, `T007`, `T008`, `T009`, and `T010` can run in parallel after the migration shape is decided.
- In US1, `T012` and `T013` can run in parallel, and the model helper work in `T014` can proceed alongside the admin view work in `T016`.
- In US2, `T019` and `T020` can run in parallel before finishing the public page implementation.
- In US3, `T024` and `T025` can run in parallel before final validation UX polish.

---

## Parallel Example: User Story 1

```bash
# Tests in parallel
Task: "Add admin route access tests in tests/Feature/DashboardTest.php"
Task: "Create Livewire save/create/update tests in tests/Feature/Livewire/ImpressumManagerTest.php"

# UI and model work in parallel
Task: "Implement fillable fields and singleton helpers in app/Models/LegalNotice.php"
Task: "Build the admin Impressum form in resources/views/livewire/impressum-manager.blade.php"
```

---

## Parallel Example: User Story 2

```bash
# Public page tests in parallel
Task: "Create public page rendering and fallback tests in tests/Feature/ImpressumPageTest.php"
Task: "Extend public page tests for optional fields in tests/Feature/ImpressumPageTest.php"

# Navigation and page rendering in parallel
Task: "Build the public Impressum page in resources/views/public/impressum.blade.php"
Task: "Add the footer link in resources/views/layouts/public.blade.php"
```

---

## Implementation Strategy

### MVP First

1. Complete Phase 1 and Phase 2.
2. Complete Phase 3 (US1) and verify admin create/update flow.
3. Stop and validate the singleton admin workflow before continuing.

### Incremental Delivery

1. Deliver US1 to enable backend maintenance of the Impressum.
2. Add US2 so the public page becomes reachable and readable.
3. Add US3 so invalid edits are blocked and regressions are prevented.

### Validation Gates

1. After US1: admin-only page access works and a single record can be created/updated.
2. After US2: public `/impressum` always renders and footer navigation exists.
3. After US3: invalid submissions fail without changing the public legal notice.

---

## Notes

- All tasks use the current Laravel/Livewire structure already present in the repository.
- `AGENTS.md` and spec artifacts do not need further updates during implementation unless the implementation plan changes materially.
- Commit after each completed phase or logical checkpoint group.
