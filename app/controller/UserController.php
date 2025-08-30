<?php
require_once __DIR__ . '/../../Model/User.php';
class UserController

{
    private $userModel;
    public $viewData = [];

    public function __construct()
    {
        $this->userModel = new User();
    }
    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    public function index()
    {
        $users = $this->userModel->all();
        return $this->view("users/index", compact("users"));
    }
    public function create()
    {
        return "users/create";
    }
    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->userModel->create($_POST);
              $_SESSION['toast'] = [
                'type' => 'success',
                'message' => "Utilisateur ajouter avec succès !"
            ];
            header("Location:/users/index");
            exit;
        }
    }
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->userModel->delete($id);
            header("Location:/users/index");
        }

        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'Utilisateur supprime avec succès !'
        ];
        header("location:/users/index");
    }

    public function profil()
    {
         $userId = $_SESSION['user']['id'] ?? null;
        $user = $this->userModel->find($userId);
        return $this->view('users/profil', compact("user","userId"));
    }

    public function profil_user()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            return "404";
        }
        $user = $this->userModel->find($id);
        return $this->view('users/profil', compact("user"));
    }

    public function update()
    {
        if($_SERVER["REQUEST_METHOD"]==="POST")
        {
            $id=$_POST['id'] ?? null;
            $this->userModel->update($id, $_POST);
                $_SESSION['toast'] = [
                    'type' => 'success',
                    'message' => "Information Modifier avec success !"
                ];
            header("Location:/users/index");
            exit;
        }


    }

}
