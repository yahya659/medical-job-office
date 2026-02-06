@extends('layouts.master')
@section('contact')





<div class="container mt-5">
    @if(session('success'))
    <div style="
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        ">
        {{ session('success') }}
    </div>
@endif
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">التقديم على وظيفة</h4>
                </div>

                <div class="card-body">
                    <form action="/apply" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="job_id" value="{{ $job->id }}">

                        <div class="alert alert-info text-center">
                            <strong>الوظيفة:</strong> {{ $job->title }}
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">التخصص الطبي</label>
                            <input type="text" name="medical_field" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">سنوات الخبرة (اختياري)</label>
                            <input type="number" name="experience_years" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">رفع السيرة الذاتية (PDF أو DOC)</label>
                            <input type="file" name="cv" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">شهادة مزاولة المهنة (اختياري)</label>
                            <input type="file" name="license" class="form-control">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                تقديم الطلب
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

