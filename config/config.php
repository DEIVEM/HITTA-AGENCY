<?php
$conn = new mysqli("localhost", "root", "", "hitta_delivery");

if ($conn->connect_error) {
    die("DB Connection failed");
}
