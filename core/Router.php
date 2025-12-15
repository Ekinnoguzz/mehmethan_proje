<?php
/**
 * Router Class
 * Handles URL Routing and Request Management
 */

class Router {
    private $routes = [];
    private $notFoundCallback;

    /**
     * Add a GET route
     */
    public function get($path, $callback) {
        $this->addRoute('GET', $path, $callback);
    }

    /**
     * Add a POST route
     */
    public function post($path, $callback) {
        $this->addRoute('POST', $path, $callback);
    }

    /**
     * Add a route with any method
     */
    private function addRoute($method, $path, $callback) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'callback' => $callback
        ];
    }

    /**
     * Set 404 Not Found handler
     */
    public function notFound($callback) {
        $this->notFoundCallback = $callback;
    }

    /**
     * Dispatch the request
     */
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];
        
        // Remove query string and base path
        $requestUri = strtok($requestUri, '?');
        $requestUri = $this->removeBasePath($requestUri);
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod) {
                $pattern = $this->convertPathToRegex($route['path']);
                
                if (preg_match($pattern, $requestUri, $matches)) {
                    array_shift($matches); // Remove full match
                    
                    // Extract named parameters
                    $params = $this->extractParams($route['path'], $matches);
                    
                    // Call the callback with parameters
                    return call_user_func_array($route['callback'], array_values($params));
                }
            }
        }
        
        // No route matched, call 404 handler
        if ($this->notFoundCallback) {
            return call_user_func($this->notFoundCallback);
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }

    /**
     * Convert route path to regex pattern
     */
    private function convertPathToRegex($path) {
        // Escape forward slashes
        $pattern = str_replace('/', '\/', $path);
        
        // Convert :param to named capture groups
        $pattern = preg_replace('/\:([a-zA-Z0-9_]+)/', '([a-zA-Z0-9_-]+)', $pattern);
        
        return '/^' . $pattern . '$/';
    }

    /**
     * Extract parameters from path
     */
    private function extractParams($path, $matches) {
        $params = [];
        preg_match_all('/\:([a-zA-Z0-9_]+)/', $path, $paramNames);
        
        if (!empty($paramNames[1])) {
            foreach ($paramNames[1] as $index => $name) {
                $params[$name] = $matches[$index] ?? null;
            }
        }
        
        return $params;
    }

    /**
     * Remove base path from URI
     */
    private function removeBasePath($uri) {
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/') {
            $uri = str_replace($scriptName, '', $uri);
        }
        return $uri === '' ? '/' : $uri;
    }

    /**
     * Redirect to a URL
     */
    public static function redirect($url, $statusCode = 302) {
        header("Location: $url", true, $statusCode);
        exit();
    }

    /**
     * Get current URL path
     */
    public static function getCurrentPath() {
        return strtok($_SERVER['REQUEST_URI'], '?');
    }

    /**
     * Get query parameter
     */
    public static function getParam($key, $default = null) {
        return $_GET[$key] ?? $default;
    }

    /**
     * Get POST data
     */
    public static function getPostData($key, $default = null) {
        return $_POST[$key] ?? $default;
    }
}
