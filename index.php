<?php
require_once 'config.php';

// If user is already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Tahoma', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        .feature-card {
            transition: transform 0.3s ease;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .btn-custom {
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <i class="fas fa-newspaper fa-5x mb-4" style="opacity: 0.9;"></i>
                    <h1 class="display-4 fw-bold mb-4">نظام إدارة الأخبار</h1>
                    <p class="lead mb-5">منصة شاملة لإدارة وتنظيم الأخبار بسهولة وفعالية</p>
                    
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="login.php" class="btn btn-light btn-custom">
                            <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
                        </a>
                        <a href="register.php" class="btn btn-outline-light btn-custom">
                            <i class="fas fa-user-plus me-2"></i>إنشاء حساب جديد
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="text-white mb-4">مميزات النظام</h2>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-users fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">إدارة المستخدمين</h5>
                        <p class="card-text text-muted">تسجيل دخول آمن وإدارة حسابات المستخدمين بسهولة</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-tags fa-3x text-success mb-3"></i>
                        <h5 class="card-title">تصنيف الأخبار</h5>
                        <p class="card-text text-muted">إنشاء وإدارة فئات مختلفة للأخبار لتنظيم أفضل</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-edit fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">إدارة المحتوى</h5>
                        <p class="card-text text-muted">إضافة وتعديل وحذف الأخبار مع دعم الصور</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-image fa-3x text-info mb-3"></i>
                        <h5 class="card-title">دعم الصور</h5>
                        <p class="card-text text-muted">رفع وإدارة الصور المرفقة مع الأخبار</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-trash-restore fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">الحذف الآمن</h5>
                        <p class="card-text text-muted">حذف مؤقت مع إمكانية الاستعادة أو الحذف النهائي</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card feature-card shadow-lg border-0">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-tachometer-alt fa-3x text-purple mb-3" style="color: #764ba2;"></i>
                        <h5 class="card-title">لوحة تحكم شاملة</h5>
                        <p class="card-text text-muted">واجهة سهلة الاستخدام لإدارة جميع عناصر النظام</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 text-white">
        <div class="container">
            <p class="mb-0">&copy; 2025 نظام إدارة الأخبار. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>