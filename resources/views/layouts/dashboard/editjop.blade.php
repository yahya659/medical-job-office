<div class="d-flex" style="min-height: 100vh;">

@include('layouts.dashboard.sidebar')

<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h3>تعديل وظيفة </h3>
        </div>
        <div class="card-body p-4">
            <form action="/storeeditjop" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $editjop->id }}">
                <div class="mb-3">
                    <label for="title" class="form-label">عنوان الوظيفة</label>
                    <input type="text" class="form-control" name="title" value="{{$editjop->title}}" id="title" placeholder="أدخل عنوان الوظيفة">
                </div>

                  <div class="mb-3">
                        <label for="title" class="form-label">التخصص الطبي</label>
                        <input type="text" name="medical_field" value="{{$editjop->medical_field}}" class="form-control" id="title"
                            placeholder="التخصص الطبي" required>
                    </div>

                <div class="mb-3">
                    <label for="city" class="form-label">المدينة</label>
                    <input type="text" class="form-control" name="city" id="city" value="{{$editjop->city}}" placeholder="أدخل المدينة">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">وصف الوظيفة</label>
                    <textarea name="description" class="form-control" id="description" rows="3" placeholder="أدخل وصف الوظيفة">{{ $editjop->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="requirements" class="form-label">متطلبات إضافية</label>
                    <textarea class="form-control" name="requirements" id="requirements" rows="2" placeholder="متطلبات اختيارية">{{ $editjop->requirements }}</textarea>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input"  name="is_active" id="is_active" checked>
                    <label class="form-check-label" for="is_active">الوظيفة نشطة</label>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-pill">تعديل الوضيفه</button>
            </form>
        </div>
    </div>
</div>
</div>
