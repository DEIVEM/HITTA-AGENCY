<?php
require_once __DIR__ . '/../config/config.php';

$id = (int) $_GET['id'];

$client = $conn->query("
  SELECT * FROM clients WHERE id=$id
")->fetch_assoc();
?>

<h2><?=$client['full_name']?></h2>

<ul>
  <li>Email: <?=$client['email']?></li>
  <li>Phone: <?=$client['phone']?></li>
  <li>Residence: <?=$client['residence']?></li>
  <li>Business Address: <?=$client['business_address']?></li>
  <li>Description: <?=$client['business_description']?></li>
</ul>
