<?php
require_once 'config.php';
requireLogin();

// Get news ID from URL
$news_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$news_id) {
    header('Location: view_all_news.php');
    exit;
}

// Check if news exists and is active
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND status = 'active'");
$stmt->execute([$news_id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header('Location: view_all_news.php');
    exit;
}

// Update news status to deleted (soft delete)
$stmt = $pdo->prepare("UPDATE news SET status = 'deleted' WHERE id = ?");
if ($stmt->execute([$news_id])) {
    $_SESSION['message'] = 'تم حذف الخبر بنجاح';
    $_SESSION['message_type'] = 'success';
} else {
    $_SESSION['message'] = 'حدث خطأ أثناء حذف الخبر';
    $_SESSION['message_type'] = 'error';
}

// Redirect back to the referring page or all news page
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'view_all_news.php';
header('Location: ' . $redirect);
exit;
?>