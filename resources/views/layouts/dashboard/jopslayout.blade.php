


    <!-- Sidebar -->


    <!-- Main Content -->
    <div class="flex-grow-1 p-4 bg-light">

        <!-- Cards Summary -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card p-3 shadow-sm text-center">
                    <h6>عدد الوظائف</h6>
                    <h3>{{ $jpadmin->count() }}</h3>
                </div>
            </div>
            {{-- <a href="/addjop">اضافه وضيف</a> --}}
            <a href="/addjop"
                class="btn btn-success btn-sm w-50 rounded-pill shadow-sm d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-plus-circle"></i>
                إضافة وظيفة
            </a>

        </div>

        <!-- جدول الوظائف -->
        <div class="card shadow-sm">
            <div class="card-header">
                قائمة الوظائف
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>عنوان الوظيفة</th>
                            <th>التخصص الطبي</th>
                            <th>المدينة</th>
                            <th>وصف الوظيفة</th>
                            <th>متطلبات إضافية</th>
                            <th>نشطة؟</th>
                            <th>تاريخ الإضافة</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jpadmin as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->medical_field }}</td>
                                <td>{{ $item->city }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->requirements ?? '-' }}</td>
                                <td>{{ $item->is_active ? 'نعم' : 'لا' }}</td>
                                <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                <td> <a href="/deletejop/{{ $item->id }}" class="btn btn-sm btn-success w-100"
                                        style="background: red">
                                        حذف الوضيفه </a></td>
                                <td> <a href="/editjop/{{ $item->id }}" class="btn btn-sm btn-success w-100">
                                        تعديل الوضيفه </a></td>


                            </tr>
                        @endforeach
                        @if($jpadmin->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center text-muted">لا توجد بيانات حالياً</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
