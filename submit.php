<?php
function esc($v){ return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }

$errors = [];
$required = ['first_name','last_name','email','phone','position'];

// Validate text fields
foreach ($required as $r) {
    if (empty($_POST[$r])) {
        $errors[] = ucfirst(str_replace('_',' ',$r)) . " is required.";
    }
}

// Validate resume upload
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== 0) {
    $errors[] = "Resume upload is required.";
} else {
    $allowed = ['pdf','doc','docx'];
    $filename = $_FILES['resume']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $errors[] = "Resume must be PDF, DOC, or DOCX.";
    }

    if ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
        $errors[] = "Resume file size must be under 5MB.";
    }
}

if (!empty($errors)) {
    echo "<h2>Errors:</h2><ul>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul><a href='index.html'>Go Back</a>";
    exit;
}

// Save uploaded resume
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

$resume_name = time() . "_" . basename($_FILES['resume']['name']);
$target_path = $upload_dir . $resume_name;

move_uploaded_file($_FILES['resume']['tmp_name'], $target_path);

// Collect user data
$data = [];
foreach ($_POST as $k => $v) $data[$k] = esc($v);
?>

<!DOCTYPE html>
<html>
<head>
<title>Application Submitted</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<div class="card" style="max-width:700px;margin:auto;">

<h1>Application Preview</h1>

<p><strong>Name:</strong> <?= $data['first_name']." ".$data['last_name'] ?></p>
<p><strong>Email:</strong> <?= $data['email'] ?></p>
<p><strong>Phone:</strong> <?= $data['phone'] ?></p>
<p><strong>Address:</strong> <?= $data['address'] ?: "Not Provided" ?></p>
<p><strong>Position:</strong> <?= $data['position'] ?></p>
<p><strong>Education:</strong> <?= $data['education'] ?: "Not Provided" ?></p>
<p><strong>Experience:</strong><br><?= nl2br($data['experience'] ?: "Not Provided") ?></p>
<p><strong>Skills:</strong> <?= $data['skills'] ?: "Not Provided" ?></p>

<p><strong>Resume:</strong>  
    <a download href="<?= $target_path ?>">Download Resume</a></p>

<br>
<a href="index.html">
<button>Submit Another</button>
</a>

</div>
</body>
</html>