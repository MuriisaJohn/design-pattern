<?php

class Security {
    public static function sanitizeInput(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)));
    }
    
    public static function validateUsername(string $username): bool {
        return strlen($username) >= 3 && preg_match('/^[a-zA-Z0-9_]+$/', $username);
    }
    
    public static function validatePassword(string $password): bool {
        // Password must be at least 8 characters long and contain at least one number and one letter
        return strlen($password) >= 8 && 
               preg_match('/[A-Za-z]/', $password) && 
               preg_match('/[0-9]/', $password);
    }
}
?>