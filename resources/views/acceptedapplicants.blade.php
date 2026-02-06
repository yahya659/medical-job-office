


<div class="container py-5">
    <h2 class="text-center mb-5"> قصص نجاح التوظيف</h2>

    <div class="row g-4">
        @foreach($acceptedapplicants as $applicant)
        <div class="col-md-4">
            <div class="card shadow-sm h-100 text-center">
                <!-- الصورة -->
                @if($applicant->photo)
                    <img src="{{ asset('storage/' . $applicant->photo) }}"
                         class="card-img-top rounded-circle mx-auto mt-3"
                         style="width:120px; height:120px; object-fit:cover;"
                         alt="صورة المتقدم">
                @else
                    <img src="{{ asset('img/default-user.png') }}"
                         class="card-img-top rounded-circle mx-auto mt-3"
                         style="width:120px; height:120px; object-fit:cover;"
                         alt="صورة افتراضية">
                @endif

                <!-- معلومات المتقدم -->
                <div class="card-body">
                    <h5 class="card-title">{{ $applicant->full_name }}</h5>
                    <p class="card-text">{{ $applicant->job_title }}</p>

                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
