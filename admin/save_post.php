<?php
session_start();
include '../includes/auth_check.php';
include '../config/db.php';

$title = $_POST['title'];
$content = $_POST['content'];
$status = $_POST['status'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO posts (title, content, status, user_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $content, $status, $user_id);
$stmt->execute();

header('Location: dashboard.php');
exit;
