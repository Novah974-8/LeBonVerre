<?php

    try {
        $pdo = new PDO("sqlite:" . __DIR__ . "/database.db");

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données.");
    }

    session_start();

?>
