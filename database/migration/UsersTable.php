<?php

class UsersTable
{
  public static int $order = 1;
    public static function up(PDO $pdo)
    {
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
          id INT AUTO_INCREMENT PRIMARY KEY,
          uuid VARCHAR(36) NOT NULL UNIQUE,
          name VARCHAR(255) NOT NULL,
          surname VARCHAR(255) NOT NULL,
          email VARCHAR(255) UNIQUE NOT NULL,
          password VARCHAR(255) NOT NULL,
          phone VARCHAR(20),
          location VARCHAR(255),
          is_active BOOLEAN DEFAULT FALSE,
          role ENUM('admin', 'distributeur') DEFAULT 'admin',
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

        $pdo->exec($sql);
        echo "Table users créée avec succès.\n";

        // Vérifier si l'admin existe déjà
        $email = 'admin@gaznow.com';
        $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $check->execute([':email' => $email]);
        $count = $check->fetchColumn();

        if ($count == 0) {
            // Seeder pour l'admin
            $uuid = uniqid('', true);
            $name = 'Super';
            $surname = 'Admin';
            $password = password_hash('admin123', PASSWORD_DEFAULT);
            $is_active = 1;
            $role = 'admin';

            $stmt = $pdo->prepare("
                INSERT INTO users (uuid, name, surname, email, password, is_active, role) 
                VALUES (:uuid, :name, :surname, :email, :password, :is_active, :role)
            ");

            $stmt->execute([
                ':uuid' => $uuid,
                ':name' => $name,
                ':surname' => $surname,
                ':email' => $email,
                ':password' => $password,
                ':is_active' => $is_active,
                ':role' => $role
            ]);

            echo "Admin créé avec succès : $email / mot de passe : admin123\n";
        } else {
            echo "Admin déjà existant, aucun nouvel utilisateur créé.\n";
        }
    }
}
