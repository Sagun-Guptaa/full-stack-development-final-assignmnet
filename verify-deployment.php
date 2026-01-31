#!/usr/bin/env php
<?php
/**
 * Shared Hosting Deployment Verification Script
 * Run this on your local machine to verify all changes are in place
 * Usage: php verify-deployment.php
 */

echo "\n";
echo "====================================\n";
echo "  DEPLOYMENT VERIFICATION SCRIPT\n";
echo "====================================\n\n";

$basePath = dirname(__DIR__);
$issues = [];
$warnings = [];
$success = [];

// 1. Check critical files exist
echo "1. Checking critical files...\n";
$criticalFiles = [
    'public/index.php',
    'public/.htaccess',
    '.htaccess',
    'config/db.php',
    'includes/functions.php',
    'app/controllers/login.php',
];

foreach ($criticalFiles as $file) {
    $path = $basePath . '/' . $file;
    if (file_exists($path)) {
        echo "   ✓ $file exists\n";
        $success[] = "$file found";
    } else {
        echo "   ✗ $file MISSING\n";
        $issues[] = "$file not found - critical!";
    }
}

// 2. Check for old absolute paths
echo "\n2. Checking for absolute URL paths...\n";
$filesToCheck = [
    'public/index.php',
    'app/controllers/login.php',
    'app/controllers/logout.php',
    'app/controllers/delete.php',
];

$oldPaths = ['/index.php?page='];
$foundOldPaths = [];

foreach ($filesToCheck as $file) {
    $path = $basePath . '/' . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        foreach ($oldPaths as $oldPath) {
            if (strpos($content, $oldPath) !== false) {
                $foundOldPaths[] = "   ✗ $file still contains '$oldPath'";
            }
        }
    }
}

if (empty($foundOldPaths)) {
    echo "   ✓ No absolute paths found in key files\n";
    $success[] = "No /index.php?page= paths in controllers";
} else {
    foreach ($foundOldPaths as $msg) {
        echo "$msg\n";
        $issues[] = $msg;
    }
}

// 3. Check helper functions
echo "\n3. Checking helper functions...\n";
$functionsFile = $basePath . '/includes/functions.php';
if (file_exists($functionsFile)) {
    $content = file_get_contents($functionsFile);
    if (strpos($content, 'function url(') !== false) {
        echo "   ✓ url() function exists\n";
        $success[] = "url() helper function present";
    } else {
        echo "   ✗ url() function not found\n";
        $issues[] = "url() helper function missing";
    }
    
    if (strpos($content, 'function redirect(') !== false) {
        echo "   ✓ redirect() function exists\n";
        $success[] = "redirect() helper function present";
    } else {
        echo "   ✗ redirect() function not found\n";
        $issues[] = "redirect() helper function missing";
    }
}

// 4. Check view files
echo "\n4. Checking view files for relative paths...\n";
$viewDir = $basePath . '/app/views';
if (is_dir($viewDir)) {
    $viewFiles = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($viewDir)
    );
    
    $badViewFiles = [];
    foreach ($viewFiles as $file) {
        if ($file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            if (strpos($content, 'href="/index.php?page=') !== false || 
                strpos($content, 'href="/assets') !== false) {
                $badViewFiles[] = $file->getRelativePathname();
            }
        }
    }
    
    if (empty($badViewFiles)) {
        echo "   ✓ All view files use relative paths\n";
        $success[] = "View files properly configured";
    } else {
        echo "   ✗ Found view files with absolute paths:\n";
        foreach ($badViewFiles as $file) {
            echo "      - $file\n";
            $issues[] = "View file has absolute paths: $file";
        }
    }
}

// 5. Check database config
echo "\n5. Checking database configuration...\n";
$dbFile = $basePath . '/config/db.php';
if (file_exists($dbFile)) {
    $content = file_get_contents($dbFile);
    if (preg_match('/\$host\s*=\s*["\']([^"\']+)["\']/', $content, $matches)) {
        echo "   ✓ Database host configured: {$matches[1]}\n";
    } else {
        echo "   ⚠ Could not verify database host\n";
        $warnings[] = "Database configuration might need review";
    }
} else {
    echo "   ✗ Database config file not found\n";
    $issues[] = "config/db.php missing";
}

// 6. Check cache directory
echo "\n6. Checking cache directory...\n";
$cacheDir = $basePath . '/cache';
if (is_dir($cacheDir)) {
    echo "   ✓ Cache directory exists\n";
    $success[] = "Cache directory present";
} else {
    echo "   ⚠ Cache directory not found - will be created at runtime\n";
    $warnings[] = "Cache directory may need manual creation on server";
}

// 7. Check .htaccess
echo "\n7. Checking .htaccess configuration...\n";
$htaccess = $basePath . '/public/.htaccess';
if (file_exists($htaccess)) {
    $content = file_get_contents($htaccess);
    if (strpos($content, 'RewriteEngine On') !== false) {
        echo "   ✓ Rewrite engine enabled\n";
        $success[] = ".htaccess has RewriteEngine";
    } else {
        echo "   ✗ Rewrite engine not enabled in .htaccess\n";
        $issues[] = "RewriteEngine not enabled";
    }
    
    if (strpos($content, 'index.php?page=') !== false) {
        echo "   ✓ Rewrite rules configured\n";
        $success[] = ".htaccess routing configured";
    } else {
        echo "   ✗ Rewrite rules not found\n";
        $issues[] = "Rewrite rules missing from .htaccess";
    }
}

// 8. Summary
echo "\n====================================\n";
echo "  VERIFICATION SUMMARY\n";
echo "====================================\n\n";

echo "✓ SUCCESS (" . count($success) . " checks passed):\n";
foreach ($success as $msg) {
    echo "  - $msg\n";
}

if (!empty($warnings)) {
    echo "\n⚠ WARNINGS (" . count($warnings) . " issues to review):\n";
    foreach ($warnings as $msg) {
        echo "  - $msg\n";
    }
}

if (!empty($issues)) {
    echo "\n✗ CRITICAL ISSUES (" . count($issues) . " must be fixed):\n";
    foreach ($issues as $msg) {
        echo "  - $msg\n";
    }
    echo "\nStatus: ❌ NOT READY FOR DEPLOYMENT\n";
    exit(1);
} else if (!empty($warnings)) {
    echo "\nStatus: ⚠️ READY (with minor considerations)\n";
    exit(0);
} else {
    echo "\nStatus: ✅ READY FOR DEPLOYMENT\n";
    exit(0);
}
