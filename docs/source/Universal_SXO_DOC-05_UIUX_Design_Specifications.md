# Universal SXO WordPress Theme & Framework
## DOC-05 — Premium UI/UX & Design System Specifications
Draft 1.0 | G0 pending | No implementation authorized

### 1. Authority and design goals
Companion to Master Prompt V2.0, DOC-03 (127 action contracts) and DOC-04 (22 proposed ADRs). All 84 master requirements remain in scope for traceability, not launch commitment. The screen mapping preserves action IDs, priorities, owner, execution, permission and acceptance from those registries. New controls are design proposals and need new action contracts before implementation if not already covered. No code, Figma file, running UI, accessibility certification or measured metrics are supplied. Product name and visual identity are provisional. Design goal: comparable quality to premium themes with lower cognitive load, portability and evidence-driven SXO, not untested superiority.

### 2. Two isolated design systems
Admin CSS scoped to the Universal SXO admin root; do not override WP core or unrelated plugin admin screens. Admin appearance independent of public site tokens. Public defaults are neutral and overridable via theme.json, CSS custom properties and the authoritative design record defined in DOC-04. Preserve native editor parity. Use system font stacks by default; no external fonts, trackers or icon CDNs required. Theme-only settings remain usable without core plugin; persistent content tools require the appropriate plugin and are hidden or marked unavailable with reason.

| Token | Admin light | Admin dark | Use |
|---|---|---|---|
| canvas | #F8FAFC | #0F172A | app background |
| surface | #FFFFFF | #1E293B | panels |
| text | #0F172A | #F1F5F9 | primary copy |
| muted | #475569 | #CBD5E1 | secondary copy |
| border | #CBD5E1 | #475569 | visual separators; verify control boundaries |
| action | #2563EB | #93C5FD | light button / dark link or accent |
| action text | #FFFFFF | #0F172A | on action fill |
| success | #15803D | #86EFAC | icon + text |
| warning | #92400E | #FCD34D | icon + text |
| error | #B91C1C | #FCA5A5 | icon + text |
| focus | #2563EB | #93C5FD | visible outline, tested against adjacent surfaces |

Admin typography: system UI; 12px supporting metadata, 14px body, 16px section labels, 20px section headings, 28px page titles; 1.5 line height for body. 4px spacing base (4,8,12,16,20,24,32,40,48,64). Radius 6/8/12px; subtle shadows only for elevated layers. Controls target 40–44px height, at least applicable WCAG target size. Colors and combinations subject to contrast verification. Light/dark/system preference is a candidate user preference; map to general settings only after scope/schema approval. No color-only state.

Public defaults (proposal): canvas #FFFFFF, text #111827, muted #475569, accent #2563EB; semantic roles text/background/link/action/surface/border, configurable palette. Font stack system-ui, sans-serif; body fluid 16–18px, heading sizes fluid with clamp and bounded rem values; line length 65–75ch for prose; line height 1.55 body and 1.15–1.3 headings. Containers narrow 720px, standard 1200px, wide 1440px; 16–32px responsive gutters; spacing 4px scale. Design values exported as typed token keys, not arbitrary CSS. Contrast warning on selected color pairs; preserve custom content and builder-local overrides unless explicitly applying sync. RTL logical properties. No admin typography or layout styles leak to frontend.

### 3. Layout and responsive behavior
Desktop admin uses WP admin shell plus scoped app navigation (~220px where space permits); content max width 1440px; split inspector 320px when workspace permits; no double sticky navigation that obscures content. Tablet collapses secondary navigation into accessible menu and inspector into drawer; narrow/mobile one-column forms, full-width dialogs with internal scrolling, no fixed width canvas overflow. Tables use labeled responsive cards or a labeled scroll region; essential actions remain visible. Reference viewport checks at 320/390/768/1024/1440 CSS px, portrait/landscape, browser zoom 200% and 400% reflow where applicable. Breakpoints are content-driven; 768/1024 proposed defaults, not forced builder breakpoints. Admin layout must respect WP toolbar and safe areas. Preview sizes are illustrative CSS pixels, not device emulation claims. Provide open-in-preview-tab fallback when embedded preview blocked; never bypass frame policies. Preview draft settings isolated from live rendering. Preserve focused control on redraw, restore focus on close, and avoid live announcement spam.

### 4. Navigation and release visibility
P0: overview, general settings, onboarding, native appearance, modules where available, integrations, asset inspector, privacy/config transfer, native editor and frontend shell. P1: conditional template/grid/dynamic/motion builders, compatibility report, audit screens, conversion tools, WooCommerce enhancements and starter library. P2: native visual editor feasibility, experiments, agency/AI/staging. Only approved implemented actions visible/enabled in release. Mixed screens show only shipped controls; unavailable package may show actionable explanation without misleading CTA. WordPress capabilities and object checks determine both nav and backend permission. Hidden UI is never security boundary. Native WordPress admin menu remains intact. Deep links resolve authorized screen or clear forbidden/not-found state. Breadcrumbs show context, not filesystem paths.

### 5. Shared components and state rules
| Component | Behavior and acceptance |
|---|---|
| Button/link | Native button for action, link for navigation; accessible name, focus, disabled reason, loading label; avoid duplicate submissions; no inert release controls |
| Text/number/select | Persistent label, hint, unit, value and validation; field-level error and summary linked to invalid field; server validation authoritative |
| Color/font picker | Text alternative to swatch; valid color value, preview, contrast advisory; font fallback and licensing information; uploads require backend approval |
| Toggle | Explicit on/off text; pending state separate from persisted state; dependency confirmation; rollback display on failure |
| Tabs/filter | Semantic keyboard navigation; selected state; filter count and clear action; preserve supported filter state; use native links when navigation |
| Table/list | Sortable headers with state, page size limits, accessible row actions; no hidden bulk mutations; empty and no-results distinct |
| Drawer/modal | Labeled title, focus management, Escape when safe, return focus, scroll lock only as needed; destructive confirmation lists impact |
| Toast/inline status | Announce noncritical success politely; errors persistent until addressed; do not place important recovery instructions only in toast |
| Preview/canvas | Explicit unsaved state, breakpoint selector, fallback tab; keyboard reorder alternative to drag; save button does not imply publish |
| Job progress | queued/running/cancel requested/canceled/succeeded/failed/recovery required; determinate progress only if real total; reconnect without duplicate create |
| Evidence card | timestamp, origin, version, scope, unknown/not measured distinction; no fake score; source links only authorized |
| Diff/confirmation | Show old/new values, scope, unsupported fields, dependent changes and consequences; confirm separately for destructive or external action |

Shared form flow: load authorized revision -> edit local draft -> validate -> save -> display persisted revision -> refresh preview. Unsaved navigation warning only for changed fields. Save pending blocks repeated write; retry only after reconcile with server, idempotency for create/restore/import. 400/422 field or unsupported errors; 401/403 session/permission; 404 missing or hidden; 409 stale revision or dependency conflict with reload/diff; 429 retry-after; 500/503 show safe recovery and request ID, no secrets. Network loss means outcome unknown until status checked. Empty (no items), no matches, unavailable dependency, not measured, unsupported and denied are distinct. Skeletons do not show invented content. Do not expose stack traces. User can navigate away from nonblocking jobs and return via job ID.

### 6. Accessibility, localization and motion
Target WCAG 2.2 AA for supported components with manual keyboard, screen reader and automated checks; no claim of compliance yet. Test contrast 4.5:1 normal text, 3:1 large text and relevant non-text boundaries, visible focus, focus not obscured, target size and alternatives to drag, labels, landmarks and heading order. Test NVDA with Firefox/Chromium and VoiceOver with Safari where available. Use native semantics first, ARIA only where appropriate. Keyboard path through every actionable control, including drag alternative (move up/down/region); modal focus trap only while modal open. Respect prefers-reduced-motion; no essential information animated, no autoplay without pause where required; no hover-only controls; avoid unexpected focus changes. Localize user strings, dates, numbers and plurals; RTL logical order and 30% longer labels; test Arabic and Urdu script samples without claiming translation coverage. Frontend dark mode optional and separate from admin. No essential content hidden by responsive CSS except redundant navigation controls with equivalent access.

### 7. Screen specifications and action mapping
The following 40 surface records include UI screens, public interaction groups and non-UI execution groups. They are logical surfaces, not a promise of 40 independent WordPress admin routes. Runtime and engineering are explicitly not admin controls. Each mapped action retains its original priority. Controls not approved in G0 are absent from release. Shared state/accessibility rules apply to each surface.

#### overview — Overview & general settings
Navigation: Overview. Purpose: Show actual local status and configure appearance preferences.

Layout: Setup status; package/version inventory; audit cards with unknown state; general settings form.

Acceptance: No invented score; permission-filtered navigation; stale timestamps visible. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-ADM-001 | P0 | Open control center (GET /status) | Read local system state; show only permitted modules |
| ACT-ADM-002 | P0 | Save general settings (PATCH /settings/general) | Validate allowed keys/types; persist new revision |
| ACT-ADM-003 | P0 | Reset settings (POST /settings/reset) | Restore defaults only in selected scope |

#### onboarding — Setup wizard
Navigation: Overview / Setup. Purpose: Non-destructive initial configuration.

Layout: Stepper: profile, builder preference, preset, review; Skip and resume.

Acceptance: Skip preserves settings; wizard commits only approved choices. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-ADM-004 | P0 | Start or skip onboarding (PATCH /onboarding) | Persist wizard state without changing content |
| ACT-ADM-005 | P0 | Choose site profile (PATCH /onboarding) | Validate choices; stage settings for preview |
| ACT-ADM-006 | P0 | Complete onboarding (POST /onboarding/complete) | Apply selected settings; mark wizard complete |

#### modules — Module manager
Navigation: Components / Modules. Purpose: Manage dependencies and optional features.

Layout: Searchable module cards with enabled/dependency status; config drawer; impact confirmation.

Acceptance: Missing dependency disables enable action with reason; failed save preserves state. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-MOD-001 | P0 | Enable module (POST /modules/{id}/enable) | Check dependencies, compatibility and cycles; enable hooks |
| ACT-MOD-002 | P0 | Disable module (POST /modules/{id}/disable) | Disable hooks/assets; retain data |
| ACT-MOD-003 | P0 | Configure module (PATCH /modules/{id}/config) | Validate configuration and save only module scope |

#### design — Global design studio
Navigation: Global Design. Purpose: Manage website tokens with preview.

Layout: Token tabs, editable fields, responsive preview, undo draft, sticky save bar.

Acceptance: Unsaved preview does not mutate live site; reset is scoped; revision conflicts detected. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-DES-001 | P0 | Set global palette (PATCH /design) | Save canonical tokens; regenerate scoped styles |
| ACT-DES-002 | P0 | Configure typography (PATCH /design) | Validate ranges and available font faces; save tokens |
| ACT-DES-003 | P0 | Register local font (Native media upload + PATCH /design) | Validate MIME/signature, size and permission; register local face |
| ACT-DES-004 | P0 | Configure layout widths (PATCH /design) | Validate bounds and emit responsive CSS |
| ACT-DES-005 | P0 | Set responsive tokens (PATCH /design) | Validate ordered breakpoints and units; compile overrides |
| ACT-DES-006 | P0 | Preview design changes (Local editor preview) | Render isolated preview without publishing |
| ACT-DES-007 | P0 | Export design preset (GET /design/export) | Download versioned configuration without secrets |
| ACT-DES-008 | P0 | Import design preset (POST /design/import) | Validate checksum/schema; apply selected groups reversibly |
| ACT-DES-009 | P0 | Restore default design token (PATCH /design) | Reset selected token and invalidate generated CSS |
| ACT-DES-012 | P1 | Save scoped CSS (PATCH /design/css) | Validate scope; save versioned style; no executable scripts |

#### sync — Builder design sync
Navigation: Global Design / Sync. Purpose: Compare supported token mappings.

Layout: Provider picker; source/target diff; unsupported and unchanged rows; apply reviewed selection.

Acceptance: No silent overwrite or proprietary database writes; unavailable provider explains limitation. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-DES-010 | P1 | Preview builder token sync (POST /integrations/{id}/tokens/preview) | Show supported mapping, differences and unmapped values |
| ACT-DES-011 | P1 | Apply builder token sync (POST /integrations/{id}/tokens/apply) | Apply supported changes with reversible snapshot |

#### snapshots — Design snapshots
Navigation: Global Design / History. Purpose: Restore reviewed design versions.

Layout: Snapshot list with date/actor/scope; diff preview; restore confirmation.

Acceptance: Restore creates new revision; stale changes require fresh preview. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-DES-013 | P1 | Create design snapshot (POST /snapshots) | Store bounded versioned settings and supported templates |
| ACT-DES-014 | P1 | Preview snapshot restore (POST /snapshots/{id}/preview) | Show diff, dependencies and schema compatibility |
| ACT-DES-015 | P1 | Restore design snapshot (POST /snapshots/{id}/restore) | Restore supported configuration; preserve unrelated records |

#### header — Header & footer studio
Navigation: Theme Builder / Header & Footer. Purpose: Configure native shell and optional regions.

Layout: Desktop/tablet/mobile preview; region tree; inspector; reorder buttons; sticky controls.

Acceptance: No duplicate landmarks; native P0 settings separated from P1 drag/drop. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-HDR-001 | P0 | Configure native header (PATCH /design/header) | Validate media/menu IDs; save layout settings |
| ACT-HDR-002 | P0 | Configure native footer (PATCH /design/footer) | Validate registered slots; save settings |
| ACT-HDR-004 | P1 | Arrange header or footer regions (PATCH /templates/{id}) | Validate unique IDs and placement; save draft |
| ACT-HDR-005 | P1 | Configure sticky or transparent header (PATCH /templates/{id}) | Apply supported style; reserve layout space |

#### navigation — Navigation & mega menu
Navigation: Theme Builder / Navigation. Purpose: Configure existing WordPress menus.

Layout: Menu selector; hierarchy preview; column controls; keyboard guidance.

Acceptance: Preserve menu data; no JS-only navigation; Escape and focus restoration. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-HDR-006 | P1 | Configure mega menu (PATCH /design/navigation) | Validate hierarchy; save scoped settings |

#### templates — Template library
Navigation: Theme Builder / Templates. Purpose: Find and manage portable templates.

Layout: Filter location/status/provider; table with draft/published badges; row actions; pagination.

Acceptance: Only authorized objects shown; destructive actions confirmed; drafts not public. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-TPL-003 | P1 | Duplicate template (POST /templates/{id}/duplicate) | Copy content into independent draft with new IDs |
| ACT-TPL-007 | P1 | Unpublish template (POST /templates/{id}/unpublish) | Remove active assignment; native fallback renders |
| ACT-TPL-009 | P1 | Trash template (DELETE /templates/{id} (trash only)) | Move to trash; preserve recovery path |
| ACT-TPL-010 | P1 | List and filter templates (GET /templates) | Return only readable templates and current assignment status |

#### template-editor — Template editor & conditions
Navigation: Theme Builder / Editor. Purpose: Edit portable template and preview context.

Layout: Block editing canvas; condition tree; context selector; revisions; publish panel.

Acceptance: No double render; conflict preview; publish checks capabilities; revision recovery. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-TPL-001 | P1 | Create template draft (POST /templates) | Create plugin-owned draft with revision |
| ACT-TPL-002 | P1 | Edit template draft (PATCH /templates/{id}) | Validate block/component schema; save draft revision |
| ACT-TPL-004 | P1 | Save template conditions (PATCH /templates/{id}/conditions) | Validate target and condition precedence |
| ACT-TPL-005 | P1 | Preview template context (POST /templates/{id}/preview) | Render authorized preview without public publish |
| ACT-TPL-006 | P1 | Publish template (POST /templates/{id}/publish) | Activate one provider per location; invalidate cache |
| ACT-TPL-008 | P1 | Restore template revision (POST /templates/{id}/revisions/{revision}/restore) | Create new draft from prior revision |

#### grid — Grid & loop editor
Navigation: Theme Builder / Grid. Purpose: Build reusable cards and bounded queries.

Layout: Query controls; card editor; sample data; pagination preview.

Acceptance: Bound query count and visibility; public fallback links; no private fields. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-GRD-001 | P1 | Configure loop query (PATCH /templates/{id}) | Validate public visibility and bounded query |
| ACT-GRD-002 | P1 | Edit grid card layout (PATCH /templates/{id}) | Validate schema; save reusable card draft |

#### dynamic — Dynamic field picker
Navigation: Editor / Inspector. Purpose: Choose authorized data bindings.

Layout: Source picker; field search; type formatter; fallback value; sample preview.

Acceptance: Private fields absent; context escaping and empty fallback. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-DYN-001 | P1 | Bind dynamic field (PATCH /templates/{id}) | Validate allowlist; resolve typed value at render |
| ACT-DYN-002 | P1 | Preview dynamic binding (POST /templates/{id}/preview) | Render escaped preview for permitted data |

#### components — Pattern & block library
Navigation: Components. Purpose: Insert reusable semantic UI.

Layout: Categories; pattern previews; insert into existing editor; block inspector.

Acceptance: No external builder dependency for native patterns; accessible interaction. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-CMP-001 | P0 | Insert native pattern (Native block editor) | Insert standard editable block content |
| ACT-CMP-002 | P1 | Configure accordion or tabs (Native block editor) | Validate component schema; render accessible markup |
| ACT-SXO-011 | P1 | Insert answer or source block (Native block editor) | Save user-authored content in accessible block |

#### motion — Motion inspector
Navigation: Editor / Motion. Purpose: Configure optional effects.

Layout: Effect selector; duration/easing; reduced-motion preview; per-component reset.

Acceptance: Reduced-motion disables nonessential effects; content visible without JS. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-MOT-001 | P1 | Configure motion effect (Native block editor) | Validate limits; enqueue only used assets |

#### integrations — Integration manager
Navigation: Integrations. Purpose: Detect and configure adapters.

Layout: Builder/SEO/plugin tabs; version and ownership; preference picker; documentation.

Acceptance: Unknown is not certified; never auto-activate paid plugin or override SEO owner. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-INT-001 | P0 | Refresh adapter inventory (GET /integrations) | Detect installed/active versions and capabilities |
| ACT-INT-002 | P0 | Select builder preference (PATCH /integrations/preference) | Save preference without converting content |
| ACT-INT-006 | P1 | Assign Elementor Pro location (Native Elementor locations + adapter) | Respect Pro ownership and fallback |
| ACT-INT-008 | P1 | Inspect additional builder support (GET /integrations/{id}) | Report capabilities and limitations |
| ACT-INT-010 | P1 | Connect form style adapter (PATCH /integrations/{id}/config) | Apply scoped styles without changing submission security |
| ACT-INT-011 | P1 | Register field or industry adapter (PATCH /integrations/{id}/config) | Expose approved public fields and layouts |

#### compatibility — Compatibility & conflict report
Navigation: Integrations / Diagnostics. Purpose: Review test evidence and suspected conflicts.

Layout: Versioned records; evidence date; affected context; export; recommended action.

Acceptance: Separate detected and suspected conflict; no live auto-deactivation. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-MOD-004 | P1 | Run conflict diagnostics (POST /diagnostics/jobs) | Return evidence and confidence for potential conflicts |
| ACT-INT-013 | P1 | Inspect compatibility record (GET /integrations/{id}/evidence) | Show evidence date, scope and known issues |
| ACT-INT-014 | P1 | Export compatibility report (GET /integrations/report) | Redact paths, secrets and private metadata as appropriate |

#### audit-list — SXO audit workspace
Navigation: SXO Center. Purpose: Start, cancel and track bounded audits.

Layout: Page selector; check categories; job queue; progress with unknown totals; cancel.

Acceptance: Permission checked per page; no arbitrary URL; cancellation truthful. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SXO-001 | P1 | Run page audit (POST /audits) | Queue bounded local diagnostics with evidence and freshness |
| ACT-SXO-013 | P1 | Cancel audit job (POST /audits/{id}/cancel) | Stop future work at safe checkpoint; mark canceled |

#### audit-report — SXO findings report
Navigation: SXO Center / Findings. Purpose: Review evidence and recheck.

Layout: Severity filter; check ID/version; evidence; confidence; action recommendation; recheck.

Acceptance: Unknown data never counted as pass; no automatic SEO writes. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SXO-002 | P1 | View audit finding (GET /audits/{id}/findings/{finding}) | Show affected page, severity, confidence and remedy |
| ACT-SXO-003 | P1 | Recheck resolved finding (POST /audits/{id}/recheck) | Rerun selected rule; retain old evidence history |

#### seo — Search readiness & internal links
Navigation: SXO Center / Search. Purpose: Inspect indexability and content gaps.

Layout: Provider ownership; page findings; bounded scan controls; internal link suggestions.

Acceptance: Read-only diagnostics; no unapproved indexing/redirect changes. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SXO-005 | P1 | Inspect indexability (GET /audits/{id}/findings) | Report observed status, robots, canonical and limitations |
| ACT-SXO-006 | P1 | Select structured data provider (PATCH /sxo/providers) | Save explicit ownership and suppress duplicate theme markup |
| ACT-SXO-009 | P1 | Start internal link scan (POST /link-scans) | Queue bounded scan; store evidence and progress |
| ACT-SXO-010 | P1 | Review linking suggestions (GET /link-scans/{id}/findings) | Show contextual candidate; do not auto-insert |

#### publish — Pre-publish quality advisory
Navigation: Editor / Publish. Purpose: Show quality issues before publication.

Layout: Side panel: errors, warnings, unknown checks; recheck; native publish flow.

Acceptance: Advisory does not override WP publishing permissions; explicit documented blocking policy only. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SXO-012 | P1 | Review pre-publish advisory (GET /audits/{id}/findings) | Display warnings; allow editorial override by default |

#### conversion — Conversion & campaigns
Navigation: SXO Center / Conversion. Purpose: Configure placements, popups and opt-in events.

Layout: Placement list; device/language preview; frequency and consent; event mapping.

Acceptance: No fake urgency, intrusive overlay or sensitive field capture. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-CRO-001 | P1 | Create CTA placement (Native block/template editor) | Validate safe URL and accessible placement; save draft |
| ACT-CRO-002 | P1 | Configure announcement or popup (Native block/template editor) | Validate bounded settings and accessible behavior |
| ACT-CRO-004 | P1 | Map conversion events (PATCH /analytics/events) | Validate allowlist and deduplication key |

#### analytics — Analytics connections & experiments
Navigation: SXO Center / Analytics. Purpose: Authorize data providers and configure experiments.

Layout: Connection status/scopes; authorize/revoke; event schema; hypothesis and exposure.

Acceptance: Off by default; no sensitive data; revoke clears connection; P2 experiments separate. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-CRO-005 | P2 | Configure experiment (POST /experiments) | Validate design and store experiment draft |
| ACT-SXO-014 | P1 | Connect authorized analytics source (POST /analytics/connections) | Connect using minimum permissions; show authorized data freshness |
| ACT-SXO-015 | P1 | Disconnect analytics source (DELETE /analytics/connections/{id}) | Stop collection and remove local authorization; disclose retention |

#### performance — Performance & asset inspector
Navigation: Performance. Purpose: Inspect theme-owned assets and caches.

Layout: Asset list by owner/handle/bytes; page context; cache clear confirmation; recommendations.

Acceptance: No global purge or arbitrary dequeue; unknown metrics labeled. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-PERF-001 | P0 | Inspect theme assets (GET /performance/assets) | Show theme handles/dependencies, measured or unknown bytes |
| ACT-PERF-004 | P0 | Clear theme-owned derived cache (POST /performance/cache/clear) | Invalidate only theme-owned derived values |
| ACT-PERF-007 | P1 | Review asset recommendation (GET /performance/assets) | Show suggested optimization and dependencies without automatic removal |

#### responsive — Responsive inspector
Navigation: Performance / Responsive. Purpose: Detect layout issues on reference contexts.

Layout: Viewport controls; overflow report; evidence screenshot where available; issue navigation.

Acceptance: Cross-origin preview limitations explained; no silent CSS edits. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-PERF-006 | P1 | Run responsive inspection (POST /diagnostics/jobs) | Report heuristic overflow/clipping evidence |

#### commerce — Commerce settings
Navigation: Commerce. Purpose: Customize supported WooCommerce output.

Layout: Dependency status; product card editor; preview with sample data; store style settings.

Acceptance: WooCommerce owns pricing/stock/order state; gracefully unavailable without plugin. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-COM-002 | P1 | Configure product card (Native block/template editor) | Save presentation configuration; use live product data |

#### starter-library — Starter site library
Navigation: Starter Sites. Purpose: Discover and preview compatible blueprints.

Layout: Filter industry/builder; demo cards; dependency and licensing labels; detail preview.

Acceptance: Unsupported builder demos not offered as installable; previews do not import. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-STR-001 | P1 | Preview starter site (POST /imports/preview) | Validate dependencies, schema, licensing and list changes |
| ACT-STR-006 | P1 | Filter starter library (GET /starters) | Show compatible templates and dependency status |

#### starter-import — Starter import & recovery
Navigation: Starter Sites / Import. Purpose: Perform reviewed, recoverable imports.

Layout: Manifest preview; change summary; explicit import confirmation; job log; resume/rollback.

Acceptance: No unauthorized overwrite; rollback only owned unchanged records; show partial recovery. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-STR-002 | P1 | Import starter site (POST /imports) | Create tracked artifacts through journaled operations |
| ACT-STR-003 | P1 | Resume interrupted import (POST /imports/{id}/resume) | Resume only unfinished journal entries |
| ACT-STR-004 | P1 | Rollback starter import (POST /imports/{id}/rollback) | Remove/revert only unchanged owned artifacts; flag edits |

#### privacy — Privacy & data controls
Navigation: Settings / Privacy. Purpose: Manage consent and data lifecycle.

Layout: Data inventory; local defaults; tracking switches; export redacted diagnostics; cleanup review.

Acceptance: No remote transfer by default; destructive cleanup separately confirmed. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SEC-001 | P0 | Configure privacy preferences (PATCH /privacy) | Persist consent; default remote features off |
| ACT-SEC-002 | P1 | Export redacted diagnostics (GET /diagnostics/export) | Generate local sanitized report |
| ACT-SEC-003 | P1 | Request plugin data cleanup (POST /privacy/cleanup) | Remove only authorized plugin data; preserve core records |

#### configuration — Configuration transfer
Navigation: Settings / Import & Export. Purpose: Export and import validated configuration.

Layout: Scope selector; file picker; schema diff; conflicts; apply confirmation.

Acceptance: Reject invalid archives/schema; exclude secrets; use revision guard. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-STR-005 | P1 | Export supported starter config (GET /imports/export) | Build versioned manifest without secrets/private records |
| ACT-CFG-002 | P0 | Export configuration (GET /configuration/export) | Emit versioned config with checksums and dependency metadata |
| ACT-CFG-003 | P0 | Preview configuration import (POST /configuration/preview) | Validate schema, checksum, dependencies and conflicts; produce diff |
| ACT-CFG-004 | P0 | Apply configuration import (POST /configuration/import) | Apply supported settings with recovery journal |

#### updates — Staging & update safety
Navigation: Diagnostics / Updates. Purpose: Review staging checks and authorized rollback.

Layout: Environment identity; version/change diff; backup evidence; regression comparison; rollback.

Acceptance: No production update disguised as staging; failure recovery explicit. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-UPD-001 | P2 | Run staging regression check (POST /staging/jobs) | Compare pre/post smoke tests and screenshots |
| ACT-UPD-002 | P2 | Authorize staging update (POST /staging/{id}/authorize-update) | Use authorized update mechanism on staging only |
| ACT-UPD-003 | P2 | Request rollback (POST /staging/{id}/rollback) | Restore compatible package/data through approved procedure |

#### agency — Agency & client controls
Navigation: Agency. Purpose: Scope client capabilities and branding.

Layout: Role/capability preview; white label form; preview as role.

Acceptance: No role escalation or hidden required security notices. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-AGY-001 | P2 | Configure white label (PATCH /agency/branding) | Update permitted display strings; preserve required notices |
| ACT-AGY-002 | P2 | Configure client mode (PATCH /agency/client-mode) | Restrict UI within existing capabilities; never grant privilege |

#### ai — Optional AI tools
Navigation: Agency / AI. Purpose: Authorize scoped AI provider and review suggestions.

Layout: Provider/scopes/cost disclosure; request preview; suggestion diff; revoke.

Acceptance: No auto-publish; explicit external transfer; no secrets in logs. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-AGY-003 | P2 | Connect optional AI provider (POST /ai/connections) | Validate connection; store only necessary protected config |
| ACT-AGY-004 | P2 | Request AI design suggestion (POST /ai/suggestions) | Send minimal approved data; return draft suggestion |
| ACT-AGY-005 | P2 | Revoke external integration (DELETE /ai/connections/{id}) | Disable access and remove local credentials where applicable |

#### public-nav — Public navigation
Navigation: Frontend / Shell. Purpose: Navigate accessible website.

Layout: Header, skip link, menu button, mobile drawer, footer.

Acceptance: Keyboard, touch, Escape, focus restoration; no JS-only essential navigation. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-HDR-003 | P0 | Open and close mobile menu (Local browser interaction) | Toggle expanded state; manage focus and Escape |

#### public-search — Public site search
Navigation: Frontend / Search. Purpose: Discover public content.

Layout: Search form, results, suggestions, empty and pagination states.

Acceptance: Native GET search fallback; hidden content excluded; rate-limit suggestions. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-SXO-007 | P0 | Submit native search (Native WP search GET) | Return server-rendered public search results |
| ACT-SXO-008 | P1 | Request live search suggestions (GET /search/suggestions) | Debounce/rate-limit and return public matches |

#### public-grid — Public content & interactive blocks
Navigation: Frontend / Content. Purpose: Use filters and component controls.

Layout: Grid, pagination, tabs, accordion, carousel pause.

Acceptance: Keyboard accessible, no layout shift, semantic controls. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-GRD-003 | P1 | Filter and paginate grid (Native paginated public query) | Return accessible bounded results and crawlable pagination |
| ACT-CMP-003 | P1 | Operate component controls (Local browser interaction) | Update expanded/selected state and ARIA |
| ACT-MOT-002 | P1 | Pause carousel motion (Local browser interaction) | Respect user pause and reduced motion preferences |

#### public-cro — Public CTA & campaign
Navigation: Frontend / Conversion. Purpose: Offer nonintrusive conversion routes.

Layout: CTA links, dismissal control, accessible modal if used.

Acceptance: Frequency caps and mobile safe area; consent honored. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-CRO-003 | P1 | Dismiss popup or announcement (Local browser interaction) | Dismiss and respect configured local state |

#### public-shop — Public commerce experience
Navigation: Frontend / Shop. Purpose: Find and purchase products via WooCommerce.

Layout: Product card, filter, quick view, variation, cart, wishlist, side cart.

Acceptance: Use native session and validation; stock/price authoritative; accessible dialogs. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-COM-003 | P1 | Select variation or swatch (Native WooCommerce variation flow) | Use WooCommerce variation resolution |
| ACT-COM-004 | P1 | Open product quick view (GET /commerce/products/{id}/quick-view) | Show accessible dialog with public product information |
| ACT-COM-005 | P1 | Filter products (Native WooCommerce query / filters) | Query bounded public products |
| ACT-COM-006 | P1 | Add product to cart (Native WooCommerce cart flow) | Delegate authoritative validation and cart mutation to WooCommerce |
| ACT-COM-007 | P1 | Update or remove cart item (Native WooCommerce cart flow) | Delegate native cart validation and totals |
| ACT-COM-008 | P1 | Manage wishlist or comparison (GET/POST/DELETE /commerce/wishlist/{id?} (separate registered paths)) | Update bounded session/account list with appropriate ownership |
| ACT-COM-009 | P1 | Use sticky add-to-cart or side cart (Native WooCommerce cart + local UI) | Reuse native cart flow; announce updates accessibly |

#### native-editor — Native and external builder editor
Navigation: WordPress / Editor. Purpose: Edit content using approved existing tools.

Layout: Gutenberg or authorized builder surface; theme preview; native save flow.

Acceptance: No imitation of vendor UI; editor preview parity; support exact tested versions. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-INT-004 | P0 | Edit and render Gutenberg page (Native block editor/render) | Respect theme.json and editor styles |
| ACT-INT-005 | P0 | Render Elementor Free page (Native Elementor editor/render) | Honor content and canvas/full width contracts |
| ACT-INT-007 | P0 | Render WPBakery page (Native WPBakery editor/render) | Render existing shortcode content using supported integration |

#### runtime — Runtime/rendering contract
Navigation: Internal / No admin control. Purpose: Render frontend and manage lifecycle without fictitious controls.

Layout: Not a screen; expose diagnostic evidence only when authorized.

Acceptance: No duplicated metadata/templates; no unnecessary assets; safe fallback. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-INT-003 | P0 | Resolve template owner (Internal template resolver) | Choose explicit compatible owner or native fallback |
| ACT-INT-009 | P0 | Resolve SEO provider ownership (Internal SEO resolver) | Delegate to supported owner; avoid duplicate theme output |
| ACT-INT-012 | P0 | Respect cache and security integration (Internal lifecycle hooks) | Avoid competing redirects/minification/cache behavior |
| ACT-SXO-004 | P0 | Render search-safe native page (Internal template render) | Emit semantic landmarks, correct status and crawlable links |
| ACT-PERF-002 | P0 | Load conditional assets (Internal enqueue hooks) | Enqueue required dependency graph only |
| ACT-PERF-003 | P0 | Render responsive media (Internal media render) | Use intrinsic dimensions/srcset; avoid lazy confirmed LCP image |
| ACT-COM-001 | P0 | Render native WooCommerce layouts (Native WooCommerce templates) | Use WooCommerce hooks and native transaction behavior |
| ACT-CFG-001 | P0 | Migrate configuration schema (Internal migration runner / authorized WP-CLI) | Run idempotent migration with checkpoint and validation |

#### engineering — Engineering quality workflow
Navigation: Repository / No admin control. Purpose: Record tests and extension proof.

Layout: CI artifacts, test reports, SDK examples and release evidence.

Acceptance: No fake admin buttons for CLI/QA tasks; evidence tied to commit. Apply shared loading, empty, permission, error and success states.

| Action | Priority | Control or execution | Expected result |
|---|---|---|---|
| ACT-PERF-005 | P0 | Record benchmark run (Repository benchmark runner) | Store evidence; calculate agreed median and budgets |
| ACT-DEV-001 | P1 | Register extension adapter (Internal registration hook / repository SDK) | Validate interface and supported version; register extension |
| ACT-QA-001 | P0 | Record compatibility evidence (Repository evidence runner) | Mark only tested combination verified; tie to commit |
| ACT-QA-002 | P0 | Review visual regression baseline (Repository visual regression runner) | Record diff and manual review outcome |
| ACT-QA-003 | P0 | Record requirement acceptance (Repository acceptance review) | Update ledger to verified only when gates pass |
| ACT-MOT-003 | P2 | Evaluate visual editor prototype (Repository QA prototype) | Record undo/redo, keyboard, render and content portability results |

### 8. Key user journeys and wireframes
**J1 — First activation (P0).** WP appearance activation -> Overview (system status) -> optional wizard -> choose profile and builder preference -> preview design preset -> review changes -> save approved configuration -> return to overview. Skip keeps existing settings. Native theme remains usable if companion plugin absent. No starter content imported by wizard unless separately approved later.

**J2 — Global design (P0 with P1 sync).** Global Design -> token category -> adjust values -> unsaved preview -> validate -> save -> compare editor and frontend. Export/import uses reviewed schema, no secrets. P1 sync shows provider mapping and overrides before apply. Stale revision prompts reload and comparison. P1 snapshot restore creates new revision.

```text
GLOBAL DESIGN                    [Unsaved changes] [Save]
 Colors | Type | Spacing | Layout | Responsive
 [Token groups]    [Viewport: Desktop / Tablet / Mobile]
 [Editable fields] [Website preview / open preview tab]
 [Reset category]  [Preview status / unsupported mappings]
```

**J3 — Template publication (P1).** Template library -> draft -> editor -> select location -> add conditions -> preview target context -> compare owner/overlap -> advisory -> authorized publish -> verify native fallback and affected pages. Unpublish leaves recoverable draft; trash needs permission. Condition editing and preview are not publication. Use native block editor first; proprietary editor remains P2 research.

```text
TEMPLATE EDITOR                     [Draft] [Preview] [Publish]
 [Block tree]     [Canvas / native editor]   [Inspector]
                  [Context + viewport]       [Conditions]
 [Revisions]     [Owner / conflict notice]  [Priority]
```

**J4 — SXO audit (P1).** Choose authorized page and checks -> run job -> queued/running -> findings grouped by search, accessibility, UX and conversion -> inspect evidence -> edit through original owner -> recheck -> compare dated result. Unknown metrics never produce a pass or fictitious percentage. Cancel is requested then confirmed by service; results retained per policy. No auto-change of SEO settings.

```text
SXO CENTER                         [Select page] [Run audit]
 Last audit: not audited / actual timestamp
 Search | UX | Accessibility | Conversion
 [Severity / status filter] [Evidence list]
 [Check detail] [Source] [Recommendation] [Recheck]
```

**J5 — Starter website (P1).** Filter site type and builder -> inspect detail, licenses and dependencies -> dry-run changes -> confirm import -> job log -> verify completion; on failure resume or recovery journal rollback. Never silently overwrite existing content. Show which records were skipped or changed; rollback may be partial if later edits occurred.

**J6 — Commerce (P0 native / P1 advanced).** Detect WooCommerce -> native product/checkout rendering -> configure approved product card enhancements -> test variations, stock errors, cart and keyboard modal. Product prices, order and payment stay with WooCommerce. No custom payment flow.

**J7 — Diagnostics and recovery.** Review actual detected version/asset issue -> read evidence and severity -> apply only authorized safe settings -> recheck. Export redacted report (P1); staging update/rollback (P2) requires explicit staging identity, backup, compatible schema and confirmation. No auto-deactivation or live-site update.

### 9. Frontend design system and industry blueprints
Universal layouts: content page, home, single, archive, search, 404, product/shop/cart/checkout/account when WooCommerce available. Native header and footer with accessible menu, skip link, search form, responsive images; meaningful page titles and links; no duplicate landmarks. Components: buttons, cards, badges, hero, gallery, accordion, tabs, alerts, testimonials, pricing and comparison, breadcrumbs, responsive grids. Use original/authorized media; alt text authoring guidance; stable image dimensions; no forced animation. Pattern/block controls reuse core editor where possible. Content remains readable with JS disabled; native search and pagination work. Internal design tokens have stable names and typed defaults; theme.json integration follows DOC-04. No blanket CSS reset of vendor widgets. Scope custom builder styles per provider, preserving vendor controls. Scoped CSS editor P1 follows authorization and restrictions in DOC-04.

Starter design proposals: real estate (property search, listing card, detail and enquiry), agency (service, portfolio, case study, contact), ecommerce (catalog, product and cart), restaurant (menu, hours and contact; ordering only via approved plugin), corporate (services, proof, team, lead), portfolio (projects, skills, contact). These are planned starter compositions, not imported demo files or full business systems. Each later demo needs matching builder, manifest, original/licensed media, accessible and responsive test evidence. Do not promise all 210 aspirations at launch.

### 10. Performance & implementation handoff
Admin bundle loaded only on own screen; lazy-load complex inspector tabs; virtualize large lists only with keyboard/screen-reader testing or prefer bounded pagination. Public assets loaded by actual active module and context; no editor bundle on public routes. Avoid expensive live preview on every keystroke; debounce noncritical refresh, cancel obsolete requests, preserve input. No heavy animation default. Proposed performance acceptance inherits DOC-04 budgets and controlled fixtures, not guaranteed Lighthouse scores. No new external font/icon libraries assumed. Design sync cannot override third-party controls without tested adapter support. Developer handoff per screen: component tree, token definitions, data source, action ID, execution channel, actor/capability, field schema, loading/empty/error/success, keyboard behavior, responsive variants, screenshots and tests once implemented. This draft has no actual UI screenshots or code.

### 11. Design acceptance matrix and QA gates
| Gate | Evidence required before acceptance |
|---|---|
| UI-01 navigation | authorized roles see only valid released routes; direct URL access verified |
| UI-02 forms | invalid input, stale revision, offline and successful persistence; no phantom success |
| UI-03 accessibility | manual keyboard, focus, screen reader, contrast and axe report per component/fixture |
| UI-04 responsiveness | screenshots and interaction tests at reference widths, zoom, RTL, long labels |
| UI-05 template precedence | builder-owned/native fallback fixtures; no duplicate header/footer/metadata |
| UI-06 SXO integrity | known findings, unknown evidence, cancel/recheck; no unauthorized SEO mutation |
| UI-07 destructive operations | diff, confirmation, permission, stale revision and recovery evidence |
| UI-08 commerce | session ownership, variations, cart errors and native checkout fixture |
| UI-09 performance | admin/public isolation, conditional assets and reproducible benchmark reports |
| UI-10 traceability | each shipped control linked to approved contract and test evidence; no inert controls |

### 12. Open design decisions and next gate
Proposed visual identity, font scale, spacing, route groupings and P0/P1 surface exposure require approval. Exact UI field schemas, endpoint payloads, supported builder licenses and test environment remain pending. Native editor research stays P2. Additional UI conveniences (admin appearance preference, unsaved-state handling, keyboard reordering) require explicit contract expansion or approved mapping before coding; no new action IDs silently added. No practical usability or accessibility test was run. Next: DOC-06 security threat model, testing matrix and release QA; then DOC-07 final master documentation and G0 approval. No implementation until explicitly authorized.

Appendix: machine-readable DOC-05 registry contains all 127 action mappings with requirement IDs, execution, permissions, original input, success/failure, and acceptance. 40 logical surface groups; 38 UI/public/native-editor groups plus 2 non-UI groups. All entries proposed; zero verified actions.
