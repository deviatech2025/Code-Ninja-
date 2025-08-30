<?php
require_once __DIR__ . '/../../Model/AllGaz.php';
class AllGazController

{
    private $gazModel;
    public $viewData = [];

    public function __construct()
    {
        $this->gazModel = new AllGaz();
    }
    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    public function index()
    {
        $gaz = $this->gazModel->all();
        return $this->view("gaz/index", compact("gaz"));
    }
    public function index_distributeur()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $distributorId = null;

        if ($userId) {
            // Récupérer le distributor lié à l'utilisateur connecté
            $distributorId = $this->gazModel->getDistributorIdByUserId($userId);
        }

        // Récupérer tous les gaz
        $gaz = $this->gazModel->all();

        // Envoyer à la vue à la fois les gaz et le distributor_id
        return $this->view("gaz/index_distributeur", compact("gaz", "distributorId"));
    }



    public function count() {}

    public function create()
    {
        return "gaz/create";
    }
    public function store()
    {
        var_dump('test');
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->gazModel->create($_POST,$_FILES);
                $_SESSION['toast'] = [
                    'type' => 'success',
                    'message' => "Gaz ajouter avec success!"
                ];
            header("Location:/gaz/index");
            exit;
        }
    }
    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->gazModel->delete($id);
            header("Location:/gaz/index");
        }

        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => "Gaz supprimer avec success!"
        ];
        header("location:/gaz/index");
    }


    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            return "404";
        }
        $gaz = $this->gazModel->find($id);
        return $this->view('gaz/edit', compact("gaz"));
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $_POST['id'] ?? null;
            $this->gazModel->update($id, $_POST);

            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => "Gaz modifiee avec success!"
            ];
            header("Location:/gaz/index");
            exit;
        }
    }

    public function visit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            return "404";
        }
        $gaz = $this->gazModel->find($id);
        return $this->view('gaz/visit', compact("gaz"));
    }
}
