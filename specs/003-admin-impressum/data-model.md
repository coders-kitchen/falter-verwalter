# Data Model: Configurable Legal Notice

**Feature**: `003-admin-impressum`  
**Date**: 2026-04-06  
**Status**: Design Phase

## Overview

This feature introduces the first site-wide configuration entity in the project: a singleton-backed legal notice record that is edited by admins and displayed publicly.

## Entity Relationships

```text
User (admin only)
  └── edits → LegalNotice (application-level singleton)

Public Visitor
  └── reads → LegalNotice (public page rendering)
```

No foreign-key relationship is required for the initial implementation. The legal notice is a standalone content entity.

## Entity Definition

### LegalNotice

**Purpose**: Stores the single active legal notice shown on the public site and managed in the admin backend.

**Table**: `legal_notices`

| Column | Type | Constraints | Notes |
|--------|------|-------------|-------|
| `id` | BIGINT | PK, auto increment | |
| `publisher_name` | string | required | Legal publisher / responsible organization |
| `street_address` | string | required | Street and house number |
| `postal_code` | string | required | Postal / ZIP code |
| `city` | string | required | City or locality |
| `email` | string | required | Public contact email |
| `phone` | string | nullable | Optional public contact phone |
| `supplementary_text` | text | nullable | Optional extra legal wording |
| `created_at` | timestamp | nullable | |
| `updated_at` | timestamp | nullable | |

## Validation Rules

- `publisher_name`: required, string, max 255 characters
- `street_address`: required, string, max 255 characters
- `postal_code`: required, string, max 32 characters
- `city`: required, string, max 255 characters
- `email`: required, valid email, max 255 characters
- `phone`: nullable, string, max 100 characters
- `supplementary_text`: nullable, string

## Singleton Behavior

The database does not need a special singleton constraint for v1. Singleton semantics are enforced in application flow:

1. Admin UI loads the first `LegalNotice` record ordered by primary key.
2. First successful save creates the record if none exists.
3. Subsequent saves update the existing record instead of creating a second one.
4. No list/create/delete UI is exposed to admins.

This keeps implementation straightforward while still satisfying the product requirement of exactly one active legal notice.

## State Transitions

```text
[No record]
   ↓ first successful admin save
[Configured legal notice]
   ↓ valid admin update
[Configured legal notice updated]
```

Invalid edits do not create a new state. The currently persisted record remains the public source of truth until a valid save succeeds.

## Read/Write Patterns

### Admin read
- Load first `legal_notices` record for prefilled form state.
- If no record exists, return empty form defaults.

### Admin write
- Validate form input.
- Use create-once / update-existing behavior.
- Dispatch a success notification after persistence.

### Public read
- Load the first `legal_notices` record.
- Render required fields in structured sections.
- Only render `phone` and `supplementary_text` if present.
- Show a neutral fallback state when no record exists.

## Indexing

No additional custom index is required beyond the primary key because the table holds one effective record and is only accessed by singleton lookups.
