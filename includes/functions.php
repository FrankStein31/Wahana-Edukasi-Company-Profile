<?php

function getPopularCourses($conn, $limit = 3) {
    $sql = "SELECT * FROM courses WHERE is_popular = 1 AND status = 'active' ORDER BY created_at DESC LIMIT :limit";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllCourses($conn, $category_id = null, $search = null) {
    $sql = "SELECT c.*, cat.name as category_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            WHERE c.status = 'active'";
    
    if ($category_id) {
        $sql .= " AND c.category_id = :category_id";
    }
    
    if ($search) {
        $sql .= " AND (c.title LIKE :search OR c.description LIKE :search)";
    }
    
    $sql .= " ORDER BY c.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    
    if ($category_id) {
        $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
    }
    
    if ($search) {
        $searchTerm = "%$search%";
        $stmt->bindValue(':search', $searchTerm, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCourseById($conn, $id) {
    $sql = "SELECT c.*, cat.name as category_name 
            FROM courses c 
            LEFT JOIN categories cat ON c.category_id = cat.id 
            WHERE c.id = :id AND c.status = 'active'";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getCourseFeatures($conn, $course_id) {
    $sql = "SELECT * FROM course_features WHERE course_id = :course_id ORDER BY created_at";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':course_id', $course_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getAllCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getTestimonials($conn, $limit = null) {
    $sql = "SELECT * FROM testimonials WHERE status = 'approved' ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT :limit";
    }
    $stmt = $conn->prepare($sql);
    if ($limit) {
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function getFaqs($conn) {
    $sql = "SELECT * FROM faqs WHERE status = 'active' ORDER BY display_order, created_at";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function saveContactMessage($conn, $name, $email, $subject, $message) {
    $sql = "INSERT INTO contact_messages (name, email, subject, message, status, created_at) 
            VALUES (:name, :email, :subject, :message, 'unread', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':name', $name, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':subject', $subject, PDO::PARAM_STR);
    $stmt->bindValue(':message', $message, PDO::PARAM_STR);
    return $stmt->execute();
}

function formatRupiah($number) {
    return 'Rp' . number_format($number, 0, ',', '.');
}
