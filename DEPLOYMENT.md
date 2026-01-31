# Deployment Guide - Shared Hosting

This application has been configured to work on shared hosting environments like BIC Nepal student servers.

## What Was Fixed

### 1. **Routing for Subdirectories**
- Updated `public/.htaccess` to properly route requests in subdirectories (e.g., `/~np02cs4a240011/`)
- The `.htaccess` now detects and handles the subdirectory path automatically
- All requests are routed to `public/index.php` which processes the page parameter

### 2. **URL Paths**
- **Removed:** All absolute paths like `/index.php?page=login`
- **Replaced with:** Relative paths like `?page=login`
- This works correctly regardless of whether the app is in a subdirectory or root

### 3. **Asset Paths**
- Updated views to use relative paths for stylesheets and assets
- Uses `dirname($_SERVER['SCRIPT_NAME'])` to compute the correct base path dynamically

### 4. **Helper Functions**
- Added `url($page)` function in `includes/functions.php` to generate correct URLs
- Added `redirect($page)` function for safe redirects
- These functions automatically detect subdirectories

## How It Works

1. **User accesses:** `https://student.bicnepal.edu.np/~np02cs4a240011/`
2. **Apache mod_rewrite** (via `.htaccess`) intercepts the request
3. **Rewrites to:** `public/index.php?page=requested_page`
4. **index.php** loads the appropriate controller based on the `page` parameter

## Deployment Steps

### Step 1: Upload Files
1. Upload ALL files to your public_html directory (or ~/public_html)
2. Ensure the entire `public` folder structure is preserved
3. The `.htaccess` files are critical - don't skip them

### Step 2: Set File Permissions
```bash
chmod 755 public/
chmod 755 cache/
chmod 644 public/.htaccess
chmod 644 .htaccess
```

### Step 3: Database Configuration
Edit `config/db.php` with your actual database credentials:
```php
$host = "localhost";
$dbname = "np02cs4a240011";
$user = "np02cs4a240011";
$pass = "GswbWOc6yl";
```

### Step 4: Verify .htaccess Works
- Try accessing: `https://student.bicnepal.edu.np/~np02cs4a240011/?page=login`
- You should see the login page

### Step 5: Test Navigation
- Click links to navigate between pages
- All links should work correctly

## Testing URLs

After deployment, test these URLs:

| URL | Expected Result |
|-----|-----------------|
| `/?page=login` | Login page |
| `/?page=index` | Student list (after login) |
| `/?page=classes-index` | Classes page |
| `/?page=grades-index` | Grades page |
| `/?page=attendance-index` | Attendance page |

## Troubleshooting

### Issue: 404 "Controller not found"
**Solution:** Ensure `public/.htaccess` is uploaded and contains the correct routing rules.

### Issue: Styles not loading
**Solution:** Check browser console for 404 errors. The CSS paths should be relative.

### Issue: Database connection failed
**Solution:** Verify database credentials in `config/db.php` match your server setup.

### Issue: Session errors
**Solution:** Ensure the `cache` directory is writable. Run: `chmod 755 cache`

## Environment Variables

The application supports an optional `.env` file for sensitive configuration:

```env
ENVIRONMENT=production
DB_HOST=localhost
DB_NAME=np02cs4a240011
DB_USER=np02cs4a240011
DB_PASS=your_password
```

## Security Notes

⚠️ **Important:**
1. **NEVER** commit `config/db.php` with real credentials to version control
2. Use environment variables for sensitive data
3. The `.htaccess` blocks access to `.sql`, `.env`, and `.txt` files
4. CSRF tokens are enforced on all forms
5. Session validation is enabled

## File Structure on Server

```
~/public_html/
├── .htaccess (root config)
├── public/
│   ├── .htaccess (routing config)
│   ├── index.php (main entry point)
│   └── router.php (optional, for development)
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
├── config/
│   ├── db.php
│   ├── headers.php
│   └── config.php
├── includes/
│   ├── functions.php
│   ├── BladeEngine.php
│   └── session.php
├── cache/ (must be writable)
└── vendor/
```

## Support

If you encounter issues:
1. Check file permissions (especially `.htaccess` and `cache/`)
2. Verify database connection in `config/db.php`
3. Check PHP error logs on your server
4. Ensure `mod_rewrite` is enabled on your hosting

---

Last Updated: 2026-01-31
Application Version: 1.0
