<?php
session_start();
require_once 'includes/functions.php';

header('Location: ' . (sudahLogin() ? 'dashboard.php' : 'login.php'));
exit;
