# Web Route Contract: Configurable Legal Notice

**Feature**: `003-admin-impressum`  
**Date**: 2026-04-06

## Public Route

### `GET /impressum`

**Route name**: `impressum.index`

**Audience**: Public visitors and authenticated users

**Behavior**:
- Always returns HTTP 200.
- Renders the public legal notice page in the public layout.
- If a `LegalNotice` record exists, displays the structured content from that record.
- If no record exists, renders a neutral placeholder state instead of failing.

**Rendered content contract**:
- Required block: publisher name
- Required block: postal address
- Required block: email
- Optional block: phone
- Optional block: supplementary text

## Admin Route

### `GET /admin/impressum`

**Route name**: `admin.impressum.index`

**Audience**: Authenticated admins only

**Behavior**:
- Guests are redirected to login by existing `auth` middleware.
- Authenticated non-admin users are blocked from accessing the page.
- Admin users receive the admin Blade wrapper containing the Livewire Impressum editor.

## Admin Form Contract

### Livewire payload

The Livewire component maintains a single form object with these fields:

| Field | Type | Required |
|-------|------|----------|
| `publisher_name` | string | yes |
| `street_address` | string | yes |
| `postal_code` | string | yes |
| `city` | string | yes |
| `email` | string | yes |
| `phone` | string | no |
| `supplementary_text` | string | no |

### Save behavior

- Validation runs before persistence.
- First valid save creates the singleton record.
- Later valid saves update the same record.
- Invalid input returns field-specific validation errors and leaves persisted data unchanged.

## Navigation Contract

- Public layout footer includes a visible link to `route('impressum.index')`.
- Admin sidebar includes a visible link to `route('admin.impressum.index')` for admins.
- No main top-navigation entry is added for the public site.
