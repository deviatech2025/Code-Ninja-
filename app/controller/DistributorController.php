<?php
require_once __DIR__ . '/../../Model/Distributor.php';
class DistributorController

{
    private $distributorModel;
    public $viewData = [];

    public function __construct()
    {
        $this->distributorModel = new Distributor();
    }
    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->distributorModel->create($_POST);
            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => "Distributeur ajouter avec success !"
            ];
            header("Location:/users/profil");
            exit;
        }
    }
    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $_POST['id'] ?? null;
            $this->distributorModel->update($id, $_POST);
            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => "Distributeur Modifier avec success !"
            ];
            header("Location:/users/profil");
            exit;
        }
    }
}
