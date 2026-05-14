<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
// Include the existing conformation.html content
include 'conformation.html';
?>