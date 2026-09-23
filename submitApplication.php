<?php

require __DIR__ . '/config/language.php';
require __DIR__ . '/config/db_connection.php';

$uploadDir = __DIR__ . "/assets/uploads";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname   = trim($_POST["fullname"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $phone      = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");

    $photoPath = "";
    $transcriptPath = "";

    
    if (!empty($_FILES["NID"]["name"])) {

        $photoName = time() . "_" . basename($_FILES["NID"]["name"]);

        $photoFile = $uploadDir . "/" . $photoName;

        if (move_uploaded_file($_FILES["NID"]["tmp_name"], $photoFile)) {
            $photoPath = "assets/uploads/" . $photoName;
        }
    }

    
    if (!empty($_FILES["transcript"]["name"])) {

        $transcriptName = time() . "_" . basename($_FILES["transcript"]["name"]);

        $transcriptFile = $uploadDir . "/" . $transcriptName;

        if (move_uploaded_file($_FILES["transcript"]["tmp_name"], $transcriptFile)) {
            $transcriptPath = "assets/uploads/" . $transcriptName;
        }
    }

    try {

        $sql = "INSERT INTO applications
                (fullname, phone, email, department, photo, transcript)
                VALUES
                (:fullname, :phone, :email, :department, :photo, :transcript)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':fullname'   => $fullname,
            ':phone'      => $phone,
            ':email'      => $email,
            ':department' => $department,
            ':photo'      => $photoPath,
            ':transcript' => $transcriptPath
        ]);

        header("Location: apply.php?success=1");
        exit;

    } catch (PDOException $e) {
  header("Location: apply.php?error=".urlencode($e->getMessage()));
            exit;
    }
}
  header("Location: apply.php");
        exit;
?>
