<!--Tiene como fin redirigir a la página de login, ya que si alguien entra sin poner nada el Apache va a buscar el archivo index y este lo redirige al login-->
<?php
header('Location: login.php');
exit;
?>