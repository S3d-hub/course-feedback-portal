<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        $st = Database::get()->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $password, string $role = 'student'): int
    {
        $st = Database::get()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
        $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int)Database::get()->lastInsertId();
    }
}
