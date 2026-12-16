# Universal SXO WordPress Theme & Framework
## DOC-03 — Functional Action Contracts & Feature Registry

**Version:** 1.0 draft | **Date:** 14 December 2026 | **Master reference:** Master Prompt V2.0

**Status:** Proposed; G0 remains open. No coding, test execution, certification or implementation approval is implied. This companion document preserves the 84 requirements and 22 proposed ADRs in V2.0; it does not supersede them. Release priorities here are suggested action-level slices and must be reconciled at G0, particularly mixed P0/P1 requirements. This registry is a baseline of known actions, not a finalized screen-by-screen inventory. New UI controls must get contracts before implementation/release.

### 1. Shared execution contract (applies to every action)

- **Roles:** A = authorized site administrator with action-specific capability; E = content/template editor with object-level access; P = authorized publisher with object-level publish permission; V = public visitor or owner of the current authenticated/session object; SYS = trusted internal render or lifecycle hook (not a publicly writable API); QA = authorized test/release operator; DEV = authorized extension developer. A+CSS and E+DEL require additional relevant CSS or deletion capability. Exact capability names, routes, schemas and DB mappings are pending DOC-04. Role labels are not authorization checks.
- All write actions require server-side capability and object checks, request validation and appropriate CSRF protection for authenticated browser writes; public actions use appropriate session isolation, native protections and abuse controls. Nonce alone is never authorization. Reject unauthorized requests without mutation or private-data disclosure. Escape output in context, use safe WP APIs and bound inputs/queries. Never execute arbitrary code from configuration.
- All writes must persist only documented owned data. Use revision checks where concurrent editing matters; apply idempotency for retries of imports/migrations/jobs where required. Multi-record writes need a documented recovery journal and compensating steps, not assumed WordPress-wide transaction atomicity. Preview/dry-run/read actions must not publish or silently change business data.
- Standard UI states: initial, loading, success, empty, validation error, permission denied, unavailable dependency and retryable failure as applicable. Report truthful outcomes; preserve prior state on failed validation, and disclose partial changes if recovery is needed. Destructive or external actions need explicit confirmation and scope. Redact secrets and avoid PII in logs.
- Proposed shared error vocabulary: INVALID_INPUT, FORBIDDEN, NOT_FOUND, CONFLICT, DEPENDENCY_UNAVAILABLE, UNSUPPORTED_VERSION, RATE_LIMITED, JOB_FAILED, RECOVERY_REQUIRED. Map to transport/status codes at DOC-04; do not expose raw traces. Public rendering should fall back safely where appropriate.
- Every action receives a positive test, invalid input test, permission/ownership test where relevant, missing-dependency test where relevant, and failure/retry test for persistent writes. Record actual run result, commit SHA, environment, fixture and artifact. UI actions also require keyboard/responsive checks as applicable. The per-action acceptance case below supplements these shared tests; none has been run.
- Lifecycle: proposed → approved → implemented → verified; blocked/deferred available with reason. No evidence means not verified. Approved release denominator remains unset until G0.

### 2. Registry summary

- 84 requirement sections mapped to actions and/or engineering acceptance obligations.
- 127 proposed functional action contracts: 46 P0, 71 P1, 10 P2.
- 22 inherited proposed ADRs; no architecture decisions accepted yet.
- Verified actions: 0. Approved release scope: pending.

### 3. Feature traceability register

| ID | Feature | V2 priority | Action references | Engineering acceptance obligation |
|---|---|---|---|---|
| REQ-001 | Vision | P0 | Engineering only | Independent theme activation and content render without companion plugins; outcome-based comparison only. |
| REQ-002 | Users and outcomes | P0 | Engineering only | Representative novice and professional workflow task tests with recorded completion and usability findings. |
| REQ-003 | Competitive research | P0 | Engineering only | Versioned competitor evidence plus equivalent controlled benchmark fixtures; paid access outstanding. |
| REQ-004 | Product packaging and boundaries | P0 | Engineering only | Package boundary review; theme switch preserves plugin-owned data; missing dependencies fail gracefully. |
| REQ-005 | Release scope and editions | P0 | Engineering only | G0 release manifest with exact P0/P1/P2 and edition boundaries; no entitlement implementation before approval. |
| REQ-006 | Requirements traceability | P0 | Engineering only | Traceability lint: stable unique IDs, explicit dependencies, status, evidence and reviewer. |
| REQ-007 | Success metrics | P0 | Engineering only | Pinned benchmark reports and raw measurements distinguish lab from field data. |
| REQ-008 | Non-goals and constraints | P0 | Engineering only | Review prohibited dependencies, tracking, data ownership and unsupported claims before approval. |
| REQ-009 | Hybrid theme | P0 | Engineering only | ADR-001 approval; standalone classic fallback, theme.json, child theme and block styling fixtures. |
| REQ-010 | Source repository | P0 | Engineering only | Reproducible clean checkout build; independently installable archives; lockfiles and secret scan. |
| REQ-011 | Module framework | P0 | ACT-MOD-001, ACT-MOD-002, ACT-MOD-003 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-012 | PHP architecture | P0 | Engineering only | Coding standards, PHP static analysis, supported PHP/WP matrix and safe bootstrap. |
| REQ-013 | JavaScript and admin architecture | P0 | Engineering only | Admin bundle isolation, dependency audit, typecheck, REST error states and localization tests. |
| REQ-014 | Template routing and precedence | P0 | ACT-INT-003 | Location precedence decision table and native fallback tests for all approved contexts. |
| REQ-015 | Data ownership and persistence | P0 | Engineering only | Storage schema review; theme switch/deactivation preservation and autoload inspection. |
| REQ-016 | REST API and permissions | P0 | Engineering only | Endpoint inventory with method/schema/capability/object checks; negative auth, nonce and validation tests. |
| REQ-017 | Configuration and migrations | P0 | ACT-DES-008, ACT-CFG-001, ACT-CFG-002, ACT-CFG-003, ACT-CFG-004 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-018 | Extension SDK and hooks | P1 | ACT-DEV-001 | SDK versioning and sample extension compatibility; public hook inventory. |
| REQ-019 | Global design system | P0 | ACT-DES-001, ACT-DES-002, ACT-DES-005, ACT-DES-006, ACT-DES-007, ACT-DES-008, ACT-DES-009 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-020 | Layout and responsive system | P0 | ACT-DES-004, ACT-DES-005 | Responsive fixture checks at 320/390/768/1024/1440, zoom and RTL. |
| REQ-021 | Typography and fonts | P0 | ACT-DES-002, ACT-DES-003 | Font license and upload validation; fallback and layout shift tests. |
| REQ-022 | Header and footer | P0/P1 | ACT-HDR-001, ACT-HDR-002, ACT-HDR-003, ACT-HDR-004, ACT-HDR-005 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-023 | Navigation and mega menu | P1 | ACT-HDR-004, ACT-HDR-006 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-024 | Template and condition builder | P1 | ACT-TPL-001, ACT-TPL-002, ACT-TPL-003, ACT-TPL-004, ACT-TPL-005, ACT-TPL-006, ACT-TPL-007, ACT-TPL-008, ACT-TPL-009, ACT-TPL-010 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-025 | Grid and loop builder | P1 | ACT-GRD-001, ACT-GRD-002, ACT-GRD-003 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-026 | Dynamic content | P1 | ACT-DYN-001, ACT-DYN-002 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-027 | Component and pattern library | P0/P1 | ACT-CMP-001, ACT-CMP-002, ACT-CMP-003 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-028 | Motion and interactive design | P1/P2 | ACT-MOT-001, ACT-MOT-002 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-029 | Visual editor research | P2 | ACT-MOT-003 | Feasibility ADR; no native editor commitment without accessibility and portability prototype. |
| REQ-030 | Accessibility and internationalization | P0 | Engineering only | Manual keyboard/screen reader and automated accessibility checks; localization/RTL fixtures. |
| REQ-031 | Compatibility framework | P0 | ACT-INT-001, ACT-INT-002 | Versioned adapter catalog; test exact version ranges; unknown combinations remain unverified. |
| REQ-032 | Gutenberg | P0 | ACT-INT-004 | Gutenberg editor/render parity and native content survival after theme switch. |
| REQ-033 | Elementor Free and Pro | P0/P1 | ACT-INT-005, ACT-INT-006 | Free/Pro separate fixtures; Pro requires legitimate access. |
| REQ-034 | WPBakery | P0/P1 | ACT-INT-007 | WPBakery authorized test license required; certification remains blocked if absent. |
| REQ-035 | Additional page builders | P1/P2 | ACT-INT-008 | Builder-by-builder limitations; theme-replacing products are not concurrent themes. |
| REQ-036 | SEO plugin interoperability | P0 | ACT-INT-009 | Separate SEO-provider matrix; count actual metadata/schema output. |
| REQ-037 | Forms, CRM and analytics | P1 | ACT-INT-010 | Native plugin submission behavior, consent and event deduplication. |
| REQ-038 | Fields, content and industry plugins | P1 | ACT-DYN-001, ACT-INT-011 | Field allowlist and private data leak tests; industry-specific plugins remain conditional. |
| REQ-039 | Performance, security and multilingual plugins | P0/P1 | ACT-INT-012 | Plugin compatibility matrix, cache/session and security regression tests. |
| REQ-040 | Conflict diagnostics and recovery | P1 | ACT-MOD-004, ACT-INT-014 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-041 | SXO architecture and scoring | P0/P1 | ACT-SXO-001, ACT-SXO-002, ACT-SXO-003, ACT-SXO-013 | Rule registry, scoring formula/version and unknown-state fixtures. |
| REQ-042 | Technical SEO foundation | P0 | ACT-SXO-004, ACT-SXO-005 | Correct HTTP status and semantic markup fixtures; external SEO ownership reviewed. |
| REQ-043 | Structured data and entities | P1 | ACT-SXO-006 | Structured data validation against visible content; no rich result guarantees. |
| REQ-044 | On-site search | P1 | ACT-SXO-007, ACT-SXO-008 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-045 | Content and internal linking | P1 | ACT-SXO-009, ACT-SXO-010 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-046 | AEO/GEO and AI search readiness | P1/P2 | ACT-SXO-011 | Review current official search guidance at release; no special AI-ranking claims. |
| REQ-047 | Conversion tools | P1 | ACT-CRO-001, ACT-CRO-002, ACT-CRO-003 | Verify linked contracts and the full V2.0 requirement; shared acceptance rules apply. |
| REQ-048 | Analytics and experimentation | P1/P2 | ACT-CRO-004, ACT-CRO-005, ACT-SXO-014, ACT-SXO-015 | Consent and retention review; controlled experimentation protocol before P2. |
| REQ-049 | Asset loading engine | P0 | ACT-PERF-001, ACT-PERF-002 | Compressed asset budget proposal and actual request traces. |
| REQ-050 | Media and rendering optimization | P0 | ACT-PERF-003 | Responsive media and LCP candidate fixture. |
| REQ-051 | Caching, database and runtime | P0/P1 | ACT-PERF-004 | Bounded query, cache invalidation and cart/authenticated context tests. |
| REQ-052 | Core Web Vitals and performance acceptance | P0 | ACT-PERF-005 | Five-run median on pinned fixture; p75 field metrics only when enough real data. |
| REQ-053 | WooCommerce foundation | P0/P1 | ACT-COM-001 | Classic and supported block cart/checkout plus sandbox transaction tests; G0 scope exact boundary. |
| REQ-054 | Advanced commerce | P1 | ACT-COM-002, ACT-COM-003, ACT-COM-004, ACT-COM-005, ACT-COM-006, ACT-COM-007, ACT-COM-008, ACT-COM-009 | WooCommerce APIs; HPOS checks only if order data accessed. |
| REQ-055 | Theme control center | P0 | ACT-ADM-001, ACT-ADM-002, ACT-ADM-003 | Admin capability and settings schema inventory; every released control maps to a contract. |
| REQ-056 | Setup and onboarding | P0/P1 | ACT-ADM-004, ACT-ADM-005, ACT-ADM-006 | Existing site skip path; no auto-import/activation. |
| REQ-057 | Starter site import/export | P1 | ACT-STR-001, ACT-STR-002, ACT-STR-003, ACT-STR-004, ACT-STR-005 | Archive traversal, URL validation, size limits, licensing, interrupted import and rollback tests. |
| REQ-058 | Industry starter library | P1/P2 | ACT-STR-006 | Six proposed initial demos; exact scope and media licensing pending. |
| REQ-059 | Agency tools | P2 | ACT-AGY-001, ACT-AGY-002 | Role and multisite isolation review; explicit per-site authorization before remote control. |
| REQ-060 | AI and external integration layer | P2 | ACT-AGY-003, ACT-AGY-004, ACT-AGY-005 | Separate threat model, provider budgets, redaction and write approval; no default remote processing. |
| REQ-061 | Security and threat model | P0 | Engineering only | Threat model and security regression suite covering XSS, CSRF, SSRF, SQL injection, uploads and access control. |
| REQ-062 | Privacy and data lifecycle | P0 | ACT-SEC-001, ACT-SEC-002, ACT-SEC-003 | Privacy inventory, retention/deletion policy, consent and redaction checks. |
| REQ-063 | Licensing and distribution | P0 | Engineering only | GPL-compatible inventory, assets licensing, trademark clearance and distribution review. |
| REQ-064 | Automated quality gates | P0 | ACT-QA-001 | CI gate evidence for all applicable tooling and archive reproducibility. |
| REQ-065 | Compatibility test matrix | P0/P1 | ACT-QA-001 | Machine-readable exact-version matrix and test artifacts; no guessed certifications. |
| REQ-066 | Functional acceptance contracts | P0 | Engineering only | Contract schema validation and UI-to-action inventory before release; no inert controls. |
| REQ-067 | Visual regression and accessibility QA | P0/P1 | ACT-QA-002 | Versioned screenshots, manual accessibility checks and review of unexpected diffs. |
| REQ-068 | Updates, rollback and incident response | P0/P1 | ACT-UPD-001, ACT-UPD-002, ACT-UPD-003 | Release/update threat model, verified backup and schema-aware rollback rehearsal. |
| REQ-069 | Documentation and developer workflow | P0 | ACT-QA-003 | Docs index, local commands and verified Git checkpoints; no secrets staged. |
| REQ-070 | Delivery roadmap and approval gates | P0 | Engineering only | G0–G7 sign-off records; explicit implementation authorization and approved scope. |
| REQ-071 | Definition of done and evidence | P0 | ACT-QA-003 | Evidence-based acceptance counts and release blockers; no unverified completion. |
| REQ-072 | First implementation authorization | P0 | Engineering only | IMP-01A plan and explicit authorization before any implementation. |
| REQ-073 | SXO Intelligence Center | P1 | ACT-SXO-001, ACT-SXO-002, ACT-SXO-013 | Seeded audit failures and unknown-data scoring tests; no silent mutations. |
| REQ-074 | Universal Builder Bridge | P0 | ACT-INT-001, ACT-INT-002, ACT-INT-003 | Adapter contract versioning and fallback integration fixtures. |
| REQ-075 | Design Token Synchronization | P0/P1 | ACT-DES-010, ACT-DES-011 | Mapping and precedence tests; supported tokens only. |
| REQ-076 | Page-Level Asset Inspector | P0/P1 | ACT-PERF-001, ACT-PERF-007 | Network trace comparison and no blind vendor deregistration. |
| REQ-077 | Responsive Issue Detector | P1 | ACT-PERF-006 | Browser fixtures for overflow and valid scrolling; heuristic labels. |
| REQ-078 | Advanced CSS Control System | P1 | ACT-DES-012 | Scoped style isolation and capability checks. |
| REQ-079 | Design Snapshots and Recovery | P1 | ACT-DES-013, ACT-DES-014, ACT-DES-015 | Retention, dependency and recovery tests; no business data in snapshots. |
| REQ-080 | Conversion Journey Builder | P1 | ACT-CRO-001, ACT-CRO-004 | Lead and commerce journey tests with tracking disabled. |
| REQ-081 | Pre-Publish Quality Gate | P1 | ACT-SXO-012 | Advisory publish checks and editorial override; no synchronous crawl. |
| REQ-082 | Industry Blueprint Engine | P1 | ACT-STR-001, ACT-STR-002 | Manifest schema and licensing checks; six starter fixtures proposed. |
| REQ-083 | Plugin Compatibility Intelligence | P1 | ACT-MOD-004, ACT-INT-013 | Compatibility evidence exact versions, unknown-state and redaction tests. |
| REQ-084 | Staging Update and Regression Guard | P2 | ACT-UPD-001, ACT-UPD-002, ACT-UPD-003 | Staging-only prototype, approved backup and regression evidence. |

### 4. Detailed functional action contracts

Each record inherits the shared execution contract. All records are proposed, evidence pending.

#### Control center and onboarding (6)

**ACT-ADM-001 — Open control center** (P0; A; REQ-055)

- Preconditions: Theme active.
- Input: Request dashboard.
- Expected behavior: Read local system state; show only permitted modules.
- Failure/recovery: No access: deny; unavailable module: explain.
- Acceptance case: Authorized admin sees current data; subscriber denied.

**ACT-ADM-002 — Save general settings** (P0; A; REQ-055)

- Preconditions: Settings schema loaded.
- Input: Site layout preferences and revision.
- Expected behavior: Validate allowed keys/types; persist new revision.
- Failure/recovery: Reject invalid or stale values; keep previous settings.
- Acceptance case: Save and reload; invalid and stale inputs do not mutate.

**ACT-ADM-003 — Reset settings** (P0; A; REQ-055)

- Preconditions: Settings available.
- Input: Scope and explicit confirmation.
- Expected behavior: Restore defaults only in selected scope.
- Failure/recovery: Cancel or invalid scope leaves settings intact.
- Acceptance case: Reset one scope; unrelated options unchanged.

**ACT-ADM-004 — Start or skip onboarding** (P0; A; REQ-056)

- Preconditions: Theme activated.
- Input: Start or skip choice.
- Expected behavior: Persist wizard state without changing content.
- Failure/recovery: Resume after reload; no forced import.
- Acceptance case: Skip preserves existing posts and settings.

**ACT-ADM-005 — Choose site profile** (P0; A; REQ-056)

- Preconditions: Wizard started.
- Input: Industry, design preset, builder preference.
- Expected behavior: Validate choices; stage settings for preview.
- Failure/recovery: Unknown choice rejected; no dependency installation.
- Acceptance case: Select real estate and preview; cancel leaves site unchanged.

**ACT-ADM-006 — Complete onboarding** (P0; A; REQ-056)

- Preconditions: Preview available.
- Input: Confirmed settings and revision.
- Expected behavior: Apply selected settings; mark wizard complete.
- Failure/recovery: On write failure retain retryable state.
- Acceptance case: Apply once; retry produces no duplicate objects.


#### Modules and diagnostics (4)

**ACT-MOD-001 — Enable module** (P0; A; REQ-011)

- Preconditions: Module registered.
- Input: Module ID and revision.
- Expected behavior: Check dependencies, compatibility and cycles; enable hooks.
- Failure/recovery: Missing dependencies: no change and explanation.
- Acceptance case: Enable valid module; incompatible dependency rejected.

**ACT-MOD-002 — Disable module** (P0; A; REQ-011)

- Preconditions: Module enabled.
- Input: Module ID and affected-dependency confirmation.
- Expected behavior: Disable hooks/assets; retain data.
- Failure/recovery: Dependent module active: refuse or require explicit cascade.
- Acceptance case: Disabled module emits no assets; data persists.

**ACT-MOD-003 — Configure module** (P0; A; REQ-011)

- Preconditions: Module enabled.
- Input: Typed module options.
- Expected behavior: Validate configuration and save only module scope.
- Failure/recovery: Invalid value: reject without partial save.
- Acceptance case: Valid save survives reload; unrelated modules unchanged.

**ACT-MOD-004 — Run conflict diagnostics** (P1; A; REQ-040, REQ-083)

- Preconditions: Adapter inventory exists.
- Input: Selected providers and local diagnostic scope.
- Expected behavior: Return evidence and confidence for potential conflicts.
- Failure/recovery: Unavailable provider marked unknown; no automatic deactivation.
- Acceptance case: Duplicate owner fixture reported; plugin remains active.


#### Design system and recovery (15)

**ACT-DES-001 — Set global palette** (P0; A; REQ-019)

- Preconditions: Design schema available.
- Input: Semantic color IDs and valid color values.
- Expected behavior: Save canonical tokens; regenerate scoped styles.
- Failure/recovery: Invalid color rejected; retain old token revision.
- Acceptance case: Frontend and native editor use matching approved color.

**ACT-DES-002 — Configure typography** (P0; A; REQ-019, REQ-021)

- Preconditions: Font provider available.
- Input: Family, weight, size, line height.
- Expected behavior: Validate ranges and available font faces; save tokens.
- Failure/recovery: Unsupported face uses documented fallback.
- Acceptance case: Change heading font; body unaffected; no overflow fixture.

**ACT-DES-003 — Register local font** (P0; A; REQ-021)

- Preconditions: Upload permitted; font license confirmed.
- Input: Allowed font file and metadata.
- Expected behavior: Validate MIME/signature, size and permission; register local face.
- Failure/recovery: Reject malformed or prohibited file; clean temp files.
- Acceptance case: Valid font loads locally; invalid upload denied.

**ACT-DES-004 — Configure layout widths** (P0; A; REQ-020)

- Preconditions: Design schema available.
- Input: Container max width, spacing, sidebar mode.
- Expected behavior: Validate bounds and emit responsive CSS.
- Failure/recovery: Invalid layout value leaves prior CSS active.
- Acceptance case: Boxed and full-width fixtures render correctly.

**ACT-DES-005 — Set responsive tokens** (P0; A; REQ-019, REQ-020)

- Preconditions: Base tokens available.
- Input: Breakpoint-specific values.
- Expected behavior: Validate ordered breakpoints and units; compile overrides.
- Failure/recovery: Reject overlap/invalid definitions.
- Acceptance case: Mobile overrides do not change desktop defaults.

**ACT-DES-006 — Preview design changes** (P0; A; REQ-019)

- Preconditions: Authorized design editor.
- Input: Unsaved valid token patch.
- Expected behavior: Render isolated preview without publishing.
- Failure/recovery: Invalid patch flagged; live output unchanged.
- Acceptance case: Preview then cancel; published CSS remains same.

**ACT-DES-007 — Export design preset** (P0; A; REQ-019)

- Preconditions: Design configuration exists.
- Input: Selected token groups.
- Expected behavior: Download versioned configuration without secrets.
- Failure/recovery: Unsupported group or export error reported.
- Acceptance case: Export contains schema and allowed tokens only.

**ACT-DES-008 — Import design preset** (P0; A; REQ-019, REQ-017)

- Preconditions: Compatible preset schema.
- Input: Preset file and confirmed preview.
- Expected behavior: Validate checksum/schema; apply selected groups reversibly.
- Failure/recovery: Malformed or stale import refused.
- Acceptance case: Round-trip preset; invalid file leaves prior config intact.

**ACT-DES-009 — Restore default design token** (P0; A; REQ-019)

- Preconditions: Token exists.
- Input: Token ID and expected revision.
- Expected behavior: Reset selected token and invalidate generated CSS.
- Failure/recovery: Unknown token rejected.
- Acceptance case: Reset one color while preserving others.

**ACT-DES-010 — Preview builder token sync** (P1; A; REQ-075)

- Preconditions: Supported adapter active.
- Input: Builder and selected token groups.
- Expected behavior: Show supported mapping, differences and unmapped values.
- Failure/recovery: Unsupported mappings reported, not overwritten.
- Acceptance case: Preview contains mapped and unmapped fixture values.

**ACT-DES-011 — Apply builder token sync** (P1; A; REQ-075)

- Preconditions: Mapping preview approved.
- Input: Selected mappings and revision.
- Expected behavior: Apply supported changes with reversible snapshot.
- Failure/recovery: Stale or failed adapter write aborts or records recovery.
- Acceptance case: User override retained unless explicitly chosen.

**ACT-DES-012 — Save scoped CSS** (P1; A+CSS; REQ-078)

- Preconditions: Authorized CSS editor.
- Input: Component ID, allowed CSS and scope.
- Expected behavior: Validate scope; save versioned style; no executable scripts.
- Failure/recovery: Invalid/unsafe syntax rejected; live CSS retained.
- Acceptance case: Component CSS does not style unrelated fixture.

**ACT-DES-013 — Create design snapshot** (P1; A; REQ-079)

- Preconditions: Settings/templates readable.
- Input: Name and selected scope.
- Expected behavior: Store bounded versioned settings and supported templates.
- Failure/recovery: Quota or write error reported.
- Acceptance case: Snapshot excludes secrets and commerce data.

**ACT-DES-014 — Preview snapshot restore** (P1; A; REQ-079)

- Preconditions: Snapshot exists.
- Input: Snapshot ID.
- Expected behavior: Show diff, dependencies and schema compatibility.
- Failure/recovery: Incompatible snapshot marked non-restorable.
- Acceptance case: Preview does not change live site.

**ACT-DES-015 — Restore design snapshot** (P1; A; REQ-079)

- Preconditions: Restore preview confirmed.
- Input: Snapshot ID, scope, revision.
- Expected behavior: Restore supported configuration; preserve unrelated records.
- Failure/recovery: Failure triggers recovery journal and retains prior state where possible.
- Acceptance case: Restore expected palette/layout; unrelated posts unchanged.


#### Header, footer and navigation (6)

**ACT-HDR-001 — Configure native header** (P0; A; REQ-022)

- Preconditions: Native provider selected.
- Input: Logo, menu, search/contact visibility.
- Expected behavior: Validate media/menu IDs; save layout settings.
- Failure/recovery: Missing menu/media uses safe fallback.
- Acceptance case: Exactly one accessible header rendered.

**ACT-HDR-002 — Configure native footer** (P0; A; REQ-022)

- Preconditions: Native provider selected.
- Input: Footer columns and content slots.
- Expected behavior: Validate registered slots; save settings.
- Failure/recovery: Missing content produces empty accessible layout.
- Acceptance case: Footer renders once; unrelated header unchanged.

**ACT-HDR-003 — Open and close mobile menu** (P0; V; REQ-022)

- Preconditions: Menu available.
- Input: Click, keyboard or touch.
- Expected behavior: Toggle expanded state; manage focus and Escape.
- Failure/recovery: Without JS expose usable navigation fallback.
- Acceptance case: Keyboard open/close and focus restoration pass.

**ACT-HDR-004 — Arrange header or footer regions** (P1; E; REQ-022, REQ-023)

- Preconditions: Core builder enabled.
- Input: Region order and allowed components.
- Expected behavior: Validate unique IDs and placement; save draft.
- Failure/recovery: Invalid region rejected; draft retained.
- Acceptance case: Reorder via keyboard; draft preview changes only.

**ACT-HDR-005 — Configure sticky or transparent header** (P1; E; REQ-022)

- Preconditions: Header draft exists.
- Input: Mode and breakpoint settings.
- Expected behavior: Apply supported style; reserve layout space.
- Failure/recovery: Invalid mode fallback to normal.
- Acceptance case: Scroll fixture without obscured keyboard focus.

**ACT-HDR-006 — Configure mega menu** (P1; A; REQ-023)

- Preconditions: WordPress menu exists.
- Input: Menu item, columns and content links.
- Expected behavior: Validate hierarchy; save scoped settings.
- Failure/recovery: Missing menu item rejected.
- Acceptance case: Keyboard and touch dropdown interactions pass.


#### Templates and conditions (10)

**ACT-TPL-001 — Create template draft** (P1; E; REQ-024)

- Preconditions: Template module enabled.
- Input: Location, name and initial content.
- Expected behavior: Create plugin-owned draft with revision.
- Failure/recovery: Invalid location or duplicate request handled.
- Acceptance case: New draft does not appear publicly.

**ACT-TPL-002 — Edit template draft** (P1; E; REQ-024)

- Preconditions: Actor owns or can edit template.
- Input: Template ID, content and revision.
- Expected behavior: Validate block/component schema; save draft revision.
- Failure/recovery: Conflict returns current revision and no overwrite.
- Acceptance case: Concurrent edits cause explicit conflict.

**ACT-TPL-003 — Duplicate template** (P1; E; REQ-024)

- Preconditions: Readable template exists.
- Input: Source ID and new name.
- Expected behavior: Copy content into independent draft with new IDs.
- Failure/recovery: Invalid source denied; no partial copy.
- Acceptance case: Editing duplicate does not mutate source.

**ACT-TPL-004 — Save template conditions** (P1; A; REQ-024)

- Preconditions: Draft exists.
- Input: Typed include/exclude conditions and priority.
- Expected behavior: Validate target and condition precedence.
- Failure/recovery: Conflicts reported; prior published rule remains.
- Acceptance case: Specific include/exclude resolves deterministically.

**ACT-TPL-005 — Preview template context** (P1; E; REQ-024)

- Preconditions: Draft readable.
- Input: Template ID, preview post/context.
- Expected behavior: Render authorized preview without public publish.
- Failure/recovery: Private context denied to unauthorized actor.
- Acceptance case: Preview no public change; unauthorized post inaccessible.

**ACT-TPL-006 — Publish template** (P1; P; REQ-024)

- Preconditions: Valid draft and conditions.
- Input: Revision and publish confirmation.
- Expected behavior: Activate one provider per location; invalidate cache.
- Failure/recovery: Conflict prevents activation; previous output retained.
- Acceptance case: Single header/footer after publish; failed publish retains old.

**ACT-TPL-007 — Unpublish template** (P1; P; REQ-024)

- Preconditions: Template published.
- Input: ID and expected revision.
- Expected behavior: Remove active assignment; native fallback renders.
- Failure/recovery: Stale revision rejected.
- Acceptance case: Unpublish restores native location once.

**ACT-TPL-008 — Restore template revision** (P1; E; REQ-024)

- Preconditions: Revision exists.
- Input: Revision ID and draft target.
- Expected behavior: Create new draft from prior revision.
- Failure/recovery: Incompatible content fails validation.
- Acceptance case: Restore draft leaves published version unchanged.

**ACT-TPL-009 — Trash template** (P1; E+DEL; REQ-024)

- Preconditions: No active assignment or explicit deassignment.
- Input: Template ID and confirmation.
- Expected behavior: Move to trash; preserve recovery path.
- Failure/recovery: Active dependency blocks deletion.
- Acceptance case: Trash does not remove unrelated content.

**ACT-TPL-010 — List and filter templates** (P1; E; REQ-024)

- Preconditions: Authorized template access.
- Input: Location, status and bounded pagination.
- Expected behavior: Return only readable templates and current assignment status.
- Failure/recovery: Invalid filter safely rejected.
- Acceptance case: Private drafts excluded from unauthorized list.


#### Grid and loop (3)

**ACT-GRD-001 — Configure loop query** (P1; E; REQ-025)

- Preconditions: Grid module enabled.
- Input: Allowed post type, terms, order and page size.
- Expected behavior: Validate public visibility and bounded query.
- Failure/recovery: Invalid fields rejected; no raw SQL.
- Acceptance case: Private posts excluded; query page size bounded.

**ACT-GRD-002 — Edit grid card layout** (P1; E; REQ-025)

- Preconditions: Grid draft exists.
- Input: Component positions and field bindings.
- Expected behavior: Validate schema; save reusable card draft.
- Failure/recovery: Invalid binding produces safe fallback.
- Acceptance case: Card output reflects authorized mapped fields.

**ACT-GRD-003 — Filter and paginate grid** (P1; V; REQ-025)

- Preconditions: Public grid exists.
- Input: Allowed filter values and page number.
- Expected behavior: Return accessible bounded results and crawlable pagination.
- Failure/recovery: Invalid filter returns safe empty/error state.
- Acceptance case: Filter, back navigation and no-JS pagination work.


#### Dynamic content (2)

**ACT-DYN-001 — Bind dynamic field** (P1; E; REQ-026, REQ-038)

- Preconditions: Authorized provider registered.
- Input: Field ID, source, format and fallback.
- Expected behavior: Validate allowlist; resolve typed value at render.
- Failure/recovery: Private/unsupported field denied; fallback shown.
- Acceptance case: Public field appears; hidden metadata not exposed.

**ACT-DYN-002 — Preview dynamic binding** (P1; E; REQ-026)

- Preconditions: Readable context available.
- Input: Binding and preview object.
- Expected behavior: Render escaped preview for permitted data.
- Failure/recovery: Missing field uses fallback.
- Acceptance case: HTML payload escaped; private context denied.


#### Components and patterns (3)

**ACT-CMP-001 — Insert native pattern** (P0; E; REQ-027)

- Preconditions: Editor and pattern available.
- Input: Pattern ID and insert position.
- Expected behavior: Insert standard editable block content.
- Failure/recovery: Unknown pattern leaves editor unchanged.
- Acceptance case: Pattern persists after theme switch where core blocks used.

**ACT-CMP-002 — Configure accordion or tabs** (P1; E; REQ-027)

- Preconditions: Companion component active.
- Input: Labels, content and default state.
- Expected behavior: Validate component schema; render accessible markup.
- Failure/recovery: Invalid configuration rejected.
- Acceptance case: Keyboard navigation, focus and fallback work.

**ACT-CMP-003 — Operate component controls** (P1; V; REQ-027)

- Preconditions: Public component rendered.
- Input: Click, touch or keyboard.
- Expected behavior: Update expanded/selected state and ARIA.
- Failure/recovery: No JS: content remains accessible.
- Acceptance case: Tabs/accordion keyboard interaction verified.


#### Motion and editor feasibility (3)

**ACT-MOT-001 — Configure motion effect** (P1; E; REQ-028)

- Preconditions: Motion module enabled.
- Input: Effect ID, timing and target.
- Expected behavior: Validate limits; enqueue only used assets.
- Failure/recovery: Unknown effect skipped; reduced-motion fallback.
- Acceptance case: Motion disabled or reduced motion leaves content visible.

**ACT-MOT-002 — Pause carousel motion** (P1; V; REQ-028)

- Preconditions: Carousel active.
- Input: Pause, resume or focus interaction.
- Expected behavior: Respect user pause and reduced motion preferences.
- Failure/recovery: Failed JS exposes readable static content.
- Acceptance case: Keyboard pause; no automatic resume on focus alone.

**ACT-MOT-003 — Evaluate visual editor prototype** (P2; QA; REQ-029)

- Preconditions: Separate feasibility scope approved.
- Input: Prototype and portability fixture.
- Expected behavior: Record undo/redo, keyboard, render and content portability results.
- Failure/recovery: Failed portability blocks editor commitment.
- Acceptance case: Exported native content survives prototype deactivation.


#### Builder and plugin integration (14)

**ACT-INT-001 — Refresh adapter inventory** (P0; A; REQ-031, REQ-074)

- Preconditions: Theme active.
- Input: Local scan request.
- Expected behavior: Detect installed/active versions and capabilities.
- Failure/recovery: Unknown versions stay unverified.
- Acceptance case: Unknown version produces no fatal error or false certification.

**ACT-INT-002 — Select builder preference** (P0; A; REQ-031, REQ-074)

- Preconditions: Supported adapter detected or native.
- Input: Builder ID and desired style mode.
- Expected behavior: Save preference without converting content.
- Failure/recovery: Unavailable builder rejected with native fallback.
- Acceptance case: Change preference; original builder content retained.

**ACT-INT-003 — Resolve template owner** (P0; SYS; REQ-014, REQ-074)

- Preconditions: Public request and registered providers.
- Input: Location and request context.
- Expected behavior: Choose explicit compatible owner or native fallback.
- Failure/recovery: Unavailable owner falls back safely.
- Acceptance case: Native, canvas and builder pages have expected landmarks.

**ACT-INT-004 — Edit and render Gutenberg page** (P0; E; REQ-032)

- Preconditions: Block editor available.
- Input: Standard block content and alignment.
- Expected behavior: Respect theme.json and editor styles.
- Failure/recovery: Unsupported style falls back without deleting content.
- Acceptance case: Save/preview/publish blocks; editor/frontend parity checked.

**ACT-INT-005 — Render Elementor Free page** (P0; E; REQ-033)

- Preconditions: Authorized Elementor installation.
- Input: Builder page and supported layout.
- Expected behavior: Honor content and canvas/full width contracts.
- Failure/recovery: Missing adapter falls back without modifying stored content.
- Acceptance case: Editor save and public render fixture passes.

**ACT-INT-006 — Assign Elementor Pro location** (P1; A; REQ-033)

- Preconditions: Licensed compatible Pro available.
- Input: Location and template selection via supported interface.
- Expected behavior: Respect Pro ownership and fallback.
- Failure/recovery: Missing license/access marked blocked; no proprietary bundle.
- Acceptance case: Header ownership correct with and without assignment.

**ACT-INT-007 — Render WPBakery page** (P0; E; REQ-034)

- Preconditions: Authorized compatible WPBakery available.
- Input: Builder content and row layout.
- Expected behavior: Render existing shortcode content using supported integration.
- Failure/recovery: Absent licensed environment: unverified; no data rewrite.
- Acceptance case: Licensed editor/save/preview fixture passes.

**ACT-INT-008 — Inspect additional builder support** (P1; A; REQ-035)

- Preconditions: Builder installed.
- Input: Builder ID and version.
- Expected behavior: Report capabilities and limitations.
- Failure/recovery: Unknown or theme-replacing builder not falsely certified.
- Acceptance case: Bricks direct coexistence reported unsupported.

**ACT-INT-009 — Resolve SEO provider ownership** (P0; SYS; REQ-036)

- Preconditions: Public request and available SEO providers.
- Input: Title, metadata, canonical, schema and breadcrumb context.
- Expected behavior: Delegate to supported owner; avoid duplicate theme output.
- Failure/recovery: Ambiguous ownership warns; no destructive changes.
- Acceptance case: Each representative SEO plugin tested separately for duplicates.

**ACT-INT-010 — Connect form style adapter** (P1; A; REQ-037)

- Preconditions: Supported form plugin active.
- Input: Form ID and style preset.
- Expected behavior: Apply scoped styles without changing submission security.
- Failure/recovery: Missing form/plugin gives actionable message.
- Acceptance case: Valid form submission stays plugin-owned.

**ACT-INT-011 — Register field or industry adapter** (P1; A; REQ-038)

- Preconditions: Supported plugin active.
- Input: Provider ID and versioned capability map.
- Expected behavior: Expose approved public fields and layouts.
- Failure/recovery: Unknown mapping stays unavailable.
- Acceptance case: Provider deactivation preserves original data.

**ACT-INT-012 — Respect cache and security integration** (P0; SYS; REQ-039)

- Preconditions: Supported plugin active.
- Input: Request context and declared hooks.
- Expected behavior: Avoid competing redirects/minification/cache behavior.
- Failure/recovery: Unsupported combination documented, not forced.
- Acceptance case: Cache and security fixture retains expected behavior.

**ACT-INT-013 — Inspect compatibility record** (P1; A; REQ-083)

- Preconditions: Local compatibility register available.
- Input: Plugin/version/fixture filter.
- Expected behavior: Show evidence date, scope and known issues.
- Failure/recovery: No evidence means unverified.
- Acceptance case: Exact tested version distinguished from unknown version.

**ACT-INT-014 — Export compatibility report** (P1; A; REQ-040)

- Preconditions: Local scan completed.
- Input: Requested diagnostic scope.
- Expected behavior: Redact paths, secrets and private metadata as appropriate.
- Failure/recovery: Redaction failure blocks download.
- Acceptance case: Seeded secret absent; evidence IDs preserved.


#### Search experience optimization (15)

**ACT-SXO-001 — Run page audit** (P1; E; REQ-041, REQ-073)

- Preconditions: Page readable; audit module enabled.
- Input: Page ID and selected checks.
- Expected behavior: Queue bounded local diagnostics with evidence and freshness.
- Failure/recovery: Failed check marked unknown/error; no page mutation.
- Acceptance case: Seeded missing alt and broken heading findings reported.

**ACT-SXO-002 — View audit finding** (P1; E; REQ-041, REQ-073)

- Preconditions: Audit result accessible.
- Input: Finding ID.
- Expected behavior: Show affected page, severity, confidence and remedy.
- Failure/recovery: Missing result shows rerun guidance.
- Acceptance case: Finding links to relevant authorized editor context.

**ACT-SXO-003 — Recheck resolved finding** (P1; E; REQ-041)

- Preconditions: Prior finding exists.
- Input: Check ID and page revision.
- Expected behavior: Rerun selected rule; retain old evidence history.
- Failure/recovery: Unavailable inputs remain unknown.
- Acceptance case: Corrected fixture clears issue; missing inputs do not pass.

**ACT-SXO-004 — Render search-safe native page** (P0; SYS; REQ-042)

- Preconditions: Public page request.
- Input: WordPress query context.
- Expected behavior: Emit semantic landmarks, correct status and crawlable links.
- Failure/recovery: Missing post uses native 404; no fabricated canonical.
- Acceptance case: 404 status, heading and navigation fixtures pass.

**ACT-SXO-005 — Inspect indexability** (P1; E; REQ-042)

- Preconditions: Authorized page access.
- Input: URL within approved local scope.
- Expected behavior: Report observed status, robots, canonical and limitations.
- Failure/recovery: Network or auth issue marked unknown; no noindex write.
- Acceptance case: Seeded noindex flagged; actual settings unchanged.

**ACT-SXO-006 — Select structured data provider** (P1; A; REQ-043)

- Preconditions: Compatible owner available.
- Input: Entity type and supported provider choice.
- Expected behavior: Save explicit ownership and suppress duplicate theme markup.
- Failure/recovery: Ambiguous ownership prevents activation.
- Acceptance case: One owner for supported entity; no fabricated review schema.

**ACT-SXO-007 — Submit native search** (P0; V; REQ-044)

- Preconditions: Public search form.
- Input: Bounded query text.
- Expected behavior: Return server-rendered public search results.
- Failure/recovery: Empty query handled; escaped output.
- Acceptance case: Search works without JS; private posts excluded.

**ACT-SXO-008 — Request live search suggestions** (P1; V; REQ-044)

- Preconditions: Search module active.
- Input: Bounded query, approved content type.
- Expected behavior: Debounce/rate-limit and return public matches.
- Failure/recovery: Invalid/rate-limited input shows safe state.
- Acceptance case: Injection test safe; keyboard selection accessible.

**ACT-SXO-009 — Start internal link scan** (P1; A; REQ-045)

- Preconditions: Audit module enabled.
- Input: Site-local scope and approved crawl limit.
- Expected behavior: Queue bounded scan; store evidence and progress.
- Failure/recovery: Timeout or prohibited URL produces unknown.
- Acceptance case: Broken-link fixture reported; no external private network scan.

**ACT-SXO-010 — Review linking suggestions** (P1; E; REQ-045)

- Preconditions: Page and scan readable.
- Input: Suggestion ID.
- Expected behavior: Show contextual candidate; do not auto-insert.
- Failure/recovery: Stale target marked unavailable.
- Acceptance case: No link added without explicit editor action.

**ACT-SXO-011 — Insert answer or source block** (P1; E; REQ-046)

- Preconditions: Component available.
- Input: Visible answer and source metadata.
- Expected behavior: Save user-authored content in accessible block.
- Failure/recovery: Invalid URL/markup rejected or sanitized.
- Acceptance case: Content readable without AI or JS.

**ACT-SXO-012 — Review pre-publish advisory** (P1; P; REQ-081)

- Preconditions: Draft and cached checks available.
- Input: Draft ID and requested publish.
- Expected behavior: Display warnings; allow editorial override by default.
- Failure/recovery: Stale/missing check marked unknown; no synchronous crawl.
- Acceptance case: Warnings shown; authorized publisher may continue.

**ACT-SXO-013 — Cancel audit job** (P1; E; REQ-041, REQ-073)

- Preconditions: Actor can manage own audit.
- Input: Job ID and cancel request.
- Expected behavior: Stop future work at safe checkpoint; mark canceled.
- Failure/recovery: Already completed job returns final state.
- Acceptance case: Canceled job stops queued work and never reports pass for missing checks.

**ACT-SXO-014 — Connect authorized analytics source** (P1; A; REQ-048)

- Preconditions: Provider consent and authorization available.
- Input: Provider choice, selected site and allowed scopes.
- Expected behavior: Connect using minimum permissions; show authorized data freshness.
- Failure/recovery: Failed auth leaves integration disconnected.
- Acceptance case: Revoked provider returns disconnected; no private form data.

**ACT-SXO-015 — Disconnect analytics source** (P1; A; REQ-048)

- Preconditions: Authorized integration active.
- Input: Provider ID and confirmation.
- Expected behavior: Stop collection and remove local authorization; disclose retention.
- Failure/recovery: Revocation failure reported; local collection disabled.
- Acceptance case: No new events transmitted after disconnect.


#### Conversion and analytics (5)

**ACT-CRO-001 — Create CTA placement** (P1; E; REQ-047, REQ-080)

- Preconditions: Conversion module enabled.
- Input: CTA text, destination and condition.
- Expected behavior: Validate safe URL and accessible placement; save draft.
- Failure/recovery: Invalid destination or condition rejected.
- Acceptance case: CTA visible in intended context and keyboard accessible.

**ACT-CRO-002 — Configure announcement or popup** (P1; E; REQ-047)

- Preconditions: Module enabled.
- Input: Content, trigger, frequency and dismissal.
- Expected behavior: Validate bounded settings and accessible behavior.
- Failure/recovery: Invalid trigger rejected; no intrusive forced popup.
- Acceptance case: Escape, focus restoration and frequency cap pass.

**ACT-CRO-003 — Dismiss popup or announcement** (P1; V; REQ-047)

- Preconditions: Public component visible.
- Input: Close button or Escape.
- Expected behavior: Dismiss and respect configured local state.
- Failure/recovery: Storage unavailable: maintain session fallback.
- Acceptance case: Close works without forced consent or signup.

**ACT-CRO-004 — Map conversion events** (P1; A; REQ-080, REQ-048)

- Preconditions: Consent-aware analytics integration available.
- Input: Event names and approved non-sensitive parameters.
- Expected behavior: Validate allowlist and deduplication key.
- Failure/recovery: Missing consent/provider means no event sent.
- Acceptance case: Lead flow works with tracking off; PII fields excluded.

**ACT-CRO-005 — Configure experiment** (P2; A; REQ-048)

- Preconditions: Approved experiment module and consent policy.
- Input: Hypothesis, variants, exposure and stop rule.
- Expected behavior: Validate design and store experiment draft.
- Failure/recovery: Incomplete experiment cannot start.
- Acceptance case: Experiment has reproducible variant assignment and opt-out.


#### Performance (7)

**ACT-PERF-001 — Inspect theme assets** (P0; A; REQ-049, REQ-076)

- Preconditions: Local reference page available.
- Input: Page ID and asset diagnostic request.
- Expected behavior: Show theme handles/dependencies, measured or unknown bytes.
- Failure/recovery: Unmeasured values labeled unknown; vendor assets separated.
- Acceptance case: Fixture inventory matches enqueued handles.

**ACT-PERF-002 — Load conditional assets** (P0; SYS; REQ-049)

- Preconditions: Public request and module registry.
- Input: Active modules and used components.
- Expected behavior: Enqueue required dependency graph only.
- Failure/recovery: Missing optional component uses safe fallback.
- Acceptance case: Disabled module assets absent; required dependency retained.

**ACT-PERF-003 — Render responsive media** (P0; SYS; REQ-050)

- Preconditions: Image attachment readable.
- Input: Attachment, size and rendering context.
- Expected behavior: Use intrinsic dimensions/srcset; avoid lazy confirmed LCP image.
- Failure/recovery: Missing media yields safe fallback.
- Acceptance case: Hero and gallery fixture attributes validated.

**ACT-PERF-004 — Clear theme-owned derived cache** (P0; A; REQ-051)

- Preconditions: Cache module enabled.
- Input: Allowed cache namespace and confirmation.
- Expected behavior: Invalidate only theme-owned derived values.
- Failure/recovery: Cache failure reported; no whole-site purge by default.
- Acceptance case: Theme cache cleared; plugin cache untouched.

**ACT-PERF-005 — Record benchmark run** (P0; QA; REQ-052)

- Preconditions: Pinned fixture and test environment available.
- Input: Raw run reports and environment manifest.
- Expected behavior: Store evidence; calculate agreed median and budgets.
- Failure/recovery: Missing/invalid runs marked incomplete.
- Acceptance case: Five valid runs reproducibly produce median; no field INP from TBT.

**ACT-PERF-006 — Run responsive inspection** (P1; A; REQ-077)

- Preconditions: Authorized browser inspection available.
- Input: Page, viewports and allowed origin.
- Expected behavior: Report heuristic overflow/clipping evidence.
- Failure/recovery: Private content not sent remotely by default; failed viewport unknown.
- Acceptance case: Overflow fixture detected; intended scroll distinguished.

**ACT-PERF-007 — Review asset recommendation** (P1; A; REQ-076)

- Preconditions: Asset diagnostic result available.
- Input: Finding ID.
- Expected behavior: Show suggested optimization and dependencies without automatic removal.
- Failure/recovery: Unknown owner or impact shown as unknown.
- Acceptance case: Plugin assets unchanged; dependency warning visible.


#### Commerce (9)

**ACT-COM-001 — Render native WooCommerce layouts** (P0; SYS; REQ-053)

- Preconditions: Compatible WooCommerce active.
- Input: Shop/product/cart/checkout context.
- Expected behavior: Use WooCommerce hooks and native transaction behavior.
- Failure/recovery: Inactive plugin leaves theme functional.
- Acceptance case: Native shop/product/cart/checkout smoke fixtures pass.

**ACT-COM-002 — Configure product card** (P1; E; REQ-054)

- Preconditions: Commerce module enabled.
- Input: Allowed card fields and layout.
- Expected behavior: Save presentation configuration; use live product data.
- Failure/recovery: Invalid field rejected; unavailable product safe fallback.
- Acceptance case: Price and stock match WooCommerce fixture.

**ACT-COM-003 — Select variation or swatch** (P1; V; REQ-054)

- Preconditions: Variable product available.
- Input: Allowed variation attributes.
- Expected behavior: Use WooCommerce variation resolution.
- Failure/recovery: Invalid/out-of-stock combination cannot be purchased.
- Acceptance case: Correct variation price and availability displayed.

**ACT-COM-004 — Open product quick view** (P1; V; REQ-054)

- Preconditions: Public product available.
- Input: Product ID.
- Expected behavior: Show accessible dialog with public product information.
- Failure/recovery: Unavailable product returns safe state.
- Acceptance case: Focus restore on close; private product denied.

**ACT-COM-005 — Filter products** (P1; V; REQ-054)

- Preconditions: Public shop grid enabled.
- Input: Approved terms and sort order.
- Expected behavior: Query bounded public products.
- Failure/recovery: Invalid filter safe fallback.
- Acceptance case: Result count and pagination consistent.

**ACT-COM-006 — Add product to cart** (P1; V; REQ-054)

- Preconditions: WooCommerce active.
- Input: Product/variation and quantity.
- Expected behavior: Delegate authoritative validation and cart mutation to WooCommerce.
- Failure/recovery: Stock or validation failure no false success.
- Acceptance case: Valid cart update; invalid quantity rejected.

**ACT-COM-007 — Update or remove cart item** (P1; V; REQ-054)

- Preconditions: Current session owns cart.
- Input: Cart item key and quantity or removal.
- Expected behavior: Delegate native cart validation and totals.
- Failure/recovery: Stale/invalid item returns current cart.
- Acceptance case: Session isolation and total recalculation pass.

**ACT-COM-008 — Manage wishlist or comparison** (P1; V; REQ-054)

- Preconditions: Optional commerce module active.
- Input: Public product ID and action.
- Expected behavior: Update bounded session/account list with appropriate ownership.
- Failure/recovery: Invalid product rejected; no cross-user access.
- Acceptance case: Add/remove and isolation verified.

**ACT-COM-009 — Use sticky add-to-cart or side cart** (P1; V; REQ-054)

- Preconditions: Supported cart UI active.
- Input: Valid item and standard cart action.
- Expected behavior: Reuse native cart flow; announce updates accessibly.
- Failure/recovery: Errors visible without navigation trap.
- Acceptance case: Keyboard, mobile and out-of-stock fixtures pass.


#### Starter sites (6)

**ACT-STR-001 — Preview starter site** (P1; A; REQ-057, REQ-082)

- Preconditions: Manifest available.
- Input: Blueprint ID and builder choice.
- Expected behavior: Validate dependencies, schema, licensing and list changes.
- Failure/recovery: Missing dependencies reported; no writes.
- Acceptance case: Dry-run does not create posts/media/settings.

**ACT-STR-002 — Import starter site** (P1; A; REQ-057, REQ-082)

- Preconditions: Dry-run approved and authorized dependencies present.
- Input: Manifest hash, confirmed scope and idempotency key.
- Expected behavior: Create tracked artifacts through journaled operations.
- Failure/recovery: Pause on failure; report recovery; no unrelated overwrite.
- Acceptance case: Replay creates no duplicates; existing content unchanged.

**ACT-STR-003 — Resume interrupted import** (P1; A; REQ-057)

- Preconditions: Import job exists.
- Input: Job ID and authorization.
- Expected behavior: Resume only unfinished journal entries.
- Failure/recovery: Incompatible state blocked with guidance.
- Acceptance case: Interrupted job resumes without duplicate artifacts.

**ACT-STR-004 — Rollback starter import** (P1; A; REQ-057)

- Preconditions: Tracked import job and preview available.
- Input: Job ID and confirmation.
- Expected behavior: Remove/revert only unchanged owned artifacts; flag edits.
- Failure/recovery: Changed or shared objects retained for manual review.
- Acceptance case: Unrelated and subsequently edited content preserved.

**ACT-STR-005 — Export supported starter config** (P1; A; REQ-057)

- Preconditions: Authorized scope and licensing confirmed.
- Input: Selected templates/settings.
- Expected behavior: Build versioned manifest without secrets/private records.
- Failure/recovery: Unlicensed or unsupported assets excluded with report.
- Acceptance case: Archive contains expected manifest and no private data.

**ACT-STR-006 — Filter starter library** (P1; A; REQ-058)

- Preconditions: Local catalog available.
- Input: Industry and builder filters.
- Expected behavior: Show compatible templates and dependency status.
- Failure/recovery: No match displays meaningful empty state.
- Acceptance case: Real estate filter excludes incompatible builder demos.


#### Privacy and diagnostics (3)

**ACT-SEC-001 — Configure privacy preferences** (P0; A; REQ-062)

- Preconditions: Privacy settings available.
- Input: Explicit local/remote and telemetry choices.
- Expected behavior: Persist consent; default remote features off.
- Failure/recovery: Invalid preference rejected; no silent opt-in.
- Acceptance case: Fresh install sends no telemetry.

**ACT-SEC-002 — Export redacted diagnostics** (P1; A; REQ-062)

- Preconditions: Diagnostics available.
- Input: Scope and confirmation.
- Expected behavior: Generate local sanitized report.
- Failure/recovery: Redaction failure blocks export.
- Acceptance case: Seeded token, email and sensitive fields excluded.

**ACT-SEC-003 — Request plugin data cleanup** (P1; A; REQ-062)

- Preconditions: Uninstall/cleanup workflow available.
- Input: Explicit owned-data scope and confirmation.
- Expected behavior: Remove only authorized plugin data; preserve core records.
- Failure/recovery: Unclear ownership or stale state blocks removal.
- Acceptance case: Unrelated posts, users and orders remain intact.


#### Updates and staging (3)

**ACT-UPD-001 — Run staging regression check** (P2; A; REQ-068, REQ-084)

- Preconditions: Authorized staging site and baseline available.
- Input: Approved update candidate and fixture suite.
- Expected behavior: Compare pre/post smoke tests and screenshots.
- Failure/recovery: Missing backup/baseline blocks update step; regressions flagged.
- Acceptance case: Seeded visual regression detected and logged.

**ACT-UPD-002 — Authorize staging update** (P2; A; REQ-068, REQ-084)

- Preconditions: Verified backup and preflight passed.
- Input: Exact package/version and confirmation.
- Expected behavior: Use authorized update mechanism on staging only.
- Failure/recovery: Version mismatch or failed verification blocks update.
- Acceptance case: Production unchanged; staging outcome recorded.

**ACT-UPD-003 — Request rollback** (P2; A; REQ-068, REQ-084)

- Preconditions: Recovery evidence and schema compatibility available.
- Input: Target version, backup and scope.
- Expected behavior: Restore compatible package/data through approved procedure.
- Failure/recovery: Incompatible schema blocks unsafe rollback.
- Acceptance case: Fixture restore returns prior state; incompatible case blocked.


#### Agency and AI (5)

**ACT-AGY-001 — Configure white label** (P2; A; REQ-059)

- Preconditions: Agency module approved.
- Input: Allowed brand name, logo and labels.
- Expected behavior: Update permitted display strings; preserve required notices.
- Failure/recovery: Disallowed notice hiding rejected.
- Acceptance case: Admin/security notices remain visible.

**ACT-AGY-002 — Configure client mode** (P2; A; REQ-059)

- Preconditions: Authorized administrator.
- Input: Role and allowed feature visibility.
- Expected behavior: Restrict UI within existing capabilities; never grant privilege.
- Failure/recovery: Invalid capability expansion rejected.
- Acceptance case: Client cannot access restricted controls or API.

**ACT-AGY-003 — Connect optional AI provider** (P2; A; REQ-060)

- Preconditions: Provider and privacy/cost review approved.
- Input: Credentials via protected storage, scope and consent.
- Expected behavior: Validate connection; store only necessary protected config.
- Failure/recovery: Failed auth no secret exposure; no default external transfer.
- Acceptance case: Logs redacted; theme works when disconnected.

**ACT-AGY-004 — Request AI design suggestion** (P2; E; REQ-060)

- Preconditions: Explicit provider consent and permitted context.
- Input: Prompt, selected context and budget.
- Expected behavior: Send minimal approved data; return draft suggestion.
- Failure/recovery: Provider failure leaves content unchanged.
- Acceptance case: No auto-publish; no private data beyond authorized scope.

**ACT-AGY-005 — Revoke external integration** (P2; A; REQ-060)

- Preconditions: Integration connected.
- Input: Provider ID and confirmation.
- Expected behavior: Disable access and remove local credentials where applicable.
- Failure/recovery: Remote revocation failure disclosed; local access disabled.
- Acceptance case: Subsequent requests denied; normal theme works.


#### Developer SDK (1)

**ACT-DEV-001 — Register extension adapter** (P1; DEV; REQ-018)

- Preconditions: Public SDK available.
- Input: Versioned adapter manifest and capabilities.
- Expected behavior: Validate interface and supported version; register extension.
- Failure/recovery: Duplicate/incompatible adapter rejected safely.
- Acceptance case: Sample extension works without core edits.


#### Quality assurance (3)

**ACT-QA-001 — Record compatibility evidence** (P0; QA; REQ-064, REQ-065)

- Preconditions: Exact environment and authorized plugin access.
- Input: Versions, fixture results and artifacts.
- Expected behavior: Mark only tested combination verified; tie to commit.
- Failure/recovery: Missing or failed evidence never certified.
- Acceptance case: Unverified version remains unknown; failed tests visible.

**ACT-QA-002 — Review visual regression baseline** (P0; QA; REQ-067)

- Preconditions: Pinned fixture and screenshots.
- Input: Baseline and candidate, intentional change approval.
- Expected behavior: Record diff and manual review outcome.
- Failure/recovery: Unexpected change remains blocking per release policy.
- Acceptance case: Known changed screenshot flagged; approval recorded.

**ACT-QA-003 — Record requirement acceptance** (P0; QA; REQ-069, REQ-071)

- Preconditions: Approved requirement and passing evidence available.
- Input: Requirement ID, commit, test evidence and reviewer.
- Expected behavior: Update ledger to verified only when gates pass.
- Failure/recovery: Missing evidence refuses verified status.
- Acceptance case: Proposed or failing requirement cannot be marked verified.


#### Configuration and migrations (4)

**ACT-CFG-001 — Migrate configuration schema** (P0; SYS; REQ-017)

- Preconditions: Prior supported schema and recovery path exist.
- Input: Source version, target version and stored config.
- Expected behavior: Run idempotent migration with checkpoint and validation.
- Failure/recovery: Stop on failure; retain recovery state and old data where safe.
- Acceptance case: Repeat migration; same output; simulated interruption recoverable.

**ACT-CFG-002 — Export configuration** (P0; A; REQ-017)

- Preconditions: Authorized settings access.
- Input: Scope and export format.
- Expected behavior: Emit versioned config with checksums and dependency metadata.
- Failure/recovery: Redaction/serialization failure blocks export.
- Acceptance case: Secrets absent and checksums validate.

**ACT-CFG-003 — Preview configuration import** (P0; A; REQ-017)

- Preconditions: Export file supplied.
- Input: Bounded file and desired scope.
- Expected behavior: Validate schema, checksum, dependencies and conflicts; produce diff.
- Failure/recovery: Reject invalid file without writes.
- Acceptance case: Invalid checksum rejected; valid preview no mutations.

**ACT-CFG-004 — Apply configuration import** (P0; A; REQ-017)

- Preconditions: Validated preview confirmed.
- Input: Preview hash, selected conflicts and revision.
- Expected behavior: Apply supported settings with recovery journal.
- Failure/recovery: Stale preview refused; partial failure recoverable.
- Acceptance case: Reimport idempotent; rollback restores prior scope.

### 5. Cross-module acceptance scenarios

| Scenario | Expected end-to-end result |
|---|---|
| Clean WordPress, no companion or builder | Theme activates; native page, archive, search and 404 remain usable. |
| Elementor canvas and native page | Correct owner for each location; no duplicate header/footer; switching preference never rewrites content. |
| SEO plugin active, SXO audit enabled | External metadata owner preserved; audit reports evidence only; no duplicate canonical or fabricated score. |
| Disable optional component | Its assets stop loading on relevant pages; portable content preserved and fallback documented. |
| Invalid/stale admin write | Permission/schema/revision error with no unauthorized mutations. |
| Starter import interrupted | Journal reports partial outcome; authorized resume avoids duplicates; rollback respects later user edits. |
| WooCommerce session with caching | Cart isolated by session and validated by WooCommerce; no shared cart or private output. |
| Tracking denied | Lead, checkout, navigation and design remain functional without optional analytics. |
| Unknown plugin or builder version | No false certification; safe fallback or explicit unsupported status. |
| Update and rollback | Authorized staging only for proposed P2 guard; incompatible schema blocks unsafe rollback. |

### 6. DOC-04 handoff and G0 blockers

- Finalize architecture ownership and ADRs, package names, storage schemas and permission matrix.
- Specify exact REST methods/routes, request/response schemas, event/job contracts, template precedence and cache invalidation.
- Reconcile mixed priorities (WPBakery authorized access, WooCommerce baseline, Elementor Pro, audit versus asset diagnostics) before declaring P0 scope. Identify paid-plugin test access; never redistribute paid packages.
- Define approved reference environments and benchmark budgets; verify version support against official sources at implementation kickoff. This document performs no new external research or practical testing.
- Add any actions discovered during UI inventory, threat modeling and architecture elaboration. Current contract references are stable draft IDs, not endpoint names.
- G0 approval and explicit authorization for IMP-01A still required. No production work or repository changes authorized by this document.
