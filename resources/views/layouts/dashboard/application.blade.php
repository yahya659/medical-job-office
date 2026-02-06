<div class="d-flex" style="min-height: 100vh;">
@include('layouts.dashboard.sidebar')
<br/>
        <br/>
        <br/>
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">قائمة المتقدمين على الوظائف</h5>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>الاسم الكامل</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الهاتف</th>
                        <th>التخصص الطبي</th>
                        <th>سنوات الخبرة</th>
                        <th>السيرة الذاتية</th>
                        <th>الرخصة</th>
                        <th>الحالة</th>
                        <th>تاريخ التقديم</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($application as $app)
                        <tr>
                            <td>{{ $app->id }}</td>
                            <td>{{ $app->full_name }}</td>
                            <td>{{ $app->email }}</td>
                            <td>{{ $app->phone }}</td>
                            <td>{{ $app->medical_field }}</td>
                            <td>{{ $app->experience_years ?? '—' }}</td>

                            <td>
                                 <a href="{{ asset('storage/'.$app->cv) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-primary">
                                        عرض السيرة الذاتية
                                    </a>
                            </td>

                            <td>

                                    @if($app->license)
                                <a href="{{ asset('storage/'.$app->license) }}"
                                target="_blank"
                                class="btn btn-sm btn-secondary">
                                    عرض الرخصة
                                </a>
                            @else
                                <span class="text-muted">غير مرفقة</span>
                            @endif

                                    <span class="text-muted">—</span>

                            </td>

                            <td>
                                @switch($app->status)
                                    @case('new')
                                        <span class="badge bg-warning text-dark">جديد</span>
                                        @break
                                    @case('reviewed')
                                        <span class="badge bg-info">قيد المراجعة</span>
                                        @break
                                    @case('accepted')
                                        <span class="badge bg-success">مقبول</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge bg-danger">مرفوض</span>
                                        @break
                                @endswitch
                            </td>

                            <td>{{ $app->created_at->format('Y-m-d') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-4 text-muted">
                                لا يوجد متقدمين حتى الآن
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
