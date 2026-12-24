<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

/**
 * Connexion minimale basée sur la table `users` existante (module Gestion des comptes).
 * Si votre binôme a déjà un login, supprimez ce contrôleur et gardez $_SESSION['user'] = ['id'=>..,'username'=>..,'role_id'=>..].
 */
class AuthController extends Controller
{
    public function login(): void
    {
        $error = '';
        if ($this->isPost()) {
            $this->checkCsrf();
            $login = trim($_POST['login'] ?? '');
            $pass  = (string)($_POST['password'] ?? '');
            $st = Database::get()->prepare("SELECT * FROM users WHERE (email = ? OR username = ?) LIMIT 1");
            $st->execute([$login, $login]);
            $u = $st->fetch();
            if (!$u || !password_verify($pass, $u['password'])) {
                $error = 'Incorrect credentials.';
            } elseif ((int)$u['is_banned'] === 1) {
                $error = 'This account is suspended.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int)$u['id'], 'username' => $u['username'], 'role_id' => (int)$u['role_id']];
                $this->redirect((int)$u['role_id'] === 1 ? self::url('back', 'commercant') : self::url('front', 'boutique'));
            }
        }
        $this->render('auth/login', ['error' => $error], 'front');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        $this->redirect(self::url('front', 'boutique'));
    }
}
