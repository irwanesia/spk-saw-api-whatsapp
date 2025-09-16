<?php
session_start();
unset($_SESSION['sesinvent_id']);
unset($_SESSION['sesinvent_user']);
unset($_SESSION['sesinvent_nama']);
unset($_SESSION['sesinvent_tipe']);
header("location:login.php");
?>