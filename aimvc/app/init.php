<?php
    // load core classes
    require_once("core/App.php");
    require_once("core/Controller.php");

    // load configuration file
    require_once('config/config.php');

    // load database helper
    require_once('core/Database.php');
    require_once('core/Mailer.php');

    // start session
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>
