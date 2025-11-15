<?php
require_once "incconfig.php";
session_destroy();
header("Location: authlogin.php");
exit;
