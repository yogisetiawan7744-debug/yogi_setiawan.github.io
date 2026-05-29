<?php
/**
 * Guard – pastikan pengguna sudah login.
 * Sertakan file ini di awal setiap halaman yang memerlukan autentikasi.
 */
if (!isset($_SESSION[SESSION_KEY]) || empty($_SESSION[SESSION_KEY])) {
    header('Location: index.php');
    exit;
}
