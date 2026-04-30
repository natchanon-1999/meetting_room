<?php
include "condb.php";

header('Content-Type: application/json');

// 🔥 รับ JSON จาก Flutter
$input = json_decode(file_get_contents("php://input"), true);

$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

// 🔥 debug
if ($username == '' || $password == '') {
    echo json_encode([
        "status" => "empty",
        "message" => "ไม่ได้รับค่า",
        "debug" => $input
    ]);
    exit();
}

try {

    $sql = "SELECT * FROM admin WHERE username = :username LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $db_password = trim($user['password']);

        if ($db_password === $password) {
            echo json_encode([
                "status" => "success",
                "name" => $user["firstname"] . " " . $user["lastname"]
            ]);
        } else {
            echo json_encode([
                "status" => "wrong_password",
                "db_password" => $db_password,
                "input_password" => $password
            ]);
        }

    } else {
        echo json_encode([
            "status" => "no_user",
            "username" => $username
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => "db_error",
        "message" => $e->getMessage()
    ]);
}
?>