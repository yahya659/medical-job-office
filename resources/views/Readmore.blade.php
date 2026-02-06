@extends('layouts.master')
@section('contact')
<section class="about-us py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row align-items-center">
            <!-- صورة القسم -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="img/logo_page-0001.jpg" class="img-fluid rounded shadow" alt="من نحن">
            </div>

            <!-- نص عن الشركة -->
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">من نحن</h2>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    نحن شركة توظيف طبي متخصصة تهدف لتسهيل العمليات بين المراكز والمستشفيات، ونوفر لك أفضل الفرص
                    الوظيفية بطريقة سلسة وآمنة.
                    نقوم بإصدار الضمانات والمراكز التابعة للمكتب للمتقدمين بعد أخذ الوثائق الرسمية المطلوبة،
                    لضمان حقوق الجميع وتحقيق فرص موثوقة واحترافية.
                </p>
                <p class="text-muted mb-4">
                    هدفنا هو تمكين المتقدمين وفتح قنوات مباشرة للتوظيف الطبي، مع تقديم كل الدعم لضمان تجربة مميزة
                    ومهنية.
                    إذا رغبت بمعرفة المزيد عن خدماتنا أو الحصول على ضمانات رسمية، يمكنكم التواصل معنا مباشرة.
                </p>

                <!-- زر اقرأ المزيد -->


                <!-- زر تواصل معنا -->
                <a href="/Contact" class="btn btn-outline-primary btn-lg px-4" style="border-radius:50px;">
                    تواصل معنا
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
