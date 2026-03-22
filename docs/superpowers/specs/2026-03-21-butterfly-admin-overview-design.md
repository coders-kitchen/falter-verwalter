# Butterfly Admin Species Detail Design

Date: 2026-03-22
Status: Approved in brainstorming, pending written-spec review

## Goal

Improve butterfly administration by introducing a dedicated admin species detail page that gives a clear read-only overview of the current species data without forcing users into edit mode.

The first iteration should keep the existing overview table workflow largely intact, preserve the existing modal editing flow, and turn the species breadcrumb level into a real navigable page.

## Scope

### In scope

- Add a dedicated admin species detail page as a real parent page for species-related administration
- Keep the existing admin species overview table as the main list entry point
- Make the species breadcrumb element on related subpages navigable by linking it to the new detail page
- Show read-only species information on the detail page
- Provide a prominent top action bar for:
  - Edit
  - Plants
  - Distribution Areas
  - Generations
- Reuse the existing edit modal for editing from the detail page
- Keep plants, distribution areas, and generations as dedicated subpages reached through actions
- Add feature coverage for the detail page and updated breadcrumb behavior

### Out of scope

- Inline editing directly on the detail page
- Reworking the overview table into an inline inspection UI
- Previewing plants, distribution areas, or generations on the detail page in the first iteration
- Surfacing obsolete legacy species fields such as:
  - `pupal_duration_days`
  - `red_list_status_de`
  - `red_list_status_eu`
  - `abundance_trend`
  - `protection_status`
- Replacing the existing edit modal
- Broader species-model cleanup beyond ignoring the obsolete fields in this feature

## Recommended Approach

Use a dedicated read-only species detail page as the new canonical middle layer in the admin flow.

This keeps the current overview table familiar, matches the breadcrumb structure users already expect, and fits the existing modeling approach where plants, distribution areas, and generations are handled as dedicated species subpages. It also avoids overloading the table with more density or turning the edit modal into a navigation hub.

## Architecture

### Page ownership

Keep the current admin species overview table as the list page. Add a new admin species detail route and page that becomes the canonical parent context for species-related administration.

The resulting hierarchy should be:

- `Dashboard > Arten` for the list page
- `Dashboard > Arten > [Art]` for the new species detail page
- `Dashboard > Arten > [Art] > Pflanzen/Verbreitungsgebiete/Generationen` for existing subpages

This means the species breadcrumb on subpages stops being a passive label and becomes a real navigable admin page.

### Behavioral intent

The new detail page is read-only in the first iteration. It should improve orientation and inspection, not introduce a second editing paradigm.

Editing continues to use the existing modal flow. Plants, distribution areas, and generations continue to use their existing dedicated managers. The detail page serves as the stable hub between the overview table and those subpages.

## UI Design

### Header and navigation

The new species detail page should start with:

- breadcrumb navigation
- the species common name as the main heading
- the scientific name as supporting text
- a prominent top action bar

The action bar should provide:

- `Bearbeiten`
- `Pflanzen`
- `Verbreitungsgebiete`
- `Generationen`

`Bearbeiten` should open the existing edit modal. The other actions should continue into the existing dedicated subpages.

### Read-only content

The detail page should present a rich read-only overview focused on current, meaningful species data.

The first iteration should show:

- common name
- scientific name
- genus
- family
- tags
- all assigned habitats
- size category
- hibernation stage
- adult phagy level
- larval phagy level
- generations per year
- special features

`gender_differences` is considered obsolete for this design and should not be surfaced.

### Relationship areas

Plants, distribution areas, and generations should not be previewed inline on the detail page in the first iteration. They remain action-led areas, reached through the top action bar.

This keeps the detail page focused and avoids duplicating information already managed more effectively in dedicated subpages.

## Data Flow and Loading

### Detail-page data

The detail route should load the species with the lightweight relations needed for the read-only overview:

- genus
- family
- tags
- habitats

The page should not load full plants, distribution areas, or generations datasets because those are not shown inline in this iteration.

### Overview-table behavior

The overview table should remain the main list entry point and keep its current action-oriented workflow. This feature should add the new detail page without requiring a redesign of the table itself.

The species name in the overview table should become the primary link to the new detail page. Existing action buttons for plants, distribution areas, generations, and editing should remain available so the current list workflow is preserved.

### Breadcrumb updates

The existing species subpages for plants, distribution areas, and generations should update their species breadcrumb item from plain text into a real link to the new species detail route.

## Error Handling and UX Guardrails

- The page remains read-only except for opening the existing edit modal.
- Missing optional values such as `genus`, `special_features`, phagy values, or `hibernation_stage` should render stable placeholders rather than blank gaps.
- Empty tags and habitats should render a clear empty state instead of disappearing.
- The species breadcrumb item on subpages must be a real link to the new detail route.
- The design must not depend on obsolete leftover species attributes.
- Normal Laravel model binding behavior is sufficient if a species no longer exists.

## Testing Strategy

Add feature-level coverage for:

- rendering the new admin species detail page
- rendering the approved read-only fields correctly
- placeholder behavior for empty optional values
- empty and filled states for tags and habitats
- opening the existing edit modal from the detail page
- action links from the detail page to plants, distribution areas, and generations
- breadcrumb updates on species subpages so the species label links to the new detail page

Also include a regression-style check that the existing overview-table workflow still reaches the species-related admin actions correctly.

## Implementation Notes

To stay aligned with the current codebase:

- preserve the existing overview table as the entry list
- add the species detail page as a new middle layer rather than replacing existing pages
- keep editing in the existing modal
- keep plants, distribution areas, and generations in their current dedicated managers
- avoid using obsolete species attributes in new UI decisions
- keep the first iteration focused on navigation and visibility, not on broader model cleanup

## Success Criteria

This design is successful when an administrator can:

- open a dedicated species detail page from the admin flow by using the linked species name in the overview table
- understand the current species data without opening edit mode
- use the top action bar to jump into the existing plants, distribution areas, and generations workflows
- navigate back to the species detail page from those subpages via breadcrumbs

while the overview table, edit modal, and existing subpage managers continue to work within their current responsibilities.
