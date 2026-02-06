<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <title>رؤية مستقبل للتوظيف الطبي</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Owl Carousel -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Animate.css -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="/" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
            <img src="img/logo_page-0001.jpg" alt="شعار الموقع" style="height:50px; margin-left:10px;">
            <h1 class="m-5 text-primary fs-5">رؤية مستقبل للتوظيف الطبي</h1>
        </a>

        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse" style="direction: rtl">
            <ul class="navbar-nav ms-auto gap-4 px-4 px-lg-5">
                <li class="nav-item"><a class="nav-link active fw-semibold" href="/">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="/about">من نحن</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="/services">خدماتنا</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="/jops">الوظائف الطبية</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="/Contact">تواصل معنا</a></li>
            </ul>
        </div>
    </nav>



    <!-- خدماتنا -->
@yield('contact')

    <!-- Footer -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">روابط سريعة</h5>
                    <a class="btn btn-link text-white-50" href="/about">من نحن</a>
                    <a class="btn btn-link text-white-50" href="/Contact">تواصل معنا</a>
                    <a class="btn btn-link text-white-50" href="/services">خدماتنا</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">تواصل معنا</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>اليمن، صنعاء</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>778904882</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>madicalijobs@gmail.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <h5 class="text-white mb-4">اشترك في النشرة البريدية</h5>
                    <p>اشترك لتصلك أحدث الوظائف والخدمات الطبية مباشرة إلى بريدك الإلكتروني.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="email" placeholder="البريد الإلكتروني">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">اشترك</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS + Owl Carousel JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script>
        $(".header-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1000,
            items: 1,
            dots: true,
            loop: true,
            nav: false
        });
    </script>
</body>
</html>
