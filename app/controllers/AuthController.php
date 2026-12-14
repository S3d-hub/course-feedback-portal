<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (current_user()) {
            $this->redirect('feedback/index');
        }
        $errors = [];
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $email = trim($_POST['email'] ?? '');
            $user = User::findByEmail($email);
            if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']];
                flash('success', 'Welcome back, ' . $user['name'] . '!');
                $this->redirect('feedback/index');
            }
            $errors['login'] = 'Incorrect email or password.';
        }
        $this->render('auth/login', ['title' => 'Log in', 'errors' => $errors, 'email' => $email]);
    }

    public function register(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $old = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
            $errors = Validator::registration($_POST);
            if (!$errors && User::findByEmail($old['email'])) {
                $errors['email'] = 'An account with this email already exists.';
            }
            if (!$errors) {
                User::create($old['name'], $old['email'], $_POST['password']);
                flash('success', 'Account created. You can log in now.');
                $this->redirect('auth/login');
            }
        }
        $this->render('auth/register', ['title' => 'Register', 'errors' => $errors, 'old' => $old]);
    }

    public function logout(): void
    {
        $this->requirePost();
        $_SESSION = [];
        session_destroy();
        session_start();
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        flash('success', 'You have been logged out.');
        $this->redirect('auth/login');
    }
}
