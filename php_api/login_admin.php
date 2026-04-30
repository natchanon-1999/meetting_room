<?php
include "condb.php";

header('Content-Type: application/json');

// 🔥 รองรับทั้ง JSON และ POST
$input = json_decode(file_get_contents("php://input"), true);

if (is_array($input)) {
    // มาจาก JSON (Flutter Web)
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');
} else {
    // มาจาก POST ปกติ
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
}

// 🔥 debug (เอาไว้ดูว่าค่าเข้ามาจริงไหม)
if ($username == '' || $password == '') {
    echo json_encode([
        "status" => "empty",
        "debug" => [
            "username" => $username,
            "password" => $password
        ],
        "message" => "กรุณากรอก username และ password"
    ]);
    exit();
}

try {

    // ✅ เช็ค username
    $sql = "SELECT * FROM admin WHERE username = :username LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $db_password = trim($user['password']);

        // ✅ เช็ครหัสผ่าน
        if ($db_password === $password) {
            echo json_encode([
                "status" => "success",
                "username" => $user["username"],
                "name" => $user["firstname"] . " " . $user["lastname"]
            ]);
        } else {
            echo json_encode([
                "status" => "wrong_password",
                "db_password" => $db_password, // 🔥 debug
                "input_password" => $password,
                "message" => "รหัสผ่านไม่ถูกต้อง"
            ]);
        }

    } else {
        echo json_encode([
            "status" => "no_user",
            "message" => "ไม่พบ username นี้"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => "db_error",
        "message" => $e->getMessage()
    ]);
}
?>