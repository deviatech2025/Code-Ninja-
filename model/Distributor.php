<?php

class Distributor
{
    private $pdo;

    public function __construct()
    {
        $dbConfig = require __DIR__ . '/../config/db/db.php';
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
        $this->pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Récupérer tous les distributeurs
    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM distributors");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Créer un distributeur
    public function create($data)
    {
        $location = null;
        if (!empty($data['location']) && strpos($data['location'], ',') !== false) {
            $location = $data['location'];
        }

        $stmt = $this->pdo->prepare("
        INSERT INTO distributors (name, user_id, location, phone)
        VALUES (:name, :user_id, :location, :phone)
    ");

        return $stmt->execute([
            ':name' => $data['name'] ?? '',
            ':user_id' => $data['user_id'] ?? 0,
            ':location' => $location,
            ':phone' => $data['phone'] ?? '',
        ]);
    }


    // Trouver un distributeur par ID
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM distributors WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Supprimer un distributeur
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM distributors WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Mettre à jour un distributeur
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE distributors SET
            name = :name,
            user_id = :user_id,
            location = :location,
            phone = :phone,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':user_id' => $data['user_id'],
            ':location' => $data['location'] ?? null,
            ':phone' => $data['phone'] ?? null,
        ]);
    }

    // Récupérer le distributeur par user_id
    public function getByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM distributors WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
