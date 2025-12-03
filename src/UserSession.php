<?php
namespace PocketSession;

class UserSession
{
    private static $sessionStarted = false;

    /**
     * Start session if not already started
     */
    public static function start(): void
    {
        if (!self::$sessionStarted) {
            // Basic session configuration
            session_set_cookie_params([
                'lifetime' => 900, // 15 minutes
                'path' => '/', // Path for the session cookie
                'domain' => $_SERVER['HTTP_HOST'] ?? '', // Domain for the session cookie
                'secure' => isset($_SERVER['HTTPS']), // Set to true if using HTTPS
                'httponly' => true, // Prevent XSS attacks
                'samesite' => 'Strict' // Prevent CSRF attacks
            ]);
            
            session_start();
            self::$sessionStarted = true;
        }
    }

    /**
     * Set session value
     */
    public static function set(string $key, $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Get session value with optional default
     */
    public static function get(string $key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session key exists
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session key
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Destroy entire session
     */
    public static function destroy(): void
    {
        if (self::$sessionStarted) {
            session_unset();
            session_destroy();
            
            // Remove session cookie
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'], // Path for the session cookie
                $params['domain'], // Domain for the session cookie
                $params['secure'], // Set to true if using HTTPS
                $params['httponly'] // Prevent XSS attacks
            );
            
            self::$sessionStarted = false;
        }
    }

    /**
     * Regenerate session ID (security)
     */
    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true); // Regenerate session ID
    }
}