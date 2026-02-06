<div class="d-flex" style="min-height: 100vh;">
    @include('layouts.dashboard.sidebar')
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">إضافة وظيفة جديدة</h4>
            </div>
            <div class="card-body">
                <form action="/storeaddjop" method="POST">
                    @csrf

                    <!-- عنوان الوظيفة -->
                    <div class="mb-3">
                        <label for="title" class="form-label">عنوان الوظيفة</label>
                        <input type="text" name="title" class="form-control" id="title" placeholder="مثال: طبيب أسنان"
                            required>
                    </div>

                    <!-- التخصص الطبي -->
                    <div class="mb-3">
                        <label for="title" class="form-label">التخصص الطبي</label>
                        <input type="text" name="medical_field" class="form-control" id="title"
                            placeholder="التخصص الطبي" required>
                    </div>
                    <!-- المدينة -->
                    <div class="mb-3">
                        <label for="city" class="form-label">المدينة</label>
                        <input type="text" name="city" class="form-control" id="city" placeholder="مثال: صنعاء"
                            required>
                    </div>

                    <!-- وصف الوظيفة -->
                    <div class="mb-3">
                        <label for="description" class="form-label">وصف الوظيفة</label>
                        <textarea name="description" class="form-control" id="description" rows="3"
                            placeholder="اكتب وصف الوظيفة..." required></textarea>
                    </div>

                    <!-- المتطلبات -->
                    <div class="mb-3">
                        <label for="requirements" class="form-label">المتطلبات (اختياري)</label>
                        <textarea name="requirements" class="form-control" id="requirements" rows="2"
                            placeholder="المؤهلات، الخبرة، إلخ"></textarea>
                    </div>

                    <!-- الحالة -->
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                        <label class="form-check-label" for="is_active">نشطة</label>
                    </div>

                    <!-- زر الإرسال -->
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-plus-circle me-2"></i> إضافة الوظيفة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
