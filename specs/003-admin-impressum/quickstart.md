# Quickstart: Configurable Legal Notice

**Feature**: `003-admin-impressum`  
**Audience**: Developers implementing and verifying the feature  
**Date**: 2026-04-06

## Goal

Add a site-wide Impressum that admins can maintain in the backend and visitors can read at `/impressum`.

## Implementation Sequence

1. Create the `legal_notices` migration and `App\Models\LegalNotice`.
2. Add the public `/impressum` route and Blade view with fallback rendering.
3. Add the admin `/admin/impressum` route, Blade wrapper, and `App\Livewire\ImpressumManager`.
4. Update the public footer and admin sidebar to link to the new page.
5. Add authorization checks for non-admin authenticated users.
6. Add Pest feature and Livewire tests for access, validation, singleton behavior, and public rendering.

## Local Verification

### Public flow

1. Open `/impressum` before any record exists.
2. Verify the page renders successfully and shows the fallback state.
3. Configure the legal notice in `/admin/impressum` as an admin.
4. Reload `/impressum`.
5. Verify required fields appear and optional fields only appear when filled.

### Admin flow

1. Sign in as an admin user.
2. Open `/admin/impressum`.
3. Submit the form with empty required fields and verify inline validation errors.
4. Submit a valid form and verify the success notification.
5. Re-open the page and verify previously saved values are prefilled.
6. Edit the existing record and verify only one `legal_notices` row exists afterward.

### Authorization flow

1. Visit `/admin/impressum` as a guest and verify redirect to login.
2. Visit `/admin/impressum` as a non-admin authenticated user and verify access is blocked.

## Suggested Test Commands

```bash
php artisan test --filter=Impressum
php artisan test --filter=DashboardTest
php artisan test --filter=Livewire
```

## Acceptance Checklist

- Public `/impressum` route exists and returns HTTP 200.
- Footer contains a link to the Impressum page.
- Admin page is reachable by admins only.
- First save creates the singleton record.
- Subsequent saves update the same record.
- Invalid submissions do not replace the last valid public content.
- Optional phone and supplementary text are hidden when empty.
