<div class="d-flex" style="min-height: 100vh;">
@include('layouts.dashboard.sidebar')

<div class="container py-4">
    <h2 class="mb-4">إضافة مقبول جديد</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="/storeaddacceptedapplicants" method="post" enctype="multipart/form-data" class="bg-white p-4 shadow rounded">
        @csrf
        <div class="mb-3">
            <label for="full_name" class="form-label">الاسم الكامل</label>
            <input type="text" name="full_name" id="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="job_title" class="form-label">الوظيفة</label>
            <input type="text" name="job_title" id="job_title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">صورة المتقدم</label>
            <input type="file" name="photo" id="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">حفظ</button>
    </form>
</div>

</div>
