# Cache Headers Setup Guide

This project has been configured with efficient cache lifetimes for static assets. The setup works differently depending on your server environment.

## Production (Apache/Nginx)

The `.htaccess` file in the `public/` directory automatically sets cache headers for all static assets. No additional configuration is needed.

### Apache Requirements
- `mod_expires` module enabled
- `mod_headers` module enabled
- `mod_rewrite` module enabled

### Cache Lifetimes
- **CSS & JavaScript**: 1 year (`max-age=31536000, immutable`)
- **Images**: 1 year (`max-age=31536000, immutable`)
- **Fonts**: 1 year (`max-age=31536000, immutable`)
- **PDFs**: 1 week (`max-age=604800`)
- **Videos & Audio**: 1 month (`max-age=2592000`)
- **JSON**: 1 hour (`max-age=3600`)

## Development (Laravel Built-in Server)

When using `php artisan serve`, PHP's built-in server serves static files directly without processing PHP, so cache headers won't be applied automatically.

### Option 1: Use Custom Server Script (Recommended)

Use the `server.php` file instead of `php artisan serve`:

```bash
php -S localhost:8000 server.php
```

This will serve static assets with proper cache headers.

### Option 2: Use Apache/Nginx for Development

Set up a local Apache or Nginx virtual host pointing to the `public/` directory. This will use the `.htaccess` configuration automatically.

### Option 3: Test Cache Headers

To verify cache headers are working, use curl:

```bash
curl -I http://127.0.0.1:8000/assets/css/module-css/slider.css
```

You should see:
```
Cache-Control: public, max-age=31536000, immutable
Expires: Thu, 31 Dec 2037 23:55:55 GMT
ETag: "..."
```

## Files Modified

1. **`public/.htaccess`** - Apache cache configuration
2. **`public/index.php`** - Added static asset handling (for compatibility)
3. **`server.php`** - Custom server router for PHP built-in server
4. **`app/Http/Middleware/SetCacheHeaders.php`** - Laravel middleware for dynamic content caching

## Testing

After restarting your server, check the Network tab in browser DevTools. Static assets should show:
- Cache-Control header with appropriate max-age
- Expires header with future date
- ETag header for conditional requests

## Troubleshooting

### Cache headers not appearing
1. **Apache**: Ensure modules are enabled: `a2enmod expires headers rewrite`
2. **Built-in Server**: Use `server.php` instead of `php artisan serve`
3. **Browser Cache**: Clear browser cache or use incognito mode
4. **Check Headers**: Use browser DevTools Network tab or curl to verify

### Files still showing "None" cache TTL
- Verify the file extension is supported (css, js, png, jpg, etc.)
- Check that the file exists in the `public/` directory
- Ensure server has read permissions for the files



