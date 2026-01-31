<?php
/**
 * Blade Template Engine Bootstrap
 * Simple Blade implementation for template rendering
 */

class BladeEngine {
    private $viewPath;
    private $cachePath;
    private $variables = [];
    
    public function __construct($viewPath, $cachePath) {
        $this->viewPath = $viewPath;
        $this->cachePath = $cachePath;
        
        if (!is_dir($cachePath)) {
            mkdir($cachePath, 0755, true);
        }
    }
    
    /**
     * Share variables to all views
     */
    public function share($key, $value) {
        $this->variables[$key] = $value;
    }
    
    /**
     * Render a view
     */
    public function render($view, $data = []) {
        $data = array_merge($this->variables, $data);
        extract($data);
        
        $viewFile = $this->viewPath . '/' . str_replace('.', '/', $view) . '.blade.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View file not found: $viewFile");
        }
        
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }
    
    /**
     * Batch render multiple views (not commonly used but useful for debugging)
     */
    public function exists($view) {
        $viewFile = $this->viewPath . '/' . str_replace('.', '/', $view) . '.blade.php';
        return file_exists($viewFile);
    }
}

// Initialize Blade instance
$bladeCache = __DIR__ . '/../cache';
$blade = new BladeEngine(__DIR__ . '/../app/views', $bladeCache);
?>
