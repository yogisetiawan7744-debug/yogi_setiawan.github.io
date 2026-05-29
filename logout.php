<?php
/**
 * Logout — Hapus session dan redirect ke halaman login
 */
require_once 'config.php';
require_once 'classes/Auth.php';

session_start();

$auth = new Auth();
$auth->logout();

header('Location: index.php');
exit;
