<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    UPDATE users SET 
    first_name = ?, 
    surname = ?, 
    phone = ?, 
    email = ?, 
    address = ?, 
    postcode = ?, 
    loyalty = ?
    WHERE id = ?
");

$stmt->execute([
    $_POST['first_name'],
    $_POST['surname'],
    $_POST['phone'],
    $_POST['email'],
    $_POST['address'],
    $_POST['postcode'],
    isset($_POST['loyalty']) ? 1 : 0,
    $user_id
]);

header("Location: user_account.php");