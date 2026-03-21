# Butterfly Admin Overview Design

Date: 2026-03-21
Status: Approved in brainstorming, pending written-spec review

## Goal

Improve the butterfly admin interface so administrators can inspect the current information of a butterfly directly from the list view without opening the edit modal.

The first iteration should focus on visibility and quick access to existing actions. Inline editing inside the list is explicitly out of scope for now.

## Scope

### In scope

- Enhance the butterfly admin list with a hybrid overview layout
- Show richer butterfly summary information directly in each row
- Support expanding a row to reveal a read-only detail panel
- Provide quick actions from the expanded panel for:
  - Edit
  - Plants
  - Distribution Areas
  - Generations
- Reuse existing edit and related management flows where possible
- Add Livewire feature coverage for the new overview behavior

### Out of scope

- Full inline editing in the list
- Replacing the existing edit modal
- Redesigning species administration beyond the butterfly list workflow
- Tag-specific quick actions outside the existing edit flow
- Multi-row expansion in the first iteration

## Recommended Approach

Use a hybrid species admin list:

- each row shows a strong compact summary for fast scanning
- one row at a time can expand into a richer read-only detail panel
- the detail panel offers quick actions into existing workflows

This approach solves the visibility problem without taking on the risk and complexity of turning the list into a full editing surface.

## Architecture

### Existing page ownership

Keep the current butterfly species admin page as the home for this feature. The page should evolve from a mostly action-oriented list into a two-layer interface:

- a collapsed scan layer for fast overview
- an expanded inspect-and-act layer for richer context and quick actions

The current species manager should remain the orchestration point, but the design should create clearer internal boundaries between:

- summary row rendering
- expanded detail rendering
- quick-action triggers
- existing edit/modal integration

### Design intent

This is a workflow enhancement, not a new administration subsystem. The design should prioritize faster understanding of current butterfly data while keeping persistence and validation behavior inside already-existing flows.

## UI Design

### Collapsed row summary

Each butterfly row should always show:

- common name
- scientific name
- genus
- threat status
- counts for plants, distribution areas, and generations
- a small tag preview

The collapsed row should stay compact enough for scanning, but informative enough that admins can judge whether they need to expand the row at all.

### Expanded detail panel

Expanding a row should reveal a structured inline panel with richer read-only information.

The first iteration should prioritize overview information such as:

- taxonomy context relevant to the species
- threat status
- tags
- relationship summaries for plants, distribution areas, and generations
- any other already-available current species facts that are cheap to surface and useful in review workflows

### Quick actions

The expanded panel should provide these quick actions:

- Edit
- Plants
- Distribution Areas
- Generations

The chosen interaction direction is to open the existing modal or flow directly from the list page when possible, rather than forcing full page navigation away from the overview.

If an existing related workflow cannot be opened cleanly inline with the current architecture, the implementation may fall back to the current navigation behavior, but that fallback should be treated as secondary.

## Data Flow and Loading

### Summary data

The butterfly list query should preload the data required for the collapsed state, including:

- genus information
- threat status
- counts for related plants, distribution areas, and generations
- tags needed for a capped preview

This avoids repeated entry into edit mode just to inspect basic current state.

### Expanded data

The expanded panel should load richer species context in a predictable way without introducing obvious N+1 behavior.

Implementation may either:

- preload everything if the cost is acceptably small, or
- load the extra detail only when a row expands

The important design constraint is that the list remains responsive and that expansion does not depend on accidental lazy-loading behavior.

### Expansion model

Only one butterfly row should be expanded at a time in the first iteration. This keeps the page visually manageable and reduces UI state complexity.

## Error Handling and UX Guardrails

- Zero-count relationships should still render stable badges or placeholders rather than disappearing.
- Tag previews in the collapsed row should be capped, with overflow indicated cleanly instead of making rows expand unpredictably.
- The expanded panel should remain read-only in this iteration.
- If a quick action cannot open inline through the existing architecture, it should gracefully fall back to the existing navigation path rather than introducing an awkward partial flow.
- The overview layer should not introduce new partial-save or inline-validation states.

## Testing Strategy

Add Livewire feature tests that cover:

- summary row rendering of common name, scientific name, genus, threat status, counts, and tag preview
- expanded panel rendering of richer read-only information
- single-row expansion behavior
- quick actions invoking the intended existing flow or target
- stable rendering of empty relationships and placeholder states

Also add regression-style coverage to ensure later refactors do not silently drop the required summary fields or relationship counts.

## Implementation Notes

To stay aligned with the current codebase:

- preserve the existing species admin page as the main entry point
- reuse existing modal and management flows instead of creating parallel editing mechanisms
- keep the first iteration read-only at the overview layer
- avoid unrelated species-manager refactors unless a specific boundary improvement is needed to support the feature cleanly

## Success Criteria

This design is successful when an administrator can:

- scan butterfly rows and understand the current state of a species without opening edit
- expand one butterfly inline to inspect richer read-only information
- launch the most common existing species-related workflows directly from that inline context
- avoid repeatedly entering and leaving the edit modal just to inspect current data

while the underlying editing and validation logic continues to live in the existing flows.
