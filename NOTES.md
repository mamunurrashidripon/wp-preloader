# WP Preloader — Project Notes

This file is a persistent handoff for Claude Code so it knows the state of the project without re-deriving everything. Read this first in any new session.

## Plugin overview

- **Name:** WP Preloader
- **Slug:** `wp-preloader`
- **Current version:** 2.1.1 (live on WordPress.org)
- **Author:** mamunitiw (WordPress.org username)
- **URL:** https://wordpress.org/plugins/wp-preloader/
- **Next target version:** 2.2.0 (see polish items below)

## Release history

| Version | Date | SVN Revision | GitHub Tag | Notes |
|---------|------|-------------|------------|-------|
| 2.1.1 | 2026-05-15 | r3532494 | v2.1.1 | Bug fixes, accessibility, Plugin Check compliance |
| 2.1.0 | — | — | — | Major feature release (logo, text, gradient, progress bar) |
| 2.0.0 | — | — | — | Complete rewrite for WP 6.x / PHP 8.x |
| 1.0 | — | — | — | First release |

## Current feature set (v2.1.1)

- 10 CSS spinners: Circle, Ring, Dots, Bars, Pulse, Bounce, Spiral, Flip, Clock, Heartbeat
- Gradient + solid color backgrounds
- Custom logo above spinner
- Loading text with color/size controls
- Animated progress bar (top/bottom placement)
- 3 exit animations: Fade, Slide Up, Zoom Out
- Once-per-session option
- Disable on mobile / disable for logged-in users
- Exclude specific pages by ID or slug (IDs resolved at save time, zero runtime queries)
- Live preview in admin
- Auto-injects via `wp_body_open` (with `wp_footer` fallback)
- Frontend script deferred (WP 6.3+ strategy)
- `prefers-reduced-motion` CSS support
- `aria-hidden="true"` set on dismiss

## Project layout

```
D:\Projects\wpdev\                    ← workspace root, Git repo root, VS Code workspace
├── NOTES.md                          ← this file (dev only)
├── .gitignore                        ← dev only
├── .editorconfig                     ← dev only
├── composer.json                     ← dev only
├── composer.lock                     ← dev only (committed)
├── phpcs.xml.dist                    ← dev only
├── README.md                         ← dev only, for GitHub
├── vendor\                           ← dev only, after composer install (gitignored)
└── wp-preloader\                     ← the plugin folder — what ships to WordPress.org
    ├── wp-preloader.php              # Main plugin file, hooks, render logic
    ├── readme.txt                    # WordPress.org readme (NOT the GitHub README.md)
    ├── includes\
    │   └── settings.php              # Admin settings page
    ├── languages\
    │   └── index.php                 # Directory guard (translations auto-loaded by WP)
    └── assets\
        ├── css\preloader.css         # Frontend styles + 10 spinner animations
        └── js\
            ├── preloader.js          # Dismiss logic, progress bar, session check
            └── admin.js              # Admin color pickers, media upload, live preview
```

**Critical:** dev tooling lives at the workspace root. The `wp-preloader/` subfolder contains ONLY the plugin files that will be shipped. To build a release zip, just zip up the `wp-preloader/` folder as-is — no exclusion gymnastics needed.

**SVN working copy:** `D:\Projects\wp-preloader-svn\` (sibling of wpdev, not inside it)

## Development environment

- **OS:** Windows
- **PHP CLI:** 8.5.6 (standalone at C:\php on PATH)
- **Composer:** 2.9.7
- **Node:** 24.15.0
- **Git:** 2.54.0
- **Local WP environment:** LocalWP
  - Site name: `wpdev`
  - URL: `http://wpdev.local`
  - PHP runtime: 8.3.29
  - Web server: nginx 1.26.1
  - Database: MySQL 8.0.16
  - Site path: `C:\Users\Mamun\Local Sites\wpdev`
- **Symlink:** `C:\Users\Mamun\Local Sites\wpdev\app\public\wp-content\plugins\wp-preloader` → `D:\Projects\wpdev\wp-preloader`
- **Editor:** VS Code with the official Claude Code extension
- **GitHub:** https://github.com/mamunurrashidripon/wp-preloader.git (branch: main)

## Infrastructure (completed)

All workspace-level dev tooling is in place at `D:\Projects\wpdev\`:

- [x] `.gitignore` (excludes vendor/, node_modules/, OS files, IDE folders, build/, *.zip, .claude/)
- [x] `.editorconfig` (WordPress Coding Standards formatting — tabs for PHP/JS/CSS)
- [x] `composer.json` (WPCS + PHPCompatibility + Plugin Check as dev deps; lint scripts)
- [x] `composer.lock` (committed)
- [x] `phpcs.xml.dist` (WordPress-Plugin ruleset, scans `wp-preloader/` only)
- [x] `README.md` (GitHub-facing dev readme — separate from `wp-preloader/readme.txt`)
- [x] Git repo initialized, branch renamed to `main`, pushed to GitHub
- [x] `composer install` run — WPCS, PHPCompatibility, PHPCS all installed in `vendor/`

## Code audit — v2.1.0 findings (all fixed in v2.1.1)

Audit performed against 2026 WordPress plugin standards (WP 6.9, PHP 7.4+ minimum, Plugin Check tool's current ruleset).

### ✅ Critical — fixed in v2.1.1

1. **Global `$wpp_injected`** — replaced with `wpp_injected_flag()` static variable function.

2. **Inline JS in admin** — moved to `assets/js/admin.js`, enqueued with `jquery` and `wp-color-picker` as declared dependencies.

3. **`text_color` and `text_size` broken** — `textColor` and `textSize` now passed via `wp_localize_script`; loading text color/size works correctly on the frontend.

4. **`icon-128x128.png` inside plugin folder** — removed from plugin. The icon lives in SVN `/assets` only (already uploaded there in a prior release).

5. **`Tested up to: 6.9`** — correct for May 2026. Update when WP 7.0 ships.

### ✅ Important — fixed in v2.1.1

6. **No `load_plugin_textdomain()` call** — removed entirely; WordPress auto-loads translations by slug since WP 4.6. `languages/index.php` directory guard added.

7. **No `aria-hidden="true"` on dismiss** — added to `dismissPreloader()` in `preloader.js`.

8. **No `prefers-reduced-motion` CSS** — `@media (prefers-reduced-motion: reduce)` block added to `preloader.css`.

9. **`get_page_by_path()` on every page load** — excluded slugs now resolved to IDs once at settings-save time (`wpp_sanitize_settings`), stored as `excluded_ids`. Zero DB queries at runtime; runtime fallback for installs not yet re-saved.

10. **Excluded pages only checked `is_page()`** — expanded to `is_singular()`, covering posts and custom post types.

11. **Scripts not deferred** — frontend script enqueued with `array( 'in_footer' => true, 'strategy' => 'defer' )` (WP 6.3+).

12. **Duplicate "should show" logic** — extracted to `wpp_should_show()` helper; used in both `wpp_enqueue_scripts()` and `wpp_render_preloader()`.

### 🟢 Nice-to-have (carry forward to next release)

13. **Empty shortcode `[new_loader]`** — kept for backwards compatibility; documented in admin UI.

14. **Empty `wpp_deactivate()` function** — removed the registration in v2.1.1.

15. **Hardcoded 8000ms failsafe** in `preloader.js` — still hardcoded; could be made configurable.

16. **Redundant `sanitize_hex_color()` calls in enqueue** — low priority; data is already sanitized at save time.

17. **Inline `<style>` block in admin render** (`settings.php`) — still inline; could be a real enqueued stylesheet.

18. **CSS unicode escape `\2665`** for heart — works correctly; cosmetic cleanup only.

### ✅ What v2.1.x does right

- ABSPATH guards on both PHP files
- All output properly escaped (`esc_html`, `esc_attr`, `esc_url`)
- `current_user_can('manage_options')` check on settings render
- Settings API used correctly (`register_setting` with sanitize callback)
- `wp_localize_script` for PHP→JS data (no inline echoed JS)
- Admin asset enqueue scoped to the settings page hook
- Enum whitelist validation on spinner_type, bg_type, exit_animation
- Min/max clamping on numeric values
- Defaults merged safely via `wp_parse_args`
- Activation hook doesn't clobber existing settings
- CSS animations (not JS) for spinners — GPU-friendly
- Auto-injection via `wp_body_open` with `wp_footer` fallback
- Sensible defaults for everything
- `sessionStorage` wrapped in try/catch for "once per session"
- `composer lint` passes clean — 0 errors, 0 warnings

## Polish for next release

These are cosmetic / directory items that don't affect plugin functionality but should be done before the next version:

- **Plugin icon** — `icon-128x128.png` (and ideally `icon-256x256.png`) must exist in `D:\Projects\wp-preloader-svn\assets\`. The icon files are already there from a prior upload. No action needed unless the icon needs updating.
- **Banner image** — `banner-772x250.png` and `banner-1544x500.png` are already in SVN `/assets` from prior releases.
- **Screenshots** — `readme.txt` references screenshots 1–6. Screenshots 1–5 are in SVN `/assets`. Screenshot 6 (gradient + logo + text) was never uploaded. Upload as `screenshot-6.png` to SVN `/assets` directly via `svn add` + `svn commit`.
- **Nice-to-have code items** — audit items 13–18 above.

## Next release workflow

For any future version (e.g. v2.2.0):

1. **Edit** — make changes in `D:\Projects\wpdev\wp-preloader\`. Run `composer lint` until clean.

2. **Test** — verify on `http://wpdev.local` (symlink is live; no copy needed).

3. **Bump version** — update in three places:
   - `wp-preloader/wp-preloader.php` header (`Version:`) and `WPP_VERSION` constant
   - `wp-preloader/readme.txt` — `Stable tag:` line + new changelog entry + new upgrade notice

4. **Git** — commit, tag, push:
   ```
   git add wp-preloader/
   git commit -m "chore: bump version to X.Y.Z, update readme changelog"
   git tag -a vX.Y.Z -m "Release vX.Y.Z — <summary>"
   git push origin main
   git push origin vX.Y.Z
   ```

5. **SVN** — run these in a **real PowerShell window** (not via Claude Code — SVN needs interactive auth):
   ```powershell
   cd D:\Projects\wp-preloader-svn
   svn update
   Get-ChildItem -Path trunk -Force -Exclude .svn | Remove-Item -Recurse -Force
   Copy-Item -Path D:\Projects\wpdev\wp-preloader\* -Destination trunk\ -Recurse -Force
   svn status trunk
   svn add trunk\* --force --depth infinity   # add new files
   # for any "!" lines: svn delete trunk\<path>
   svn copy trunk tags/X.Y.Z
   svn status
   svn commit --username mamunitiw --force-interactive -m "Release vX.Y.Z: <summary>"
   ```

6. **Verify** — confirm live on WordPress.org:
   ```
   svn list https://plugins.svn.wordpress.org/wp-preloader/tags/
   ```

## Coding standards

- WordPress Coding Standards (WPCS) — PHP
- WordPress.org Plugin Directory guidelines
- Plugin Check tool (PCP) — clean pass (3 trademark warnings for "wp" prefix are expected/grandfathered)
- PHP 7.4 minimum (matches WP 7.0's planned floor)
- PHP 8.3 / 8.4 tested
- WordPress 5.0 minimum (matches current `Requires at least`)
- WordPress 6.9 tested
