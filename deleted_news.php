<?php
require_once 'config.php';
requireLogin();

// Get all deleted news with category and user information
$stmt = $pdo->query("
    SELECT n.*, c.name as category_name, u.name as user_name 
    FROM news n 
    JOIN categories c ON n.category_id = c.id 
    JOIN users u ON n.user_id = u.id 
    WHERE n.status = 'deleted'
    ORDER BY n.updated_at DESC
");
$deleted_news = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle restore action
if (isset($_GET['restore']) && is_numeric($_GET['restore'])) {
    $news_id = (int)$_GET['restore'];
    $stmt = $pdo->prepare("UPDATE news SET status = 'active' WHERE id = ? AND status = 'deleted'");
    if ($stmt->execute([$news_id])) {
        $_SESSION['message'] = 'تم استعادة الخبر بنجاح';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'حدث خطأ أثناء استعادة الخبر';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: deleted_news.php');
    exit;
}

// Handle permanent delete action
if (isset($_GET['permanent_delete']) && is_numeric($_GET['permanent_delete'])) {
    $news_id = (int)$_GET['permanent_delete'];
    
    // Get image name before deleting
    $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ? AND status = 'deleted'");
    $stmt->execute([$news_id]);
    $news_image = $stmt->fetchColumn();
    
    // Delete from database
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ? AND status = 'deleted'");
    if ($stmt->execute([$news_id])) {
        // Delete image file if exists
        if ($news_image && file_exists('uploads/' . $news_image)) {
            unlink('uploads/' . $news_image);
        }
        $_SESSION['message'] = 'تم حذف الخبر نهائياً';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'حدث خطأ أثناء حذف الخبر نهائياً';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: deleted_news.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأخبار المحذوفة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Tahoma', sans-serif; }
        .table th { background-color: #f8f9fa; }
        .news-image { width: 60px; height: 60px; object-fit: cover; }
        .content-preview { max-width: 300px; }
        .deleted-row { opacity: 0.7; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-newspaper me-2"></i>نظام إدارة الأخبار
            </a>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-trash me-2"></i>الأخبار المحذوفة</h4>
                <a href="view_all_news.php" class="btn btn-light btn-sm">
                    <i class="fas fa-newspaper me-2"></i>الأخبار النشطة
                </a>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?php echo $_SESSION['message_type'] == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                        <i class="fas fa-<?php echo $_SESSION['message_type'] == 'success' ? 'check-circle' : 'exclamation-triangle'; ?> me-2"></i>
                        <?php echo htmlspecialchars($_SESSION['message']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                <?php endif; ?>

                <?php if (empty($deleted_news)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد أخبار محذوفة حالياً
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>تنبيه:</strong> يمكنك استعادة الأخبار المحذوفة أو حذفها نهائياً. الحذف النهائي لا يمكن التراجع عنه.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الصورة</th>
                                    <th>العنوان</th>
                                    <th>الفئة</th>
                                    <th>المحتوى</th>
                                    <th>الكاتب</th>
                                    <th>تاريخ الحذف</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($deleted_news as $index => $article): ?>
                                    <tr class="deleted-row">
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <?php if ($article['image']): ?>
                                                <img src="uploads/<?php echo htmlspecialchars($article['image']); ?>" 
                                                     class="news-image rounded" alt="صورة الخبر">
                                            <?php else: ?>
                                                <div class="news-image rounded bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-muted"><?php echo htmlspecialchars($article['title']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($article['category_name']); ?></span>
                                        </td>
                                        <td class="content-preview">
                                            <small class="text-muted"><?php echo substr(htmlspecialchars($article['content']), 0, 100) . '...'; ?></small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($article['user_name']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('Y-m-d H:i', strtotime($article['updated_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="deleted_news.php?restore=<?php echo $article['id']; ?>" 
                                                   class="btn btn-sm btn-outline-success" title="استعادة"
                                                   onclick="return confirm('هل تريد استعادة هذا الخبر؟')">
                                                    <i class="fas fa-undo"></i>
                                                </a>
                                                <a href="deleted_news.php?permanent_delete=<?php echo $article['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="حذف نهائي"
                                                   onclick="return confirm('تحذير: سيتم حذف هذا الخبر نهائياً ولا يمكن استعادته. هل تريد المتابعة؟')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>العودة للرئيسية
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>