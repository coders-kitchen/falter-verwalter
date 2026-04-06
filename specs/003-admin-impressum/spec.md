# Feature Specification: Configurable Legal Notice

**Feature Branch**: `003-admin-impressum`  
**Created**: 2026-04-06  
**Status**: Draft  
**Input**: User description: "Wir benötigen ein Impressum. Es soll möglich sein, dieses im Admin-Backend zu konfigurieren."

## Clarifications

### Session 2026-04-06

- Q: Soll das Impressum nur als Freitext gepflegt werden oder aus validierbaren Pflichtfeldern plus ergänzendem Freitext bestehen? → A: Strukturierte Pflichtfelder für Name, Anschrift, Kontakt plus optionales Freitextfeld.
- Q: Soll es genau ein globales Impressum geben oder mehrere Impressen pro Sprache, Mandant oder Domain? → A: Genau ein globales Impressum für die gesamte Website.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Maintain Legal Notice Content (Priority: P1)

As an administrator, I want to maintain the legal notice content in the admin backend so that the published site always shows current legal contact and publisher information without requiring developer intervention.

**Why this priority**: The legal notice must be maintainable by the responsible team at all times to reduce legal risk and avoid deployment-dependent content changes.

**Independent Test**: Can be fully tested by updating the legal notice in the admin backend, publishing the change, and verifying that the public legal notice page shows the updated content.

**Acceptance Scenarios**:

1. **Given** a signed-in administrator with access to site settings, **When** the administrator opens the legal notice configuration and enters the required legal notice details, **Then** the system saves the content and confirms that the update was successful.
2. **Given** an existing legal notice configuration, **When** the administrator changes one or more fields and saves the update, **Then** the public legal notice reflects the latest saved values.

---

### User Story 2 - View Legal Notice on the Public Site (Priority: P2)

As a visitor, I want to open the legal notice from the public site so that I can quickly find the legally required publisher and contact information.

**Why this priority**: The configured content only delivers value if visitors can reliably reach and read it from the public-facing site.

**Independent Test**: Can be fully tested by navigating to the public legal notice page and confirming that all configured content is visible and readable.

**Acceptance Scenarios**:

1. **Given** a legal notice has been configured, **When** a visitor opens the legal notice page, **Then** the page shows the currently published legal notice content in a readable format.
2. **Given** the legal notice content has been updated by an administrator, **When** a visitor reloads the legal notice page after the update is saved, **Then** the visitor sees the updated content instead of the previous version.

---

### User Story 3 - Prevent Incomplete Publication (Priority: P3)

As an administrator, I want the system to prevent incomplete legal notice entries from being published so that the public site does not show obviously missing mandatory information.

**Why this priority**: Validation reduces the chance of accidental legal compliance issues caused by incomplete edits.

**Independent Test**: Can be fully tested by attempting to save a legal notice with missing required information and confirming that the system blocks the save with clear guidance.

**Acceptance Scenarios**:

1. **Given** an administrator leaves required legal notice fields empty, **When** the administrator attempts to save the configuration, **Then** the system rejects the save and identifies the missing information.
2. **Given** the legal notice configuration contains all required information, **When** the administrator saves it, **Then** the system accepts the change and makes it available on the public site.

---

### Edge Cases

- What happens when no legal notice has been configured yet? The public site must still offer a legal notice destination and show a clear fallback state that does not expose broken layout or system errors.
- How does the system handle very long legal notice text? The content must remain readable on the public page and editable in the admin backend without truncating saved information.
- What happens when an administrator removes content from a previously complete legal notice? The system must prevent saving an invalid state and retain the last valid public version until a new valid version is saved.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The system MUST provide a dedicated legal notice page on the public site.
- **FR-002**: The system MUST allow authorized administrators to create and update the legal notice content in the admin backend.
- **FR-003**: The system MUST present the public legal notice page using the latest successfully saved legal notice content.
- **FR-004**: The system MUST store the legal notice as structured content with separate required fields for publisher name, postal address, and contact information, plus an optional free-form supplementary legal text field.
- **FR-005**: The system MUST validate that all required legal notice information is present before accepting a save.
- **FR-006**: The system MUST show clear validation feedback when required legal notice information is missing or invalid.
- **FR-007**: The system MUST restrict legal notice editing to users with permission to manage website administration content.
- **FR-008**: The system MUST make the legal notice publicly accessible without requiring sign-in.
- **FR-009**: The system MUST preserve the previously saved legal notice content until a replacement version has been saved successfully.
- **FR-010**: The system MUST support updating the legal notice without requiring a code change or deployment.
- **FR-011**: The system MUST manage exactly one active legal notice configuration for the entire website.

### Key Entities *(include if feature involves data)*

- **Legal Notice Configuration**: The maintainable set of legal notice details displayed to visitors, including separate required fields for publisher identity, postal address, and contact information plus optional supplementary legal text.
- **Site-wide Scope**: The legal notice configuration applies uniformly to the entire website and is not varied by language, domain, or tenant.
- **Administrator**: An authorized backend user who can maintain website content and is allowed to edit the legal notice.
- **Public Visitor**: Any person accessing the public site who needs to view the legal notice without authentication.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Administrators can complete a legal notice update from opening the configuration to successful save in under 3 minutes.
- **SC-002**: 100% of attempted saves with missing required legal notice information are blocked before publication.
- **SC-003**: Visitors can reach the legal notice page in 2 clicks or fewer from any primary public navigation path where legal links are shown.
- **SC-004**: After a valid update is saved, the updated legal notice is visible on the public page on the next page load.
- **SC-005**: In acceptance testing, 95% of reviewers can identify publisher and contact information on the legal notice page within 30 seconds.

## Assumptions

- The application provides exactly one active legal notice for the entire website rather than separate legal notices per locale, tenant, or domain.
- The same legal notice content is shown to all public visitors.
- The responsible organization knows which legal fields are required for its jurisdiction and will maintain the content accordingly.
- Legal notice content changes should take effect immediately after a successful save.
- The legal notice editor uses structured required fields for core legal data and an optional free-form field for additional legal wording.
