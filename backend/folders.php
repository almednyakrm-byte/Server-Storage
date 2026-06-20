<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب المجلدات
function getFolders() {
    // استعلام لجلب جميع المجلدات
    $query = "SELECT * FROM folder";
    $result = $conn->query($query);
    $folders = array();
    while ($row = $result->fetch_assoc()) {
        $folders[] = $row;
    }
    return $folders;
}

// دالة إضافة مجلد
function addFolder($name) {
    // استعلام لإضافة مجلد جديد
    $query = "INSERT INTO folder (name) VALUES (?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $name);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة تحديث مجلد
function updateFolder($id, $name) {
    // استعلام لتحديث مجلد
    $query = "UPDATE folder SET name = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $name, $id);
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// دالة حذف مجلد
function deleteFolder($id) {
    // استعلام لحذف مجلد
    $query = "DELETE FROM folder WHERE id = ?";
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
    $folders = getFolders();
    echo json_encode($folders);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    if (addFolder($name)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    if (updateFolder($id, $name)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteFolder($id)) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false));
    }
}
?>