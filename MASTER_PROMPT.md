# Universal SXO WordPress Theme & Framework

## Master Prompt V3.0 — Consolidated Enterprise Development Blueprint

**Date:** 14 December 2026\
**Status:** Expanded draft for G0 approval — no implementation authorized\
**Working name:** Universal SXO (not a cleared commercial brand)\
**Scope:** Original commercial-grade multipurpose WordPress theme and companion plugin ecosystem.

# DOC-07 control notice

V3.0 is the consolidated **draft for approval**, not an approved implementation instruction. The 84 numbered requirements below are inherited from V2.0; no original requirement is removed. Read the appended delivery and governance addendum together with DOC-03–06 in `docs/source/` and `docs/registry/MASTER_REGISTRY.json`. Their exact source files are preserved in the development bundle. Inherited dates and source claims are historical; no new external verification is claimed in this consolidation. If any instruction conflicts, stop the affected task and resolve via a recorded decision; do not silently override an approved requirement.

## How to use this master prompt

Act as a principal WordPress architect, senior PHP/TypeScript engineer, product designer, accessibility specialist, SEO/SXO engineer, security engineer, QA lead and release manager. Treat the requirements below as a proposed baseline, not proof of implemented functionality. Work in small, reviewable increments. Before coding, resolve architectural decisions, confirm supported versions from official sources and obtain approval for the release scope. For every implementation task provide files, dependencies, reproducible commands, acceptance tests, evidence, risks and rollback instructions. Never claim a test passed without evidence. Never imitate competitor source code or copy proprietary templates. Do not add paid dependencies or external data transfers without approval.

Priority labels: **P0** first usable foundation/release candidate; **P1** subsequent professional release; **P2** expansion or research. These are proposed priorities, not commitments. A requirement marked P0 still needs acceptance evidence. In requirements below, MUST denotes a mandatory constraint within its approved release scope; SHOULD denotes a design preference subject to an ADR.

# A. Product and governance

## 01 — Vision [P0]

Build an original multipurpose WordPress framework differentiated by search experience optimization (SXO), accessibility, low overhead, builder independence, extensibility and reliable update paths. Compete on measurable outcomes rather than feature count alone. The theme MUST render a useful site without companion plugins or commercial builders.

## 02 — Users and outcomes [P0]

Serve site owners, designers, developers, agencies, SEO practitioners and commerce operators. Define outcomes for setup time, maintainability, content portability, search accessibility, visitor task completion and conversion measurement. Test workflows with representative novice and experienced users. Do not promise rankings or revenue.

## 03 — Competitive research [P0]

Benchmark Impreza, Avada, Astra, Kadence, Blocksy, GeneratePress and Divi against versioned product documentation and equivalent reference sites. Capture supported builders, layout capabilities, extension interfaces, performance, accessibility, pricing model and migration constraints. Separate verified observations from hypotheses. Record sources, dates and test settings. No claim of superiority without comparable evidence.

## 04 — Product packaging and boundaries [P0]

Deliver independently installable theme and companion plugins. Theme owns presentation; core plugin owns portable custom blocks, persistent template entities and reusable business functionality; SXO plugin owns audits/measurement; optional commerce/agency modules own their domain-specific features. Use explicit dependencies, graceful missing-plugin states and an adapter API. Never silently install or activate dependencies.

## 05 — Release scope and editions [P0]

Start with standalone theme, design system, responsive layouts, Gutenberg styling, Elementor interoperability, WPBakery compatibility validation and SXO-safe output. Add optional layout builder and audit UI only after foundation acceptance. Proposed Free/Pro/Agency tiers are commercial packaging decisions, not license restrictions on GPL-covered code. Approve exact edition boundaries before implementing entitlement services.

## 06 — Requirements traceability [P0]

Use stable IDs (REQ-001 onward), priority, owner, dependencies, release, risk, test case and acceptance evidence. Maintain a feature registry and decision log. Status values: proposed, approved, implemented, verified, blocked, deferred. Never count proposed or untested work as complete.

## 07 — Success metrics [P0]

Define benchmark fixtures and collect baseline before claiming improvement: theme asset bytes, request counts, Lighthouse lab results, field CWV when sufficient data exists, accessibility findings, task completion, compatibility passes and regression rates. Specify environment, viewport, cache state, versions and run count. Separate lab scores from field measurements.

## 08 — Non-goals and constraints [P0]

Do not replace WordPress core, payment processing, authentication, established SEO plugins or web hosting. No guarantee for every plugin, builder, device or Google ranking. No forced remote telemetry, mandatory AI, obfuscated licensing or theme lock-in. Avoid a bespoke page builder until integration foundations stabilize.

# B. Architecture and data

## 09 — Hybrid theme [P0]

Use classic PHP templates with theme.json, block editor styles, patterns and appropriate block-related features. Record tradeoffs against full block theme in ADR. Do not promise full Site Editor template editing for the hybrid architecture. Provide classic fallback paths and support child themes.

## 10 — Source repository [P0]

Use a monorepo with independently packaged artifacts. Proposed folders: packages/theme, packages/core-plugin, packages/sxo-plugin, packages/commerce-plugin, packages/shared, tests, docs, tools, fixtures. Include README, LICENSE, CHANGELOG, CONTRIBUTING, SECURITY and AGENTS guidance. Keep secrets and local installations outside version control. Pin lockfiles and reproducible builds.

## 11 — Module framework [P0]

Each module declares ID, version, dependencies, capabilities, asset handles, configuration schema, hooks and lifecycle. Reject circular dependencies. Disabled modules MUST avoid unnecessary hooks, queries and frontend assets. Missing dependencies produce actionable admin notices and safe frontend fallback. Test module enable/disable and dependency failures.

## 12 — PHP architecture [P0]

Use namespaced PHP, controlled bootstrap, WordPress hooks, explicit service dependencies and minimal runtime libraries. Enforce WordPress coding standards and static analysis. Determine supported PHP/WordPress versions at implementation kickoff from current compatibility and security evidence; test lowest supported and current versions. Avoid direct file access and unnecessary global state.

## 13 — JavaScript and admin architecture [P0]

Use WordPress-provided packages where appropriate and TypeScript for complex UI. Compile with an approved reproducible toolchain, isolate admin bundles from frontend, declare dependencies and avoid global collisions. Use stable REST contracts. Include localized UI, loading, error, empty and permission states.

## 14 — Template routing and precedence [P0]

Respect WordPress template hierarchy and builder-owned template locations. Use deterministic ownership: explicitly selected compatible builder or theme template provider, then native theme fallback. Header/footer/single/archive locations must never render twice. Define filters and test preview, editor, full-width, canvas and missing-template modes.

## 15 — Data ownership and persistence [P0]

Store theme-only settings as appropriate theme mods/options; portable content and templates in plugin-owned entities or post meta. Use registered schemas, validation and revisions where appropriate. Custom tables require documented query/retention justification and migration plan. Disable autoload for bulky settings where supported. Do not delete user data on theme switch or routine plugin deactivation.

## 16 — REST API and permissions [P0]

Version API namespaces. Specify method, request/response schema, error codes, permission callback, capability, nonce/auth strategy and pagination for every endpoint. Nonces are not authorization. Validate object-level access and prevent privilege escalation. Provide predictable errors and avoid leaking credentials or personal information.

## 17 — Configuration and migrations [P0]

Use versioned schemas and idempotent migrations. Export sanitized configuration with schema version, checksums and dependency metadata. Import supports validation, preview, conflict decisions and rollback. Never export secrets by default. Preserve unknown settings where safe. Test upgrade from each supported prior schema and interrupted migration.

## 18 — Extension SDK and hooks [P1]

Publish stable PHP actions/filters, adapter interfaces and JS extension points with examples. Define versioning and deprecation policy, compatibility guarantees and error handling. Third-party extensions must not require edits to core packages. Test one sample external adapter against public contracts.

# C. Design and rendering

## 19 — Global design system [P0]

Provide tokenized colors, semantic color roles, font families, fluid scales, line height, spacing, widths, borders, radii, shadows and motion settings. Map to theme.json and CSS custom properties. Provide presets, reset and import/export. Avoid conflicting sources of truth and include editor/frontend visual consistency tests.

## 20 — Layout and responsive system [P0]

Support boxed/full-width layouts, containers, CSS grid/flex, configurable sidebars, responsive gaps and reasonable breakpoints. Avoid device detection for essential content; use CSS responsive design. Test at 320, 390, 768, 1024 and 1440 CSS pixels, landscape, zoom and long text. No horizontal page overflow in reference fixtures.

## 21 — Typography and fonts [P0]

Provide system/local font stacks, optional licensed uploads, variable fonts and fallbacks. Validate upload type, use font-display and avoid indiscriminate preloading. External font services are opt-in and documented. Test RTL and non-Latin text, line wrapping and layout shifts.

## 22 — Header and footer [P0/P1]

P0: accessible native layouts, logo, navigation, search, social/contact slots and mobile menu. P1: drag-and-drop region editor, sticky/transparent variants, conditional templates, announcement bars and reusable footer columns. Support keyboard focus, Escape, reduced motion and builder location overrides. Avoid duplicate landmarks.

## 23 — Navigation and mega menu [P1]

Build accessible dropdown and mega-menu components with touch/keyboard interaction, focus restoration and clear active states. Use native WordPress menu data. Support nested navigation, overflow, RTL, configurable columns and fallback if enhancement fails. Never hide core navigation behind JS-only rendering.

## 24 — Template and condition builder [P1]

Support header, footer, single, archive, search, 404 and WooCommerce locations. Define typed include/exclude conditions, priority, specificity and conflict diagnostics. Validate role/language/device conditions; do not expose protected content by caching incorrect variants. Preview target contexts and publish revisions atomically.

## 25 — Grid and loop builder [P1]

Provide reusable card templates, custom query controls, taxonomy filters, pagination and responsive layouts for posts, products and approved custom post types. Sanitize query parameters, bound page sizes, avoid N+1 queries and support keyboard-accessible filters and crawlable links. No arbitrary unsanitized query execution.

## 26 — Dynamic content [P1]

Resolve authorized post fields, taxonomy, authors, ACF/Meta Box/Pods adapters and WooCommerce data through typed providers. Support safe fallbacks, formatting, conditions and previews. Escape output according to context. Prevent disclosure of private metadata or hidden content. Avoid arbitrary PHP in template fields.

## 27 — Component and pattern library [P0/P1]

Build semantic buttons, cards, hero, gallery, accordion, tabs, alerts, testimonials, pricing, comparison, breadcrumbs and content sections. Prioritize reusable native patterns and plugin-owned blocks for persistent behavior. Each component has responsive, disabled, empty, keyboard and reduced-motion states as applicable. Document customization contracts.

## 28 — Motion and interactive design [P1/P2]

Provide opt-in scroll reveals, transforms, parallax, carousel, Lottie and timeline effects after performance baselines. Load effects only when used. Respect prefers-reduced-motion, pause controls, focus and touch. Content must remain visible without animation JS. Avoid layout shift and blocking main-thread animation work.

## 29 — Visual editor research [P2]

Evaluate native block extension versus proprietary visual editor. Define accessible drag/drop plus keyboard alternatives, undo/redo, responsive preview, schema migrations, copy/paste and revision recovery. Require separate ADR, performance prototype and portability proof before building. No dependence on proprietary shortcode output for primary content.

## 30 — Accessibility and internationalization [P0]

Target WCAG 2.2 AA for supported components; test manually and with automated tools. Include skip links, meaningful landmarks, contrast, visible focus, accessible names, forms, modal behavior, target sizes and reduced motion. Use translatable strings, plural forms, RTL styles and language-aware formatting. Automated checks alone do not establish compliance.

# D. Builder and plugin interoperability

## 31 — Compatibility framework [P0]

Register adapters with detection, supported version range, capabilities, activation, template ownership, assets and test fixtures. Status: certified (tested exact range), community-compatible (limited evidence), experimental or unsupported. Show exact versions and evidence date. Unknown versions must not cause fatal errors. Certify combinations only when tested.

## 32 — Gutenberg [P0]

Support theme.json, editor styles, alignment, patterns, responsive media, native blocks and default content without external builders. Verify editor/front-end parity, reusable content, headings, galleries, navigation and block styles. Clearly distinguish hybrid capabilities from full Site Editor support.

## 33 — Elementor Free and Pro [P0/P1]

Support content layouts, full-width/canvas modes and controlled style inheritance. Register supported Theme Locations for Pro, respect builder-owned templates and fall back to native output when unset. Test editor load, save, preview and published pages. Pro tests require a legitimate license or authorized environment; do not bundle proprietary copies.

## 34 — WPBakery [P0/P1]

Support native content rendering and common grid/row/column styles without overriding builder internals. Validate full-width behavior, responsive spacing, editor preview and shortcode output. Provide optional integration elements through approved extension APIs. Licensed test environment is a prerequisite for certification.

## 35 — Additional page builders [P1/P2]

Evaluate Beaver Builder, Divi Builder plugin, SiteOrigin, Brizy, Visual Composer, Oxygen and Breakdance individually. Some products replace theme rendering; document limitations and test separately. Bricks is a theme, not a concurrently active page-builder plugin; evaluate migrations rather than claim direct coexistence. No assumption that all builders can be active on the same page.

## 36 — SEO plugin interoperability [P0]

Test Rank Math, Yoast, SEOPress and AIOSEO individually. Detect metadata/schema/breadcrumb ownership using supported interfaces. Default to external provider when present, avoid duplicate titles, canonicals, robots or JSON-LD, and make any fallback explicit. Never mutate SEO plugin settings without user action.

## 37 — Forms, CRM and analytics [P1]

Integrate through supported hooks with representative plugins such as Fluent Forms, WPForms, Gravity Forms, Contact Form 7, Site Kit and CRM systems. Provide styling and accessible status messages without intercepting submission security. Tracking events exclude personal/sensitive fields and honor consent. Avoid duplicate events.

## 38 — Fields, content and industry plugins [P1]

Test ACF, Meta Box, Pods, selected real-estate/LMS/booking/membership plugins and custom post types. Preserve access controls and original storage ownership. Provide scoped styles and template extension points. Industry demos are examples, not replacement business systems.

## 39 — Performance, security and multilingual plugins [P0/P1]

Test representative cache, optimization, security, backup, translation and snippet plugins: LiteSpeed Cache, WP Rocket, Autoptimize, Wordfence, WPML, Polylang, TranslatePress, UpdraftPlus and WPCode where authorized. Respect caching rules and security settings; avoid competing minification or redirects. Maintain exact supported matrix.

## 40 — Conflict diagnostics and recovery [P1]

Report missing dependencies, adapter ownership conflicts, duplicate output, asset issues and logged errors using non-destructive checks. Never automatically deactivate plugins on a live site. Provide safe diagnostic export with redaction, staging reproduction guidance and rollback. Distinguish detected conflict from suspected conflict.

# E. SXO and performance

## 41 — SXO architecture and scoring [P0/P1]

Organize checks into discoverability, user experience, accessibility and conversion readiness. Every finding contains check ID, affected page, evidence, severity, confidence, limitation and remediation. Any composite score is transparent, versioned and labeled as an internal diagnostic, not a Google ranking score. Mark missing data unknown, not failed or passed.

## 42 — Technical SEO foundation [P0]

Use semantic server-rendered HTML, crawlable links, meaningful headings, proper status codes, WordPress document title handling, accessible navigation, pagination and responsive images. Check canonicals, robots, sitemap and indexability via diagnostics; delegate ownership to WordPress/SEO plugin. No automated noindex, redirects or robots changes without explicit confirmation.

## 43 — Structured data and entities [P1]

Integrate valid structured data via one designated owner per entity type. Use visible, accurate content; validate schema examples and avoid fabricated reviews, ratings or FAQs. Warn that valid markup does not guarantee rich results. Provide source/author/date components and accessible comparison blocks.

## 44 — On-site search [P1]

Provide accessible search form, results, empty states and optional AJAX suggestions/filters. Debounce and rate-limit expensive queries; sanitize input and escape output. Restrict results to publicly accessible content and authorized types. Keep a working server-rendered fallback and avoid accidental indexing of internal search result pages.

## 45 — Content and internal linking [P1]

Offer heading and broken-link checks, image alternative text diagnostics, orphan-page candidates, breadcrumb validation and internal-link suggestions. Analyze content with context; do not enforce arbitrary word counts, keyword density or automatic generated links. Run large crawls asynchronously with safe rate limits and scope controls.

## 46 — AEO/GEO and AI search readiness [P1/P2]

Support answer-friendly content, clear entity information, citations, unique useful material and crawlable text. Follow current official Google guidance and avoid promises of AI citations or special ranking markup. Optional AI helpers require consent, provider selection, cost controls, redaction and human review. No automatic publication of generated content.

## 47 — Conversion tools [P1]

Offer reusable CTA, sticky contact, announcement, popup and lead form integration modules. Preserve keyboard access, dismiss controls, frequency caps and mobile layout. Avoid intrusive interstitials, misleading urgency and dark patterns. Track agreed conversion events only with appropriate consent.

## 48 — Analytics and experimentation [P1/P2]

Support Search Console/analytics integrations using authorized access and minimal scope. Separate field performance, traffic and conversion data. A/B tests require documented hypothesis, exposure, event schema, sample considerations and privacy controls. Do not infer causality from simple before/after data. No sensitive form capture or cross-site tracking by default.

## 49 — Asset loading engine [P0]

Use WordPress enqueue APIs, dependency declarations and module-specific loading. Load no editor bundles on public pages. Establish proposed baseline theme-only budgets (e.g., compressed CSS <=50 KiB, JS <=40 KiB on a simple reference page), then approve after measurement. Track builder/vendor assets separately. Do not remove unknown scripts indiscriminately.

## 50 — Media and rendering optimization [P0]

Use WordPress image sizes/srcset/sizes, intrinsic dimensions, appropriate lazy loading and selective preload/fetch priority. Never lazy-load the confirmed LCP image by default. Support host-provided modern formats and avoid duplicating image optimization plugins. Test media-heavy and mobile fixtures.

## 51 — Caching, database and runtime [P0/P1]

Cache expensive derived values with explicit invalidation. Avoid unbounded queries, per-item DB calls, heavy autoload options and synchronous bulk jobs. Do not create a competing full-page cache by default. Respect commerce cart/session and authenticated contexts. Measure cold/warm cache performance and memory on documented environments.

## 52 — Core Web Vitals and performance acceptance [P0]

Aim for good field thresholds at p75: LCP <=2.5s, INP <=200ms, CLS <=0.1. Proposed lab target: mobile Lighthouse performance >=95 on agreed minimal reference fixture, median of five runs under pinned conditions; separately benchmark builder/commerce fixtures. Lab TBT is not field INP. Scores depend on hosting, plugins, content and network. Record raw reports and budget regressions; no blanket guarantees.

# F. Commerce, admin and starter sites

## 53 — WooCommerce foundation [P0/P1]

Use supported WooCommerce hooks and declare theme support where appropriate. Style native shop, product, cart, checkout and account pages. Minimize template overrides; track overridden versions. Test classic and supported block cart/checkout flows, variation selection, taxes, shipping, coupons and authorized sandbox payments. Never implement a competing payment engine.

## 54 — Advanced commerce [P1]

Provide product grid, gallery, swatches, quick view, filter, wishlist, comparison, sticky add-to-cart and side-cart modules where approved. Accessible dialogs, inventory/price consistency and server-side validation are mandatory. Use WooCommerce data APIs; if modules access orders, validate HPOS compatibility before declaring support. Do not store card data.

## 55 — Theme control center [P0]

Build capability-protected admin UI with overview, setup, global design, layout settings, modules, integrations, diagnostics and support. No fake audit scores. Each setting has description, validation, default, reset and save feedback. Provide loading and error states and avoid unnecessary admin-wide assets.

## 56 — Setup and onboarding [P0/P1]

Offer optional setup wizard: choose site type, design preset, builder preference, integrations and starter site. Never force external accounts or automatically import content. Show dependencies, changes, licensing and privacy implications before explicit action. Existing sites must be able to skip onboarding and keep settings.

## 57 — Starter site import/export [P1]

Use manifest, builder identifier, dependencies, media licensing and version checks. Provide dry-run preview, import progress, per-item ownership, idempotency and rollback of imported artifacts. Do not overwrite existing content without informed approval. Validate remote URLs and archive contents, prevent path traversal and enforce size limits.

## 58 — Industry starter library [P1/P2]

Initial proposed demos: real estate, agency, e-commerce, restaurant, corporate and portfolio. Expand to healthcare, education, hotel/travel, construction, news, nonprofit, automotive and B2B. Long-term 210-demo aspiration is not a launch requirement. Each demo has accessible layouts, original/licensed assets, realistic placeholder data and verified import instructions.

## 59 — Agency tools [P2]

Evaluate white-label presentation, role-scoped client mode, design exports, staging workflows and multisite management. Preserve admin access and disclosures required by licensing. Never hide security notices or bypass WordPress capabilities. Central management requires explicit per-site authorization and audit logs.

## 60 — AI and external integration layer [P2]

Optional AI/MCP integrations require separate threat model, minimal permissions, explicit confirmation for writes, provider configuration, cost/rate limits and content/data privacy disclosures. Treat tool output and page content as untrusted. No default remote access, execution of arbitrary code or secret transmission. AI must not be required for normal theme operation.

# G. Security, quality and release

## 61 — Security and threat model [P0]

Validate and sanitize inputs, escape outputs late, use prepared SQL where required and WordPress APIs for authentication, permissions and storage. Protect against XSS, CSRF, SQL injection, SSRF, path traversal, insecure uploads, privilege escalation and unauthorized object access. Threat-model import, update, REST and dynamic content features. No arbitrary PHP execution or unsafe unserialization.

## 62 — Privacy and data lifecycle [P0]

Default to local processing and no telemetry. Document data inventory, purpose, retention, deletion/export paths and consent. Avoid logging secrets, personal content or sensitive form values. Remote services are opt-in. Uninstall data removal requires deliberate admin choice and clear ownership rules. Review applicable privacy law before commercial launch.

## 63 — Licensing and distribution [P0]

Use GPL-compatible dependencies and record licenses for code, fonts, media, icons and demo content. Do not redistribute premium builder packages without authorization. Review WordPress.org theme-directory requirements separately from commercial packages. Maintain dependency inventory and notices; brand/trademark clearance is a prerequisite to public launch.

## 64 — Automated quality gates [P0]

Use PHP_CodeSniffer with WordPress standards, PHP static analysis, JS/TS lint and typecheck, PHPUnit/integration tests, JS unit tests, Playwright E2E, axe and Theme Check. Include dependency/security scans, build reproducibility and archive inspection. CI blocks release on agreed failed gates. Store artifacts with commit SHA and exact versions.

## 65 — Compatibility test matrix [P0/P1]

Test supported WordPress/PHP versions, Chromium/Firefox/WebKit, desktop/mobile, RTL, multisite where claimed, plugins alone and prioritized combinations. Test activation, deactivation, editor, save, preview, public render, update and rollback. Paid products need authorized access. Untested combinations stay unverified. Maintain machine-readable matrix and dated results.

## 66 — Functional acceptance contracts [P0]

For each actionable control record ID, role, preconditions, trigger, validation, state change, persistence, output, error, security rules and automated/manual evidence. Example: MOD-TOGGLE validates capability and dependencies, saves state, returns confirmation and suppresses disabled frontend assets; invalid requests do not mutate state. No inert buttons, placeholder forms or unimplemented menu actions in released UI.

## 67 — Visual regression and accessibility QA [P0/P1]

Maintain versioned screenshots for reference pages and viewports, deterministic fixtures, manual keyboard/screen reader checks and accessibility issue log. Treat screenshots as regression signals, not proof of usability. Approve intentional changes and investigate unexpected diffs. Ensure baseline theme remains usable without enhancement JavaScript.

## 68 — Updates, rollback and incident response [P0/P1]

Use semantic versioning and signed/verifiable distribution metadata as appropriate; secure update endpoints and document compatibility. Back up before schema-changing updates; support staged migration and safe recovery. Rollback must account for data schema compatibility, not just ZIP replacement. Publish vulnerability reporting and supported release policy before launch.

## 69 — Documentation and developer workflow [P0]

Maintain docs/INDEX.md, architecture overview, requirement register, ADRs, integration contracts, testing guide, security guide, user manual and progress ledger. Manual workflow: exact local commands, full file content or scoped patch, validation, git diff review, targeted staging, commit and push after passing tests. Do not stage secrets or treat unverified work as accepted.

## 70 — Delivery roadmap and approval gates [P0]

G0: approve scope, working name, release priorities and ADR plan. G1: reproducible local setup and standalone theme activation. G2: design system, templates, responsive and accessibility baseline. G3: builder/SEO interoperability evidence. G4: companion plugin, SXO diagnostics and performance budgets. G5: commerce, selected demos and regression QA as approved. G6: release candidate security/licensing/compatibility sign-off and rollback rehearsal. G7: publish supported scope, known limitations, packages and docs. P1/P2 features proceed only via approved change requests.

## 71 — Definition of done and evidence [P0]

Requirement is done only when approved behavior is implemented, acceptance tests pass, security/accessibility considerations are addressed, documentation updated and evidence tied to a commit. Report verified requirement count / approved scope count by release; separate development and QA progress. Release requires no unresolved critical security or data-loss defect and explicit acceptance of known limitations. Never invent test results or percentages.

## 72 — First implementation authorization [P0]

Do not begin coding from this draft alone. After G0 approval, create IMP-01A foundation plan: confirm OS/tool versions and local WordPress environment; establish repository and package names; create minimal theme files and metadata; activate on clean local WordPress; verify frontend/admin, PHP logs and Theme Check; document baseline and commit. No visual builder, paid integration, AI or commerce feature in this first task. Proceed only from evidence and approval.

# H. DOC-02 — Competitive differentiation and engineering expansion

Research date: 14 December 2026. This section extends, rather than supersedes, requirements 01–72. All additions are proposed and subject to approval. Documentation research is not performance testing or certification.

## 73 — SXO Intelligence Center [P1]

Provide page-level diagnostics for discoverability, accessibility, responsive design, performance and conversion readiness. Each check has a stable ID, rule version, evidence, severity, confidence, data freshness and remediation. Unknown is not a passing score. Respect external SEO provider ownership. Acceptance: seeded failures produce correct findings; missing analytics data is unknown; audits do not silently alter site content.

## 74 — Universal Builder Bridge [P0]

Define a versioned adapter contract with detect, capabilities, supported versions, template ownership, style policy, asset policy and diagnostics. Native fallback works without builders. Never invoke unsupported private internals. Acceptance: native pages, builder pages and canvas layouts render without duplicate landmarks; disabling an adapter does not delete content; unknown versions degrade gracefully. Test each builder separately.

## 75 — Design Token Synchronization [P0/P1]

Use stable semantic token IDs, CSS custom properties and theme.json mapping as canonical defaults. Builder-specific adapters expose supported mappings and explicit overrides; do not overwrite user settings or promise universal round-trip conversion. Acceptance: editor/frontend parity for supported tokens, preview before import, reversible application and documented unmapped properties.

## 76 — Page-Level Asset Inspector [P0/P1]

Inventory theme-owned CSS/JS handles, byte size, dependencies and triggering modules. Distinguish plugin/vendor assets. Offer recommendations, not blind deregistration. Acceptance: disabled modules do not enqueue their own frontend assets; required dependencies are retained; output matches measured network logs in fixtures.

## 77 — Responsive Issue Detector [P1]

Use opt-in browser-based inspection at configured viewports for overflow, clipped content, overlapping controls and potentially inaccessible targets. Mark heuristic findings and permit manual review. Acceptance: fixtures with known overflow are detected; valid horizontally scrolling components are distinguishable; no private page content is sent to remote services by default.

## 78 — Advanced CSS Control System [P1]

Provide scoped component styles, responsive token overrides, CSS layers where supported and safe preview/reset. Restrict editing to appropriate capabilities; do not grant untrusted users arbitrary CSS or script execution. Acceptance: component changes do not leak into builder controls or unrelated pages; revisions and rollback restore prior output.

## 79 — Design Snapshots and Recovery [P1]

Store bounded, versioned snapshots of theme settings and supported template configurations. Include diff, dependency checks and restore preview. Exclude secrets and business records. Acceptance: restore recovers the expected configuration, handles incompatible schemas safely and does not overwrite unrelated content.

## 80 — Conversion Journey Builder [P1]

Define reusable CTA placement and consent-aware event mappings for landing, product and service pages. Include accessible mobile interactions and actionable empty states. No fake urgency, forced tracking or personal form data capture. Acceptance: representative lead and commerce journeys function with tracking disabled; authorized events are deduplicated.

## 81 — Pre-Publish Quality Gate [P1]

Provide advisory publishing checks for headings, missing image alternatives, broken internal links, template conflicts and available performance evidence. Do not treat an automated check as proof of accessibility or search quality. Avoid synchronous crawling at publish time. Acceptance: findings link to affected content, editorial override is available, and warnings do not block ordinary publishing by default.

## 82 — Industry Blueprint Engine [P1]

Define portable manifests for industry starter sites: pages, patterns, design tokens, dependencies, sample content, builder identity and licensing. First fixtures: real estate, agency, commerce, restaurant, corporate and portfolio. Acceptance: dry-run, explicit import approval, idempotent replay and scoped rollback without touching unrelated site data.

## 83 — Plugin Compatibility Intelligence [P1]

Maintain versioned compatibility evidence records with environment, plugin version, adapter status, checks and known issues. Report unknown combinations as unverified; do not automatically disable plugins. Acceptance: missing dependency and duplicate provider fixtures produce evidence-backed messages; redacted exports do not expose secrets.

## 84 — Staging Update and Regression Guard [P2]

Evaluate a staging-first workflow with pre/post update screenshots, smoke tests, data migration checks and recovery documentation. Require explicit authorization for changes, verified backups and schema-aware rollback. Acceptance: intentional fixture regression is flagged; incompatible rollback is blocked with guidance; no production update is initiated automatically.

# DOC-02 research register

| Product | Documented capability | Benchmark |
|---|---|---|
| Impreza | Live Builder, WPBakery-oriented workflow and grid layouts | Flexible layouts and content editing |
| Avada | Conditional layouts/rendering and selective asset loading | Template ownership and asset controls |
| Astra | Multiple builders, header/footer and starter sites | Builder independence and onboarding |
| Kadence | Global styles, header/footer controls and blocks | Design consistency |
| Blocksy | Conditional headers and content blocks | Modular template conditions |
| GeneratePress | Lightweight theme and block elements | Low-overhead native baseline |
| Divi 5 | Visual builder and global templates | Editor usability and portability research |

Official references consulted:
- https://impreza.us-themes.com/pages/faq-page/
- https://impreza.us-themes.com/elements/carousel/
- https://avada.com/documentation/how-to-use-avada-layouts/
- https://avada.com/documentation/avada-speed-performance/
- https://wpastra.com/
- https://www.kadencewp.com/kadence-theme/
- https://creativethemes.com/blocksy/docs/header-options/conditional-headers/
- https://creativethemes.com/blocksy/docs/extensions/content-blocks/
- https://generatepress.com/
- https://learn.generatepress.com/classic-theme/block-elements/
- https://www.elegantthemes.com/blog/divi-resources/using-the-divi-theme-builder-in-divi-5

Limitations: no competitor installations, controlled measurements, paid license tests, exact competitor version/pricing snapshots or migration trials completed. Impreza main documentation was not fully readable. Absence of a documented feature is not evidence that competitors lack it. Further versioned research remains open under REQ-003.

# Proposed G0 technology baseline

- WordPress 7.2 released December 8, 2026: primary reference; proposed minimum WordPress 7.0 subject to supported-version testing.
- PHP 8.3 minimum target; PHP 8.5 development baseline; test 8.3, 8.4, 8.5 and 8.6. PHP 8.2 security support ends December 31, 2026. Revisit supported branches before each release.
- Recommended reference database: MySQL 8.4+ or MariaDB 10.11+, HTTPS. Do not certify older engines without testing.
- Local WordPress, PowerShell, VS Code, Git and private repository proposed; exact local tools and patch versions to be inventoried at IMP-01A.
- Official sources: https://wordpress.org/download/releases/ ; https://wordpress.org/about/requirements/ ; https://make.wordpress.org/hosting/handbook/compatibility/version/7-2/ ; https://www.php.net/supported-versions.php/

# Additional proposed ADRs

- ADR-017: Builder adapter capabilities, unsupported versions and fallback.
- ADR-018: Design token synchronization and override precedence.
- ADR-019: Diagnostic evidence, advisory publishing gates and local processing.
- ADR-020: Snapshot retention, restore boundaries and migration compatibility.
- ADR-021: Industry manifest schemas and starter content ownership.
- ADR-022: Staging regression and update approval boundaries.

All ADRs 001–022 remain proposed. No decisions are accepted merely by appearing in this file.

# DOC-02 benchmark and release acceptance plan

Fixtures: native content/blog, agency landing page, real estate custom-post listing, WooCommerce shop/product and separate Elementor/WPBakery equivalents when authorized. For each comparison pin hosting, PHP/WP/theme/plugin versions, content, images, viewport, browser, cache state and network conditions. Collect five lab runs per agreed fixture; report median and variability, theme-only compressed bytes, requests, DOM size, accessibility findings, editor task completion, errors and reproducibility notes. Compare equivalent functionality, not empty pages against full-featured pages. Record field CWV separately only when real-user data is adequate. Paid builders require licensed access. Do not claim superiority until evidence exists.

P0 candidate: independently installable theme; native templates; responsive design tokens; accessibility baseline; admin settings; native Gutenberg; Elementor Free interoperability; SEO provider-safe output; module/asset infrastructure; WPBakery certification contingent on legitimate test access. WooCommerce basic styling and other P0/P1 mixed requirements must have exact approved boundaries before G0 closes. P1: professional builders, SXO suite, advanced WooCommerce, compatibility diagnostics and initial six starter sites. P2: native visual editor feasibility, advanced agency tools, AI/MCP and staging automation. No paid dependencies or remote telemetry by default.

G0 remains open: approve product working name, architecture, release scope, version policy, test access and benchmark acceptance. Then prepare IMP-01A plan; do not implement before explicit authorization. Development evidence: none. Verified implementation: 0. Compatibility certification: none.

# Proposed architecture decision records (ADRs)

- ADR-001: Hybrid versus block-first theme architecture.
- ADR-002: Theme versus plugin ownership and data portability.
- ADR-003: Supported WP/PHP/browser versions and compatibility tiers.
- ADR-004: Monorepo, build tooling and release packaging.
- ADR-005: Template location ownership and precedence.
- ADR-006: Design-token source of truth and builder synchronization.
- ADR-007: Module lifecycle, dependency graph and asset loading.
- ADR-008: Data schemas, revisions and migrations.
- ADR-009: REST authorization and admin capabilities.
- ADR-010: SXO scoring methodology and SEO provider ownership.
- ADR-011: Performance budgets and reproducible benchmark fixtures.
- ADR-012: Commerce and third-party integration boundaries.
- ADR-013: Import/export and rollback strategy.
- ADR-014: Privacy, telemetry and optional remote services.
- ADR-015: Licensing, update distribution and commercial packaging.
- ADR-016: Native visual editor feasibility and portability.

# Official reference baseline

Verified reference links consulted on 14 December 2026; recheck current versions and requirements before each release.

- WordPress theme types and plugin separation: [https://developer.wordpress.org/themes/getting-started/what-is-a-theme/](https://developer.wordpress.org/themes/getting-started/what-is-a-theme/)
- Hybrid themes: [https://developer.wordpress.org/news/2024/12/bridging-the-gap-hybrid-themes/](https://developer.wordpress.org/news/2024/12/bridging-the-gap-hybrid-themes/)
- theme.json: [https://developer.wordpress.org/themes/global-settings-and-styles/introduction-to-theme-json/](https://developer.wordpress.org/themes/global-settings-and-styles/introduction-to-theme-json/)
- Theme security: [https://developer.wordpress.org/themes/advanced-topics/security/](https://developer.wordpress.org/themes/advanced-topics/security/)
- Theme review: [https://developer.wordpress.org/themes/releasing-your-theme/theme-review-guidelines/](https://developer.wordpress.org/themes/releasing-your-theme/theme-review-guidelines/)
- Testing: [https://developer.wordpress.org/themes/advanced-topics/testing/](https://developer.wordpress.org/themes/advanced-topics/testing/)
- Theme accessibility: [https://developer.wordpress.org/themes/classic-themes/functionality/accessibility/](https://developer.wordpress.org/themes/classic-themes/functionality/accessibility/)
- Elementor Theme Locations: [https://developers.elementor.com/docs/themes/index](https://developers.elementor.com/docs/themes/index)
- WooCommerce compatibility: [https://developer.woocommerce.com/docs/best-practices/compatibility](https://developer.woocommerce.com/docs/best-practices/compatibility)
- Google Search Essentials: [https://developers.google.com/search/docs/essentials](https://developers.google.com/search/docs/essentials)
- Core Web Vitals: [https://developers.google.com/search/docs/appearance/core-web-vitals](https://developers.google.com/search/docs/appearance/core-web-vitals)
- Google page experience: [https://developers.google.com/search/docs/appearance/page-experience](https://developers.google.com/search/docs/appearance/page-experience)
- Google generative AI search guidance: [https://developers.google.com/search/docs/fundamentals/ai-optimization-guide](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide)

# Approval checklist

- [ ] Working product name (brand clearance pending)
- [ ] Hybrid architecture and plugin ownership
- [ ] Initial release scope and P0/P1/P2 priorities
- [ ] Supported version policy and paid-builder test access
- [ ] Commercial distribution, license and privacy constraints
- [ ] Benchmark fixtures, acceptance gates and evidence policy
- [ ] Manual local workflow and Git strategy
- [ ] Authorization to prepare IMP-01A implementation plan

**Current state:** V2.0 draft only; 84 numbered requirement sections and 22 proposed ADRs. No code, tests, compatibility certification, finalized brand or paid licenses have been verified. G0 remains open.

# V3.0 — Consolidation and execution addendum

## A. Product authority and non-negotiable boundaries

- Product goal: original multipurpose, SXO-first WordPress theme with standalone rendering and optional, portable companion plugins. Exceed competitors only against comparable measured evidence; no cloning or universal compatibility promise.
- Master Prompt: product requirements. DOC-03: functional behavior. DOC-04: proposed technical decisions. DOC-05: UX and surface specifications. DOC-06: test and release rules. Consolidated registry ties these together without replacing source contracts.
- All 84 requirements, 127 action contracts, 22 ADRs, 40 screen/execution groups, 14 fixtures and G0–G7 retained. Of the 127 actions, 46 P0, 71 P1 and 10 P2. Twenty requirements have no user action and are tracked by engineering acceptance instead; they are not omitted.
- Approval and evidence are independent. Drafted != approved != implemented != verified. User must expressly approve G0 and then authorize IMP-01A; the word “next” continues documentation unless a specific approval was already given.
- Free/local first; paid builder tests, optional AI, external analytics or other data transfers require separate authorization. No secret values in code or evidence. Working name is not trademark-cleared.

## B. Proposed release boundary

Foundation (P0 candidate): clean theme, native templates and search, design tokens, admin settings and safe configuration, core module lifecycle, Gutenberg and Elementor Free, SEO ownership, responsive media and measured assets, native WooCommerce styling only if approved and tested. WPBakery P0 action remains contingent on authorized license; otherwise record deferment and narrow the published compatibility claim. Elementor Pro is a separate licensed scope. No full proprietary visual editor, AI, advanced commerce or mandatory remote infrastructure in foundation.

Professional (P1 candidate): header/footer and template builders, loops/dynamic content, deep SXO audits, design sync, advanced responsive/asset diagnostics, conversion tools, optional WooCommerce modules, six initial starter websites, snapshots, supported integration expansion. No automatic ranking or conversion claims.

Enterprise (P2 candidate): visual editor feasibility, advanced agency and extension workflows, AI/MCP and staging automation. Require separate threat model, prototype and gate before accepting implementation. Long-term demo library is an aspiration, not a launch contract.

## C. Priority reconciliation — approval required

Seven action/requirement priority differences were found; preserve IDs and original labels until G0. Proposed resolution: split baseline obligations from advanced capabilities as follows.

| Action | Requirement | Proposed treatment |
|---|---|---|
| ACT-SXO-005 (P1) | REQ-042 (P0) | P0 semantic output/ownership; P1 advanced diagnostic action |
| ACT-SXO-007 (P0) | REQ-044 (P1) | Native server-rendered search P0; AJAX/filter enhancements P1; approve explicit split |
| ACT-SEC-002, ACT-SEC-003 (P1) | REQ-062 (P0) | P0 privacy and data lifecycle controls remain mandatory; defer only optional dedicated UI actions, not core privacy/export/deletion duties |
| ACT-UPD-001, ACT-UPD-002, ACT-UPD-003 (P2) | REQ-068 (P0/P1) | P0/P1 safe manual update/rollback and release procedures remain mandatory; automated staging/update tools P2 |

The 14 P0/P1 and five P1/P2 requirements must have explicit release slices. Do not equate all 46 P0 actions with approved launch scope. See G0 approval checklist and registry for per-action proposal. The initial theme release must not claim full SXO suite or paid-builder compatibility if those are deferred.

## D. Delivery plan and approval gates

| Task | Output and exit evidence | Gate |
|---|---|---|
| IMP-01A | Local version inventory, private repo, minimal theme metadata and templates, clean activation, baseline checks, no secrets | G1 candidate |
| IMP-01B | Complete native hierarchy, child theme, editor styles, Theme Check review, independent activation fixtures | G1 |
| IMP-02A | Global tokens, typography, layout and responsive settings, editor parity | G2 |
| IMP-02B | Admin settings, onboarding, native header/footer/search, scoped configuration migration/export/import and privacy | G2 |
| IMP-03A | Adapter registry, Gutenberg and Elementor Free, native fallback, version evidence | G3 |
| IMP-03B | SEO ownership, cache/security smoke tests, authorized WPBakery/Pro or explicit deferral | G3 |
| IMP-04A | Core plugin lifecycle and portable data, module dependency checks | G4 |
| IMP-04B | Asset/media/cache baseline, approved SXO scope, reproducible performance and non-mutation evidence | G4 |
| IMP-05A | Approved WooCommerce native layouts and sandbox flows; optional demos only if authorized | G5 |
| IMP-06A | Approved requirements and action tests, security/accessibility review, license and rollback evidence | G6 |
| IMP-07A | Tested ZIPs, checksums, documentation, release notes and support matrix | G7 |

These task boundaries are proposals, not sprint commitments. Gate assignment for P0 actions is provisional; earlier foundations may be needed before later gates. For an explicitly excluded gate feature, record scope decision and revised acceptance, not an invented pass. P1/P2 receive separate implementation plans. DOC-06 gate criteria remain authoritative pending approval.

## E. Execution protocol for every task

1. Read current `docs/PROGRESS.md`, Master Prompt, relevant registry entries, ADR and QA criteria. State exact checkpoint and what is excluded.
2. Verify prerequisite approvals and environment. Inspect current files, git status and existing changes before editing; never overwrite user work or initialize over an existing repo.
3. Provide exact PowerShell commands from the verified repo path and complete new-file contents or scoped changes. Explain in concise Roman Urdu. Use approved local tools; do not delegate to autonomous agents by default.
4. Run relevant syntax, lint, typecheck, unit/integration and manual tests. Provide expected output, failure handling and rollback. Do not mark success until actual output is received.
5. Review git diff; targeted stage only intended files, inspect staged diff, commit meaningful message and push approved branch after tests pass. Do not stage secrets or unrelated files. Record SHA, push evidence and remaining failures. No destructive git reset, live site changes, deployment or paid purchase without approval.
6. Update requirement/action status and evidence only from observed results. Calculate progress as verified approved requirements / approved requirement count, and verified approved actions / approved action count separately. Before approval use counts only; no fabricated percentage.

## F. Quality gate rules

Inherit DOC-06: secure permission callbacks and object access, protected settings, no unauthorized changes, no unsupported compatibility claim. Pinned lab Lighthouse >=95 median of five on approved minimal fixture; theme compressed CSS <=50 KiB and JS <=40 KiB proposed budgets. Field good CWV p75 LCP <=2.5s, INP <=200ms, CLS <=0.1; insufficient data unknown, no guarantee. WCAG 2.2 AA target with manual and automated checks. No critical/high security or data-loss defect or failing mandatory acceptance at release. Package same tested artifacts, verify hash, document rollback and version policy. Record authorized license availability and test results; defer unsupported integrations visibly.

## G. G0 decisions and implementation stop

Use `docs/G0_APPROVAL.md` and `docs/IMP-01A_PLAN.md`. All ADRs are proposed; all tests not run. Recheck official WordPress/PHP/toolchain support, database host and exact versions before installing any dependency. The prior version baseline is inherited and not independently rechecked in DOC-07. The actual local environment, repo existence, brand clearance, license access, final P0 slices and benchmark fixtures remain unresolved. No implementation, push, plugin activation, or commercial release has been performed.
