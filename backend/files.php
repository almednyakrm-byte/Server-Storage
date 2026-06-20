<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب الملفات
function getFiles() {
    // استعلام لجلب جميع الملفات
    $query = "SELECT * FROM file";
    $result = $conn->query($query);
    $files = array();
    while ($row = $result->fetch_assoc()) {
        $files[] = $row;
    }
    return $files;
}

// دالة إضافة ملف
function addFile($name, $size, $type) {
    // استعلام لإضافة ملف جديد
    $query = "INSERT INTO file (name, size, type) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $name, $size, $type);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث ملف
function updateFile($id, $name, $size, $type) {
    // استعلام لتحديث ملف
    $query = "UPDATE file SET name = ?, size = ?, type = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $name, $size, $type, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف ملف
function deleteFile($id) {
    // استعلام لحذف ملف
    $query = "DELETE FROM file WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دوال API
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $files = getFiles();
    echo json_encode($files);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $size = $_POST['size'];
    $type = $_POST['type'];
    if (addFile($name, $size, $type)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $size = $_PUT['size'];
    $type = $_PUT['type'];
    if (updateFile($id, $name, $size, $type)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteFile($id)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
}
?>