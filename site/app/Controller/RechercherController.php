<?php
require_once __DIR__ . '/../Model/AllGaz.php';
require_once __DIR__ . '/../Model/Distributor.php';

class RechercherController
{

    private $gazModel;
    private $distributorModel;
    public $viewData = [];

    public function __construct()
    {
        $this->gazModel = new AllGaz();
        $this->distributorModel = new Distributor();
    }
    protected function view($viewName, $data = [])
    {
        $this->viewData = $data;
        return $viewName;
    }
    public function index()
    {
        $gaz = $this->gazModel->all();
        return $this->view("rechercher", compact("gaz"));
    }

public function search()
{
    header('Content-Type: application/json'); // <- important

    $allGazId = $_POST['all_gaz_id'] ?? null;
    $location = $_POST['location'] ?? null;

    if (!$allGazId || !$location) {
        echo json_encode(['success' => false, 'message' => 'Gaz ou localisation manquante']);
        exit; // <- arrêter l'exécution
    }

    [$lat, $lng] = explode(',', $location);

    $distributor = $this->distributorModel->findNearestDistributor($allGazId, $lat, $lng, 5);

    if ($distributor) {
        echo json_encode(['success' => true, 'distributor' => $distributor]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun distributeur disponible dans un rayon de 5 km.']);
    }

    exit; // <- s'assurer que rien d'autre n'est envoyé
}

}
