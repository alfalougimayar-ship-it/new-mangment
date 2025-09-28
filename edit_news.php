<?php
require_once 'config.php';
requireLogin();

$success = '';
$error = '';

// Get news ID from URL
$news_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$news_id) {
    header('Location: view_all_news.php');
    exit;
}

// Get news details
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND status = 'active'");
$stmt->execute([$news_id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    header('Location: view_all_news.php');
    exit;
}

// Get all categories for dropdown
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $content = trim($_POST['content']);
    
    // Handle file upload
    $image_name = $news['image']; // Keep current image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_image_name = uniqid() . '.' . $file_extension;
            $upload_path = 'uploads/' . $new_image_name;
            
            // Create uploads directory if it doesn't exist
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if it exists
                if ($news['image'] && file_exists('uploads/' . $news['image'])) {
                    unlink('uploads/' . $news['image']);
                }
                $image_name = $new_image_name;
            } else {
                $error = 'فشل في رفع الصورة الجديدة';
            }
        } else {
            $error = 'نوع الملف غير مدعوم. يُسمح بـ JPG, PNG, GIF فقط';
        }
    }
    
    if (empty($error)) {
        if (empty($title) || empty($category_id) || empty($content)) {
            $error = 'جميع الحقول مطلوبة';
        } else {
            // Update news
            $stmt = $pdo->prepare("UPDATE news SET title = ?, category_id = ?, content = ?, image = ? WHERE id = ?");
            if ($stmt->execute([$title, $category_id, $content, $image_name, $news_id])) {
                $success = 'تم تحديث الخبر بنجاح';
                // Refresh news data
                $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
                $stmt->execute([$news_id]);
                $news = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = 'حدث خطأ أثناء تحديث الخبر';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الخبر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Tahoma', sans-serif; }
        .image-preview { max-width: 200px; max-height: 200px; }
        .current-image { max-width: 150px; max-height: 150px; object-fit: cover; }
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

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4><i class="fas fa-edit me-2"></i>تعديل الخبر</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">عنوان الخبر</label>
                                        <input type="text" class="form-control" id="title" name="title" required 
                                               value="<?php echo htmlspecialchars($news['title']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">الفئة</label>
                                        <select class="form-control" id="category_id" name="category_id" required>
                                            <option value="">اختر الفئة</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>"
                                                    <?php echo ($news['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="content" class="form-label">تفاصيل الخبر</label>
                                        <textarea class="form-control" id="content" name="content" rows="8" required><?php echo htmlspecialchars($news['content']); ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">الصورة الحالية</label>
                                        <?php if ($news['image']): ?>
                                            <div class="text-center mb-2">
                                                <img src="uploads/<?php echo htmlspecialchars($news['image']); ?>" 
                                                     class="img-fluid current-image rounded" alt="الصورة الحالية">
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center mb-2 p-3 bg-light rounded">
                                                <i class="fas fa-image fa-2x text-muted"></i>
                                                <p class="text-muted mt-2">لا توجد صورة</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="image" class="form-label">صورة جديدة</label>
                                        <input type="file" class="form-control" id="image" name="image" 
                                               accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text">اختياري - JPG, PNG, GIF</div>
                                    </div>
                                    
                                    <div id="image-preview" class="text-center" style="display: none;">
                                        <label class="form-label">معاينة الصورة الجديدة</label>
                                        <img id="preview-img" src="#" alt="معاينة الصورة" class="img-fluid image-preview rounded">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>حفظ التعديلات
                                </button>
                                <div>
                                    <a href="view_all_news.php" class="btn btn-info me-2">
                                        <i class="fas fa-list me-2"></i>جميع الأخبار
                                    </a>
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>الرئيسية
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                
                reader.onload = function(e) {
                    document.getElementById('preview-img').src = e.target.result;
                    document.getElementById('image-preview').style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>