<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];

    // ✅ ดึงข้อมูลลูกค้าทั้งหมด
    if ($method === "GET") {
        $stmt = $conn->prepare("SELECT * FROM authors ORDER BY author_id DESC");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $result]);
    }

    // ✅ เพิ่มข้อมูลลูกค้า
    elseif ($method === "POST") {
        // ตรวจสอบว่าข้อมูลมาจาก JSON หรือ form-data
        $contentType = $_SERVER["CONTENT_TYPE"] ?? '';

        if (stripos($contentType, "application/json") !== false) {
            $data = json_decode(file_get_contents("php://input"), true);
        } else {
            $data = $_POST;
        }

        // ตรวจสอบค่าว่าง
        if (empty($data["author_name"])) {
            echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลให้ครบ"]);
            exit;
        }


        // เพิ่มข้อมูลลูกค้า
        $stmt = $conn->prepare("INSERT INTO authors (author_name)
                                VALUES (:author_name)");

        $stmt->bindParam(":author_name", $data["author_name"]);


        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "เพิ่มประเภทสินค้าเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถเพิ่มประเภทสินค้าได้"]);
        }
    }

    // ✅ แก้ไขข้อมูล
    elseif ($method === "PUT") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["author_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า author_id"]);
            exit;
        }

        $author_id = intval($data["author_id"]);

        $sql = "UPDATE authors
                    SET author_name = :author_name
                    WHERE author_id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":author_name", $data["author_name"]);

   
        $stmt->bindParam(":id", $author_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถแก้ไขข้อมูลได้"]);
        }
    }

    // ✅ ลบข้อมูล
    elseif ($method === "DELETE") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["author_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า author_id"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM authors WHERE author_id = :id");
        $stmt->bindParam(":id", $data["author_id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "ลบข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถลบข้อมูลได้"]);
        }
    }

    else {
        echo json_encode(["success" => false, "message" => "Method ไม่ถูกต้อง"]);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>