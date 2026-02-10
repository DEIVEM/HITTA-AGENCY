<?php
require_once __DIR__ . '/../config/config.php';

$id = (int) $_GET['id'];

$rider = $conn->query("
  SELECT * FROM riders WHERE id=$id
")->fetch_assoc();
?>

<h2><?=$rider['full_name']?></h2>

<ul>
  <li>Email: <?=$rider['email']?></li>
  <li>Phone: <?=$rider['phone']?></li>
</ul>

<h3>Documents</h3>
<ul>
  <li><a target="_blank" href="../uploads/<?=$rider['id_doc']?>">ID Document</a></li>
  <li><a target="_blank" href="../uploads/<?=$rider['passport_photo']?>">Passport Photo</a></li>
  <li><a target="_blank" href="../uploads/<?=$rider['driving_license']?>">Driving License</a></li>
  <li><a target="_blank" href="../uploads/<?=$rider['cv']?>">CV</a></li>
  <li><a target="_blank" href="../uploads/<?=$rider['good_conduct']?>">Good Conduct</a></li>
</ul>
