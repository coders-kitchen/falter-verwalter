# Distribution Area Level Administration Design

Date: 2026-03-21
Status: Approved in brainstorming, pending written-spec review

## Goal

Add an admin interface for maintaining distribution area layers (`distribution_area_levels`) so administrators can:

- create new layers
- rename existing layers
- change their descriptions
- reorder them

Assignment of distribution areas to layers is already implemented and stays out of scope for this design.

## Scope

### In scope

- A dedicated admin manager for `DistributionAreaLevel`
- Listing all layers with their current order
- Creating a new layer
- Editing an existing layer's name and description
- Reordering layers
- Showing whether a layer is currently used by distribution areas
- Validation and persistence rules needed for the above behavior
- Automated tests for the manager behavior

### Out of scope

- Deleting layers
- Editing `map_role`
- Editing `code` directly
- Reworking the existing distribution area assignment flow
- Drag-and-drop ordering

## Recommended Approach

Create a dedicated `DistributionAreaLevelManager` that follows the existing Livewire manager pattern used elsewhere in the app.

This is preferred over embedding layer management into the current distribution area manager because it keeps responsibilities clear:

- `DistributionAreaLevelManager` defines which layers exist and in what order
- `DistributionAreaManager` continues to assign distribution areas to those layers

This keeps the layer concept global and avoids overloading the existing distribution area administration screen.

## Architecture

### New admin manager

Add a new Livewire component and Blade view for `DistributionAreaLevelManager`, parallel to the existing admin managers.

The manager should:

- query `distribution_area_levels`
- order records by `sort_order`, then `name`
- load a usage count based on related `distribution_areas`
- render a table/list for management actions
- use a modal for create and edit flows

### Data model usage

The feature uses the existing `distribution_area_levels` table and `DistributionAreaLevel` model.

Relevant fields:

- `name`
- `code`
- `description`
- `sort_order`
- `map_role`

For this first version:

- `name`, `description`, and `sort_order` are managed by the UI
- `code` is system-managed
- `map_role` remains unchanged and hidden from the UI

## UI Design

### List view

The manager should show a compact admin table with these columns:

- Name
- Description
- Sort order
- Usage
- Actions

The usage column should show how many distribution areas currently reference each layer. This gives administrators context before making ordering changes.

### Actions

Each row should support:

- Edit
- Move up
- Move down

Create should be available as a primary action at the top of the screen.

### Modal form

The modal should be shared between create and edit.

Fields:

- `name` required text input
- `description` optional textarea
- `sort_order` required numeric input

On create, the modal should default `sort_order` to the next available position so the new layer lands at the end unless the admin chooses otherwise.

On edit, the modal should preload the existing values.

## Data Flow and Behavior

### Loading

On render, the manager loads all levels ordered by:

1. `sort_order`
2. `name`

It should also load the related usage count for each layer.

### Creating

When a new layer is created:

- validate the form
- generate a unique `code` from the entered name
- assign the submitted or default `sort_order`
- normalize ordering if needed
- save the record
- refresh the list

### Editing

When an existing layer is edited:

- validate the form
- update `name`
- update `description`
- update `sort_order`
- keep the existing `code` unchanged
- normalize ordering if needed
- refresh the list

### Reordering

The first version should use explicit move controls instead of drag-and-drop.

`Move up` and `move down` should swap the current layer with its immediate neighbor in the ordered list. This keeps the interaction simple, matches the existing admin style, and avoids adding client-side complexity.

If a row is already at the top or bottom, the action should no-op gracefully.

### Sort order normalization

If the admin edits `sort_order` directly in the modal, save should normalize the sequence so ordering stays consistent.

Normalization should ensure:

- the final order is deterministic
- duplicate sort positions do not persist
- the UI reflects the normalized sequence immediately after save

An acceptable implementation is to sort the affected list according to the intended target order and then rewrite `sort_order` values into a clean sequential series.

## Validation and Constraints

### Validation rules

- `name`: required, string, reasonable max length
- `description`: nullable string
- `sort_order`: required integer

### Code generation

`code` should not be editable in the UI.

Behavior:

- On create, derive `code` from the name using a slug-style format
- If the generated code already exists, append a suffix until it becomes unique
- On rename, do not regenerate `code`

This preserves stable identifiers while still allowing administrators to update display names.

### Concurrency

No special multi-user conflict handling is required in this version.

If two admins make changes at the same time, latest save wins. The next render should show the final normalized order.

## Error Handling

- Show normal validation feedback for invalid form input
- If code generation unexpectedly collides during persistence, surface the save error and keep the modal open
- Reordering actions at list boundaries should fail safely without breaking the page state

Delete is intentionally excluded to avoid dependency and assignment edge cases in this first version.

## Testing Strategy

Add Livewire feature tests that cover:

- creating a layer appends it with the next default sort order
- editing updates name and description
- moving a layer up swaps order with the previous layer
- moving a layer down swaps order with the next layer
- direct `sort_order` edits normalize to a stable final sequence
- generated codes remain unique for similar names
- the manager render includes usage counts

The goal is to verify business behavior through the public Livewire interface rather than through narrow internal unit tests.

## Implementation Notes

To stay aligned with the current codebase:

- follow the existing manager/component structure used by other Livewire admin screens
- keep the UI compact and consistent with the current administration area
- avoid introducing a larger refactor of distribution area management

## Success Criteria

This design is successful when an administrator can:

- open a dedicated screen for distribution area layers
- add a new layer without touching seed data
- rename an existing layer
- update its description
- change the display order of layers
- see whether a layer is currently used

without needing to modify assignments or edit database records manually.
