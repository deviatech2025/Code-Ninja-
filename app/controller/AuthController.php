<?php
require_once __DIR__ . '/../../Model/User.php';

class AuthController
{
    private $userModel;
    public $viewData = [];

    public function __construct()
    {
        // Démarrer la session si pas déjà fait
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    // Affiche le formulaire de login (GET)
    public function index()
    {
        return $this->view("login");
    }

    // Traite la connexion (POST)
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_surname'] = $user['surname'];
                $_SESSION['user'] = $user;

                $_SESSION['toast'] = [
                    'type' => 'success',
                    'message' => "Bienvenue " . htmlspecialchars($user['name']) . " !"
                ];

                // Redirection selon le rôle
                if ($user['role'] === 'admin') {
                    header("Location: /");
                } elseif ($user['role'] === 'distributeur') {
                    header("Location: /gaz/index_distributeur");
                } else {
                    // Rôle non reconnu, rediriger vers login
                    header("Location: /login");
                }

                exit;
            } else {
                // Connexion échouée
                $_SESSION['toast'] = [
                    'type' => 'error',
                    'message' => "Email ou mot de passe incorrect !"
                ];
                header("Location: /login");
                exit;
            }
        }

        header("Location: /login");
        exit;
    }



    // Déconnexion
    public function logout()
    {
        session_destroy();
        header("Location: /login");
        exit;
    }
}
