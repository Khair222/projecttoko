<?php
session_start();

// hapus session user
unset($_SESSION["username"]);

header("Location:index.php");
