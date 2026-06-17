<?php
require_once __DIR__ . '/../php/db_connect.php';
require_once __DIR__ . '/../php/auth.php';
require_login();


$surah = isset($_GET['surah']) ? (int)$_GET['surah'] : 1;
$stmt = db_prepare("SELECT ayah, arabic, translation, audio_path FROM quran_ayahs WHERE surah = ? ORDER BY ayah ASC");
$stmt->bind_param('i', $surah);
$stmt->execute();
$result = $stmt->get_result();
$ayahs = $result->fetch_all(MYSQLI_ASSOC);


// then render HTML listing arabic + translation + audio controls