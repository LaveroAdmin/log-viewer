# Log Viewer for LaveroAdmin

Real-time viewer for Laravel log files in `storage/logs/*.log` with incremental live tail, server-side search, level filters, stack trace highlighting, and file management.

## Requirements

- PHP >= 8.1
- Laravel: ^10.0 | ^11.0 | ^12.0 | ^13.0
- `laveroadmin/laveroadmin`: `^1.0`

## Installation

```bash
composer require laveroadmin/log-viewer
php artisan admin:import log-viewer
```

Open `/admin/logs` in your browser.

## Features

- **Incremental Live Tail:** Streams newly appended log entries via `/tail` every 3 seconds, pauses automatically in hidden tabs, and cleans up safely on PJAX navigation
- **Server-Side Search & Level Filtering:** Filter by severity level and substring query across the latest 4 MB of the selected log file with clickable level summary badges
- **Configurable Page Size:** Switch between `20`, `50`, `100`, and `200` entries per page
- **Readable Stack Traces:** Separates application frames from `vendor/` frames inside `.la-console` with one-click copy buttons for messages and full traces
- **File Sidebar & Management:** Browse all `.log` files with size, modified timestamp, quick filename filter, download, clear (truncate), and delete actions
- **Security & Performance:** Strict path traversal protection, `.log` extension enforcement, capped reads (`2 MB` per page/tail, `4 MB` per search), and automatic redaction of sensitive tokens and passwords
- **Full Localization:** English and Russian (`en` / `ru`)

## Configuration

If your web server blocks requests containing `.log` in the URL, enable URL bypass in `config/admin.php`:

```php
'extensions' => [
    'log-viewer' => [
        'enable' => true,
        'bypass_protected_urls' => true,
        // 'bypass_protected_urls_find'    => ['.'],
        // 'bypass_protected_urls_replace' => ['[dot]'],
    ],
],
```

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish log-viewer
php artisan vendor:publish --tag=lavero-admin-log-viewer-views
php artisan vendor:publish --tag=lavero-admin-log-viewer-lang
```

## Documentation

See the [Log Viewer documentation](https://github.com/LaveroAdmin/docs/blob/main/extensions/log-viewer.md) for routes, safety notes, and usage details.

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish log-viewer
php artisan vendor:publish --tag=lavero-admin-log-viewer-views
php artisan vendor:publish --tag=lavero-admin-log-viewer-lang
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
