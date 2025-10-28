<?php

interface IUser {
    public function getUsername(): string;
    public function getPassword(): string;
    public function setUsername(string $username): void;
    public function setPassword(string $password): void;
    public function save(): bool;
    public function authenticate(string $password): bool;
}
?>