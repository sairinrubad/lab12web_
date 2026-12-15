<?php
/** Class Auth - autentikasi berbasis session (Praktikum 11). */
class Auth
{
    public static function login(Database $db, string $username, string $password): bool
    {
        $user = $db->findUser($username);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            // password_hash TIDAK disimpan di session
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'nama'     => $user['nama'],
            ];
            return true;
        }
        return false;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
