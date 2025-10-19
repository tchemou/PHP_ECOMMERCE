<?php
class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        if (isLoggedIn()) {
            redirect(isAdmin() ? 'admin/dashboard/index' : 'home/index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->authenticate($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                redirect($user['role'] === 'admin' ? 'admin/dashboard/index' : 'home/index');
                return;
            } else {
                $_SESSION['error_message'] = 'Email ou mot de passe incorrect';
            }
        }

        $data = ['title' => 'Connexion'];
        $this->view('auth/login', $data);
    }

    public function register() {
        if (isLoggedIn()) {
            redirect('home/index');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $phone = sanitize($_POST['phone'] ?? '');

            $errors = [];

            if (empty($name)) {
                $errors[] = 'Le nom est requis';
            }

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email invalide';
            }

            if ($this->userModel->emailExists($email)) {
                $errors[] = 'Cet email est déjà utilisé';
            }

            if (strlen($password) < 6) {
                $errors[] = 'Le mot de passe doit contenir au moins 6 caractères';
            }

            if ($password !== $confirmPassword) {
                $errors[] = 'Les mots de passe ne correspondent pas';
            }

            if (empty($errors)) {
                $userData = [
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'phone' => $phone,
                    'role' => 'client'
                ];

                if ($this->userModel->create($userData)) {
                    $_SESSION['success_message'] = 'Compte créé avec succès';
                    redirect('auth/login');
                    return;
                } else {
                    $errors[] = 'Erreur lors de la création du compte';
                }
            }

            $_SESSION['error_message'] = implode('<br>', $errors);
        }

        $data = ['title' => 'Inscription'];
        $this->view('auth/register', $data);
    }

    public function logout() {
        session_destroy();
        redirect('home/index');
    }

    private function view($view, $data = []) {
        extract($data);
        require_once APP_PATH . 'views/' . $view . '.php';
    }
}
