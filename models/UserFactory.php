<?php
require_once __DIR__ . '/User.php';

class UserFactory {
    public static function createUser(string $username, string $password): IUser {
        return new User($username, $password);
    }
}
?>