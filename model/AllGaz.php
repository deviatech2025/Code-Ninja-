<?php

class AllGaz
{

    private $pdo; //il relie boite a bd
    public function __construct() //allume auto le fil
    {
        $dbConfig = require __DIR__ . '/../config/db/db.php'; //take info conexion
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}"; //chaine conexion
        $this->pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']); //etablit conexion
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //gere erreur via pdo
    }
    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM all_gaz");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = count($results);

        return [
            'data' => $results,
            'total' => $total
        ];
    }
  public function create(array $data, array $file)
{
    // Vérifier que le fichier est bien envoyé
    if (empty($file['path']) || $file['path']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Aucun fichier sélectionné ou erreur d'upload.");
    }

    // Validation simple du fichier (type et taille)
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['path']['type'], $allowedMimeTypes)) {
        throw new Exception("Type de fichier non autorisé. Seuls jpg, png et gif sont acceptés.");
    }

    // Déplacer le fichier dans le dossier public
    $uploadDir = __DIR__ . '/public/assets/img/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = uniqid('gaz_') . '_' . basename($file['path']['name']);
    $destination = $uploadDir . $fileName;

    if (!move_uploaded_file($file['path']['tmp_name'], $destination)) {
        throw new Exception("Erreur lors de l'upload du fichier.");
    }

    // Préparer les données pour la BDD
    $stmt = $this->pdo->prepare("
        INSERT INTO all_gaz (name, path, description)
        VALUES (:name, :path, :description)
    ");

    $stmt->execute([
        ':name' => $data['name'],
        ':path' => $fileName,
        ':description' => $data['description'] ?? null
    ]);

    return true;
}


    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM all_gaz WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM all_gaz WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
        UPDATE all_gaz SET
        name=:name,
        path=:path,
        description=:description, 
        updated_at = CURRENT_TIMESTAMP
        WHERE id=:id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':path' => $data['path'],
            ':description' => $data['description'],
        ]);
    }
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM all_gaz");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    public function getDistributorIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM distributors WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $distributor = $stmt->fetch(PDO::FETCH_ASSOC);
        return $distributor['id'] ?? null;
    }
}
