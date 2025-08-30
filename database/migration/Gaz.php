<?php
class Gaz
{
     public static int $order = 4;
    public static function up(PDO $pdo)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS gaz (
                id INT AUTO_INCREMENT PRIMARY KEY,
                distributor_id INT NOT NULL,
                all_gaz_id INT NOT NULL,
                quantity INTEGER(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_gaz_distributor
                    FOREIGN KEY (distributor_id) REFERENCES distributors(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE,
                CONSTRAINT fk_gaz_allgaz
                    FOREIGN KEY (all_gaz_id) REFERENCES all_gaz(id)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

        $pdo->query($sql);
        echo "Table Gaz créée avec succès.\n";
    }
}

