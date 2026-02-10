<?php
require_once __DIR__ . '/../config/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: rider_register.php");
    exit;
}

/* ================= REQUIRED FIELDS ================= */
$requiredFields = [
    'full_name',
    'email',
    'phone',
    'residence',
    'password',
    'confirm_password'
];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        die("All fields are required.");
    }
}

if (!isset($_POST['terms'])) {
    die("You must agree to the Terms & Conditions.");
}

/* ================= PASSWORD CHECK ================= */
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

if ($password !== $confirm) {
    die("Passwords do not match.");
}


if (strlen($_POST['password']) < 8) {
    die("Password must be at least 8 characters.");
}

/* ================= FILE UPLOAD ================= */
function uploadFile($key, $folder) {
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] !== UPLOAD_ERR_OK) {
        die("All documents are required.");
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','pdf','doc','docx'];

    if (!in_array($ext, $allowed)) {
        die("Invalid file type uploaded.");
    }

    $filename = uniqid($key.'_') . '.' . $ext;
    move_uploaded_file($_FILES[$key]['tmp_name'], $folder.'/'.$filename);

    return $filename;
}

$uploadDir = __DIR__ . '/../uploads/riders';

$id_doc          = uploadFile('id_doc', $uploadDir);
$passport_photo  = uploadFile('passport_photo', $uploadDir);
$driving_license = uploadFile('driving_license', $uploadDir);
$cv              = uploadFile('cv', $uploadDir);
$good_conduct    = uploadFile('good_conduct', $uploadDir);

/* ================= CLEAN INPUT ================= */
$full_name = trim($_POST['full_name']);
$email     = trim($_POST['email']);
$phone     = trim($_POST['phone']);
$residence = trim($_POST['residence']);
$hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

/* ================= DUPLICATE EMAIL ================= */
$stmt = $conn->prepare("SELECT id FROM riders WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Email already registered.");
}

/* ================= INSERT RIDER ================= */
$stmt = $conn->prepare("
  INSERT INTO riders (
    full_name,
    email,
    phone,
    residence,
    password,
    status,
    id_doc,
    passport_photo,
    driving_license,
    cv,
    good_conduct,
    terms_accepted,
    terms_accepted_at
  )
  VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, 1, NOW())
");


$stmt->bind_param(
    "ssssssssss",
    $full_name,
    $email,
    $phone,
    $residence,
    $hashed_password,
    $id_doc,
    $passport_photo,
    $driving_license,
    $cv,
    $good_conduct
);



if (!$stmt->execute()) {
    die("Registration failed. Please try again.");
}

/* ================= REDIRECT ================= */
header("Location: ../index.php?registered=rider");
exit;
