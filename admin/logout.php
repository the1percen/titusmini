<?php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);

   session_start();
   unset($_SESSION['Aname']);
   unset($_SESSION['Apass']);
   unset($_SESSION['Aid']);
   unset($_SESSION['Aaccess']);
   echo '<script>window.location="index.php"</script>';


?>