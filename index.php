<?php
// Si alguien entra en la carpeta sin indicar archivo, Apache abre index.php y este lo manda al login
header('Location: login.php');
exit;
