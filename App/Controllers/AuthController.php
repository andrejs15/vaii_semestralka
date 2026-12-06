<?php

namespace App\Controllers;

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
        $logged = null;

        if ($request->hasValue('submit')) {
            $logged = $this->app->getAuthenticator()->login(
                $request->value('username'),
                $request->value('password')
            );

            if ($logged) {
                return $this->redirect($this->url('home.index'));
            }
        }

        $message = $logged === false ? 'Bad username or password' : null;
        return $this->html(compact('message'));
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }

    public function register(Request $request): Response
    {
        return $this->html();
    }

    public function storeRegister(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('auth.register'));
        }

        $username = trim((string)$request->value('username'));
        $name = trim((string)$request->value('name'));
        $password = (string)$request->value('password');
        $passwordConfirmation = (string)$request->value('passwordConfirmation');

        if (
            $username === '' ||
            $name === '' ||
            $password === '' ||
            $passwordConfirmation === ''
        ) {
            return $this->html(
                ['message' => 'Všetky polia sú povinné.'],
                'register'
            );
        }

        if ($password !== $passwordConfirmation) {
            return $this->html(
                ['message' => 'Heslá sa nezhodujú.'],
                'register'
            );
        }

        $existingUsers = User::getAll(
            'username = ?',
            [$username],
            null,
            1
        );

        if (count($existingUsers) > 0) {
            return $this->html(
                ['message' => 'Používateľ s týmto menom už existuje.'],
                'register'
            );
        }

        $user = new User();
        $user->username = $username;
        $user->name = $name;
        $user->role = 'user';
        $user->passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $user->save();

        return $this->redirect($this->url('auth.login'));
    }
}
