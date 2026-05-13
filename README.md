# WP Preloader (dev)

Dev workspace for the [WP Preloader WordPress plugin](https://wordpress.org/plugins/wp-preloader/). The plugin code lives in `wp-preloader/`.

## Local development

**Requirements:** PHP 7.4+, Composer, Git, Node, LocalWP

1. Clone the repo
2. Run `composer install`
3. Symlink `wp-preloader/` into your LocalWP site's plugins folder

## Linting

```bash
composer lint        # check for coding standard violations
composer lint:fix    # auto-fix violations
```

## Release process

See [NOTES.md](NOTES.md) for the full release procedure.

## Audit findings

v2.1.0 audit findings (severity-ordered) are documented in [NOTES.md](NOTES.md).

## Plugin Check (PCP)

`wordpress/plugin-check` is not available as a Composer package on Packagist. Install the
[Plugin Check plugin](https://wordpress.org/plugins/plugin-check/) directly into your LocalWP
site via the WordPress admin, then run it from the Tools menu or WP-CLI.

## License

[GPL v2 or later](https://www.gnu.org/licenses/gpl-2.0.html) — matches the plugin.
