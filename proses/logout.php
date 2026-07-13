<?php
require_once __DIR__ . '/../includes/init.php';
unset($_SESSION['user']);
unset($_SESSION['draft']);
redirect('../index.php');
