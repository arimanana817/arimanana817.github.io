<?php
    require_once 'database.php';
    $NbrReservation = $pdo->query("SELECT COUNT(*) as count FROM bookings")->fetch()['count'];
    $NbrAgents = $pdo->query("SELECT COUNT(*) as count FROM agents")->fetch()['count'];
    $NbrUsers = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
    $NbrServices = $pdo->query("SELECT COUNT(*) as count FROM services")->fetch()['count'];
?>