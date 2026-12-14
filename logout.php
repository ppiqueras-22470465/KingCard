<?php
require 'sesion.php';
session_destroy();
header('Location: login.php');
exit;
