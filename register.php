<?php
require_once 'includes/config.php';
// Register is now handled on index.php login page
// But support direct ?ref= links
$ref = $_GET['ref']??'';
header('Location: '.BASE_URL.'/index.php'.($ref?'?ref='.urlencode($ref):'')); exit;
