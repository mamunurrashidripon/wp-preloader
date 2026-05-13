# WP Preloader — Project Notes

This file is a persistent handoff for Claude Code so it knows the state of the project without re-deriving everything.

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
- Loading text with color/size controls (broken — see audit)
- Animated progress bar (top/bottom placement)
- 3 exit animations: Fade, Slide Up, Zoom Out
- Once-per-session option
- Disable on mobile / disable for logged-in users
- Exclude specific pages by ID or slug
- Live preview in admin
- Auto-injects via `wp_body_open` (with `wp_footer` fallback)

## File structure

```
wp-preloader/
├── wp-preloader.php          # Main plugin file, hooks, render logic
├── readme.txt                # WordPress.org readme
├── includes/
│   └── settings.php          # Admin settings page
└── assets/
    ├── css/preloader.css     # Frontend styles + 10 spinner animations
    └── js/preloader.js       # Dismiss logic, progress bar, session check
```

## Development environment

- **OS:** Windows
- **PHP:** 8.5.6 (standalone at C:\php on PATH)
- **Composer:** 2.9.7
- **Node:** 24.15.0
- **Git:** 2.54
- **Local WP environment:** LocalWP, site = `wpdev.local`, PHP 8.3.29, nginx, MySQL 8.0
- **Symlink:** `C:\Users\Mamun\Local Sites\wpdev\app\public\wp-content\plugins\wp-preloader` → `D:\Projects\wp-preloader\wp-preloader`
- **Working in:** VS Code with Claude Code extension

## Project root layout (Git workspace)

```
D:\Projects\wp-preloader\          ← Git repo root
├── NOTES.md                        ← this file
└── wp-preloader\                   ← plugin folder (the part that gets zipped)
    ├── wp-preloader.php
    ├── readme.txt
    ├── includes\
    └── assets\
```

## Infrastructure to create (first Claude Code task)

- [ ] `.gitignore` (exclude `vendor/`, `node_modules/`, OS files, IDE folders)
- [ ] `.editorconfig` (WordPress Coding Standards formatting)
- [ ] `composer.json` (WPCS + Plugin Check as dev deps)
- [ ] `phpcs.xml.dist` (WordPress-Plugin ruleset, scan `wp-preloader/`)
- [ ] `README.md` (for GitHub — separate from `wp-preloader/readme.txt`)
- [ ] Initialize Git repo, first commit "Import v2.1.0 from WordPress.org"

## Code audit — v2.1.0 findings

Audit was performed in a prior Claude.ai chat session against 2026 WordPress plugin standards (WP 6.9, PHP 7.4+ minimum, Plugin Check tool's current ruleset). Severity ordered.

### 🔴 Critical (must fix before next release)

1. **Global `$wpp_injected` at file scope** in `wp-preloader.php` line ~164. Plugin Check will flag. Fix: use a static variable inside the inject function instead of a global.

2. **Inline JS in `wp_add_inline_script`** (`includes/settings.php` lines ~55–74). Densely written JS gets flagged as obfuscation by Plugin Check. Fix: move to a real `assets/js/admin.js` file and enqueue properly with `wp-color-picker` and `jquery` as deps.

3. **`text_color` and `text_size` settings are broken end-to-end.** Defined in defaults (`wp-preloader.php` lines 70–71), read in JS (`preloader.js` lines 21–22), but never passed via `wp_localize_script` (lines 134–155). Loading text color/size settings do nothing on the frontend. Fix: add to the localize array as `textColor` and `textSize`.

4. **`assets/icon-128x128.png` is shipped inside the plugin folder.** Plugin Check will fail. WordPress.org expects plugin icons in the SVN `/assets` directory (sibling of `/trunk`, not inside it). The icon must be removed from the plugin folder and uploaded to SVN `/assets` only.

5. **`Tested up to: 6.9`** — currently correct, but if WordPress 7.0 ships before our next release, update accordingly. WP 7.0 was delayed; check at release time.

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

1. Bump version in `wp-preloader.php` header AND `WPP_VERSION` constant
2. Bump `Stable tag:` in `readme.txt`
3. Add changelog entry to `readme.txt`
4. Test locally on `wpdev.local`
5. Run Plugin Check (locally and/or via the WordPress.org tool)
6. Run PHPCS against WordPress-Plugin ruleset, fix any new issues
7. Commit to Git, tag `v2.1.1`, push to GitHub
8. SVN checkout (if not already), copy files to `trunk/`, then `svn cp trunk/ tags/2.1.1/`
9. SVN commit

## Coding standards we're targeting

- WordPress Coding Standards (WPCS) — PHP
- WordPress.org Plugin Directory guidelines
- Plugin Check tool (PCP) clean pass
- PHP 7.4 minimum (matches WP 7.0's planned floor)
- PHP 8.3 / 8.4 tested
- WordPress 5.0 minimum (matches current `Requires at least`)
- WordPress 6.9 tested
