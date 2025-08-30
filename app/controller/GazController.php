<?php
require_once __DIR__ . '/../../Model/Gaz.php';

class GazController
{
    private $gazModel;
    public $viewData = [];

    public function __construct()
    {
        $this->gazModel = new Gaz();
    }

    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }

    // Afficher tous les gaz (pour admin)
 

    // Afficher les gaz pour distributeur
public function index()
{
    $userId = $_SESSION['user_id'] ?? null;
    $distributorId = null;

    if ($userId) {
        // Récupérer le distributor lié à l'utilisateur connecté
        $distributorId = $this->gazModel->getDistributorIdByUserId($userId);
    }

    // Récupérer tous les types de gaz
    $allgaz = $this->gazModel->allgaz();

    // Récupérer les gaz du distributeur connecté avec info all_gaz
    $gaz = [];
    if ($distributorId) {
        $gaz = $this->gazModel->allWithTypeByDistributor($distributorId);
    }

    return $this->view("gaz/index_distributeur", compact("gaz", "distributorId","allgaz"));
}



    // Formulaire pour ajouter un gaz
    public function create()
    {
        return $this->view("gaz/create");
    }

    // Enregistrer un gaz
    public function store()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->gazModel->create($_POST);
            header("Location: /gaz/index_distributeur");
            exit;

            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => 'Creation reussi !'
            ];
        }
    }
    public function updateQuantities()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $quantities = $_POST['quantity'] ?? [];
        foreach ($quantities as $gazId => $qty) {
            $this->gazModel->updateQuantity($gazId, $qty);
        }

        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'Quantités mises à jour avec succès !'
        ];

        header('Location: /gaz/index_distributeur');
        exit;
    }
}


   
}
