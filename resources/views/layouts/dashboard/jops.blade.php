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
<div class="d-flex" style="min-height: 100vh;">

    <!-- Sidebar -->
    @include('layouts.dashboard.sidebar')
    @include('layouts.dashboard.jopslayout')

    <!-- Main Content -->

</div>
