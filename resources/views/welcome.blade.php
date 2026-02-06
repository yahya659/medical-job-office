
        <!-- Spinner End -->


        <!-- Navbar Start -->
        @extends('layouts.master')
        @section('contact')
      <div class="container-fluid p-0">
    <div class="owl-carousel header-carousel position-relative">
        <div class="owl-carousel-item position-relative">
            <!-- الصورة الخلفية -->
            <img class="img-fluid w-100" src="img/carousel-2.jpg" alt="وظائف طبية">

            <!-- الظل للنصوص -->
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="background: rgba(0, 0, 0, 0.45);">

                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-12 col-lg-8 text-end" style="direction: rtl;">
                            <!-- العنوان -->
                            <h1 class="display-3 text-white fw-bold animated slideInDown mb-4"
                                style="text-shadow: 2px 2px 8px rgba(0,0,0,0.7);">
                                اعثر على الوظيفة المثالية التي تستحقها
                            </h1>

                            <!-- الوصف -->
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"
                               style="text-shadow: 1px 1px 6px rgba(0,0,0,0.6);">
                                نقدم لك أفضل الفرص الوظيفية في المجال الطبي بطريقة سهلة وسريعة.
                            </p>

                            <!-- الأزرار -->
                            <a href="/jops" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft"
                               style="border-radius: 50px; transition: all 0.3s;">
                               قائمة الوظايف
                            </a>
                            <a href="/services" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight"
                               style="border-radius: 50px; transition: all 0.3s;">
                            خدماتنا
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>



    </div>
</div>


         @include('layouts.about')


        @include('jopslayout')

@include('serviceslayout')
@include('acceptedapplicants');

        @endsection


