<?php
require 'config.php';

if (isset($_POST['update'])) {
    $users_id = $_POST['users_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE users_id = ?");
    $stmt->execute([$name, $email, $users_id]);
}
?>