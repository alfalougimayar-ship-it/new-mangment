<?php
require_once 'config.php';
requireLogin();

$currentUser = getCurrentUser($pdo);

// Get all active news with category and user information
$stmt = $pdo->query("
    SELECT n.*, c.name as category_name, u.name as user_name 
    FROM news n 
    JOIN categories c ON n.category_id = c.id 
    JOIN users u ON n.user_id = u.id 
    WHERE n.status = 'active'
    ORDER BY n.created_at DESC
");
$news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Tahoma', sans-serif; }
        .navbar-brand { font-weight: bold; }
        .news-card { transition: transform 0.2s; }
        .news-card:hover { transform: translateY(-2px); }
        .news-image { width: 100%; height: 200px; object-fit: cover; }
        .sidebar { background-color: #f8f9fa; min-height: 100vh; }
        .nav-link:hover { background-color: #e9ecef; }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-newspaper me-2"></i>نظام إدارة الأخبار
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">مرحباً، <?php echo htmlspecialchars($currentUser['name']); ?></span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar p-3">
                <h5 class="mb-3">القائمة الرئيسية</h5>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="add_category.php">
                            <i class="fas fa-plus-circle me-2"></i>إضافة فئة
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="view_categories.php">
                            <i class="fas fa-list me-2"></i>عرض الفئات
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="view_all_news.php">
                            <i class="fas fa-newspaper me-2"></i>عرض جميع الأخبار
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="add_news.php">
                            <i class="fas fa-plus me-2"></i>إضافة خبر
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="deleted_news.php">
                            <i class="fas fa-trash me-2"></i>الأخبار المحذوفة
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>الأخبار الحديثة</h2>
                    <a href="add_news.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>إضافة خبر جديد
                    </a>
                </div>

                <?php if (empty($news)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد أخبار حالياً. <a href="add_news.php">إضافة أول خبر</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($news as $article): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card news-card h-100 shadow-sm">
                                    <?php if ($article['image']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($article['image']); ?>" 
                                             class="card-img-top news-image" alt="صورة الخبر">
                                    <?php else: ?>
                                        <div class="card-img-top news-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h6>
                                        <p class="card-text flex-grow-1">
                                            <?php echo substr(htmlspecialchars($article['content']), 0, 150) . '...'; ?>
                                        </p>
                                        <div class="mt-auto">
                                            <small class="text-muted d-block">
                                                <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($article['category_name']); ?>
                                            </small>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($article['user_name']); ?>
                                            </small>
                                            <small class="text-muted d-block">
                                                <i class="fas fa-calendar me-1"></i><?php echo date('Y-m-d H:i', strtotime($article['created_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <div class="card-footer bg-transparent">
                                        <a href="edit_news.php?id=<?php echo $article['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary me-2">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <a href="delete_news.php?id=<?php echo $article['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('هل أنت متأكد من حذف هذا الخبر؟')">
                                            <i class="fas fa-trash"></i> حذف
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>