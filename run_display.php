<?php
// Simple test helper to simulate a POST and include display.php
$_POST['name'] = "Test User";
$_POST['email'] = "test@example.com";

include 'display.php';
