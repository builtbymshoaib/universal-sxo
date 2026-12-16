# Universal SXO WordPress Theme & Framework
## DOC-04 — Enterprise System Architecture & Technical Specifications
Version 1.0 draft | 14 December 2026 | G0 pending | No implementation authorized

### 1. Authority and scope
Companion to Master Prompt V2.0 and DOC-03, which retain authority over 84 requirements and 127 actions. This document proposes implementation boundaries, not approved decisions. All 22 ADRs remain proposed. P0 action labels are candidates, not a release commitment. Resolve mixed P0/P1 requirements at G0. No paid dependency or remote service without approval. The technology baseline is inherited from V2.0; exact patches and support ranges must be rechecked at IMP-01A. No source code, benchmarks, compatibility or security tests have been executed.

### 2. Package and dependency architecture (REQ-004, 009–018)
A hybrid classic theme with theme.json, native PHP hierarchy and block styles. Use a modular monolith inside each independently installable package. WordPress is the runtime; no second backend, SPA storefront, custom authentication or remote service required. Core plugin may render its portable blocks on other themes; integration APIs negotiate optional theme features. Theme never requires core plugin for essential output. SXO can analyze supported WordPress sites independently; theme-specific diagnostics use optional adapters. Commerce requires WooCommerce; Core is optional unless a specific approved module declares it. Shared contracts are versioned and bundled safely per package, not a separately activated plugin; avoid duplicate PHP class definitions by package-specific namespaces or a tested shared loader. Public API versions are negotiated, not inferred from package versions. No cyclic dependencies. Agency and AI remain optional Core extensions until separate packaging ADR.

```text
universal-sxo/
  packages/
    theme/                 # ZIP root universal-sxo/
      style.css
      functions.php
      index.php
      header.php
      footer.php
      singular.php
      page.php
      single.php
      archive.php
      search.php
      404.php
      comments.php
      theme.json
      screenshot.png
      inc/{Bootstrap,Design,Rendering,Assets,Integrations,Admin}/
      template-parts/{header,footer,content,navigation}/
      patterns/
      assets/{src,dist}/
      languages/
    core-plugin/            # ZIP root universal-sxo-core/
      universal-sxo-core.php
      src/{Bootstrap,Modules,Templates,Conditions,Grid,Dynamic,Blocks,Import,Rest,Security}/
      blocks/
      admin/{src,dist}/
      languages/
    sxo-plugin/             # ZIP root universal-sxo-engine/
      universal-sxo-engine.php
      src/{Audit,Checks,Jobs,Findings,Search,Analytics,Privacy,Rest}/
      admin/{src,dist}/
    commerce-plugin/        # ZIP root universal-sxo-commerce/
      universal-sxo-commerce.php
      src/{Integration,Product,Cart,Wishlist,Rest}/
    shared/{contracts,schemas,fixtures}/
  docs/{architecture,adr,requirements,integrations,testing,security}/
  tests/{unit,integration,e2e,accessibility,benchmark,fixtures}/
  tools/{build,validate,package}/
  .github/workflows/
  MASTER_PROMPT.md
  AGENTS.md
  README.md
  SECURITY.md
  CHANGELOG.md
  LICENSE
```
Folder names represent planned logical boundaries, not files to create all at once. No WordPress installation or secrets committed. Package build includes only runtime sources, compiled assets, license notices and necessary vendor code; excludes development credentials/tests/node_modules. Each archive has one correct root, independently activates and passes smoke tests. Composer/npm lockfiles and CI environment versions pinned. PHP/JS dependencies reviewed for licensing and vulnerabilities. Source available for GPL-covered code.

### 3. Runtime lifecycle and module system
1. Plugin entry checks WP/PHP requirements, then registers bootstrap via appropriate lifecycle hooks; theme loads setup on after_setup_theme. Feature detection follows plugins_loaded/init as appropriate. No unguarded vendor classes at bootstrap. Incompatible optional package reports a capability-protected notice, not a fatal frontend error.
2. Read site-specific configuration; distinguish network activation from site enablement. Registry validates module ID/version/capabilities/dependencies and topological order. Unknown IDs or cycles rejected before changing persisted enabled state. Required modules cannot be disabled without a validated dependency plan; never deactivate another vendor plugin automatically.
3. At init register approved post types, meta and blocks; at rest_api_init register authorized endpoints; on relevant frontend hooks determine context/ownership and enqueue only assets needed. Disabled modules register no unnecessary public queries, scripts, CSS or cron jobs; existing persisted content survives disablement with meaningful fallback where feasible.
4. Manifest fields: id, package, api_version, schema_version, dependencies (id/range), capability, config_schema, asset_handles, lifecycle hooks, fallback, uninstall policy. Manifest is trusted packaged code, not executable imported data. Enable/disable runs validation, saves revision, invalidates owned caches and re-evaluates dependency state. Roll back failed activation steps or report recovery required.
5. Theme switch preserves options/content; plugin deactivation stops jobs safely and leaves data; uninstall deletes only explicitly selected owned data. Never remove third-party content/settings. Multisite settings and jobs are site-scoped unless explicitly network-authorized; no multisite certification until tested.

### 4. Data architecture and ownership (REQ-015,017,020,024,041,048,057,062,079)
Use native WP data storage first. Table names below are logical, use actual $wpdb->prefix; no raw wp_ assumption. Proposed names subject to brand/prefix clearance. No custom tables in IMP-01A. Values have strict JSON-compatible schemas; no PHP serialization of untrusted imports. WordPress options may be internally serialized by WP APIs. All writes use documented ownership and revision checks; sensitive configuration is redacted and excluded from exports.

| Entity | Owner/storage | Fields and invariants | Lifecycle |
|---|---|---|---|
| Theme settings | Theme mod usxo_design | schema_version, revision, palette, type_scale, spacing, layout, header/footer; typed allowed keys | preserve on theme switch; reset selected keys only |
| Module settings | Core option usxo_modules | schema_version, revision, enabled IDs, validated per-module config | bounded; nonautoload for large values |
| Templates | Core private-by-default CPT usxo_template | title, block content, status, author; registered meta location, condition tree, priority, schema version | object permissions; publish explicit; revisions for supported meta; trash reversible |
| Global blocks | Core native blocks/reusable content | block attributes validated server-side; no arbitrary PHP | survive theme switch with core active |
| Condition rules | Core template meta | schema_version, include/exclude arrays, typed operator, priority | bounded depth/count; no executable predicates |
| Design snapshots | Core private CPT usxo_snapshot | scope, version, source revision, hash, actor, timestamp, immutable sanitized payload | proposed last 10 per site; restore creates new revision; no secrets |
| Audit jobs | SXO queue table proposal | id, site scope, actor, target post, checks, state, attempts, lease_until, idempotency key, timestamps | custom table only after load/retention justification; indexes on state+schedule and target |
| Findings | SXO table proposal | id, job_id, check_id/version, target, severity, confidence, evidence_redacted, state, created | index job_id/check_id; bounded output; proposed 30-day retention configurable |
| Import runs | Core private run journal / table if volume warrants | run ID, manifest hash, phase, item operation, owned object ID, prior revision, error, compensation status | resumable; rollback only owned unchanged objects; keep failed journal until resolved |
| Provider connections | Owning plugin nonautoload option | provider ID, scopes, expiry, reference to secure credential storage | opt-in; revoke/delete; no plaintext logs/export; external secret store preferred when available |
| Consent/event settings | SXO option | allowed event types, provider mapping, consent integration, policy revision | no personal form values; tracking off until authorized |
| WooCommerce products/orders/cart | WooCommerce native APIs | use existing IDs, stock, prices, sessions, order APIs | no copied order tables, no card storage |
| Wishlist | Commerce user meta or bounded anonymous session | product IDs only; validate visibility, limits and ownership | clear/export by owner; no cross-user access |
| Compatibility evidence | Versioned repo fixture records; redacted local summaries | package/version/fixture/environment/commit/result/date | no fabricated pass; expiration/retest policy |

Revision control: use one authoritative settings record per ownership domain; validate expected revision on every mutation, serialize writes with a tested lock or atomic conditional update where appropriate, invalidate WP option/object cache correctly. Do not claim ordinary get_option/update_option alone is atomic compare-and-swap. For multi-object import/migration use recovery journal, idempotency keys and compensating steps; no global transaction assumption. Indexes, actual SQL types, migration DDL and retention limits must be validated before creating custom tables. Schema upgrades are forward-versioned, backup-first for destructive changes, resumable, and never silently downgrade. Test old/new schema and interrupted migrations.

### 5. Capabilities and authentication (REQ-016,061,066)
Use native edit_theme_options for appearance settings and native edit_post/publish/delete object permissions plus plugin-specific primitive/meta capabilities when needed. Proposed plugin caps: usxo_manage_modules, usxo_manage_integrations, usxo_edit_templates, usxo_publish_templates, usxo_delete_templates, usxo_run_audits, usxo_manage_sxo, usxo_manage_commerce, usxo_import_sites, usxo_manage_privacy, usxo_manage_updates, usxo_manage_agency, usxo_export_diagnostics. Register and map explicitly on activation; default administrator grants only as appropriate, not a role-name check. Template edits require mapped object permission; publication needs both object edit and publish capability. Audits require permission to view/edit target; no arbitrary private post ID access. CSS editing additionally requires WordPress unfiltered_html where applicable, disallow unsupported/unsafe CSS and remote URL constructs; no arbitrary JS/PHP field. Multisite restrictions apply. QA/DEV are repository roles, not public endpoints or automatic WP administrators. SYS means internal trusted rendering/lifecycle, not an authenticated HTTP actor. Public visitors may only act on public objects or their own WooCommerce session. REST browser writes use WP cookie authentication plus REST nonce and capability checks, not nonce alone. Public reads allowlisted and throttled; public mutations use native session mechanisms and CSRF/abuse protections. No role from request payload trusted.

### 6. REST and service contracts
Namespace proposed usxo/v1; route group loaded only by owning package. Use register_rest_route on rest_api_init with explicit method, args/schema, permission_callback and object-level permission. Admin requests reject unknown keys, bound arrays/page sizes (default 20, max 100), validate allowed enums, numeric bounds, IDs and URLs. Output sanitized JSON and no secrets. Native WordPress REST or WooCommerce flows preferred for native editor/cart operations. No endpoint for every UI button: preview interactions, native editing, rendering, CLI and third-party actions use their legitimate channel. Endpoint families and concrete action bindings are included in appendix A and JSON; these are proposed design contracts, not live URLs.

Envelope for own successful resources: {data: object|array, meta: {revision?: integer, request_id: string}}; list includes page, per_page, total only where authorized and affordable. Job create returns 202 with job ID and status URL; poll with capped cadence, no blocking HTTP audit. WordPress WP_Error shape {code,message,data:{status,request_id,field_errors?}}. 400 INVALID_INPUT; 401 unauthenticated (WP may return 403 for invalid nonce); 403 FORBIDDEN; 404 NOT_FOUND (including hidden object where appropriate); 409 CONFLICT or DEPENDENCY_UNAVAILABLE; 422 UNSUPPORTED_VERSION when request cannot be processed; 429 RATE_LIMITED with Retry-After; 500 JOB_FAILED or RECOVERY_REQUIRED without stack trace; 503 transient service unavailable. Writes return persisted revision, not UI assumption. For retries of create/restore/import use client idempotency key scoped to actor+operation+site and payload hash; different payload with same key -> conflict. Delete/trash confirmation is explicit; no GET mutations. Transport errors never imply commit success. API version changes additive by default; breaking change uses v2 with documented deprecation window.

### 7. Template ownership engine (REQ-014,022–026,031–35,074)
Normalize context: location, post ID/type, taxonomy, locale, native template mode, preview state, authentication, selected provider. Precedence: explicit supported canvas/full-page mode controls which shell regions exist; for remaining locations a compatible explicitly selected builder-owned template takes priority when it actually renders; then eligible published Core template (P1); then native WordPress hierarchy/fallback. Default no assigned builder -> native. Do not wrap builder-owned header/footer in duplicate landmarks. Never render both providers for same location. Elementor registration via elementor/theme/register_locations; use guarded elementor_theme_do_location and native fallback when false; ensure output ownership with provider contract, not double invocation. Elementor Free and WPBakery own post content via standard rendering; theme shell stays unless actual supported canvas/full-width mode is selected. Do not modify builder DB internals. Gutenberg uses native content and editor styles. Bricks is alternative theme, not co-active. Oxygen/Breakdance specialized tests because they may replace shell. If unsupported API or version, show admin diagnostic, keep safe native fallback where possible; document content that needs its builder. Never falsely promise portability of vendor-specific layouts.

Conditions: allow enumerated post type/taxonomy/page/language and approved role/device contexts; no eval or raw SQL. Exclude overrides include; order eligible candidates by explicit priority then specificity then stable ID; show tie diagnostic. Preview does not publish, requires object authorization and no public cache. Avoid user-specific conditions in shared cached HTML unless cache isolation is proven; CSS handles responsive presentation. Protect private content before query and before output. Single and archive contexts use native query; avoid global $post pollution, restore after custom loops. Grid uses bounded WP_Query, paginated URLs and server-side fallback; dynamic providers expose typed allowlisted fields with context escaping.

### 8. Global design tokens and asset engine (REQ-019–021,049–052,075–078)
Theme owns base tokens; theme.json provides defaults and native block presets. Child theme and WordPress user customizations remain valid. Runtime theme settings map to documented CSS custom properties and supported theme.json data filters, preserving WordPress merge rules; do not edit installed theme.json on every save. Precedence: package defaults < child/theme preset < saved site design settings for theme-owned tokens < explicitly supported local component/builder overrides. WordPress global styles hierarchy remains intact for block-specific values; token mapping is one-way by default, not forced global overwrite. Builder sync preview reports conflicts and diff; apply explicit selection only, record reversible changed fields and source revision. Never silently overwrite Elementor global kits or WPBakery styles. Theme CSS scoped to own components and layout classes; no global !important resets; use CSS cascade intentionally and test third-party styles. CSS values typed (colors, allowlisted units, min/max), no arbitrary HTML or JS.
Assets: register handles with deps/version; enqueue native base only; resolve features before header enqueue when possible, handle dynamic block render via supported APIs. Use build manifest; load admin React only on owned screens; no editor bundle on frontend. Do not unload unknown vendor assets. Scripts defer only after dependency tests; image sizes/srcset, intrinsic dimensions, local fonts, selective preload; do not lazy-load verified LCP image. Proposed simple fixture theme-only gzip CSS <=50 KiB, JS <=40 KiB; report builder assets separately. Lab median of five pinned mobile runs; target 95+ on agreed minimal fixture; field p75 LCP <=2.5s, INP <=200ms, CLS <=0.1 where data exists. No guaranteed score. Cache only owned derived data with versioned keys, site ID, locale and relevant public context; invalidate on settings/content change; no cart/session/private caching. Asset inspector is advisory, not auto-disable.

### 9. SXO job pipeline and search experience (REQ-041–48,073,077,080–81)
Authorized page ID -> validate visibility and requested check set -> enqueue local bounded job -> lease with expiry -> capture sanitized evidence -> run versioned checks -> persist findings -> publish authorized read-only report -> recheck/cancel. States queued/running/succeeded/failed/cancel_requested/cancelled; succeeded means job completed, not SEO pass. Retry transient failures with bounded exponential backoff and max attempts; no endless retry. WP-Cron may be delayed on low-traffic sites; WP-CLI or approved scheduled runner for dependable processing. Do not block normal requests. Browser rendered layout/contrast/overflow audits need approved browser runner or local admin capture; server HTML alone cannot prove responsive layout, INP or WCAG conformance. Avoid arbitrary remote URL fetching; if own-site HTTP needed use validated same-origin allowlist, safe redirects, DNS/IP protections and size/time limits; private-network tests only explicit local fixture, not production arbitrary SSRF. Never crawl private pages without proper permission. Findings include check ID, source, evidence, severity, confidence, limitations, remediation and unknown state. Internal score optional: publish formula/version/weights and coverage; no missing-data-as-pass; no Google ranking claim. External SEO plugin retains metadata ownership. No automatic canonical/robots/indexability changes. On-site search server rendered with optional throttled public suggestions only, excludes private content. Prepublish gate advisory by default, does not interfere with autosave or block normal publishing. Analytics uses authorized minimal scopes and consent; no sensitive field capture. Conversion and UX signals independent from search ranking.

### 10. Import, commerce, recovery and security (REQ-053–60,061–68,079,082,084)
Import manifest: id/version, builder, compatible package ranges, required plugins, media license, content item stable keys, checksums, options allowlist, size bounds. Validate archive paths, no symlinks/executables, safe MIME/type/size, no untrusted PHP or SQL, no automatic plugin installation. Dry run lists changes/dependencies, confirm explicitly, journal each step; no overwrite without confirmation, idempotent mapping of stable keys. Rollback detects user edits and reports manual conflict rather than deleting changed content. Snapshots theme settings only by default; not a full database backup. Restore previews schema compatibility and creates new revision. Update/staging operations P2 and require staging identity, backup, approval, exact target, test evidence and recovery rehearsal; no live update by default. Core update and third-party plugin changes handled via authorized native workflow. WooCommerce styling uses hooks and minimal version-tracked overrides; product availability, variations, totals and cart operations via WooCommerce APIs; use Store API/native session as applicable, no new checkout/payment processing. HPOS support declared only after relevant order-access tests. Cart fragments/checkout blocks evaluated separately. Security checks include XSS, CSRF, SQL injection, SSRF, path traversal, privilege escalation, IDOR, uploads and update integrity. Error logging redacted; diagnostics export preview; no telemetry by default. Private secrets use approved host secret management where available; no claim encryption protects against compromised WP/PHP. External provider data handling needs separate threat model and revocation. WordPress core is auth authority; no custom login system.

### 11. Proposed public extension hooks (REQ-018,031,074)
Names provisional: usxo_register_modules (registry), usxo_register_adapters (registry), usxo_template_candidates (filtered validated candidate list, context), usxo_design_tokens (typed token map, context), usxo_asset_manifest (registered handles only), usxo_register_dynamic_providers (registry), usxo_register_audit_checks (registry), usxo_settings_saved (domain, revision), usxo_audit_completed (job_id, status). Each gets versioned argument/return contracts, capability boundaries and extension failure isolation. Filters cannot bypass authorization or override protected ownership; revalidate outputs. No sensitive payloads in public events. Register adapters with id, vendor version range, capabilities, detect(), supports(context), render(location), assetRequirements(context), diagnostics(), fallbacks. Only supported capabilities advertised; certification record references exact versions, fixtures, date, commit and outcomes. No universal compatibility guarantees. Public SDK acceptance includes sample third-party adapter and deprecation policy; initially internal until approved.

### 12. Quality, deployment and release gates (REQ-030,064–72)
G1 standalone install/activate native site without plugins, no PHP errors, Theme Check, child theme and clean ZIP. G2 design tokens, template hierarchy, accessible navigation, responsive 320/390/768/1024/1440 widths, RTL, zoom, no JS basic use. G3 Gutenberg/editor parity, Elementor Free and legitimate WPBakery/Pro access where approved, SEO plugin ownership combinations one at a time, no duplicate shell/metadata. G4 module lifecycle and asset budget; optional diagnostics scope as approved; queue cancellation/retry, privacy checks. G5 WooCommerce native classic and block flows, approved demos, import replay/rollback and regression tests. G6 security, licensing, accessibility manual+automated, compatibility evidence, recovery rehearsal. G7 signed-off packaging/support/known limitations. Every release uses pinned clean fixture, CI PHPCS/static analysis/JS lint/typecheck/unit/integration/E2E/axe/theme check and dependency audit as applicable. Record run ID, raw reports and commit. Tests not yet run. No claim superiority without equivalent competitor fixtures. Manual PowerShell/VS Code implementation steps, targeted git add, diff review, commit and push only after passing task checks. No existing repository or local environment assumed.

### 13. Architecture decision records — all proposed
Each record requires explicit acceptance, owner, date, alternatives and test evidence before implementation of affected feature. The alternatives, consequences and acceptance criteria below are decision proposals.

**ADR-001 — Hybrid theme** (proposed). Decision: Hybrid PHP + theme.json. Alternative: Full block theme or legacy classic only. Consequence: Broad builder compatibility; not full Site Editor. Acceptance: Standalone/editor/child-theme fixture.

**ADR-002 — Package boundaries** (proposed). Decision: Theme presentation; plugin portable data. Alternative: All-in-theme. Consequence: More packaging and lifecycle tests. Acceptance: Theme switch preserves data.

**ADR-003 — Version policy** (proposed). Decision: Inherited V2 baseline; pin at kickoff. Alternative: Support every old release. Consequence: Narrower support, manageable matrix. Acceptance: Exact WP/PHP/browser test report.

**ADR-004 — Repository/build** (proposed). Decision: Monorepo, independent ZIPs. Alternative: Separate repos. Consequence: Shared CI; enforce runtime isolation. Acceptance: Clean reproducible ZIP install.

**ADR-005 — Template precedence** (proposed). Decision: One owner per location with native fallback. Alternative: Always theme shell or global builder override. Consequence: Requires context resolver. Acceptance: No duplicate landmarks across modes.

**ADR-006 — Design source** (proposed). Decision: Typed tokens + native theme.json hierarchy. Alternative: Manual CSS only or forced sync. Consequence: Adapter mapping complexity. Acceptance: Editor/frontend and explicit override tests.

**ADR-007 — Module lifecycle** (proposed). Decision: Manifest DAG and conditional enqueue. Alternative: Always load all modules. Consequence: Dependency validation overhead. Acceptance: Cycle rejection and disabled assets test.

**ADR-008 — Data schema** (proposed). Decision: Native WP stores first; journal migrations. Alternative: Custom tables everywhere. Consequence: Volume-dependent schema choices. Acceptance: Migration, recovery and concurrency test.

**ADR-009 — REST and auth** (proposed). Decision: Native WP auth and capability/object checks. Alternative: Custom auth or nonce-only. Consequence: Endpoint review burden. Acceptance: Unauthorized negative test matrix.

**ADR-010 — SXO scoring** (proposed). Decision: Evidence first; transparent advisory score. Alternative: Opaque score or automatic SEO rewrite. Consequence: Unknown coverage visible. Acceptance: Fixture findings and no mutation.

**ADR-011 — Performance** (proposed). Decision: Pinned fixtures and budgets. Alternative: Promise universal 100 score. Consequence: Measurement overhead. Acceptance: Raw median runs and regressions.

**ADR-012 — Commerce** (proposed). Decision: Woo APIs and minimal overrides. Alternative: Custom checkout/order engine. Consequence: Vendor API dependencies. Acceptance: Cart/checkout/HPOS tests as applicable.

**ADR-013 — Import recovery** (proposed). Decision: Manifest + journal + dry run. Alternative: Direct DB dump overwrite. Consequence: Slower import, safer rollback. Acceptance: Retry and edited-content conflict test.

**ADR-014 — Privacy** (proposed). Decision: Local default, external opt-in. Alternative: Mandatory telemetry. Consequence: Less centralized data. Acceptance: Network and redaction tests.

**ADR-015 — Licensing/update** (proposed). Decision: GPL-compatible code, verified release distribution. Alternative: Obfuscated licensing or bundled unlicensed plugins. Consequence: License inventory required. Acceptance: Archive audit and restore drill.

**ADR-016 — Visual editor** (proposed). Decision: Research only after foundation. Alternative: Build proprietary editor immediately. Consequence: Deferred capability; less lock-in risk. Acceptance: Accessible prototype and portability proof.

**ADR-017 — Builder adapter** (proposed). Decision: Versioned capability contracts. Alternative: Direct vendor internals. Consequence: Separate compatibility tests. Acceptance: Unsupported/missing builder fallback.

**ADR-018 — Token sync** (proposed). Decision: Preview explicit one-way sync. Alternative: Automatic bidirectional sync. Consequence: More deliberate UX. Acceptance: Conflict preview and rollback.

**ADR-019 — Publishing quality** (proposed). Decision: Advisory versioned checks. Alternative: Hard blocking all publishing. Consequence: Warnings may be ignored. Acceptance: Authorized preview and normal publish tests.

**ADR-020 — Snapshots** (proposed). Decision: Scoped immutable sanitized settings. Alternative: Full DB snapshot inside theme. Consequence: Limited restore scope. Acceptance: Revision conflict and migration restore tests.

**ADR-021 — Industry blueprint** (proposed). Decision: Versioned licensed builder-specific manifest. Alternative: One universal builder export. Consequence: Separate demos per builder. Acceptance: Dry-run/idempotency/rollback proof.

**ADR-022 — Staging guard** (proposed). Decision: Opt-in authorized staging workflow. Alternative: Automatic live update. Consequence: Requires staging and backup. Acceptance: Staging identity and failed update recovery.

### 14. REST family schemas and action mapping conventions
Every mapped route inherits section 6 security, response/error, bounds and revision rules. Family schemas below are draft resource-level contracts; field-level JSON Schemas and exact native integration hooks must be completed for approved implementation slices. No generic arbitrary data mutation endpoints. Each PATCH accepts allowlisted domain fields and expected_revision; successful writes return resource and revision. ID paths validate positive integer or registered slug as appropriate. GET lists use bounded pagination. Preview endpoints are nonpublishing; POST destructive actions require confirmation and applicable idempotency. Core/SXO optional endpoints appear only when module enabled. For jobs, GET /jobs/{id} exposes authorized status and cancellation route where defined; this supporting route is not a new product feature. API resource records below use logical names, not confirmed database columns.

| Family | Request schema (additional to shared fields) | Response / ownership |
|---|---|---|
| status/settings/onboarding | allowed domain settings, preset ID, builder ID, completion choice | theme state, revision, selected profile; no credentials |
| modules | registered ID, typed config, dependency confirmation | enabled state and dependency diagnostics |
| design | typed palette/type/spacing/layout or header/footer fields; scoped CSS separately | normalized tokens and diff, revision |
| templates | title, location enum, validated block layout, conditions, priority, target context | authorized template ID/status/revision; no private preview leakage |
| snapshots/configuration | validated versioned payload or snapshot ID, scope, hash, revision | preview diff, import/restore journal and new revision |
| integrations | registered adapter, allowed config, token keys, explicit diff approval | version/capability record and sync changes |
| audits/link-scans/diagnostics | public or authorized target post IDs, check IDs, bounded scope | job ID/state, redacted findings and limitations |
| analytics/AI | provider ID, approved scope, connection reference, consent; allowed event mapping | provider status, redacted result; revocation receipt |
| performance | allowed owned asset context/cache scope | handles/bytes when measured, cache invalidation result |
| commerce | public product ID, own session, bounded wishlist product IDs | public product projection or session-owned wishlist; native cart remains vendor API |
| imports/starters | manifest ID/version/hash, selected builder, consent, run ID | dry-run diff or job journal, ownership and recovery state |
| privacy | allowlisted preference keys or cleanup scope+confirmation | preference revision or cleanup report; no secrets |
| staging | authorized staging target reference, artifact hash, explicit approval | job status and recovery plan; no live site default |
| agency/experiments | scoped branding/role settings or hypothesis/event definitions, approved consent | revision or experiment draft, never fabricated results |

### Appendix A — 127 action-to-architecture bindings
These mappings preserve DOC-03 IDs and priority. Each row is a candidate execution channel, not proof of endpoint implementation. Local/native actions must not be duplicated into custom REST routes. Actor A/E/P labels are not checks. For full input, expected/failure and acceptance contracts refer to DOC-03 and companion JSON. All 127 action mappings are unverified.

| Action | Title | Package | Channel (custom routes relative to /wp-json/usxo/v1) | Authorization |
|---|---|---|---|---|
| ACT-ADM-001 | Open control center | Theme | GET /status | edit_theme_options |
| ACT-ADM-002 | Save general settings | Theme | PATCH /settings/general | edit_theme_options |
| ACT-ADM-003 | Reset settings | Theme | POST /settings/reset | edit_theme_options |
| ACT-ADM-004 | Start or skip onboarding | Theme | PATCH /onboarding | edit_theme_options |
| ACT-ADM-005 | Choose site profile | Theme | PATCH /onboarding | edit_theme_options |
| ACT-ADM-006 | Complete onboarding | Theme | POST /onboarding/complete | edit_theme_options |
| ACT-MOD-001 | Enable module | Core | POST /modules/{id}/enable | usxo_manage_modules |
| ACT-MOD-002 | Disable module | Core | POST /modules/{id}/disable | usxo_manage_modules |
| ACT-MOD-003 | Configure module | Core | PATCH /modules/{id}/config | usxo_manage_modules |
| ACT-MOD-004 | Run conflict diagnostics | Core | POST /diagnostics/jobs | usxo_manage_modules |
| ACT-DES-001 | Set global palette | Theme | PATCH /design | edit_theme_options |
| ACT-DES-002 | Configure typography | Theme | PATCH /design | edit_theme_options |
| ACT-DES-003 | Register local font | Theme | Native media upload + PATCH /design | edit_theme_options |
| ACT-DES-004 | Configure layout widths | Theme | PATCH /design | edit_theme_options |
| ACT-DES-005 | Set responsive tokens | Theme | PATCH /design | edit_theme_options |
| ACT-DES-006 | Preview design changes | Theme | Local editor preview | edit_theme_options |
| ACT-DES-007 | Export design preset | Theme | GET /design/export | edit_theme_options |
| ACT-DES-008 | Import design preset | Theme | POST /design/import | edit_theme_options |
| ACT-DES-009 | Restore default design token | Theme | PATCH /design | edit_theme_options |
| ACT-DES-010 | Preview builder token sync | Theme/Core adapter | POST /integrations/{id}/tokens/preview | edit_theme_options + usxo_manage_integrations |
| ACT-DES-011 | Apply builder token sync | Theme/Core adapter | POST /integrations/{id}/tokens/apply | edit_theme_options + usxo_manage_integrations |
| ACT-DES-012 | Save scoped CSS | Theme | PATCH /design/css | edit_theme_options + unfiltered_html where permitted |
| ACT-DES-013 | Create design snapshot | Core | POST /snapshots | edit_theme_options + snapshot scope authorization |
| ACT-DES-014 | Preview snapshot restore | Core | POST /snapshots/{id}/preview | edit_theme_options + snapshot scope authorization |
| ACT-DES-015 | Restore design snapshot | Core | POST /snapshots/{id}/restore | edit_theme_options + snapshot scope authorization |
| ACT-HDR-001 | Configure native header | Theme | PATCH /design/header | edit_theme_options |
| ACT-HDR-002 | Configure native footer | Theme | PATCH /design/footer | edit_theme_options |
| ACT-HDR-003 | Open and close mobile menu | Theme | Local browser interaction | Public allowlisted content or own session; no admin capability |
| ACT-HDR-004 | Arrange header or footer regions | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-HDR-005 | Configure sticky or transparent header | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-HDR-006 | Configure mega menu | Theme | PATCH /design/navigation | edit_theme_options |
| ACT-TPL-001 | Create template draft | Core | POST /templates | edit_post(target) or mapped template edit permission |
| ACT-TPL-002 | Edit template draft | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-TPL-003 | Duplicate template | Core | POST /templates/{id}/duplicate | edit_post(target) or mapped template edit permission |
| ACT-TPL-004 | Save template conditions | Core | PATCH /templates/{id}/conditions | usxo_publish_templates + mapped target edit permission |
| ACT-TPL-005 | Preview template context | Core | POST /templates/{id}/preview | edit_post(target) or mapped template edit permission |
| ACT-TPL-006 | Publish template | Core | POST /templates/{id}/publish | edit_post(target) + mapped publish permission |
| ACT-TPL-007 | Unpublish template | Core | POST /templates/{id}/unpublish | edit_post(target) + mapped publish permission |
| ACT-TPL-008 | Restore template revision | Core | POST /templates/{id}/revisions/{revision}/restore | edit_post(target) or mapped template edit permission |
| ACT-TPL-009 | Trash template | Core | DELETE /templates/{id} (trash only) | delete_post(target) + mapped template delete permission |
| ACT-GRD-001 | Configure loop query | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-GRD-002 | Edit grid card layout | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-GRD-003 | Filter and paginate grid | Core | Native paginated public query | Public allowlisted content or own session; no admin capability |
| ACT-DYN-001 | Bind dynamic field | Core | PATCH /templates/{id} | edit_post(target) or mapped template edit permission |
| ACT-DYN-002 | Preview dynamic binding | Core | POST /templates/{id}/preview | edit_post(target) or mapped template edit permission |
| ACT-CMP-001 | Insert native pattern | Theme / WP editor | Native block editor | edit_post(target) or mapped template edit permission |
| ACT-CMP-002 | Configure accordion or tabs | Core | Native block editor | edit_post(target) or mapped template edit permission |
| ACT-CMP-003 | Operate component controls | Core | Local browser interaction | Public allowlisted content or own session; no admin capability |
| ACT-MOT-001 | Configure motion effect | Core | Native block editor | edit_post(target) or mapped template edit permission |
| ACT-MOT-002 | Pause carousel motion | Core | Local browser interaction | Public allowlisted content or own session; no admin capability |
| ACT-INT-001 | Refresh adapter inventory | Theme/Core adapter | GET /integrations | usxo_manage_integrations or native editor permission |
| ACT-INT-002 | Select builder preference | Theme/Core adapter | PATCH /integrations/preference | usxo_manage_integrations or native editor permission |
| ACT-INT-003 | Resolve template owner | Theme/Core adapter | Internal template resolver | Internal trusted hook; no public write route |
| ACT-INT-004 | Edit and render Gutenberg page | Theme / native builder | Native block editor/render | edit_post(target) or mapped template edit permission |
| ACT-INT-005 | Render Elementor Free page | Theme / native builder | Native Elementor editor/render | edit_post(target) or mapped template edit permission |
| ACT-INT-006 | Assign Elementor Pro location | Theme/Core adapter | Native Elementor locations + adapter | usxo_manage_integrations or native editor permission |
| ACT-INT-007 | Render WPBakery page | Theme / native builder | Native WPBakery editor/render | edit_post(target) or mapped template edit permission |
| ACT-INT-008 | Inspect additional builder support | Theme/Core adapter | GET /integrations/{id} | usxo_manage_integrations or native editor permission |
| ACT-INT-009 | Resolve SEO provider ownership | Theme/Core adapter | Internal SEO resolver | Internal trusted hook; no public write route |
| ACT-INT-010 | Connect form style adapter | Theme/Core adapter | PATCH /integrations/{id}/config | usxo_manage_integrations or native editor permission |
| ACT-INT-011 | Register field or industry adapter | Theme/Core adapter | PATCH /integrations/{id}/config | usxo_manage_integrations or native editor permission |
| ACT-INT-012 | Respect cache and security integration | Theme/Core adapter | Internal lifecycle hooks | Internal trusted hook; no public write route |
| ACT-SXO-001 | Run page audit | SXO | POST /audits | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-002 | View audit finding | SXO | GET /audits/{id}/findings/{finding} | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-003 | Recheck resolved finding | SXO | POST /audits/{id}/recheck | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-004 | Render search-safe native page | Theme | Internal template render | Internal trusted hook; no public write route |
| ACT-SXO-005 | Inspect indexability | SXO | GET /audits/{id}/findings | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-006 | Select structured data provider | SXO | PATCH /sxo/providers | usxo_manage_sxo |
| ACT-SXO-007 | Submit native search | Theme | Native WP search GET | Public allowlisted content or own session; no admin capability |
| ACT-SXO-008 | Request live search suggestions | SXO | GET /search/suggestions | Public allowlisted content or own session; no admin capability |
| ACT-SXO-009 | Start internal link scan | SXO | POST /link-scans | usxo_manage_sxo |
| ACT-SXO-010 | Review linking suggestions | SXO | GET /link-scans/{id}/findings | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-011 | Insert answer or source block | SXO | Native block editor | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-012 | Review pre-publish advisory | SXO | GET /audits/{id}/findings | edit_post(target) + mapped publish permission |
| ACT-CRO-001 | Create CTA placement | SXO | Native block/template editor | edit_post(target) or mapped template edit permission |
| ACT-CRO-002 | Configure announcement or popup | SXO | Native block/template editor | edit_post(target) or mapped template edit permission |
| ACT-CRO-003 | Dismiss popup or announcement | SXO | Local browser interaction | Public allowlisted content or own session; no admin capability |
| ACT-CRO-004 | Map conversion events | SXO | PATCH /analytics/events | usxo_manage_sxo |
| ACT-CRO-005 | Configure experiment | SXO | POST /experiments | usxo_manage_sxo |
| ACT-PERF-001 | Inspect theme assets | Theme | GET /performance/assets | edit_theme_options |
| ACT-PERF-002 | Load conditional assets | Theme | Internal enqueue hooks | Internal trusted hook; no public write route |
| ACT-PERF-003 | Render responsive media | Theme | Internal media render | Internal trusted hook; no public write route |
| ACT-PERF-004 | Clear theme-owned derived cache | Theme | POST /performance/cache/clear | edit_theme_options |
| ACT-PERF-005 | Record benchmark run | Repository | Repository benchmark runner | Repository QA authorization; no WP write endpoint |
| ACT-PERF-006 | Run responsive inspection | Theme | POST /diagnostics/jobs | edit_theme_options |
| ACT-COM-001 | Render native WooCommerce layouts | Theme / WooCommerce | Native WooCommerce templates | Internal trusted hook; no public write route |
| ACT-COM-002 | Configure product card | Commerce / WooCommerce | Native block/template editor | edit_post(target) or mapped template edit permission |
| ACT-COM-003 | Select variation or swatch | Commerce / WooCommerce | Native WooCommerce variation flow | Public allowlisted content or own session; no admin capability |
| ACT-COM-004 | Open product quick view | Commerce / WooCommerce | GET /commerce/products/{id}/quick-view | Public allowlisted content or own session; no admin capability |
| ACT-COM-005 | Filter products | Commerce / WooCommerce | Native WooCommerce query / filters | Public allowlisted content or own session; no admin capability |
| ACT-COM-006 | Add product to cart | Commerce / WooCommerce | Native WooCommerce cart flow | Public allowlisted content or own session; no admin capability |
| ACT-COM-007 | Update or remove cart item | Commerce / WooCommerce | Native WooCommerce cart flow | Public allowlisted content or own session; no admin capability |
| ACT-COM-008 | Manage wishlist or comparison | Commerce / WooCommerce | GET/POST/DELETE /commerce/wishlist/{id?} (separate registered paths) | Public allowlisted content or own session; no admin capability |
| ACT-COM-009 | Use sticky add-to-cart or side cart | Commerce / WooCommerce | Native WooCommerce cart + local UI | Public allowlisted content or own session; no admin capability |
| ACT-STR-001 | Preview starter site | Core | POST /imports/preview | usxo_import_sites |
| ACT-STR-002 | Import starter site | Core | POST /imports | usxo_import_sites |
| ACT-STR-003 | Resume interrupted import | Core | POST /imports/{id}/resume | usxo_import_sites |
| ACT-STR-004 | Rollback starter import | Core | POST /imports/{id}/rollback | usxo_import_sites |
| ACT-STR-005 | Export supported starter config | Core | GET /imports/export | usxo_import_sites |
| ACT-STR-006 | Filter starter library | Core | GET /starters | usxo_import_sites |
| ACT-SEC-001 | Configure privacy preferences | Owning package | PATCH /privacy | usxo_manage_privacy |
| ACT-SEC-002 | Export redacted diagnostics | Owning package | GET /diagnostics/export | usxo_export_diagnostics |
| ACT-SEC-003 | Request plugin data cleanup | Owning package | POST /privacy/cleanup | usxo_manage_privacy |
| ACT-UPD-001 | Run staging regression check | Core optional staging | POST /staging/jobs | usxo_manage_updates |
| ACT-UPD-002 | Authorize staging update | Core optional staging | POST /staging/{id}/authorize-update | usxo_manage_updates |
| ACT-UPD-003 | Request rollback | Core optional staging | POST /staging/{id}/rollback | usxo_manage_updates |
| ACT-AGY-001 | Configure white label | Core optional agency | PATCH /agency/branding | usxo_manage_agency |
| ACT-AGY-002 | Configure client mode | Core optional agency | PATCH /agency/client-mode | usxo_manage_agency |
| ACT-AGY-003 | Connect optional AI provider | Core optional agency | POST /ai/connections | usxo_manage_agency |
| ACT-AGY-004 | Request AI design suggestion | Core optional agency | POST /ai/suggestions | edit_post(target) or mapped template edit permission |
| ACT-AGY-005 | Revoke external integration | Core optional agency | DELETE /ai/connections/{id} | usxo_manage_agency |
| ACT-DEV-001 | Register extension adapter | Core SDK | Internal registration hook / repository SDK | trusted extension registration |
| ACT-QA-001 | Record compatibility evidence | Repository | Repository evidence runner | Repository QA authorization; no WP write endpoint |
| ACT-QA-002 | Review visual regression baseline | Repository | Repository visual regression runner | Repository QA authorization; no WP write endpoint |
| ACT-QA-003 | Record requirement acceptance | Repository | Repository acceptance review | Repository QA authorization; no WP write endpoint |
| ACT-CFG-001 | Migrate configuration schema | Owning package | Internal migration runner / authorized WP-CLI | Internal trusted hook; no public write route |
| ACT-CFG-002 | Export configuration | Owning package | GET /configuration/export | owning domain capability |
| ACT-CFG-003 | Preview configuration import | Owning package | POST /configuration/preview | owning domain capability |
| ACT-CFG-004 | Apply configuration import | Owning package | POST /configuration/import | owning domain capability |
| ACT-INT-013 | Inspect compatibility record | Theme/Core adapter | GET /integrations/{id}/evidence | usxo_manage_integrations or native editor permission |
| ACT-INT-014 | Export compatibility report | Theme/Core adapter | GET /integrations/report | usxo_manage_integrations or native editor permission |
| ACT-SXO-013 | Cancel audit job | SXO | POST /audits/{id}/cancel | usxo_run_audits + edit_post(target) + job access |
| ACT-SXO-014 | Connect authorized analytics source | SXO | POST /analytics/connections | usxo_manage_sxo |
| ACT-SXO-015 | Disconnect analytics source | SXO | DELETE /analytics/connections/{id} | usxo_manage_sxo |
| ACT-TPL-010 | List and filter templates | Core | GET /templates | edit_post(target) or mapped template edit permission |
| ACT-PERF-007 | Review asset recommendation | Theme | GET /performance/assets | edit_theme_options |
| ACT-MOT-003 | Evaluate visual editor prototype | Repository | Repository QA prototype | Repository QA authorization; no WP write endpoint |

### 15. Open blockers and G0 decisions
- Working name, slug, namespace and trademark clearance pending. Package names are provisional.
- Approve exact P0 release manifest (including basic WooCommerce and paid builder test contingency); do not infer approval from this draft. Need legitimate WPBakery/Elementor Pro access before certification. Competitor controlled benchmarks remain pending.
- Confirm actual local OS/runtime/tools, exact current patch versions and hosting reference. The inherited V2 support matrix is not certified. Confirm distribution channel and licensing before packaging.
- Detailed per-endpoint JSON schemas, database migration DDL, UI inventory and threat-model review still needed per approved slice. Proposed route names may be refined without changing action IDs through decision log. No current implementation evidence.
- Next DOC-05: UI/UX & Design Specifications; then DOC-06 security/QA and DOC-07 consolidated G0 review. No code authorization until explicit approval and IMP-01A plan.

### 16. Official technical references consulted for this draft
- https://developer.wordpress.org/themes/core-concepts/theme-structure/
- https://developer.wordpress.org/themes/core-concepts/global-settings-and-styles/
- https://developer.wordpress.org/news/2023/07/how-to-modify-theme-json-data-using-server-side-filters/
- https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/
- https://developers.elementor.com/docs/themes/index
- https://developers.elementor.com/docs//themes/registering-locations
- https://developers.elementor.com/theme-locations-api/displaying-locations/
- https://developer.woocommerce.com/docs/extensions/best-practices-extensions/compatibility/
- https://developer.woocommerce.com/docs/features/orders/high-performance-order-storage/recipe-book/
References establish supported interfaces, not evidence that this project has implemented or passed them.
