<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\ModelFactory;

final class AuthController
{
    public function __construct(private \PDO $pdo) {}

    public function showLogin(): void
    {
        Auth::requireGuest();
        render('auth/login', ['pageTitle' => 'Entrar']);
    }

    public function login(): void
    {
        verify_csrf();
        Auth::requireGuest();

        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $userModel = ModelFactory::create('user', $this->pdo);
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'E-mail ou senha inválidos.');
            redirect('/login');
        }

        Auth::login($user);
        redirect('/dashboard');
    }

    public function showRegister(): void
    {
        Auth::requireGuest();
        render('auth/register', ['pageTitle' => 'Criar conta']);
    }

    public function register(): void
    {
        verify_csrf();
        Auth::requireGuest();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '' || mb_strlen($name) < 2) {
            flash('error', 'Informe seu nome (pelo menos 2 caracteres).');
            redirect('/register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Informe um e-mail válido.');
            redirect('/register');
        }
        if (strlen($password) < 8) {
            flash('error', 'A senha deve ter pelo menos 8 caracteres.');
            redirect('/register');
        }
        if ($password !== $confirmation) {
            flash('error', 'As senhas não coincidem.');
            redirect('/register');
        }

        $userModel = ModelFactory::create('user', $this->pdo);
        if ($userModel->findByEmail($email)) {
            flash('error', 'Este e-mail já está cadastrado.');
            redirect('/register');
        }

        try {
            $userModel->create($name, $email, $password);
            $user = $userModel->findByEmail($email);
            Auth::login($user);
            flash('success', 'Conta criada com sucesso. Bem-vindo(a)!');
            redirect('/dashboard');
        } catch (\PDOException $exception) {
            flash('error', 'Não foi possível criar a conta. Tente novamente.');
            redirect('/register');
        }
    }

    public function logout(): void
    {
        verify_csrf();
        Auth::logout();
        redirect('/login');
    }
}
