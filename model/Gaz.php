<?php

class Gaz
{
    private $pdo;

    public function __construct()
    {
        $dbConfig = require __DIR__ . '/../config/db/db.php';
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
        $this->pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function allgaz()
    {
        $stmt = $this->pdo->query("SELECT * FROM all_gaz");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // public function allWithTypeByDistributor($distributorId)
    // {
    //     $stmt = $this->pdo->prepare("
    //         SELECT g.*, ag.name as gaz_type_name, ag.path as gaz_image
    //         FROM gaz g
    //         JOIN all_gaz ag ON g.all_gaz_id = ag.id
    //         WHERE g.distributor_id = :distributor_id
    //     ");
    //     $stmt->execute([':distributor_id' => $distributorId]);
    //     return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    public function getDistributorIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM distributors WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $distributor = $stmt->fetch(PDO::FETCH_ASSOC);
        return $distributor['id'] ?? null;
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO gaz (distributor_id, all_gaz_id, quantity)
            VALUES (:distributor_id, :all_gaz_id, :quantity)
        ");
        return $stmt->execute([
            ':distributor_id' => $data['distributor_id'],
            ':all_gaz_id' => $data['all_gaz_id'],
            ':quantity' => $data['quantity'] ?? 0,
        ]);
    }
    public function allWithTypeByDistributor($distributorId)
    {
        $stmt = $this->pdo->prepare("
            SELECT g.*, ag.name as gaz_type_name, ag.path as gaz_image
            FROM gaz g
            JOIN all_gaz ag ON g.all_gaz_id = ag.id
            WHERE g.distributor_id = :distributor_id
        ");
        $stmt->execute([':distributor_id' => $distributorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateQuantity($id, $quantity)
    {
        $stmt = $this->pdo->prepare("
            UPDATE gaz SET quantity = :quantity, updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':quantity' => $quantity
        ]);
    }
}

