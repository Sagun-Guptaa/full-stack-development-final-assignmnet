# Quick Reference - Shared Hosting Fixes

## What Was Wrong?

Your application used **absolute URLs** that only work at the root directory. On shared hosting with `/~username/`, these paths break.

**Example:**
```
Request: /~np02cs4a240011/?page=login
App expected: /index.php?page=login  ← WRONG PATH
Result: 404 Not Found
```

## What Was Fixed?

### 1. URL Paths (✅ 36 replacements)
```diff
- header("Location: /index.php?page=login");
+ header("Location: ?page=login");
```

### 2. Navigation Links (✅ 20+ in views)
```diff
- <a href="/index.php?page=students">
+ <a href="?page=students">
```

### 3. Apache Routing (✅ .htaccess)
```apache
RewriteRule ^(.*)$ index.php?page=$1 [QSA,L]
```

### 4. Helper Functions (✅ 2 new functions)
```php
url('page')      // Generates correct URL
redirect('page') // Safe redirect
```

### 5. Asset Paths (✅ Dynamic)
```php
// Dynamically generates correct CSS path
dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/style.css'
```

## How to Test

### Local Test (Before uploading)
```bash
cd project-directory
php verify-deployment.php
```

### Server Test (After uploading)
1. Visit: `https://student.bicnepal.edu.np/~np02cs4a240011/`
2. Should see login page
3. Login and click around
4. Everything should work

## Key Files to Review

| File | Purpose |
|------|---------|
| `DEPLOYMENT.md` | Step-by-step deployment guide |
| `README-FIXES.md` | Detailed explanation of all changes |
| `PRE-DEPLOYMENT-CHECKLIST.md` | Testing and verification steps |
| `verify-deployment.php` | Automated verification script |
| `FIXES_APPLIED.md` | Technical details of each fix |

## File Structure

```
public/
├── .htaccess        ← Routes all requests
└── index.php        ← Main entry point (handles pages)

app/controllers/
├── login.php        ← Login controller
├── logout.php       ← Logout controller
└── ...other controllers...

app/views/
├── layout.blade.php ← Contains navigation
└── ...other views...

includes/
└── functions.php    ← Contains url() and redirect()

config/
└── db.php          ← Database credentials (UPDATE THESE!)
```

## Critical Configuration

### 1. Database Credentials
Edit `config/db.php`:
```php
$host = "localhost";
$dbname = "np02cs4a240011";  // Your database name
$user = "np02cs4a240011";     // Your database user
$pass = "GswbWOc6yl";         // Your database password
```

### 2. File Permissions (on server)
```bash
chmod 755 public cache app config includes
chmod 644 public/.htaccess .htaccess
chmod 644 config/db.php
```

### 3. Requirements
- ✅ Apache with mod_rewrite enabled
- ✅ PHP 7.2+
- ✅ MySQL/MariaDB
- ✅ Writable cache directory

## Troubleshooting

| Problem | Solution |
|---------|----------|
| 404 errors | Verify `.htaccess` is in `public/` folder |
| CSS not loading | Check file permissions on `public/` |
| Database error | Update credentials in `config/db.php` |
| Session errors | Ensure `cache/` directory is writable |
| Links broken | Verify all `.htaccess` files exist |

## Deployment Checklist

- [ ] Run `php verify-deployment.php` locally
- [ ] Upload all files to `~/public_html/`
- [ ] Keep directory structure intact
- [ ] Update `config/db.php` with real credentials
- [ ] Set file permissions correctly
- [ ] Test login page loads
- [ ] Test login functionality
- [ ] Test navigation links
- [ ] Test add/edit/delete operations
- [ ] Verify CSS loads correctly

## Success Indicators

✅ You'll know it's working when:
1. Login page loads without 404
2. Can log in successfully
3. Navigation links work
4. Page styling is visible
5. CRUD operations work
6. No errors in browser console

## Summary of Changes

| Component | Changes | Status |
|-----------|---------|--------|
| Controllers | 36 URL fixes | ✅ Done |
| Views | 20+ link updates | ✅ Done |
| Config | .htaccess updated | ✅ Done |
| Helpers | url() + redirect() | ✅ Done |
| Security | Path exposure fixed | ✅ Done |

## Next Steps

1. **Local Verification**
   ```bash
   php verify-deployment.php
   ```

2. **Upload to Server**
   - Upload all files via FTP
   - Keep directory structure
   - Don't skip hidden files

3. **Configure & Test**
   - Update database credentials
   - Set file permissions
   - Test in browser

4. **Go Live**
   - Share application link
   - User testing
   - Monitor for issues

---

**Ready to deploy?** See `DEPLOYMENT.md` for detailed instructions.

**Questions?** See `README-FIXES.md` for technical details.

**Testing?** Use `PRE-DEPLOYMENT-CHECKLIST.md` for comprehensive verification.

---

Last Updated: January 31, 2026
