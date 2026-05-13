# WP Preloader — Project Notes

This file is a persistent handoff for Claude Code so it knows the state of the project without re-deriving everything. Read this first in any new session.

## Plugin overview

- **Name:** WP Preloader
- **Slug:** `wp-preloader`
- **Current version:** 2.1.0 (live on WordPress.org)
- **Author:** mamunitiw (WordPress.org username)
- **URL:** https://wordpress.org/plugins/wp-preloader/
- **Next target version:** 2.1.1 (bug fixes from audit below)

## Current feature set (v2.1.0)

- 10 CSS spinners: Circle, Ring, Dots, Bars, Pulse, Bounce, Spiral, Flip, Clock, Heartbeat
- Gradient + solid color backgrounds
- Custom logo above spinner
- Loading text with color/size controls (broken — see audit item #3)
- Animated progress bar (top/bottom placement)
- 3 exit animations: Fade, Slide Up, Zoom Out
- Once-per-session option
- Disable on mobile / disable for logged-in users
- Exclude specific pages by ID or slug
- Live preview in admin
- Auto-injects via `wp_body_open` (with `wp_footer` fallback)

## Project layout

```
D:\Projects\wpdev\                    ← workspace root, Git repo root, VS Code workspace
├── NOTES.md                          ← this file (dev only)
├── .gitignore                        ← dev only (to be created)
├── .editorconfig                     ← dev only (to be created)
├── composer.json                     ← dev only (to be created)
├── phpcs.xml.dist                    ← dev only (to be created)
├── README.md                         ← dev only, for GitHub (to be created)
├── vendor\                           ← dev only, after composer install (gitignored)
└── wp-preloader\                     ← the plugin folder — what ships to WordPress.org
    ├── wp-preloader.php              # Main plugin file, hooks, render logic
    ├── readme.txt                    # WordPress.org readme (NOT the GitHub README.md)
    ├── includes\
    │   └── settings.php              # Admin settings page
    └── assets\
        ├── css\preloader.css         # Frontend styles + 10 spinner animations
        └── js\preloader.js           # Dismiss logic, progress bar, session check
```

**Critical:** dev tooling lives at the workspace root. The `wp-preloader/` subfolder contains ONLY the plugin files that will be shipped. To build a release zip, just zip up the `wp-preloader/` folder as-is — no exclusion gymnastics needed.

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

## Infrastructure to create (first Claude Code task)

These get created at `D:\Projects\wpdev\`, NOT inside `wp-preloader/`:

- [ ] `.gitignore` (exclude vendor/, node_modules/, OS files, IDE folders, build/, *.zip)
- [ ] `.editorconfig` (WordPress Coding Standards formatting — tabs for PHP/JS/CSS)
- [ ] `composer.json` (WPCS + PHPCompatibility + Plugin Check as dev deps; lint scripts)
- [ ] `phpcs.xml.dist` (WordPress-Plugin ruleset, scans `wp-preloader/` only)
- [ ] `README.md` (GitHub-facing dev readme — separate from `wp-preloader/readme.txt`)
- [ ] Initialize Git repo, first commit "chore: scaffold dev tooling for wp-preloader v2.1.0"

## Code audit — v2.1.0 findings

Audit performed in a prior Claude.ai chat session against 2026 WordPress plugin standards (WP 6.9, PHP 7.4+ minimum, Plugin Check tool's current ruleset). Severity ordered.

### 🔴 Critical (must fix before v2.1.1)

1. **Global `$wpp_injected` at file scope** in `wp-preloader.php` line ~164. Plugin Check will flag this. Fix: use a static variable inside the inject function instead of a global.

2. **Inline JS in `wp_add_inline_script`** at `includes/settings.php` lines ~55–74. Densely written JS may be flagged as obfuscation by Plugin Check. Fix: move to a real `assets/js/admin.js` file and enqueue properly with `wp-color-picker` and `jquery` as deps.

3. **`text_color` and `text_size` settings are broken end-to-end.** Defined in defaults (`wp-preloader.php` lines 70–71), read in JS (`preloader.js` lines 21–22), but never passed via `wp_localize_script` (lines 134–155). Loading text color/size settings do nothing on the frontend. Fix: add to the localize array as `textColor` and `textSize`, and use them in `preloader.js` to set inline styles on the loading text element.

4. **`assets/icon-128x128.png` is shipped inside the plugin folder.** Plugin Check will fail. WordPress.org expects plugin icons in the SVN `/assets` directory (sibling of `/trunk`, not inside it). The icon must be removed from the plugin folder and uploaded to SVN `/assets` only.

5. **`Tested up to: 6.9`** — currently correct for May 2026. WP 7.0 was delayed; update when 7.0 actually ships.

### 🟡 Important (fix soon)

6. **No `load_plugin_textdomain()` call** and no `/languages` directory. Translation header is set but never loaded. Fix: add an `init` hook that calls `load_plugin_textdomain()` and create empty `/languages` directory.

7. **No `aria-hidden="true"` set when preloader is dismissed.** Screen readers may still announce it briefly. Fix in `preloader.js` dismiss logic.

8. **No `prefers-reduced-motion` CSS support.** Accessibility issue. Add `@media (prefers-reduced-motion: reduce)` block to `preloader.css` to disable animations.

9. **`get_page_by_path()` called on every page load** for each excluded slug in `wpp_get_excluded_ids` (`wp-preloader.php` ~line 258). N database queries per request. Fix: resolve slugs to IDs once in the sanitize callback and store IDs only.

10. **Excluded pages logic only checks `is_page()`** — doesn't handle posts, custom post types, archives. Either expand to `is_singular()` or document the limitation.

11. **Scripts not deferred.** Plugin Check's `Non_Blocking_Scripts_Check` will warn. Fix: enqueue with `array( 'in_footer' => true, 'strategy' => 'defer' )` (WP 6.3+ syntax, backward-compatible).

12. **Duplicate "should show" logic** between `wpp_enqueue_scripts` and `wpp_render_preloader`. Extract to a `wpp_should_show()` helper.

### 🟢 Nice-to-have

13. **Empty shortcode `[new_loader]`** does nothing — confusing for v1.0 users. Remove or document.

14. **Empty `wpp_deactivate()` function** — remove the registration entirely if there's nothing to do.

15. **Hardcoded 8000ms failsafe** in `preloader.js` — should be configurable or documented.

16. **Redundant `sanitize_hex_color()` calls in `wpp_enqueue_scripts`** on data already sanitized at save time. Trust the sanitize-on-save and just escape on output.

17. **Inline `<style>` block in admin render** (`settings.php` lines ~198–218) — should be enqueued as a real stylesheet.

18. **CSS unicode escape `\2665`** for heart — works but literal `♥` is cleaner since file is UTF-8.

### ✅ What v2.1.0 does right

- ABSPATH guards on both PHP files
- All output is properly escaped (`esc_html`, `esc_attr`, `esc_url`)
- `current_user_can('manage_options')` check on settings render
- Settings API used correctly (`register_setting` with sanitize callback)
- `wp_localize_script` for PHP→JS data (no inline echoed JS)
- Admin asset enqueue is scoped to the settings page hook
- Enum whitelist validation on spinner_type, bg_type, exit_animation
- Min/max clamping on numeric values
- Defaults merged safely via `wp_parse_args`
- Activation hook doesn't clobber existing settings
- Excluded pages stored as text, resolved at runtime
- CSS animations (not JS) for spinners — GPU-friendly
- Auto-injection via `wp_body_open` with `wp_footer` fallback
- Sensible defaults for everything
- `sessionStorage` wrapped in try/catch for "once per session"

## Release process (when v2.1.1 is ready)

1. Bump version in `wp-preloader/wp-preloader.php` header AND `WPP_VERSION` constant
2. Bump `Stable tag:` in `wp-preloader/readme.txt`
3. Add changelog entry to `wp-preloader/readme.txt`
4. Test locally on `wpdev.local`
5. Run Plugin Check (locally and/or via the WordPress.org tool)
6. Run PHPCS: `composer lint` (must pass clean)
7. Commit to Git, tag `v2.1.1`, push to GitHub
8. Zip up the `wp-preloader/` folder → `wp-preloader-2.1.1.zip` (clean release zip)
9. SVN checkout (if not already), copy contents of `wp-preloader/` to `trunk/`, then `svn cp trunk/ tags/2.1.1/`
10. SVN commit

## Coding standards we're targeting

- WordPress Coding Standards (WPCS) — PHP
- WordPress.org Plugin Directory guidelines
- Plugin Check tool (PCP) — clean pass
- PHP 7.4 minimum (matches WP 7.0's planned floor)
- PHP 8.3 / 8.4 tested
- WordPress 5.0 minimum (matches current `Requires at least`)
- WordPress 6.9 tested
