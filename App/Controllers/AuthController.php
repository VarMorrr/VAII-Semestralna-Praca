<?php

namespace App\Controllers;

use App\Auth\UserIdentity;
use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('monster.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $password = (string)$request->post('password');
            if ($this->app->getAuthenticator()->login($username, $password)) {
                return $this->redirect($this->url('monster.index'));
            }
            $message = 'Bad username or password';
        }

        return $this->html(['message' => $message]);
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('monster.index'));
        }

        $errors = [];
        $username = '';
        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $password = (string)$request->post('password');
            $confirm = (string)$request->post('passwordConfirm');
            $errors = $this->validateRegistration($username, $password, $confirm);

            if (count($errors) === 0) {
                $user = new User();
                $user->username = $username;
                $user->passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $user->role = UserIdentity::ROLE_USER;
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('monster.index'));
            }
        }

        return $this->html(['errors' => $errors, 'username' => $username]);
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    private function validateRegistration(string $username, string $password, string $confirm): array
    {
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
            $errors[] = 'Username must have 3-50 characters: letters, digits or underscore.';
        } elseif (User::findByUsername($username) !== null) {
            $errors[] = 'This username is already taken.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must have at least 6 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        return $errors;
    }
}
