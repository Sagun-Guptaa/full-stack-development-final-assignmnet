# Pre-Deployment Checklist

## Before Uploading to Server

### Local Verification
- [ ] Run `php verify-deployment.php` in the project root
- [ ] All critical checks pass (green ✓)
- [ ] No critical issues reported
- [ ] Review any warnings and understand them

### Code Review
- [ ] Review FIXES_APPLIED.md to understand what was changed
- [ ] Review DEPLOYMENT.md for deployment instructions
- [ ] Verify database credentials in `config/db.php` (should NOT be committed)
- [ ] Check `.gitignore` includes sensitive files

### File Permissions
Before uploading, ensure these are correct:
```
public/.htaccess       - 644 (rw-r--r--)
.htaccess             - 644 (rw-r--r--)
public/               - 755 (rwxr-xr-x)
cache/                - 755 (rwxr-xr-x)
config/               - 755 (rwxr-xr-x)
app/                  - 755 (rwxr-xr-x)
includes/             - 755 (rwxr-xr-x)
```

---

## Deployment Steps

### Step 1: Upload Files
- [ ] Connect via FTP/SFTP to server
- [ ] Navigate to `~/public_html` (or your web root)
- [ ] Upload ALL files maintaining the directory structure
- [ ] Do NOT skip hidden files (`.htaccess`, `.gitignore`)

### Step 2: Set File Permissions on Server
```bash
# SSH into your server
ssh username@student.bicnepal.edu.np

# Navigate to your directory
cd ~/public_html

# Set permissions
chmod 755 public
chmod 755 cache
chmod 755 app
chmod 755 config
chmod 755 includes
chmod 755 vendor
chmod 644 public/.htaccess
chmod 644 .htaccess
chmod 644 config/db.php
```

### Step 3: Create/Verify Database
- [ ] Ensure database exists: `np02cs4a240011`
- [ ] Verify database user has access
- [ ] Check if tables already exist (from previous deployment)
- [ ] If tables don't exist, you may need to run migrations

### Step 4: Update Configuration
- [ ] Edit `config/db.php` with correct credentials
- [ ] Verify all paths use relative URLs
- [ ] Check `config/headers.php` for any hardcoded paths

### Step 5: Test in Browser
- [ ] Open `https://student.bicnepal.edu.np/~np02cs4a240011/`
- [ ] Should see login page or redirect to login
- [ ] Test login with admin/password123
- [ ] Navigate through all pages
- [ ] Verify CSS loads correctly
- [ ] Test add/edit/delete functionality

---

## Testing Checklist

### Authentication
- [ ] Login page loads correctly
- [ ] Can log in with valid credentials
- [ ] Redirects to dashboard after login
- [ ] Session persists across page navigation
- [ ] Logout works and returns to login
- [ ] Accessing protected pages without login redirects to login

### Navigation
- [ ] All navigation links work
- [ ] Links point to correct pages
- [ ] Browser back/forward works
- [ ] Bookmarking URLs works

### Styling & Assets
- [ ] CSS loads (page looks formatted)
- [ ] No 404 errors in browser console
- [ ] Responsive design works on mobile
- [ ] Images load (if any)

### Functionality
- [ ] Can add new student
- [ ] Can edit student record
- [ ] Can delete student (with confirmation)
- [ ] Can view grades
- [ ] Can add grades
- [ ] Can mark attendance
- [ ] Search functionality works
- [ ] All CRUD operations successful

### Security
- [ ] CSRF tokens on all forms
- [ ] Session validation works
- [ ] Sensitive files protected (config/db.php not accessible via browser)
- [ ] SQL injection attempts fail gracefully
- [ ] XSS payloads are escaped

### Error Handling
- [ ] Invalid URLs show proper 404 page
- [ ] Database errors show generic message (no SQL revealed)
- [ ] Form validation errors display correctly
- [ ] No PHP errors visible to user

---

## Troubleshooting

### If you get 404 errors:
1. [ ] Verify `.htaccess` is uploaded to `public/` folder
2. [ ] Check server has `mod_rewrite` enabled
3. [ ] Contact hosting support to enable mod_rewrite

### If CSS doesn't load:
1. [ ] Check browser console for 404s
2. [ ] Verify `public/assets/` directory exists
3. [ ] Check file permissions on assets folder
4. [ ] Try clearing browser cache

### If database connection fails:
1. [ ] Verify credentials in `config/db.php`
2. [ ] Check MySQL is running on server
3. [ ] Verify database name and user exist
4. [ ] Test credentials with MySQL client

### If sessions don't work:
1. [ ] Ensure `cache/` directory is writable
2. [ ] Check PHP session settings on server
3. [ ] Verify cookies are enabled in browser

### If forms won't submit:
1. [ ] Check CSRF token is in form
2. [ ] Verify JavaScript is enabled
3. [ ] Check browser console for errors
4. [ ] Verify form method is POST

---

## Important Reminders

⚠️ **Security**
- Never commit `config/db.php` with real credentials
- Always use HTTPS (your school should provide it)
- Keep admin password strong
- Regularly update PHP and dependencies

🔄 **Maintenance**
- Regular backups of database
- Monitor error logs
- Keep software updated
- Test after any changes

📝 **Documentation**
- Keep deployment notes
- Document any custom changes
- Maintain version control
- Record server credentials securely

---

## Support Resources

If you encounter issues:

1. **Check Error Logs**
   - Server logs: Check via hosting control panel
   - Application logs: Check `cache/` directory

2. **Review Documentation**
   - Read DEPLOYMENT.md
   - Check FIXES_APPLIED.md
   - Review code comments

3. **Test Locally First**
   - Run `php -S localhost:8000 -t public/`
   - Test all features locally before deployment

4. **Contact Support**
   - BIC Nepal hosting support
   - Provide error messages and steps to reproduce
   - Include PHP version and server info

---

**Last Updated:** 2026-01-31  
**For:** Student Record Management System  
**Deployment Target:** BIC Nepal Student Server (https://student.bicnepal.edu.np/)
