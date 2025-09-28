<?php
require_once 'config.php';
requireLogin();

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
    <title>عرض جميع الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Tahoma', sans-serif; }
        .table th { background-color: #f8f9fa; }
        .news-image { width: 60px; height: 60px; object-fit: cover; }
        .content-preview { max-width: 300px; }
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
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-newspaper me-2"></i>جميع الأخبار</h4>
                <a href="add_news.php" class="btn btn-light btn-sm">
                    <i class="fas fa-plus me-2"></i>إضافة خبر جديد
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($news)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        لا توجد أخبار حالياً. <a href="add_news.php">إضافة أول خبر</a>
                    </div>
                <?php else: ?>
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
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($news as $index => $article): ?>
                                    <tr>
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
                                            <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($article['category_name']); ?></span>
                                        </td>
                                        <td class="content-preview">
                                            <small><?php echo substr(htmlspecialchars($article['content']), 0, 100) . '...'; ?></small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($article['user_name']); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('Y-m-d', strtotime($article['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="edit_news.php?id=<?php echo $article['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete_news.php?id=<?php echo $article['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="حذف"
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا الخبر؟')">
                                                    <i class="fas fa-trash"></i>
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