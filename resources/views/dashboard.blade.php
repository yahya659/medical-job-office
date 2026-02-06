<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f6f9;
    }

    /* Sidebar */
    #sidebar {
        min-height: 100vh;
        background-color: #0d6efd;
        color: white;
        padding-top: 1rem;
        box-shadow: 3px 0 10px rgba(0,0,0,0.1);
    }

    #sidebar a {
        color: white;
        text-decoration: none;
        padding: 0.75rem 1rem;
        display: block;
        transition: all 0.3s;
        font-weight: 500;
    }

    #sidebar a:hover {
        background-color: rgba(255,255,255,0.15);
        border-radius: 0.5rem;
        transform: translateX(5px);
    }

    /* Cards */
    .card {
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* Charts */
    canvas {
        background-color: #fff;
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    /* Section Headings */
    h2.section-title {
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #0d6efd;
        border-left: 4px solid #0d6efd;
        padding-left: 0.75rem;
    }

    /* Table improvements if any tables exist in jopslayout/applicationlayout */
    table {
        background-color: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    table th {
        background-color: #0d6efd;
        color: #fff;
        font-weight: 600;
    }

    table td {
        vertical-align: middle;
    }

</style>
</head>
<body>

<div class="d-flex" style="min-height: 100vh;">

    <!-- Sidebar -->
    @include('layouts.dashboard.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">

        {{-- @include('layouts.dashboard.Content') --}}

        <br/>
        <hr/>
        <hr/>

        @include('layouts.dashboard.jopslayout')
         <br/>
         <br/>
         <hr/>
        @include('layouts.dashboard.applicationlayout')


         <br/>
         <br/>
         <hr/>

 @include('acceptedapplicants')
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.umd.min.js"></script>

<script>
    const ctx = document.getElementById('activityChart').getContext('2d');
    const activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['يناير','فبراير','مارس','أبريل','مايو','يونيو'],
            datasets: [{
                label: 'النشاط',
                data: [12, 19, 14, 21, 18, 25],
                backgroundColor: 'rgba(13,110,253,0.2)',
                borderColor: 'rgba(13,110,253,1)',
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

</body>
</html>
