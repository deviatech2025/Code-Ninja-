<?php

class Distributor
{
    private $pdo;

    public function __construct()
    {
        $dbConfig = require __DIR__ . '/../../config/db/db.php';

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


    // Récupérer tous les distributeurs qui ont du stock pour un all_gaz
    public function findNearestDistributor($allGazId, $userLat, $userLng, $radiusKm = 5)
    {
        $stmt = $this->pdo->prepare("
            SELECT d.id, d.name, d.phone, d.location, g.quantity
            FROM distributors d
            JOIN gaz g ON g.distributor_id = d.id
            WHERE g.all_gaz_id = :all_gaz_id AND g.quantity > 0
        ");
        $stmt->execute(['all_gaz_id' => $allGazId]);
        $distributors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $closest = null;
        foreach ($distributors as $d) {
            if (!$d['location']) continue;
            [$lat, $lng] = explode(',', $d['location']);
            $distance = $this->haversine($userLat, $userLng, $lat, $lng);
            if ($distance <= $radiusKm) {
                if ($closest === null || $distance < $closest['distance']) {
                    $d['distance'] = $distance;
                    $closest = $d;
                }
            }
        }

        return $closest; // null si aucun distributeur dans le rayon
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) ** 2 +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) ** 2;

        return $earthRadius * (2 * atan2(sqrt($a), sqrt(1-$a)));
    }

}
