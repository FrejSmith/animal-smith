<?php
require __DIR__ . '/api/config.php';

session_unset();
session_destroy();

header('Location: index.php');
exit;
