<?php
require_once '../config/db.php';
session_destroy();
header('Location: /phoneshop2/admin/login.php');
exit();
