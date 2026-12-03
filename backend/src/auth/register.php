<?php
require_once './config/config.php';
$data = json_decode(file_get_contents("php://input"), true);

// รับค่าจาก Axios
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$full_name = $data['full_name'] ?? '';
$gender = $data['gender'] ?? '';
$age = $data['age'] ?? null;
$weight_kg = $data['weight_kg'] ?? null;
$height_cm = $data['height_cm'] ?? null;
$role = $data['user_role'] ?? 'บุคคลทั่วไป';

if(empty($email) || empty($password) || empty($full_name)) {
    echo json_encode(["status" => "error", "message" => "กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน"]);
    exit;
}

try {
    $db = new Connect();
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (full_name, email, password_hash, gender, age, weight_kg, height_cm, user_role)
            VALUES (:name, :email, :pw, :gender, :age, :weight, :height, :role)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':name' => $full_name,
        ':email' => $email,
        ':pw' => $password_hash,
        ':gender' => $gender,
        ':age' => $age,
        ':weight' => $weight_kg,
        ':height' => $height_cm,
        ':role' => $role
    ]);

    $user_id = (int)$db->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user_id;
    $_SESSION['full_name'] = $full_name;

    echo json_encode([
        "status" => "success",
        "message" => "ลงทะเบียนสำเร็จ!",
        "user" => [
            "user_id" => $user_id,
            "full_name" => $full_name,
            "email" => $email,
            "user_role" => $role,
            "pretest_done" => 0,
            "posttest_done" => 0
        ]
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == '23000') {
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "Email นี้ถูกใช้งานไปแล้ว"]);
    } else {
        error_log('Registration database error: ' . $e->getMessage());
        http_response_code(503);
        echo json_encode(["status" => "error", "message" => "ระบบฐานข้อมูลยังไม่พร้อม กรุณาลองอีกครั้งภายหลัง"]);
    }
} catch (RuntimeException $e) {
    error_log('Registration configuration error: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(["status" => "error", "message" => "เซิร์ฟเวอร์ยังไม่พร้อม กรุณาลองอีกครั้งภายหลัง"]);
}
