# IMP-01A — Reproducible standalone foundation (not authorized)

Goal: local theme activation without any companion plugin. No advanced features, plugin installs, license purchase, AI, production hosting or release. Do not execute this plan until G0 and explicit IMP-01A authorization.

## Step 1 — non-destructive environment inventory

After authorization, open PowerShell and run:

```powershell
Get-Location
$PSVersionTable.PSVersion
Get-Command git,php,composer,node,npm,wp,code -ErrorAction SilentlyContinue | Select-Object Name,Source
git --version
php --version
composer --version
node --version
npm --version
wp --info
code --version
```

Only run individual version commands for discovered tools; absence is a blocker or local environment choice, not proof a tool is installed. PHP/WordPress runtime inside Local/Docker/other host can differ from shell PHP. Record actual versions from WordPress Site Health or selected runtime. Do not expose keys or database credentials. Verify chosen local site is disposable and isolated from production.

## Step 2 — source workspace

Confirm chosen path first; inspect before creating directories. Keep WordPress installation and its credentials outside tracked source. Initialize private repository only after verifying no existing repository; no remote creation or push assumed. Place the DOC-07 package in approved workspace as planning files. Check .gitignore before staging; exclude wp-config.php, .env*, local DB dumps, credentials, dependencies and local WP content; allow sanitized example config only when needed. Create branch `feat/imp-01a-foundation` after checking existing branch names. Actual remote URL must be provided/verified, not invented.

## Step 3 — minimum theme (future code task)

Under `packages/theme` add validated `style.css` theme metadata, `index.php`, `functions.php`, `header.php`, `footer.php` and optional minimal `theme.json` with approved WordPress/PHP headers. Include proper WordPress hooks (`wp_head`, `wp_body_open`, `wp_footer`), body classes, title support and accessible landmarks; escape dynamic output. No plugin dependency, no vendor code, no build system unless justified. Install the theme into a disposable local WordPress via explicit copy/package workflow; retain default theme as fallback. Actual code is not supplied or created in DOC-07.

## Step 4 — acceptance and commit

Verify local-only theme activation, admin and public front page, post render, search/404 fallback as applicable, clean new PHP errors/logs, theme metadata, Theme Check findings disposition and standalone use. Capture exact versions and fixture, screenshots or reports and commit SHA. If blocked, restore prior local theme, fix and retest. Do not call G1 complete until all G1 obligations are met (IMP-01B may be necessary). After passing task acceptance, inspect `git status --short`, `git diff`, stage only named files with `git add -- <paths>`, inspect `git diff --cached`, commit `feat(theme): establish standalone foundation`, push verified branch using `git push -u origin feat/imp-01a-foundation` only with approved remote and after tests. Update progress ledger. No claim of success until output is provided.
