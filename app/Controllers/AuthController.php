<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private User $users) {}

    public function register(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /', true, 303);
            exit;
        }

        $errors = [];
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function store(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /', true, 303);
            exit;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
        $errors = [];

        if ($name === '' || mb_strlen($name) > 80) {
            $errors[] = 'Имя обязательно и должно быть не длиннее 80 символов.';
        }
        if (mb_strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный адрес электронной почты.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен содержать не менее 8 символов.';
        } elseif (strlen($password) > 72) {
            $errors[] = 'Пароль не должен превышать 72 байта.';
        }
        if ($password !== $passwordConfirmation) {
            $errors[] = 'Пароли не совпадают.';
        }
        if (!$errors && $this->users->emailExists($email)) {
            $errors[] = 'Пользователь с такой электронной почтой уже зарегистрирован.';
        }

        if ($errors) {
            require __DIR__ . '/../Views/auth/register.php';
            return;
        }

        try {
            $userId = $this->users->create($name, $email, $password);
        } catch (PDOException $exception) {
            // Уникальный индекс email также защищает от одновременной повторной регистрации.
            $errors[] = 'Не удалось создать аккаунт. Проверьте электронную почту и попробуйте снова.';
            require __DIR__ . '/../Views/auth/register.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
        ];

        header('Location: /', true, 303);
        exit;
    }

    public function login(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /', true, 303);
            exit;
        }

        $errors = [];
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function authenticate(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /', true, 303);
            exit;
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? $this->users->findByEmail($email) : null;
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Неверная электронная почта или пароль.';
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        header('Location: /', true, 303);
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: /', true, 303);
        exit;
    }
}
