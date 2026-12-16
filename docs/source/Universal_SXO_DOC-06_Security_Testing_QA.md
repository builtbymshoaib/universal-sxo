# DOC-06 — Enterprise Security, Testing & Quality Assurance

**Status:** Proposed; no implementation or test execution authorized.  
**Baseline:** Master Prompt V2.0; DOC-03, DOC-04 and DOC-05 registries.  
**Coverage:** 84 requirement obligations, 127 functional action test specifications, 22 ADR acceptance obligations. Counts refer to documentation, not verified behavior.

## 1. Governance and scope
- G0 must approve release scope and exact support matrix; P0/P1/P2 remain proposed. Test only authorized local or staging environments with synthetic data. Never run security probes against production or unrelated systems.
- Each release selects approved requirement IDs; trace each to action tests or engineering obligations. No untested support declarations. A paid builder without legal test access is blocked, not passed. A release can narrow support only by explicit change approval.
- States: proposed, ready, running, passed, failed, blocked, deferred, not applicable (approved justification). Requirement verification requires all applicable tests and engineering obligations passed, review and evidence. No percentages from draft counts.

## 2. Security threat model and mandatory controls
| Boundary / risk | Control | Negative acceptance |
|---|---|---|
| Admin and REST / CSRF, privilege escalation | Native WP auth, nonce for cookie-authenticated writes, current_user_can and object permissions per operation; deny by default | Subscriber or editor without capability cannot mutate settings; missing/expired nonce rejected; no side effects |
| Public output / XSS | Validate typed inputs; sanitize appropriately; escape late with context-specific WP APIs; safe HTML allowlist | Malformed or unsafe markup cannot execute in public/admin/preview contexts |
| Data layer / SQL injection | Native APIs; prepared SQL for custom queries; allowlist dynamic identifiers and ordering; bounded queries | Invalid filters cannot broaden access or modify data |
| Template/dynamic fields / access leaks | Per-object permissions, public field allowlist, preview authorization, cache variation by access context | Private content and metadata inaccessible via page, search, REST and preview |
| Upload/import / traversal, archive bombs | MIME and extension validation, reject traversal/symlinks, bounded extraction size/count, staging and manifest validation | Malformed archive rejected before changes; no writes outside approved path |
| Audit/remote integrations / SSRF | Prefer local data, approved schemes and hosts, block private/link-local/reserved destinations including redirects, bounded request timeout and bytes | Forbidden destinations rejected; audit job reports evidence unavailable |
| Secrets / logs and exports | Redact tokens, credentials, emails and sensitive fields; no default remote telemetry; restricted diagnostics | Seeded secrets absent in export, logs and error responses |
| Updates / supply chain | Pinned dependencies; license and vulnerability inventory; authenticated update metadata and verifiable integrity; no arbitrary code download | Tampered artifact rejected; failed update preserves recoverable state |
| Commerce / session or price manipulation | WooCommerce owns prices, stock, cart, checkout and payments; server-side validation; no card storage | Two sessions isolated; invalid quantity rejected; totals match source |
| AI/agency / overbroad access | Explicit opt-in, limited permissions, scoped data, confirmation for writes, revoke, cost controls | Revoked token cannot access service; normal theme works without AI |

## 3. Test layers and tooling
PHP syntax and WPCS + PHPStan; PHPUnit and WordPress integration suite; ESLint, TypeScript, JS unit tests (Vitest or approved equivalent); Playwright Chromium/Firefox/WebKit; axe-core plus manual screen reader/keyboard; Lighthouse pinned configuration; Theme Check and WordPress theme unit data; Composer/npm audit plus reviewed advisories and license inventory. Tool versions and configuration must be pinned at IMP-01A, not assumed installed. Any adopted tool requires license and compatibility review.

## 4. Compatibility policy
Primary proposed environment follows DOC-02 (WP 7.2, PHP 8.5); proposed floors WP 7.0 and PHP 8.3 remain subject to current official version recheck and test evidence. Include PHP 8.4/8.6 and current supported WordPress versions where available. Prefer MySQL 8.4/MariaDB 10.11 for primary hosts; test each DB family separately. Smoke-test lowest and current supported combinations, then prioritized pairwise integrations; do not imply exhaustive Cartesian coverage. Browser versions and plugin versions recorded per run. Test mobile widths 320/390/768 and desktop 1024/1440, RTL and 200% zoom, plus 320 CSS px reflow where applicable. Additional builders are experimental until evidence; Bricks cannot coexist as an active theme. Paid Elementor Pro/WPBakery require authorized access. Multisite and commerce HPOS support only declared after explicit relevant tests. Unknown versions remain unknown.

## 5. Fixture catalog
| ID | Fixture | Required scope |
|---|---|---|
| F01 | Clean native theme | Theme only, no companion plugins; front page, posts, archives, search, 404, child theme |
| F02 | Content stress | Official theme unit data, long titles, no media, RTL, multilingual text, comments, password/private posts |
| F03 | Gutenberg | Native editor save, preview, publish, patterns and design tokens |
| F04 | Elementor Free | Editor, canvas/full width, preview, render, template fallback |
| F05 | Elementor Pro | Authorized license; theme locations, assignment and fallback |
| F06 | WPBakery | Authorized license; grid/rows, editor, shortcode rendering |
| F07 | SEO providers | Yoast, Rank Math, SEOPress, AIOSEO individually; no duplicate owner |
| F08 | WooCommerce | Native layouts and approved classic/block checkout; sandbox, variations, stock, sessions |
| F09 | Optimization/security | Representative cache and security plugin separately then prioritized combined fixtures |
| F10 | Translation/fields/forms | Representative ACF, multilingual and form provider; roles and data access |
| F11 | Recovery | Import, migrations, backup/restore, interrupted jobs, deactivation and theme switch |
| F12 | Advanced modules | Approved builder, SXO, motion, commerce, agency and AI features only when implemented |
| F13 | Accessibility | Keyboard, screen reader, zoom, RTL, reduced motion, mobile touch |
| F14 | Performance | Minimal native, content-heavy, builder and commerce fixtures with fixed cache/network/browser |

## 6. Performance and SXO acceptance
- Controlled minimal reference: compressed theme CSS <=50 KiB and JS <=40 KiB, proposed baseline budgets from Master Prompt; separate third-party and total bytes. No admin JS on public pages, no disabled module assets. Document exceptions before approval.
- Lighthouse mobile performance >=95 median of five valid runs for minimal native fixture, pinned browser/Lighthouse, hardware, throttling, content, viewport, host, cache state and commit; store raw reports. Separate cold/warm and builder/commerce measurements. Proposed regression alert: median score drop >5 points or theme compressed asset growth >10% from approved baseline, investigate and obtain approval; absolute budgets still apply. Never use TBT as field INP.
- Field CWV good thresholds at p75: LCP <=2.5 s, INP <=200 ms, CLS <=0.1. Separate lab and field evidence; insufficient field data = unknown. No ranking or universal score guarantee.
- SEO fixtures: canonical/title/robots ownership, appropriate 200/404 status, crawlable anchors, semantic headings, search result indexing behavior, valid schema ownership, no fabricated ratings, no auto changes to robots/noindex/sitemaps. Test each SEO plugin separately. Validate rendered output and use Search Console only with authorized property; staging must remain non-indexed.
- SXO audit: seed known defects and clean controls, compare actual evidence, distinguish unknown from pass, verify cancel and recheck. Never modify content or settings during audits. Conversion tests include opt-out, keyboard access, correct event mapping and no sensitive form data.

## 7. Accessibility and visual quality
Target WCAG 2.2 AA for in-scope templates/components: contrast 4.5:1 normal text and 3:1 large text, non-text contrast as applicable; visible and unobscured focus, keyboard-only navigation, screen reader names/roles/states, skip links, target size criterion with applicable exceptions, reduced motion, dismissible dialogs, no keyboard traps. Run automated axe checks, manually validate complete journeys, test 200% zoom and reflow. Automated zero violations is not proof of conformance. Baseline screenshots at fixed fonts/data/viewport; mask nondeterministic data, review intentional diffs, retain evidence. No screenshot-only acceptance.

## 8. CI/CD design (not yet implemented)
PR: lint/typecheck -> unit -> WP integration -> build/ZIP validation -> E2E smoke -> accessibility -> security/license scans. Nightly or explicit full matrix: compatibility, visual and performance suites. Release candidate: all approved scope, recovery rehearsal and manual signoffs. Pin GitHub Actions to reviewed SHAs, least-privilege workflow tokens, no secrets exposed to untrusted PR code, restricted release environment. Build separate theme/core/SXO/commerce archives as applicable; inspect paths, exclude dev secrets/tests and non-distributable dependencies; record SHA-256 and dependency inventory. Promote same tested archive, not rebuilt unknown content. CI failures block merging/release; flaky tests are investigated, not silently skipped.

## 9. Recovery, privacy and incident management
Backup files/database before schema migrations; prove restoration on staging, not merely backup creation. Migrations versioned, idempotent, bounded and resumable with explicit failure states. Test interrupt/retry and downgrade compatibility; block unsafe code-only rollback if schema incompatible. Starter import uses manifest and operation journal; preserve unrelated and subsequently edited content. No auto deactivate live plugins. Publish security contact and supported releases; triage severity, reproduce with synthetic data, fix/test/issue advisory and verify update paths. Define retention, export and deletion for plugin-owned data; explicit uninstall cleanup only. No hidden external calls. Recovery time objectives require measured rehearsal and approval.

## 10. Release gates
| Gate | Stage | Acceptance |
|---|---|---|
| G0 | Scope approval | Approved requirements, version matrix, ADRs, test environments and risk owner |
| G1 | Foundation | Clean activation, no new PHP errors, Theme Check findings resolved or documented, standalone render |
| G2 | Design | Responsive fixtures, native editor parity, manual and automated accessibility checks |
| G3 | Interoperability | Exact-version builder and SEO tests; licensed fixtures or explicitly narrowed support |
| G4 | Core/SXO/performance | Approved modules verified, authorization and non-mutation checks, benchmark budgets met |
| G5 | Commerce and demos | Approved checkout/import/recovery tests pass; no payment or data integrity defects |
| G6 | Release candidate | All approved requirements verified, no unresolved critical/high security or data-loss defects, license inventory, rollback rehearsal |
| G7 | Distribution | Reproducible ZIPs, checksums, support matrix, release notes and approval |

## 11. Defect and evidence policy
Critical: remote compromise, privilege escalation, secret exposure or destructive data loss; high: major security, checkout, core site failure or access leak; medium: noncritical functional/accessibility issue; low: minor cosmetic/documentation issue. Severity is impact-based; no unresolved critical/high security or data-loss defects and no failing approved mandatory acceptance at release. Record issue ID, fixture, exact steps, expected/actual, severity, commit, owner, status, fix and retest. Every evidence record includes test ID, UTC time, commit, package versions, environment, test result, artifact path/hash and reviewer. Manual tests record steps and observed output. Never publish private data. A waived optional issue requires written scope/risk approval, not a fake pass.

## 12. Action-level QA specifications
All 127 entries are proposed/not run. Group risk controls supplement the specific action contract; apply relevant controls only. Positive and negative tests must be separately recorded in implementation. Public controls test public scope/session isolation instead of administrator capability. Internal obligations are tested at their appropriate layer.

### QA-ACT-ADM-001 — Open control center [P0]
- Requirements: REQ-055; owner: Theme; surface: overview; authorization: edit_theme_options.
- Preconditions/input: Theme active; Request dashboard.
- Positive: Read local system state; show only permitted modules.
- Negative: No access: deny; unavailable module: explain.
- Acceptance: Authorized admin sees current data; subscriber denied.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-ADM-002 — Save general settings [P0]
- Requirements: REQ-055; owner: Theme; surface: overview; authorization: edit_theme_options.
- Preconditions/input: Settings schema loaded; Site layout preferences and revision.
- Positive: Validate allowed keys/types; persist new revision.
- Negative: Reject invalid or stale values; keep previous settings.
- Acceptance: Save and reload; invalid and stale inputs do not mutate.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-ADM-003 — Reset settings [P0]
- Requirements: REQ-055; owner: Theme; surface: overview; authorization: edit_theme_options.
- Preconditions/input: Settings available; Scope and explicit confirmation.
- Positive: Restore defaults only in selected scope.
- Negative: Cancel or invalid scope leaves settings intact.
- Acceptance: Reset one scope; unrelated options unchanged.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-ADM-004 — Start or skip onboarding [P0]
- Requirements: REQ-056; owner: Theme; surface: onboarding; authorization: edit_theme_options.
- Preconditions/input: Theme activated; Start or skip choice.
- Positive: Persist wizard state without changing content.
- Negative: Resume after reload; no forced import.
- Acceptance: Skip preserves existing posts and settings.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-ADM-005 — Choose site profile [P0]
- Requirements: REQ-056; owner: Theme; surface: onboarding; authorization: edit_theme_options.
- Preconditions/input: Wizard started; Industry, design preset, builder preference.
- Positive: Validate choices; stage settings for preview.
- Negative: Unknown choice rejected; no dependency installation.
- Acceptance: Select real estate and preview; cancel leaves site unchanged.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-ADM-006 — Complete onboarding [P0]
- Requirements: REQ-056; owner: Theme; surface: onboarding; authorization: edit_theme_options.
- Preconditions/input: Preview available; Confirmed settings and revision.
- Positive: Apply selected settings; mark wizard complete.
- Negative: On write failure retain retryable state.
- Acceptance: Apply once; retry produces no duplicate objects.
- Layers: E2E + integration; risk controls: Settings authorization, stale revisions, non-destructive reset.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOD-001 — Enable module [P0]
- Requirements: REQ-011; owner: Core; surface: modules; authorization: usxo_manage_modules.
- Preconditions/input: Module registered; Module ID and revision.
- Positive: Check dependencies, compatibility and cycles; enable hooks.
- Negative: Missing dependencies: no change and explanation.
- Acceptance: Enable valid module; incompatible dependency rejected.
- Layers: integration + E2E; risk controls: Dependency validation, disabled asset absence, no deletion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOD-002 — Disable module [P0]
- Requirements: REQ-011; owner: Core; surface: modules; authorization: usxo_manage_modules.
- Preconditions/input: Module enabled; Module ID and affected-dependency confirmation.
- Positive: Disable hooks/assets; retain data.
- Negative: Dependent module active: refuse or require explicit cascade.
- Acceptance: Disabled module emits no assets; data persists.
- Layers: integration + E2E; risk controls: Dependency validation, disabled asset absence, no deletion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOD-003 — Configure module [P0]
- Requirements: REQ-011; owner: Core; surface: modules; authorization: usxo_manage_modules.
- Preconditions/input: Module enabled; Typed module options.
- Positive: Validate configuration and save only module scope.
- Negative: Invalid value: reject without partial save.
- Acceptance: Valid save survives reload; unrelated modules unchanged.
- Layers: integration + E2E; risk controls: Dependency validation, disabled asset absence, no deletion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOD-004 — Run conflict diagnostics [P1]
- Requirements: REQ-040, REQ-083; owner: Core; surface: compatibility; authorization: usxo_manage_modules.
- Preconditions/input: Adapter inventory exists; Selected providers and local diagnostic scope.
- Positive: Return evidence and confidence for potential conflicts.
- Negative: Unavailable provider marked unknown; no automatic deactivation.
- Acceptance: Duplicate owner fixture reported; plugin remains active.
- Layers: integration + E2E; risk controls: Dependency validation, disabled asset absence, no deletion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-001 — Set global palette [P0]
- Requirements: REQ-019; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Design schema available; Semantic color IDs and valid color values.
- Positive: Save canonical tokens; regenerate scoped styles.
- Negative: Invalid color rejected; retain old token revision.
- Acceptance: Frontend and native editor use matching approved color.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-002 — Configure typography [P0]
- Requirements: REQ-019, REQ-021; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Font provider available; Family, weight, size, line height.
- Positive: Validate ranges and available font faces; save tokens.
- Negative: Unsupported face uses documented fallback.
- Acceptance: Change heading font; body unaffected; no overflow fixture.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-003 — Register local font [P0]
- Requirements: REQ-021; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Upload permitted; font license confirmed; Allowed font file and metadata.
- Positive: Validate MIME/signature, size and permission; register local face.
- Negative: Reject malformed or prohibited file; clean temp files.
- Acceptance: Valid font loads locally; invalid upload denied.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-004 — Configure layout widths [P0]
- Requirements: REQ-020; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Design schema available; Container max width, spacing, sidebar mode.
- Positive: Validate bounds and emit responsive CSS.
- Negative: Invalid layout value leaves prior CSS active.
- Acceptance: Boxed and full-width fixtures render correctly.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-005 — Set responsive tokens [P0]
- Requirements: REQ-019, REQ-020; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Base tokens available; Breakpoint-specific values.
- Positive: Validate ordered breakpoints and units; compile overrides.
- Negative: Reject overlap/invalid definitions.
- Acceptance: Mobile overrides do not change desktop defaults.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-006 — Preview design changes [P0]
- Requirements: REQ-019; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Authorized design editor; Unsaved valid token patch.
- Positive: Render isolated preview without publishing.
- Negative: Invalid patch flagged; live output unchanged.
- Acceptance: Preview then cancel; published CSS remains same.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-007 — Export design preset [P0]
- Requirements: REQ-019; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Design configuration exists; Selected token groups.
- Positive: Download versioned configuration without secrets.
- Negative: Unsupported group or export error reported.
- Acceptance: Export contains schema and allowed tokens only.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-008 — Import design preset [P0]
- Requirements: REQ-019, REQ-017; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Compatible preset schema; Preset file and confirmed preview.
- Positive: Validate checksum/schema; apply selected groups reversibly.
- Negative: Malformed or stale import refused.
- Acceptance: Round-trip preset; invalid file leaves prior config intact.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-009 — Restore default design token [P0]
- Requirements: REQ-019; owner: Theme; surface: design; authorization: edit_theme_options.
- Preconditions/input: Token exists; Token ID and expected revision.
- Positive: Reset selected token and invalidate generated CSS.
- Negative: Unknown token rejected.
- Acceptance: Reset one color while preserving others.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-010 — Preview builder token sync [P1]
- Requirements: REQ-075; owner: Theme/Core adapter; surface: sync; authorization: edit_theme_options + usxo_manage_integrations.
- Preconditions/input: Supported adapter active; Builder and selected token groups.
- Positive: Show supported mapping, differences and unmapped values.
- Negative: Unsupported mappings reported, not overwritten.
- Acceptance: Preview contains mapped and unmapped fixture values.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-011 — Apply builder token sync [P1]
- Requirements: REQ-075; owner: Theme/Core adapter; surface: sync; authorization: edit_theme_options + usxo_manage_integrations.
- Preconditions/input: Mapping preview approved; Selected mappings and revision.
- Positive: Apply supported changes with reversible snapshot.
- Negative: Stale or failed adapter write aborts or records recovery.
- Acceptance: User override retained unless explicitly chosen.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-012 — Save scoped CSS [P1]
- Requirements: REQ-078; owner: Theme; surface: design; authorization: edit_theme_options + unfiltered_html where permitted.
- Preconditions/input: Authorized CSS editor; Component ID, allowed CSS and scope.
- Positive: Validate scope; save versioned style; no executable scripts.
- Negative: Invalid/unsafe syntax rejected; live CSS retained.
- Acceptance: Component CSS does not style unrelated fixture.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-013 — Create design snapshot [P1]
- Requirements: REQ-079; owner: Core; surface: snapshots; authorization: edit_theme_options + snapshot scope authorization.
- Preconditions/input: Settings/templates readable; Name and selected scope.
- Positive: Store bounded versioned settings and supported templates.
- Negative: Quota or write error reported.
- Acceptance: Snapshot excludes secrets and commerce data.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-014 — Preview snapshot restore [P1]
- Requirements: REQ-079; owner: Core; surface: snapshots; authorization: edit_theme_options + snapshot scope authorization.
- Preconditions/input: Snapshot exists; Snapshot ID.
- Positive: Show diff, dependencies and schema compatibility.
- Negative: Incompatible snapshot marked non-restorable.
- Acceptance: Preview does not change live site.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DES-015 — Restore design snapshot [P1]
- Requirements: REQ-079; owner: Core; surface: snapshots; authorization: edit_theme_options + snapshot scope authorization.
- Preconditions/input: Restore preview confirmed; Snapshot ID, scope, revision.
- Positive: Restore supported configuration; preserve unrelated records.
- Negative: Failure triggers recovery journal and retains prior state where possible.
- Acceptance: Restore expected palette/layout; unrelated posts unchanged.
- Layers: integration + visual + E2E; risk controls: Typed token validation, scoped CSS, revision conflicts, upload/export safety.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-001 — Configure native header [P0]
- Requirements: REQ-022; owner: Theme; surface: header; authorization: edit_theme_options.
- Preconditions/input: Native provider selected; Logo, menu, search/contact visibility.
- Positive: Validate media/menu IDs; save layout settings.
- Negative: Missing menu/media uses safe fallback.
- Acceptance: Exactly one accessible header rendered.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-002 — Configure native footer [P0]
- Requirements: REQ-022; owner: Theme; surface: header; authorization: edit_theme_options.
- Preconditions/input: Native provider selected; Footer columns and content slots.
- Positive: Validate registered slots; save settings.
- Negative: Missing content produces empty accessible layout.
- Acceptance: Footer renders once; unrelated header unchanged.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-003 — Open and close mobile menu [P0]
- Requirements: REQ-022; owner: Theme; surface: public-nav; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Menu available; Click, keyboard or touch.
- Positive: Toggle expanded state; manage focus and Escape.
- Negative: Without JS expose usable navigation fallback.
- Acceptance: Keyboard open/close and focus restoration pass.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-004 — Arrange header or footer regions [P1]
- Requirements: REQ-022, REQ-023; owner: Core; surface: header; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Core builder enabled; Region order and allowed components.
- Positive: Validate unique IDs and placement; save draft.
- Negative: Invalid region rejected; draft retained.
- Acceptance: Reorder via keyboard; draft preview changes only.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-005 — Configure sticky or transparent header [P1]
- Requirements: REQ-022; owner: Core; surface: header; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Header draft exists; Mode and breakpoint settings.
- Positive: Apply supported style; reserve layout space.
- Negative: Invalid mode fallback to normal.
- Acceptance: Scroll fixture without obscured keyboard focus.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-HDR-006 — Configure mega menu [P1]
- Requirements: REQ-023; owner: Theme; surface: navigation; authorization: edit_theme_options.
- Preconditions/input: WordPress menu exists; Menu item, columns and content links.
- Positive: Validate hierarchy; save scoped settings.
- Negative: Missing menu item rejected.
- Acceptance: Keyboard and touch dropdown interactions pass.
- Layers: E2E + accessibility; risk controls: Landmark uniqueness, keyboard focus, reduced motion.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-001 — Create template draft [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Template module enabled; Location, name and initial content.
- Positive: Create plugin-owned draft with revision.
- Negative: Invalid location or duplicate request handled.
- Acceptance: New draft does not appear publicly.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-002 — Edit template draft [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Actor owns or can edit template; Template ID, content and revision.
- Positive: Validate block/component schema; save draft revision.
- Negative: Conflict returns current revision and no overwrite.
- Acceptance: Concurrent edits cause explicit conflict.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-003 — Duplicate template [P1]
- Requirements: REQ-024; owner: Core; surface: templates; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Readable template exists; Source ID and new name.
- Positive: Copy content into independent draft with new IDs.
- Negative: Invalid source denied; no partial copy.
- Acceptance: Editing duplicate does not mutate source.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-004 — Save template conditions [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: usxo_publish_templates + mapped target edit permission.
- Preconditions/input: Draft exists; Typed include/exclude conditions and priority.
- Positive: Validate target and condition precedence.
- Negative: Conflicts reported; prior published rule remains.
- Acceptance: Specific include/exclude resolves deterministically.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-005 — Preview template context [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Draft readable; Template ID, preview post/context.
- Positive: Render authorized preview without public publish.
- Negative: Private context denied to unauthorized actor.
- Acceptance: Preview no public change; unauthorized post inaccessible.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-006 — Publish template [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: edit_post(target) + mapped publish permission.
- Preconditions/input: Valid draft and conditions; Revision and publish confirmation.
- Positive: Activate one provider per location; invalidate cache.
- Negative: Conflict prevents activation; previous output retained.
- Acceptance: Single header/footer after publish; failed publish retains old.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-007 — Unpublish template [P1]
- Requirements: REQ-024; owner: Core; surface: templates; authorization: edit_post(target) + mapped publish permission.
- Preconditions/input: Template published; ID and expected revision.
- Positive: Remove active assignment; native fallback renders.
- Negative: Stale revision rejected.
- Acceptance: Unpublish restores native location once.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-008 — Restore template revision [P1]
- Requirements: REQ-024; owner: Core; surface: template-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Revision exists; Revision ID and draft target.
- Positive: Create new draft from prior revision.
- Negative: Incompatible content fails validation.
- Acceptance: Restore draft leaves published version unchanged.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-009 — Trash template [P1]
- Requirements: REQ-024; owner: Core; surface: templates; authorization: delete_post(target) + mapped template delete permission.
- Preconditions/input: No active assignment or explicit deassignment; Template ID and confirmation.
- Positive: Move to trash; preserve recovery path.
- Negative: Active dependency blocks deletion.
- Acceptance: Trash does not remove unrelated content.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-GRD-001 — Configure loop query [P1]
- Requirements: REQ-025; owner: Core; surface: grid; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Grid module enabled; Allowed post type, terms, order and page size.
- Positive: Validate public visibility and bounded query.
- Negative: Invalid fields rejected; no raw SQL.
- Acceptance: Private posts excluded; query page size bounded.
- Layers: integration + E2E; risk controls: Public query scope, limits, safe filters, pagination.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-GRD-002 — Edit grid card layout [P1]
- Requirements: REQ-025; owner: Core; surface: grid; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Grid draft exists; Component positions and field bindings.
- Positive: Validate schema; save reusable card draft.
- Negative: Invalid binding produces safe fallback.
- Acceptance: Card output reflects authorized mapped fields.
- Layers: integration + E2E; risk controls: Public query scope, limits, safe filters, pagination.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-GRD-003 — Filter and paginate grid [P1]
- Requirements: REQ-025; owner: Core; surface: public-grid; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public grid exists; Allowed filter values and page number.
- Positive: Return accessible bounded results and crawlable pagination.
- Negative: Invalid filter returns safe empty/error state.
- Acceptance: Filter, back navigation and no-JS pagination work.
- Layers: integration + E2E; risk controls: Public query scope, limits, safe filters, pagination.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DYN-001 — Bind dynamic field [P1]
- Requirements: REQ-026, REQ-038; owner: Core; surface: dynamic; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Authorized provider registered; Field ID, source, format and fallback.
- Positive: Validate allowlist; resolve typed value at render.
- Negative: Private/unsupported field denied; fallback shown.
- Acceptance: Public field appears; hidden metadata not exposed.
- Layers: integration + security; risk controls: Private fields denied, context escaping, provider failure.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DYN-002 — Preview dynamic binding [P1]
- Requirements: REQ-026; owner: Core; surface: dynamic; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Readable context available; Binding and preview object.
- Positive: Render escaped preview for permitted data.
- Negative: Missing field uses fallback.
- Acceptance: HTML payload escaped; private context denied.
- Layers: integration + security; risk controls: Private fields denied, context escaping, provider failure.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CMP-001 — Insert native pattern [P0]
- Requirements: REQ-027; owner: Theme / WP editor; surface: components; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Editor and pattern available; Pattern ID and insert position.
- Positive: Insert standard editable block content.
- Negative: Unknown pattern leaves editor unchanged.
- Acceptance: Pattern persists after theme switch where core blocks used.
- Layers: E2E + accessibility; risk controls: Keyboard interaction, native content portability, no-JS fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CMP-002 — Configure accordion or tabs [P1]
- Requirements: REQ-027; owner: Core; surface: components; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Companion component active; Labels, content and default state.
- Positive: Validate component schema; render accessible markup.
- Negative: Invalid configuration rejected.
- Acceptance: Keyboard navigation, focus and fallback work.
- Layers: E2E + accessibility; risk controls: Keyboard interaction, native content portability, no-JS fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CMP-003 — Operate component controls [P1]
- Requirements: REQ-027; owner: Core; surface: public-grid; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public component rendered; Click, touch or keyboard.
- Positive: Update expanded/selected state and ARIA.
- Negative: No JS: content remains accessible.
- Acceptance: Tabs/accordion keyboard interaction verified.
- Layers: E2E + accessibility; risk controls: Keyboard interaction, native content portability, no-JS fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOT-001 — Configure motion effect [P1]
- Requirements: REQ-028; owner: Core; surface: motion; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Motion module enabled; Effect ID, timing and target.
- Positive: Validate limits; enqueue only used assets.
- Negative: Unknown effect skipped; reduced-motion fallback.
- Acceptance: Motion disabled or reduced motion leaves content visible.
- Layers: E2E + visual + accessibility; risk controls: Reduced motion, pause, no hidden content or excess assets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOT-002 — Pause carousel motion [P1]
- Requirements: REQ-028; owner: Core; surface: public-grid; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Carousel active; Pause, resume or focus interaction.
- Positive: Respect user pause and reduced motion preferences.
- Negative: Failed JS exposes readable static content.
- Acceptance: Keyboard pause; no automatic resume on focus alone.
- Layers: E2E + visual + accessibility; risk controls: Reduced motion, pause, no hidden content or excess assets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-001 — Refresh adapter inventory [P0]
- Requirements: REQ-031, REQ-074; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Theme active; Local scan request.
- Positive: Detect installed/active versions and capabilities.
- Negative: Unknown versions stay unverified.
- Acceptance: Unknown version produces no fatal error or false certification.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-002 — Select builder preference [P0]
- Requirements: REQ-031, REQ-074; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Supported adapter detected or native; Builder ID and desired style mode.
- Positive: Save preference without converting content.
- Negative: Unavailable builder rejected with native fallback.
- Acceptance: Change preference; original builder content retained.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-003 — Resolve template owner [P0]
- Requirements: REQ-014, REQ-074; owner: Theme/Core adapter; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Public request and registered providers; Location and request context.
- Positive: Choose explicit compatible owner or native fallback.
- Negative: Unavailable owner falls back safely.
- Acceptance: Native, canvas and builder pages have expected landmarks.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-004 — Edit and render Gutenberg page [P0]
- Requirements: REQ-032; owner: Theme / native builder; surface: native-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Block editor available; Standard block content and alignment.
- Positive: Respect theme.json and editor styles.
- Negative: Unsupported style falls back without deleting content.
- Acceptance: Save/preview/publish blocks; editor/frontend parity checked.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-005 — Render Elementor Free page [P0]
- Requirements: REQ-033; owner: Theme / native builder; surface: native-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Authorized Elementor installation; Builder page and supported layout.
- Positive: Honor content and canvas/full width contracts.
- Negative: Missing adapter falls back without modifying stored content.
- Acceptance: Editor save and public render fixture passes.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-006 — Assign Elementor Pro location [P1]
- Requirements: REQ-033; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Licensed compatible Pro available; Location and template selection via supported interface.
- Positive: Respect Pro ownership and fallback.
- Negative: Missing license/access marked blocked; no proprietary bundle.
- Acceptance: Header ownership correct with and without assignment.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-007 — Render WPBakery page [P0]
- Requirements: REQ-034; owner: Theme / native builder; surface: native-editor; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Authorized compatible WPBakery available; Builder content and row layout.
- Positive: Render existing shortcode content using supported integration.
- Negative: Absent licensed environment: unverified; no data rewrite.
- Acceptance: Licensed editor/save/preview fixture passes.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-008 — Inspect additional builder support [P1]
- Requirements: REQ-035; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Builder installed; Builder ID and version.
- Positive: Report capabilities and limitations.
- Negative: Unknown or theme-replacing builder not falsely certified.
- Acceptance: Bricks direct coexistence reported unsupported.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-009 — Resolve SEO provider ownership [P0]
- Requirements: REQ-036; owner: Theme/Core adapter; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Public request and available SEO providers; Title, metadata, canonical, schema and breadcrumb context.
- Positive: Delegate to supported owner; avoid duplicate theme output.
- Negative: Ambiguous ownership warns; no destructive changes.
- Acceptance: Each representative SEO plugin tested separately for duplicates.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-010 — Connect form style adapter [P1]
- Requirements: REQ-037; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Supported form plugin active; Form ID and style preset.
- Positive: Apply scoped styles without changing submission security.
- Negative: Missing form/plugin gives actionable message.
- Acceptance: Valid form submission stays plugin-owned.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-011 — Register field or industry adapter [P1]
- Requirements: REQ-038; owner: Theme/Core adapter; surface: integrations; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Supported plugin active; Provider ID and versioned capability map.
- Positive: Expose approved public fields and layouts.
- Negative: Unknown mapping stays unavailable.
- Acceptance: Provider deactivation preserves original data.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-012 — Respect cache and security integration [P0]
- Requirements: REQ-039; owner: Theme/Core adapter; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Supported plugin active; Request context and declared hooks.
- Positive: Avoid competing redirects/minification/cache behavior.
- Negative: Unsupported combination documented, not forced.
- Acceptance: Cache and security fixture retains expected behavior.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-001 — Run page audit [P1]
- Requirements: REQ-041, REQ-073; owner: SXO; surface: audit-list; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Page readable; audit module enabled; Page ID and selected checks.
- Positive: Queue bounded local diagnostics with evidence and freshness.
- Negative: Failed check marked unknown/error; no page mutation.
- Acceptance: Seeded missing alt and broken heading findings reported.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-002 — View audit finding [P1]
- Requirements: REQ-041, REQ-073; owner: SXO; surface: audit-report; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Audit result accessible; Finding ID.
- Positive: Show affected page, severity, confidence and remedy.
- Negative: Missing result shows rerun guidance.
- Acceptance: Finding links to relevant authorized editor context.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-003 — Recheck resolved finding [P1]
- Requirements: REQ-041; owner: SXO; surface: audit-report; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Prior finding exists; Check ID and page revision.
- Positive: Rerun selected rule; retain old evidence history.
- Negative: Unavailable inputs remain unknown.
- Acceptance: Corrected fixture clears issue; missing inputs do not pass.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-004 — Render search-safe native page [P0]
- Requirements: REQ-042; owner: Theme; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Public page request; WordPress query context.
- Positive: Emit semantic landmarks, correct status and crawlable links.
- Negative: Missing post uses native 404; no fabricated canonical.
- Acceptance: 404 status, heading and navigation fixtures pass.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-005 — Inspect indexability [P1]
- Requirements: REQ-042; owner: SXO; surface: seo; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Authorized page access; URL within approved local scope.
- Positive: Report observed status, robots, canonical and limitations.
- Negative: Network or auth issue marked unknown; no noindex write.
- Acceptance: Seeded noindex flagged; actual settings unchanged.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-006 — Select structured data provider [P1]
- Requirements: REQ-043; owner: SXO; surface: seo; authorization: usxo_manage_sxo.
- Preconditions/input: Compatible owner available; Entity type and supported provider choice.
- Positive: Save explicit ownership and suppress duplicate theme markup.
- Negative: Ambiguous ownership prevents activation.
- Acceptance: One owner for supported entity; no fabricated review schema.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-007 — Submit native search [P0]
- Requirements: REQ-044; owner: Theme; surface: public-search; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public search form; Bounded query text.
- Positive: Return server-rendered public search results.
- Negative: Empty query handled; escaped output.
- Acceptance: Search works without JS; private posts excluded.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-008 — Request live search suggestions [P1]
- Requirements: REQ-044; owner: SXO; surface: public-search; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Search module active; Bounded query, approved content type.
- Positive: Debounce/rate-limit and return public matches.
- Negative: Invalid/rate-limited input shows safe state.
- Acceptance: Injection test safe; keyboard selection accessible.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-009 — Start internal link scan [P1]
- Requirements: REQ-045; owner: SXO; surface: seo; authorization: usxo_manage_sxo.
- Preconditions/input: Audit module enabled; Site-local scope and approved crawl limit.
- Positive: Queue bounded scan; store evidence and progress.
- Negative: Timeout or prohibited URL produces unknown.
- Acceptance: Broken-link fixture reported; no external private network scan.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-010 — Review linking suggestions [P1]
- Requirements: REQ-045; owner: SXO; surface: seo; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Page and scan readable; Suggestion ID.
- Positive: Show contextual candidate; do not auto-insert.
- Negative: Stale target marked unavailable.
- Acceptance: No link added without explicit editor action.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-011 — Insert answer or source block [P1]
- Requirements: REQ-046; owner: SXO; surface: components; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Component available; Visible answer and source metadata.
- Positive: Save user-authored content in accessible block.
- Negative: Invalid URL/markup rejected or sanitized.
- Acceptance: Content readable without AI or JS.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-012 — Review pre-publish advisory [P1]
- Requirements: REQ-081; owner: SXO; surface: publish; authorization: edit_post(target) + mapped publish permission.
- Preconditions/input: Draft and cached checks available; Draft ID and requested publish.
- Positive: Display warnings; allow editorial override by default.
- Negative: Stale/missing check marked unknown; no synchronous crawl.
- Acceptance: Warnings shown; authorized publisher may continue.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CRO-001 — Create CTA placement [P1]
- Requirements: REQ-047, REQ-080; owner: SXO; surface: conversion; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Conversion module enabled; CTA text, destination and condition.
- Positive: Validate safe URL and accessible placement; save draft.
- Negative: Invalid destination or condition rejected.
- Acceptance: CTA visible in intended context and keyboard accessible.
- Layers: E2E + privacy + accessibility; risk controls: Consent, focus, opt-out, no PII or dark patterns.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CRO-002 — Configure announcement or popup [P1]
- Requirements: REQ-047; owner: SXO; surface: conversion; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Module enabled; Content, trigger, frequency and dismissal.
- Positive: Validate bounded settings and accessible behavior.
- Negative: Invalid trigger rejected; no intrusive forced popup.
- Acceptance: Escape, focus restoration and frequency cap pass.
- Layers: E2E + privacy + accessibility; risk controls: Consent, focus, opt-out, no PII or dark patterns.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CRO-003 — Dismiss popup or announcement [P1]
- Requirements: REQ-047; owner: SXO; surface: public-cro; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public component visible; Close button or Escape.
- Positive: Dismiss and respect configured local state.
- Negative: Storage unavailable: maintain session fallback.
- Acceptance: Close works without forced consent or signup.
- Layers: E2E + privacy + accessibility; risk controls: Consent, focus, opt-out, no PII or dark patterns.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CRO-004 — Map conversion events [P1]
- Requirements: REQ-080, REQ-048; owner: SXO; surface: conversion; authorization: usxo_manage_sxo.
- Preconditions/input: Consent-aware analytics integration available; Event names and approved non-sensitive parameters.
- Positive: Validate allowlist and deduplication key.
- Negative: Missing consent/provider means no event sent.
- Acceptance: Lead flow works with tracking off; PII fields excluded.
- Layers: E2E + privacy + accessibility; risk controls: Consent, focus, opt-out, no PII or dark patterns.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CRO-005 — Configure experiment [P2]
- Requirements: REQ-048; owner: SXO; surface: analytics; authorization: usxo_manage_sxo.
- Preconditions/input: Approved experiment module and consent policy; Hypothesis, variants, exposure and stop rule.
- Positive: Validate design and store experiment draft.
- Negative: Incomplete experiment cannot start.
- Acceptance: Experiment has reproducible variant assignment and opt-out.
- Layers: E2E + privacy + accessibility; risk controls: Consent, focus, opt-out, no PII or dark patterns.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-001 — Inspect theme assets [P0]
- Requirements: REQ-049, REQ-076; owner: Theme; surface: performance; authorization: edit_theme_options.
- Preconditions/input: Local reference page available; Page ID and asset diagnostic request.
- Positive: Show theme handles/dependencies, measured or unknown bytes.
- Negative: Unmeasured values labeled unknown; vendor assets separated.
- Acceptance: Fixture inventory matches enqueued handles.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-002 — Load conditional assets [P0]
- Requirements: REQ-049; owner: Theme; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Public request and module registry; Active modules and used components.
- Positive: Enqueue required dependency graph only.
- Negative: Missing optional component uses safe fallback.
- Acceptance: Disabled module assets absent; required dependency retained.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-003 — Render responsive media [P0]
- Requirements: REQ-050; owner: Theme; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Image attachment readable; Attachment, size and rendering context.
- Positive: Use intrinsic dimensions/srcset; avoid lazy confirmed LCP image.
- Negative: Missing media yields safe fallback.
- Acceptance: Hero and gallery fixture attributes validated.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-004 — Clear theme-owned derived cache [P0]
- Requirements: REQ-051; owner: Theme; surface: performance; authorization: edit_theme_options.
- Preconditions/input: Cache module enabled; Allowed cache namespace and confirmation.
- Positive: Invalidate only theme-owned derived values.
- Negative: Cache failure reported; no whole-site purge by default.
- Acceptance: Theme cache cleared; plugin cache untouched.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-005 — Record benchmark run [P0]
- Requirements: REQ-052; owner: Repository; surface: engineering; authorization: Repository QA authorization; no WP write endpoint.
- Preconditions/input: Pinned fixture and test environment available; Raw run reports and environment manifest.
- Positive: Store evidence; calculate agreed median and budgets.
- Negative: Missing/invalid runs marked incomplete.
- Acceptance: Five valid runs reproducibly produce median; no field INP from TBT.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-006 — Run responsive inspection [P1]
- Requirements: REQ-077; owner: Theme; surface: responsive; authorization: edit_theme_options.
- Preconditions/input: Authorized browser inspection available; Page, viewports and allowed origin.
- Positive: Report heuristic overflow/clipping evidence.
- Negative: Private content not sent remotely by default; failed viewport unknown.
- Acceptance: Overflow fixture detected; intended scroll distinguished.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-001 — Render native WooCommerce layouts [P0]
- Requirements: REQ-053; owner: Theme / WooCommerce; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Compatible WooCommerce active; Shop/product/cart/checkout context.
- Positive: Use WooCommerce hooks and native transaction behavior.
- Negative: Inactive plugin leaves theme functional.
- Acceptance: Native shop/product/cart/checkout smoke fixtures pass.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-002 — Configure product card [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: commerce; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Commerce module enabled; Allowed card fields and layout.
- Positive: Save presentation configuration; use live product data.
- Negative: Invalid field rejected; unavailable product safe fallback.
- Acceptance: Price and stock match WooCommerce fixture.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-003 — Select variation or swatch [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Variable product available; Allowed variation attributes.
- Positive: Use WooCommerce variation resolution.
- Negative: Invalid/out-of-stock combination cannot be purchased.
- Acceptance: Correct variation price and availability displayed.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-004 — Open product quick view [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public product available; Product ID.
- Positive: Show accessible dialog with public product information.
- Negative: Unavailable product returns safe state.
- Acceptance: Focus restore on close; private product denied.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-005 — Filter products [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Public shop grid enabled; Approved terms and sort order.
- Positive: Query bounded public products.
- Negative: Invalid filter safe fallback.
- Acceptance: Result count and pagination consistent.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-006 — Add product to cart [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: WooCommerce active; Product/variation and quantity.
- Positive: Delegate authoritative validation and cart mutation to WooCommerce.
- Negative: Stock or validation failure no false success.
- Acceptance: Valid cart update; invalid quantity rejected.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-007 — Update or remove cart item [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Current session owns cart; Cart item key and quantity or removal.
- Positive: Delegate native cart validation and totals.
- Negative: Stale/invalid item returns current cart.
- Acceptance: Session isolation and total recalculation pass.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-008 — Manage wishlist or comparison [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Optional commerce module active; Public product ID and action.
- Positive: Update bounded session/account list with appropriate ownership.
- Negative: Invalid product rejected; no cross-user access.
- Acceptance: Add/remove and isolation verified.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-COM-009 — Use sticky add-to-cart or side cart [P1]
- Requirements: REQ-054; owner: Commerce / WooCommerce; surface: public-shop; authorization: Public allowlisted content or own session; no admin capability.
- Preconditions/input: Supported cart UI active; Valid item and standard cart action.
- Positive: Reuse native cart flow; announce updates accessibly.
- Negative: Errors visible without navigation trap.
- Acceptance: Keyboard, mobile and out-of-stock fixtures pass.
- Layers: integration + E2E; risk controls: Native cart/session isolation, stock and price source, sandbox checkout.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-001 — Preview starter site [P1]
- Requirements: REQ-057, REQ-082; owner: Core; surface: starter-library; authorization: usxo_import_sites.
- Preconditions/input: Manifest available; Blueprint ID and builder choice.
- Positive: Validate dependencies, schema, licensing and list changes.
- Negative: Missing dependencies reported; no writes.
- Acceptance: Dry-run does not create posts/media/settings.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-002 — Import starter site [P1]
- Requirements: REQ-057, REQ-082; owner: Core; surface: starter-import; authorization: usxo_import_sites.
- Preconditions/input: Dry-run approved and authorized dependencies present; Manifest hash, confirmed scope and idempotency key.
- Positive: Create tracked artifacts through journaled operations.
- Negative: Pause on failure; report recovery; no unrelated overwrite.
- Acceptance: Replay creates no duplicates; existing content unchanged.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-003 — Resume interrupted import [P1]
- Requirements: REQ-057; owner: Core; surface: starter-import; authorization: usxo_import_sites.
- Preconditions/input: Import job exists; Job ID and authorization.
- Positive: Resume only unfinished journal entries.
- Negative: Incompatible state blocked with guidance.
- Acceptance: Interrupted job resumes without duplicate artifacts.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-004 — Rollback starter import [P1]
- Requirements: REQ-057; owner: Core; surface: starter-import; authorization: usxo_import_sites.
- Preconditions/input: Tracked import job and preview available; Job ID and confirmation.
- Positive: Remove/revert only unchanged owned artifacts; flag edits.
- Negative: Changed or shared objects retained for manual review.
- Acceptance: Unrelated and subsequently edited content preserved.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-005 — Export supported starter config [P1]
- Requirements: REQ-057; owner: Core; surface: configuration; authorization: usxo_import_sites.
- Preconditions/input: Authorized scope and licensing confirmed; Selected templates/settings.
- Positive: Build versioned manifest without secrets/private records.
- Negative: Unlicensed or unsupported assets excluded with report.
- Acceptance: Archive contains expected manifest and no private data.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-STR-006 — Filter starter library [P1]
- Requirements: REQ-058; owner: Core; surface: starter-library; authorization: usxo_import_sites.
- Preconditions/input: Local catalog available; Industry and builder filters.
- Positive: Show compatible templates and dependency status.
- Negative: No match displays meaningful empty state.
- Acceptance: Real estate filter excludes incompatible builder demos.
- Layers: integration + recovery; risk controls: Archive bounds, manifest, authorization, replay and scoped rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SEC-001 — Configure privacy preferences [P0]
- Requirements: REQ-062; owner: Owning package; surface: privacy; authorization: usxo_manage_privacy.
- Preconditions/input: Privacy settings available; Explicit local/remote and telemetry choices.
- Positive: Persist consent; default remote features off.
- Negative: Invalid preference rejected; no silent opt-in.
- Acceptance: Fresh install sends no telemetry.
- Layers: integration + security; risk controls: No default telemetry, redaction, scoped cleanup.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SEC-002 — Export redacted diagnostics [P1]
- Requirements: REQ-062; owner: Owning package; surface: privacy; authorization: usxo_export_diagnostics.
- Preconditions/input: Diagnostics available; Scope and confirmation.
- Positive: Generate local sanitized report.
- Negative: Redaction failure blocks export.
- Acceptance: Seeded token, email and sensitive fields excluded.
- Layers: integration + security; risk controls: No default telemetry, redaction, scoped cleanup.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SEC-003 — Request plugin data cleanup [P1]
- Requirements: REQ-062; owner: Owning package; surface: privacy; authorization: usxo_manage_privacy.
- Preconditions/input: Uninstall/cleanup workflow available; Explicit owned-data scope and confirmation.
- Positive: Remove only authorized plugin data; preserve core records.
- Negative: Unclear ownership or stale state blocks removal.
- Acceptance: Unrelated posts, users and orders remain intact.
- Layers: integration + security; risk controls: No default telemetry, redaction, scoped cleanup.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-UPD-001 — Run staging regression check [P2]
- Requirements: REQ-068, REQ-084; owner: Core optional staging; surface: updates; authorization: usxo_manage_updates.
- Preconditions/input: Authorized staging site and baseline available; Approved update candidate and fixture suite.
- Positive: Compare pre/post smoke tests and screenshots.
- Negative: Missing backup/baseline blocks update step; regressions flagged.
- Acceptance: Seeded visual regression detected and logged.
- Layers: integration + recovery; risk controls: Staging isolation, integrity verification, compatible rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-UPD-002 — Authorize staging update [P2]
- Requirements: REQ-068, REQ-084; owner: Core optional staging; surface: updates; authorization: usxo_manage_updates.
- Preconditions/input: Verified backup and preflight passed; Exact package/version and confirmation.
- Positive: Use authorized update mechanism on staging only.
- Negative: Version mismatch or failed verification blocks update.
- Acceptance: Production unchanged; staging outcome recorded.
- Layers: integration + recovery; risk controls: Staging isolation, integrity verification, compatible rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-UPD-003 — Request rollback [P2]
- Requirements: REQ-068, REQ-084; owner: Core optional staging; surface: updates; authorization: usxo_manage_updates.
- Preconditions/input: Recovery evidence and schema compatibility available; Target version, backup and scope.
- Positive: Restore compatible package/data through approved procedure.
- Negative: Incompatible schema blocks unsafe rollback.
- Acceptance: Fixture restore returns prior state; incompatible case blocked.
- Layers: integration + recovery; risk controls: Staging isolation, integrity verification, compatible rollback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-AGY-001 — Configure white label [P2]
- Requirements: REQ-059; owner: Core optional agency; surface: agency; authorization: usxo_manage_agency.
- Preconditions/input: Agency module approved; Allowed brand name, logo and labels.
- Positive: Update permitted display strings; preserve required notices.
- Negative: Disallowed notice hiding rejected.
- Acceptance: Admin/security notices remain visible.
- Layers: integration + security + privacy; risk controls: Least privilege, consent, redacted external calls, revoke.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-AGY-002 — Configure client mode [P2]
- Requirements: REQ-059; owner: Core optional agency; surface: agency; authorization: usxo_manage_agency.
- Preconditions/input: Authorized administrator; Role and allowed feature visibility.
- Positive: Restrict UI within existing capabilities; never grant privilege.
- Negative: Invalid capability expansion rejected.
- Acceptance: Client cannot access restricted controls or API.
- Layers: integration + security + privacy; risk controls: Least privilege, consent, redacted external calls, revoke.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-AGY-003 — Connect optional AI provider [P2]
- Requirements: REQ-060; owner: Core optional agency; surface: ai; authorization: usxo_manage_agency.
- Preconditions/input: Provider and privacy/cost review approved; Credentials via protected storage, scope and consent.
- Positive: Validate connection; store only necessary protected config.
- Negative: Failed auth no secret exposure; no default external transfer.
- Acceptance: Logs redacted; theme works when disconnected.
- Layers: integration + security + privacy; risk controls: Least privilege, consent, redacted external calls, revoke.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-AGY-004 — Request AI design suggestion [P2]
- Requirements: REQ-060; owner: Core optional agency; surface: ai; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Explicit provider consent and permitted context; Prompt, selected context and budget.
- Positive: Send minimal approved data; return draft suggestion.
- Negative: Provider failure leaves content unchanged.
- Acceptance: No auto-publish; no private data beyond authorized scope.
- Layers: integration + security + privacy; risk controls: Least privilege, consent, redacted external calls, revoke.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-AGY-005 — Revoke external integration [P2]
- Requirements: REQ-060; owner: Core optional agency; surface: ai; authorization: usxo_manage_agency.
- Preconditions/input: Integration connected; Provider ID and confirmation.
- Positive: Disable access and remove local credentials where applicable.
- Negative: Remote revocation failure disclosed; local access disabled.
- Acceptance: Subsequent requests denied; normal theme works.
- Layers: integration + security + privacy; risk controls: Least privilege, consent, redacted external calls, revoke.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-DEV-001 — Register extension adapter [P1]
- Requirements: REQ-018; owner: Core SDK; surface: engineering; authorization: trusted extension registration.
- Preconditions/input: Public SDK available; Versioned adapter manifest and capabilities.
- Positive: Validate interface and supported version; register extension.
- Negative: Duplicate/incompatible adapter rejected safely.
- Acceptance: Sample extension works without core edits.
- Layers: integration + contract; risk controls: Versioned adapter interface, failure isolation.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-QA-001 — Record compatibility evidence [P0]
- Requirements: REQ-064, REQ-065; owner: Repository; surface: engineering; authorization: Repository QA authorization; no WP write endpoint.
- Preconditions/input: Exact environment and authorized plugin access; Versions, fixture results and artifacts.
- Positive: Mark only tested combination verified; tie to commit.
- Negative: Missing or failed evidence never certified.
- Acceptance: Unverified version remains unknown; failed tests visible.
- Layers: unit + integration; risk controls: Evidence integrity, no unsupported certification.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-QA-002 — Review visual regression baseline [P0]
- Requirements: REQ-067; owner: Repository; surface: engineering; authorization: Repository QA authorization; no WP write endpoint.
- Preconditions/input: Pinned fixture and screenshots; Baseline and candidate, intentional change approval.
- Positive: Record diff and manual review outcome.
- Negative: Unexpected change remains blocking per release policy.
- Acceptance: Known changed screenshot flagged; approval recorded.
- Layers: unit + integration; risk controls: Evidence integrity, no unsupported certification.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-QA-003 — Record requirement acceptance [P0]
- Requirements: REQ-069, REQ-071; owner: Repository; surface: engineering; authorization: Repository QA authorization; no WP write endpoint.
- Preconditions/input: Approved requirement and passing evidence available; Requirement ID, commit, test evidence and reviewer.
- Positive: Update ledger to verified only when gates pass.
- Negative: Missing evidence refuses verified status.
- Acceptance: Proposed or failing requirement cannot be marked verified.
- Layers: unit + integration; risk controls: Evidence integrity, no unsupported certification.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CFG-001 — Migrate configuration schema [P0]
- Requirements: REQ-017; owner: Owning package; surface: runtime; authorization: Internal trusted hook; no public write route.
- Preconditions/input: Prior supported schema and recovery path exist; Source version, target version and stored config.
- Positive: Run idempotent migration with checkpoint and validation.
- Negative: Stop on failure; retain recovery state and old data where safe.
- Acceptance: Repeat migration; same output; simulated interruption recoverable.
- Layers: integration + recovery; risk controls: Schema validation, checksums, repeatability, no secrets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CFG-002 — Export configuration [P0]
- Requirements: REQ-017; owner: Owning package; surface: configuration; authorization: owning domain capability.
- Preconditions/input: Authorized settings access; Scope and export format.
- Positive: Emit versioned config with checksums and dependency metadata.
- Negative: Redaction/serialization failure blocks export.
- Acceptance: Secrets absent and checksums validate.
- Layers: integration + recovery; risk controls: Schema validation, checksums, repeatability, no secrets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CFG-003 — Preview configuration import [P0]
- Requirements: REQ-017; owner: Owning package; surface: configuration; authorization: owning domain capability.
- Preconditions/input: Export file supplied; Bounded file and desired scope.
- Positive: Validate schema, checksum, dependencies and conflicts; produce diff.
- Negative: Reject invalid file without writes.
- Acceptance: Invalid checksum rejected; valid preview no mutations.
- Layers: integration + recovery; risk controls: Schema validation, checksums, repeatability, no secrets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-CFG-004 — Apply configuration import [P0]
- Requirements: REQ-017; owner: Owning package; surface: configuration; authorization: owning domain capability.
- Preconditions/input: Validated preview confirmed; Preview hash, selected conflicts and revision.
- Positive: Apply supported settings with recovery journal.
- Negative: Stale preview refused; partial failure recoverable.
- Acceptance: Reimport idempotent; rollback restores prior scope.
- Layers: integration + recovery; risk controls: Schema validation, checksums, repeatability, no secrets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-013 — Inspect compatibility record [P1]
- Requirements: REQ-083; owner: Theme/Core adapter; surface: compatibility; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Local compatibility register available; Plugin/version/fixture filter.
- Positive: Show evidence date, scope and known issues.
- Negative: No evidence means unverified.
- Acceptance: Exact tested version distinguished from unknown version.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-INT-014 — Export compatibility report [P1]
- Requirements: REQ-040; owner: Theme/Core adapter; surface: compatibility; authorization: usxo_manage_integrations or native editor permission.
- Preconditions/input: Local scan completed; Requested diagnostic scope.
- Positive: Redact paths, secrets and private metadata as appropriate.
- Negative: Redaction failure blocks download.
- Acceptance: Seeded secret absent; evidence IDs preserved.
- Layers: integration + compatibility; risk controls: Exact version evidence, graceful missing provider, single template/SEO owner.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-013 — Cancel audit job [P1]
- Requirements: REQ-041, REQ-073; owner: SXO; surface: audit-list; authorization: usxo_run_audits + edit_post(target) + job access.
- Preconditions/input: Actor can manage own audit; Job ID and cancel request.
- Positive: Stop future work at safe checkpoint; mark canceled.
- Negative: Already completed job returns final state.
- Acceptance: Canceled job stops queued work and never reports pass for missing checks.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-014 — Connect authorized analytics source [P1]
- Requirements: REQ-048; owner: SXO; surface: analytics; authorization: usxo_manage_sxo.
- Preconditions/input: Provider consent and authorization available; Provider choice, selected site and allowed scopes.
- Positive: Connect using minimum permissions; show authorized data freshness.
- Negative: Failed auth leaves integration disconnected.
- Acceptance: Revoked provider returns disconnected; no private form data.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-SXO-015 — Disconnect analytics source [P1]
- Requirements: REQ-048; owner: SXO; surface: analytics; authorization: usxo_manage_sxo.
- Preconditions/input: Authorized integration active; Provider ID and confirmation.
- Positive: Stop collection and remove local authorization; disclose retention.
- Negative: Revocation failure reported; local collection disabled.
- Acceptance: No new events transmitted after disconnect.
- Layers: integration + E2E; risk controls: Bounded read-only scans, evidence provenance, missing data unknown, no private URL access.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-TPL-010 — List and filter templates [P1]
- Requirements: REQ-024; owner: Core; surface: templates; authorization: edit_post(target) or mapped template edit permission.
- Preconditions/input: Authorized template access; Location, status and bounded pagination.
- Positive: Return only readable templates and current assignment status.
- Negative: Invalid filter safely rejected.
- Acceptance: Private drafts excluded from unauthorized list.
- Layers: integration + E2E; risk controls: Object permission, deterministic conditions, revision concurrency, fallback.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-PERF-007 — Review asset recommendation [P1]
- Requirements: REQ-076; owner: Theme; surface: performance; authorization: edit_theme_options.
- Preconditions/input: Asset diagnostic result available; Finding ID.
- Positive: Show suggested optimization and dependencies without automatic removal.
- Negative: Unknown owner or impact shown as unknown.
- Acceptance: Plugin assets unchanged; dependency warning visible.
- Layers: integration + benchmark; risk controls: Measured asset budgets, dependency preservation, reproducible runs.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

### QA-ACT-MOT-003 — Evaluate visual editor prototype [P2]
- Requirements: REQ-029; owner: Repository; surface: engineering; authorization: Repository QA authorization; no WP write endpoint.
- Preconditions/input: Separate feasibility scope approved; Prototype and portability fixture.
- Positive: Record undo/redo, keyboard, render and content portability results.
- Negative: Failed portability blocks editor commitment.
- Acceptance: Exported native content survives prototype deactivation.
- Layers: E2E + visual + accessibility; risk controls: Reduced motion, pause, no hidden content or excess assets.
- Evidence: exact versions, fixture, commit, expected/actual and report. Status: not run.

## 13. Requirement engineering obligations
These apply even where no direct UI action exists.
- **REQ-001 — Vision [P0]**: Independent theme activation and content render without companion plugins; outcome-based comparison only. Actions: engineering-only. Status: not run.
- **REQ-002 — Users and outcomes [P0]**: Representative novice and professional workflow task tests with recorded completion and usability findings. Actions: engineering-only. Status: not run.
- **REQ-003 — Competitive research [P0]**: Versioned competitor evidence plus equivalent controlled benchmark fixtures; paid access outstanding. Actions: engineering-only. Status: not run.
- **REQ-004 — Product packaging and boundaries [P0]**: Package boundary review; theme switch preserves plugin-owned data; missing dependencies fail gracefully. Actions: engineering-only. Status: not run.
- **REQ-005 — Release scope and editions [P0]**: G0 release manifest with exact P0/P1/P2 and edition boundaries; no entitlement implementation before approval. Actions: engineering-only. Status: not run.
- **REQ-006 — Requirements traceability [P0]**: Traceability lint: stable unique IDs, explicit dependencies, status, evidence and reviewer. Actions: engineering-only. Status: not run.
- **REQ-007 — Success metrics [P0]**: Pinned benchmark reports and raw measurements distinguish lab from field data. Actions: engineering-only. Status: not run.
- **REQ-008 — Non-goals and constraints [P0]**: Review prohibited dependencies, tracking, data ownership and unsupported claims before approval. Actions: engineering-only. Status: not run.
- **REQ-009 — Hybrid theme [P0]**: ADR-001 approval; standalone classic fallback, theme.json, child theme and block styling fixtures. Actions: engineering-only. Status: not run.
- **REQ-010 — Source repository [P0]**: Reproducible clean checkout build; independently installable archives; lockfiles and secret scan. Actions: engineering-only. Status: not run.
- **REQ-011 — Module framework [P0]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-MOD-001, ACT-MOD-002, ACT-MOD-003. Status: not run.
- **REQ-012 — PHP architecture [P0]**: Coding standards, PHP static analysis, supported PHP/WP matrix and safe bootstrap. Actions: engineering-only. Status: not run.
- **REQ-013 — JavaScript and admin architecture [P0]**: Admin bundle isolation, dependency audit, typecheck, REST error states and localization tests. Actions: engineering-only. Status: not run.
- **REQ-014 — Template routing and precedence [P0]**: Location precedence decision table and native fallback tests for all approved contexts. Actions: ACT-INT-003. Status: not run.
- **REQ-015 — Data ownership and persistence [P0]**: Storage schema review; theme switch/deactivation preservation and autoload inspection. Actions: engineering-only. Status: not run.
- **REQ-016 — REST API and permissions [P0]**: Endpoint inventory with method/schema/capability/object checks; negative auth, nonce and validation tests. Actions: engineering-only. Status: not run.
- **REQ-017 — Configuration and migrations [P0]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-DES-008, ACT-CFG-001, ACT-CFG-002, ACT-CFG-003, ACT-CFG-004. Status: not run.
- **REQ-018 — Extension SDK and hooks [P1]**: SDK versioning and sample extension compatibility; public hook inventory. Actions: ACT-DEV-001. Status: not run.
- **REQ-019 — Global design system [P0]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-DES-001, ACT-DES-002, ACT-DES-005, ACT-DES-006, ACT-DES-007, ACT-DES-008, ACT-DES-009. Status: not run.
- **REQ-020 — Layout and responsive system [P0]**: Responsive fixture checks at 320/390/768/1024/1440, zoom and RTL. Actions: ACT-DES-004, ACT-DES-005. Status: not run.
- **REQ-021 — Typography and fonts [P0]**: Font license and upload validation; fallback and layout shift tests. Actions: ACT-DES-002, ACT-DES-003. Status: not run.
- **REQ-022 — Header and footer [P0/P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-HDR-001, ACT-HDR-002, ACT-HDR-003, ACT-HDR-004, ACT-HDR-005. Status: not run.
- **REQ-023 — Navigation and mega menu [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-HDR-004, ACT-HDR-006. Status: not run.
- **REQ-024 — Template and condition builder [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-TPL-001, ACT-TPL-002, ACT-TPL-003, ACT-TPL-004, ACT-TPL-005, ACT-TPL-006, ACT-TPL-007, ACT-TPL-008, ACT-TPL-009, ACT-TPL-010. Status: not run.
- **REQ-025 — Grid and loop builder [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-GRD-001, ACT-GRD-002, ACT-GRD-003. Status: not run.
- **REQ-026 — Dynamic content [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-DYN-001, ACT-DYN-002. Status: not run.
- **REQ-027 — Component and pattern library [P0/P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-CMP-001, ACT-CMP-002, ACT-CMP-003. Status: not run.
- **REQ-028 — Motion and interactive design [P1/P2]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-MOT-001, ACT-MOT-002. Status: not run.
- **REQ-029 — Visual editor research [P2]**: Feasibility ADR; no native editor commitment without accessibility and portability prototype. Actions: ACT-MOT-003. Status: not run.
- **REQ-030 — Accessibility and internationalization [P0]**: Manual keyboard/screen reader and automated accessibility checks; localization/RTL fixtures. Actions: engineering-only. Status: not run.
- **REQ-031 — Compatibility framework [P0]**: Versioned adapter catalog; test exact version ranges; unknown combinations remain unverified. Actions: ACT-INT-001, ACT-INT-002. Status: not run.
- **REQ-032 — Gutenberg [P0]**: Gutenberg editor/render parity and native content survival after theme switch. Actions: ACT-INT-004. Status: not run.
- **REQ-033 — Elementor Free and Pro [P0/P1]**: Free/Pro separate fixtures; Pro requires legitimate access. Actions: ACT-INT-005, ACT-INT-006. Status: not run.
- **REQ-034 — WPBakery [P0/P1]**: WPBakery authorized test license required; certification remains blocked if absent. Actions: ACT-INT-007. Status: not run.
- **REQ-035 — Additional page builders [P1/P2]**: Builder-by-builder limitations; theme-replacing products are not concurrent themes. Actions: ACT-INT-008. Status: not run.
- **REQ-036 — SEO plugin interoperability [P0]**: Separate SEO-provider matrix; count actual metadata/schema output. Actions: ACT-INT-009. Status: not run.
- **REQ-037 — Forms, CRM and analytics [P1]**: Native plugin submission behavior, consent and event deduplication. Actions: ACT-INT-010. Status: not run.
- **REQ-038 — Fields, content and industry plugins [P1]**: Field allowlist and private data leak tests; industry-specific plugins remain conditional. Actions: ACT-DYN-001, ACT-INT-011. Status: not run.
- **REQ-039 — Performance, security and multilingual plugins [P0/P1]**: Plugin compatibility matrix, cache/session and security regression tests. Actions: ACT-INT-012. Status: not run.
- **REQ-040 — Conflict diagnostics and recovery [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-MOD-004, ACT-INT-014. Status: not run.
- **REQ-041 — SXO architecture and scoring [P0/P1]**: Rule registry, scoring formula/version and unknown-state fixtures. Actions: ACT-SXO-001, ACT-SXO-002, ACT-SXO-003, ACT-SXO-013. Status: not run.
- **REQ-042 — Technical SEO foundation [P0]**: Correct HTTP status and semantic markup fixtures; external SEO ownership reviewed. Actions: ACT-SXO-004, ACT-SXO-005. Status: not run.
- **REQ-043 — Structured data and entities [P1]**: Structured data validation against visible content; no rich result guarantees. Actions: ACT-SXO-006. Status: not run.
- **REQ-044 — On-site search [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-SXO-007, ACT-SXO-008. Status: not run.
- **REQ-045 — Content and internal linking [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-SXO-009, ACT-SXO-010. Status: not run.
- **REQ-046 — AEO/GEO and AI search readiness [P1/P2]**: Review current official search guidance at release; no special AI-ranking claims. Actions: ACT-SXO-011. Status: not run.
- **REQ-047 — Conversion tools [P1]**: Verify linked contracts and full V2.0 requirement. Actions: ACT-CRO-001, ACT-CRO-002, ACT-CRO-003. Status: not run.
- **REQ-048 — Analytics and experimentation [P1/P2]**: Consent and retention review; controlled experimentation protocol before P2. Actions: ACT-CRO-004, ACT-CRO-005, ACT-SXO-014, ACT-SXO-015. Status: not run.
- **REQ-049 — Asset loading engine [P0]**: Compressed asset budget proposal and actual request traces. Actions: ACT-PERF-001, ACT-PERF-002. Status: not run.
- **REQ-050 — Media and rendering optimization [P0]**: Responsive media and LCP candidate fixture. Actions: ACT-PERF-003. Status: not run.
- **REQ-051 — Caching, database and runtime [P0/P1]**: Bounded query, cache invalidation and cart/authenticated context tests. Actions: ACT-PERF-004. Status: not run.
- **REQ-052 — Core Web Vitals and performance acceptance [P0]**: Five-run median on pinned fixture; p75 field metrics only when enough real data. Actions: ACT-PERF-005. Status: not run.
- **REQ-053 — WooCommerce foundation [P0/P1]**: Classic and supported block cart/checkout plus sandbox transaction tests; G0 scope exact boundary. Actions: ACT-COM-001. Status: not run.
- **REQ-054 — Advanced commerce [P1]**: WooCommerce APIs; HPOS checks only if order data accessed. Actions: ACT-COM-002, ACT-COM-003, ACT-COM-004, ACT-COM-005, ACT-COM-006, ACT-COM-007, ACT-COM-008, ACT-COM-009. Status: not run.
- **REQ-055 — Theme control center [P0]**: Admin capability and settings schema inventory; every released control maps to a contract. Actions: ACT-ADM-001, ACT-ADM-002, ACT-ADM-003. Status: not run.
- **REQ-056 — Setup and onboarding [P0/P1]**: Existing site skip path; no auto-import/activation. Actions: ACT-ADM-004, ACT-ADM-005, ACT-ADM-006. Status: not run.
- **REQ-057 — Starter site import/export [P1]**: Archive traversal, URL validation, size limits, licensing, interrupted import and rollback tests. Actions: ACT-STR-001, ACT-STR-002, ACT-STR-003, ACT-STR-004, ACT-STR-005. Status: not run.
- **REQ-058 — Industry starter library [P1/P2]**: Six proposed initial demos; exact scope and media licensing pending. Actions: ACT-STR-006. Status: not run.
- **REQ-059 — Agency tools [P2]**: Role and multisite isolation review; explicit per-site authorization before remote control. Actions: ACT-AGY-001, ACT-AGY-002. Status: not run.
- **REQ-060 — AI and external integration layer [P2]**: Separate threat model, provider budgets, redaction and write approval; no default remote processing. Actions: ACT-AGY-003, ACT-AGY-004, ACT-AGY-005. Status: not run.
- **REQ-061 — Security and threat model [P0]**: Threat model and security regression suite covering XSS, CSRF, SSRF, SQL injection, uploads and access control. Actions: engineering-only. Status: not run.
- **REQ-062 — Privacy and data lifecycle [P0]**: Privacy inventory, retention/deletion policy, consent and redaction checks. Actions: ACT-SEC-001, ACT-SEC-002, ACT-SEC-003. Status: not run.
- **REQ-063 — Licensing and distribution [P0]**: GPL-compatible inventory, assets licensing, trademark clearance and distribution review. Actions: engineering-only. Status: not run.
- **REQ-064 — Automated quality gates [P0]**: CI gate evidence for all applicable tooling and archive reproducibility. Actions: ACT-QA-001. Status: not run.
- **REQ-065 — Compatibility test matrix [P0/P1]**: Machine-readable exact-version matrix and test artifacts; no guessed certifications. Actions: ACT-QA-001. Status: not run.
- **REQ-066 — Functional acceptance contracts [P0]**: Contract schema validation and UI-to-action inventory before release; no inert controls. Actions: engineering-only. Status: not run.
- **REQ-067 — Visual regression and accessibility QA [P0/P1]**: Versioned screenshots, manual accessibility checks and review of unexpected diffs. Actions: ACT-QA-002. Status: not run.
- **REQ-068 — Updates, rollback and incident response [P0/P1]**: Release/update threat model, verified backup and schema-aware rollback rehearsal. Actions: ACT-UPD-001, ACT-UPD-002, ACT-UPD-003. Status: not run.
- **REQ-069 — Documentation and developer workflow [P0]**: Docs index, local commands and verified Git checkpoints; no secrets staged. Actions: ACT-QA-003. Status: not run.
- **REQ-070 — Delivery roadmap and approval gates [P0]**: G0–G7 sign-off records; explicit implementation authorization and approved scope. Actions: engineering-only. Status: not run.
- **REQ-071 — Definition of done and evidence [P0]**: Evidence-based acceptance counts and release blockers; no unverified completion. Actions: ACT-QA-003. Status: not run.
- **REQ-072 — First implementation authorization [P0]**: IMP-01A plan and explicit authorization before any implementation. Actions: engineering-only. Status: not run.
- **REQ-073 — SXO Intelligence Center [P1]**: Seeded audit failures and unknown-data scoring tests; no silent mutations. Actions: ACT-SXO-001, ACT-SXO-002, ACT-SXO-013. Status: not run.
- **REQ-074 — Universal Builder Bridge [P0]**: Adapter contract versioning and fallback integration fixtures. Actions: ACT-INT-001, ACT-INT-002, ACT-INT-003. Status: not run.
- **REQ-075 — Design Token Synchronization [P0/P1]**: Mapping and precedence tests; supported tokens only. Actions: ACT-DES-010, ACT-DES-011. Status: not run.
- **REQ-076 — Page-Level Asset Inspector [P0/P1]**: Network trace comparison and no blind vendor deregistration. Actions: ACT-PERF-001, ACT-PERF-007. Status: not run.
- **REQ-077 — Responsive Issue Detector [P1]**: Browser fixtures for overflow and valid scrolling; heuristic labels. Actions: ACT-PERF-006. Status: not run.
- **REQ-078 — Advanced CSS Control System [P1]**: Scoped style isolation and capability checks. Actions: ACT-DES-012. Status: not run.
- **REQ-079 — Design Snapshots and Recovery [P1]**: Retention, dependency and recovery tests; no business data in snapshots. Actions: ACT-DES-013, ACT-DES-014, ACT-DES-015. Status: not run.
- **REQ-080 — Conversion Journey Builder [P1]**: Lead and commerce journey tests with tracking disabled. Actions: ACT-CRO-001, ACT-CRO-004. Status: not run.
- **REQ-081 — Pre-Publish Quality Gate [P1]**: Advisory publish checks and editorial override; no synchronous crawl. Actions: ACT-SXO-012. Status: not run.
- **REQ-082 — Industry Blueprint Engine [P1]**: Manifest schema and licensing checks; six starter fixtures proposed. Actions: ACT-STR-001, ACT-STR-002. Status: not run.
- **REQ-083 — Plugin Compatibility Intelligence [P1]**: Compatibility evidence exact versions, unknown-state and redaction tests. Actions: ACT-MOD-004, ACT-INT-013. Status: not run.
- **REQ-084 — Staging Update and Regression Guard [P2]**: Staging-only prototype, approved backup and regression evidence. Actions: ACT-UPD-001, ACT-UPD-002, ACT-UPD-003. Status: not run.

## 14. ADR validation
- **ADR-001 — Hybrid theme**: Standalone/editor/child-theme fixture. Status: not run; ADR proposed.
- **ADR-002 — Package boundaries**: Theme switch preserves data. Status: not run; ADR proposed.
- **ADR-003 — Version policy**: Exact WP/PHP/browser test report. Status: not run; ADR proposed.
- **ADR-004 — Repository/build**: Clean reproducible ZIP install. Status: not run; ADR proposed.
- **ADR-005 — Template precedence**: No duplicate landmarks across modes. Status: not run; ADR proposed.
- **ADR-006 — Design source**: Editor/frontend and explicit override tests. Status: not run; ADR proposed.
- **ADR-007 — Module lifecycle**: Cycle rejection and disabled assets test. Status: not run; ADR proposed.
- **ADR-008 — Data schema**: Migration, recovery and concurrency test. Status: not run; ADR proposed.
- **ADR-009 — REST and auth**: Unauthorized negative test matrix. Status: not run; ADR proposed.
- **ADR-010 — SXO scoring**: Fixture findings and no mutation. Status: not run; ADR proposed.
- **ADR-011 — Performance**: Raw median runs and regressions. Status: not run; ADR proposed.
- **ADR-012 — Commerce**: Cart/checkout/HPOS tests as applicable. Status: not run; ADR proposed.
- **ADR-013 — Import recovery**: Retry and edited-content conflict test. Status: not run; ADR proposed.
- **ADR-014 — Privacy**: Network and redaction tests. Status: not run; ADR proposed.
- **ADR-015 — Licensing/update**: Archive audit and restore drill. Status: not run; ADR proposed.
- **ADR-016 — Visual editor**: Accessible prototype and portability proof. Status: not run; ADR proposed.
- **ADR-017 — Builder adapter**: Unsupported/missing builder fallback. Status: not run; ADR proposed.
- **ADR-018 — Token sync**: Conflict preview and rollback. Status: not run; ADR proposed.
- **ADR-019 — Publishing quality**: Authorized preview and normal publish tests. Status: not run; ADR proposed.
- **ADR-020 — Snapshots**: Revision conflict and migration restore tests. Status: not run; ADR proposed.
- **ADR-021 — Industry blueprint**: Dry-run/idempotency/rollback proof. Status: not run; ADR proposed.
- **ADR-022 — Staging guard**: Staging identity and failed update recovery. Status: not run; ADR proposed.

## 15. Official references
- WordPress Security: https://developer.wordpress.org/apis/security/
- Nonces: https://developer.wordpress.org/apis/security/nonces/
- Theme Testing: https://developer.wordpress.org/themes/advanced-topics/theme-testing/
- Theme Check: https://developer.wordpress.org/themes/releasing-your-theme/testing/
- WCAG 2.2: https://www.w3.org/TR/WCAG22/
- Google CWV: https://developers.google.com/search/docs/appearance/core-web-vitals
- Google page experience: https://developers.google.com/search/docs/appearance/page-experience
- WooCommerce compatibility: https://developer.woocommerce.com/docs/best-practices/compatibility

## 16. Handoff to DOC-07
Registry generated from actual prior JSON files; ID sets match across DOC-03/04/05. No WordPress environment, tests, licenses, final approved versions, CI workflow or release packages verified. Proposed tooling, fixture groups, regression alerts and support boundaries require G0 approval. DOC-07 must reconcile all documents, finalize initial scope and evidence standards; no coding until authorized.
