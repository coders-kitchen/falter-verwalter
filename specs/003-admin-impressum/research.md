# Research: Configurable Legal Notice

**Feature**: `003-admin-impressum`  
**Date**: 2026-04-06  
**Status**: Complete

## Decision 1: Use a dedicated singleton-backed model

**Decision**: Store the Impressum in a dedicated `legal_notices` table with one application-managed record.

**Rationale**:
- The repository currently has no generic site-settings subsystem.
- A dedicated model keeps the feature simple, explicit, and aligned with the scoped requirement of exactly one site-wide legal notice.
- It leaves room for a future settings framework without overengineering this iteration.

**Alternatives considered**:
- Reusing an existing content table such as `changelog_entries`: rejected because the semantics and validation needs do not match legal notice content.
- Building a generic key-value site-settings table: rejected because it adds extra abstraction and implementation work not required for one clearly shaped content object.

## Decision 2: Edit the Impressum through a dedicated Livewire page

**Decision**: Implement `/admin/impressum` as a dedicated admin page backed by a single-purpose Livewire component.

**Rationale**:
- Existing admin pages in the repo use Blade entry pages plus Livewire components.
- The feature manages one singleton object, so a list-manager UI would introduce unnecessary complexity.
- Inline validation, save notifications, and prefilled form state fit naturally into the current Livewire approach.

**Alternatives considered**:
- Plain controller/form POST flow: rejected because the rest of the admin UI already uses Livewire patterns.
- Generic CRUD manager with modal: rejected because there is no list use case for a singleton record.

## Decision 3: Enforce admin-only editing in both route and component

**Decision**: Protect the admin page with `auth` middleware and an explicit admin check using `User::isAdmin()` in the route/component flow.

**Rationale**:
- Current admin routes are mostly protected only by `auth`, while the feature spec requires stricter access.
- Dual enforcement reduces the risk of accidental exposure if the component is mounted or reused elsewhere.
- This matches the project constitution's security and authorization requirements.

**Alternatives considered**:
- Auth-only protection: rejected because any authenticated viewer could otherwise reach legal notice editing.
- Component-only protection: rejected because route-level blocking provides earlier and clearer access rejection.

## Decision 4: Keep the public legal notice reachable from the footer

**Decision**: Add the public Impressum link to the shared footer in the public layout and expose the page at `/impressum`.

**Rationale**:
- The feature plan explicitly avoids adding it to the main top navigation.
- A footer link matches common legal notice placement and keeps public navigation uncluttered.
- It ensures reachability from any page using the public layout.

**Alternatives considered**:
- Top navigation entry: rejected because it would promote a legal utility page into primary discovery navigation.
- Only deep-link route without footer link: rejected because that would fail the reachability goal.

## Decision 5: Render a safe fallback when no Impressum exists

**Decision**: The public `/impressum` page should always render and show a neutral placeholder state if no legal notice has been configured yet.

**Rationale**:
- The spec explicitly requires a safe, non-broken public experience even before first configuration.
- Returning a server error or blank page would be operationally brittle and user-hostile.
- A placeholder state keeps the route stable during rollout and test environments.

**Alternatives considered**:
- HTTP 404 until configured: rejected because the route is meant to exist as the canonical legal entry point.
- Hardcoded default legal copy: rejected because it risks showing inaccurate legal information.
