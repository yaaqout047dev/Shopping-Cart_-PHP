<?php 

session_start();

session_unset();  
session_destroy();

    header("Location: /task-8/index.php");
    exit;