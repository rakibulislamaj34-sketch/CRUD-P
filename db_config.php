<?php
$db = new mysqli("localhost", "root", "", "exam1");

if ($db->connect_error) {
    die("Connection Failed: " . $db->connect_error);
}
?>