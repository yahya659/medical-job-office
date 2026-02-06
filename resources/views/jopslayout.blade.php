{{-- @extends('layouts.master')
@section('contact') --}}

    <div class="container-fliud py-5">
        <div class="container">
            <h1 class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">قائمة الوظائف</h1>
            <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.3s">
                <ul class="nav nav-pills d-inline-flex justify-content-center border-bottom mb-5">



                </ul>
             @foreach ($jop as $item)
    <div class="tab-content" style="direction: rtl">
        <div id="tab-1" class="tab-pane fade show p-0 active">
            <div class="job-item p-4 mb-4">
                <div class="row g-4">

                    <!-- معلومات الوظيفة الأساسية -->
                    <div class="col-sm-12 col-md-8 d-flex align-items-center " style="direction: ltl">
                        <div class="text-start ps-4">

                            <!-- عنوان الوظيفة -->
                            <h5 class="mb-3">{{ $item->title }}</h5>

                            <!-- المدينة -->
                            <span class="text-truncate me-3">
                                <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $item->city }}
                            </span>

                            <!-- التخصص الطبي -->
                            <span class="text-truncate me-3">
                                <i class="far fa-clock text-primary me-2"></i>{{ $item->medical_field }}
                            </span>

                            <!-- وصف الوظيفة -->
                            <p class="text-truncate mt-2" style="max-width: 400px;">{{ $item->description }}</p>

                            <!-- متطلبات الوظيفة (اختياري) -->
                            @if($item->requirements)
                                <p class="text-muted small">متطلبات: {{ $item->requirements }}</p>
                            @endif

                            <!-- تاريخ النشر -->
                            <small class="text-muted">تاريخ النشر: {{ $item->created_at->format('d-m-Y') }}</small>
                        </div>
                    </div>

                    <!-- العمود الثاني: زر التقديم -->
                    <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
                        <div class="d-flex mb-3">
                            <a class="btn btn-primary" href="/formgop/{{ $item->id }}">تقديم</a>
                        </div>
                    </div>

                </div> <!-- نهاية row -->
            </div> <!-- نهاية job-item -->

            <!-- زر تصفح المزيد -->
            {{-- <a class="btn btn-primary py-3 px-5" href="#">Browse More Jobs</a> --}}
        </div>
    </div>
@endforeach

            </div>
        </div>
    </div>
{{-- @endsection --}}
