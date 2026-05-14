<?php
session_start();

class Auth {
    public static function login($email, $password) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user->mot_de_passe)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_role'] = $user->role;
            $_SESSION['user_nom'] = $user->nom;
            $_SESSION['user_prenom'] = $user->prenom;
            return true;
        }
        return false;
    }

    public static function logout() {
        session_destroy();
        header("Location: login.php");
        exit();
    }

    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
    }

    public static function checkAdmin() {
        self::check();
        if ($_SESSION['user_role'] !== 'admin') {
            header("Location: index.php");
            exit();
        }
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }
}
