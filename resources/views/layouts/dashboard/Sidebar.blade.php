
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #sidebar {
            min-height: 100vh;
            background-color: #0d6efd;
            color: white;
        }
        #sidebar a {
            color: white;
            text-decoration: none;
        }
        #sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
            border-radius: 5px;
        }
        .card {
            border-radius: 0.75rem;
        }
    </style>
</head>
   <div id="sidebar" class="d-flex flex-column p-3" style="width: 250px;">
        <a href="/dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <i class="bi bi-laptop me-2"></i>
            <span class="fs-4 fw-bold">لوحة التحكم</span>
        </a>

        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item mb-2">
                <a href="/dashboard" class="nav-link text-white">
                    <i class="bi bi-house-door me-2"></i> الرئيسية
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="/jopadmin" class="nav-link text-white">
                    <i class="bi bi-person me-2"></i> الوضايف
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="/application" class="nav-link text-white">
                    <i class="bi bi-file-earmark-text me-2"></i> المتقدمين
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('admin.contacts') }}" class="nav-link text-white">
                    <i class="bi bi-envelope me-2"></i> الرسائل
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="/addacceptedapplicants" class="nav-link text-white">
                    <i class="bi bi-file-earmark-text me-2"></i>  اضافه مقبول جديد
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="/profile" class="nav-link text-white">
                    <i class="bi bi-gear me-2"></i> الإعدادات
                </a>
            </li>
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2"></i>
                <strong>{{ auth()->user()->name }}</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="/dashboard">الملف الشخصي</a></li>
                <li><a class="dropdown-item" href="/profile">الإعدادات</a></li>
                <li><hr class="dropdown-divider"></li>
                <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="dropdown-item">تسجيل الخروج</button>
</form>
            </ul>
        </div>
    </div>


