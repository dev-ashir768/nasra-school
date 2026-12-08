<?php

class Auth
{
    private const SESSION_KEY = 'admin_user';

    public static function attempt(string $email, string $password): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, name, email, password FROM admins WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($password, $row['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = [
            'id'    => (int) $row['id'],
            'name'  => $row['name'],
            'email' => $row['email'],
        ];

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]['id']);
    }

    public static function user(): ?array
    {
        return self::check() ? $_SESSION[self::SESSION_KEY] : null;
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            redirect('admin/login');
        }
    }
}