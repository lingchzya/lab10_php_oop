<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            include __DIR__ . "/../template/header.php";
            echo "<h2>403 - Anda tidak memiliki hak akses ke halaman ini.</h2>";
            include __DIR__ . "/../template/footer.php";
            exit;
        }
    }
}
?>