<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 text-orange">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </h4>
            <p class="text-muted mb-0">Ringkasan sistem inventaris</p>
        </div>
        <div>
            <button class="btn btn-orange me-2" onclick="printDashboard()">
                <i class="fas fa-print me-1"></i> Cetak Dashboard
            </button>
            <button class="btn btn-orange" onclick="printMonthlyStockChart()">
                <i class="fas fa-chart-line me-1"></i> Cetak Grafik
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-orange shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Barang</h6>
                            <h3 class="mb-0"><?php echo e($totalBarang); ?></h3>
                        </div>
                        <div class="text-orange">
                            <i class="fas fa-boxes fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Stok Masuk</h6>
                            <h3 class="mb-0"><?php echo e($totalStokMasuk); ?></h3>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-arrow-down fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-danger shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Stok Keluar</h6>
                            <h3 class="mb-0"><?php echo e($totalStokKeluar); ?></h3>
                        </div>
                        <div class="text-danger">
                            <i class="fas fa-arrow-up fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Stok Tersedia</h6>
                            <h3 class="mb-0"><?php echo e($totalStokTersedia); ?></h3>
                        </div>
                        <div class="text-primary">
                            <i class="fas fa-box-open fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Stock Movement Chart -->
    <div class="card shadow-sm mb-4" id="monthlyStockChartSection">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-orange">
                <i class="fas fa-chart-line me-2"></i>
                Perkembangan Stok 30 Hari Terakhir
            </h5>
            <div class="btn-group">
                <button class="btn btn-sm btn-outline-orange active" id="btnDaily">
                    <i class="fas fa-calendar-day me-1"></i> Harian
                </button>
                <button class="btn btn-sm btn-outline-orange" id="btnWeekly">
                    <i class="fas fa-calendar-week me-1"></i> Mingguan
                </button>
            </div>
        </div>
        <div class="card-body">
            <canvas id="monthlyStockChart" height="300"></canvas>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i> Data stok masuk dan keluar 30 hari terakhir
            </small>
            <div>
                <span class="badge bg-success bg-opacity-10 text-success me-2">
                    <i class="fas fa-arrow-down me-1"></i> Total: <?php echo e($totalStokMasukBulanan); ?>

                </span>
                <span class="badge bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-arrow-up me-1"></i> Total: <?php echo e($totalStokKeluarBulanan); ?>

                </span>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-orange">
                        <i class="fas fa-arrow-down me-2"></i>
                        Stok Masuk Terbaru
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Barang</th>
                                    <th width="20%">Jumlah</th>
                                    <th width="25%">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $stokTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($item->barang->nama_barang); ?></td>
                                    <td><span class="badge bg-success bg-opacity-10 text-success">+<?php echo e($item->jumlah); ?></span></td>
                                    <td><?php echo e($item->tanggal_masuk->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="<?php echo e(route('stok-masuk.index')); ?>" class="text-orange">
                        Lihat Semua <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-orange">
                        <i class="fas fa-arrow-up me-2"></i>
                        Stok Keluar Terbaru
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th>Barang</th>
                                    <th width="20%">Jumlah</th>
                                    <th width="25%">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $stokKeluarTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($item->barang->nama_barang); ?></td>
                                    <td><span class="badge bg-danger bg-opacity-10 text-danger">-<?php echo e($item->jumlah); ?></span></td>
                                    <td><?php echo e($item->tanggal_keluar->format('d/m/Y')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center">
                    <a href="<?php echo e(route('stok-keluar.index')); ?>" class="text-orange">
                        Lihat Semua <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .card {
        border-radius: 8px;
    }
    .border-left-orange {
        border-left: 4px solid #f97316;
    }
    .border-left-success {
        border-left: 4px solid #28a745;
    }
    .border-left-danger {
        border-left: 4px solid #dc3545;
    }
    .border-left-primary {
        border-left: 4px solid #007bff;
    }
    .badge {
        padding: 4px 8px;
        font-size: 0.8rem;
        border-radius: 50px;
    }
    .text-orange {
        color: #f97316;
    }
    .btn-orange {
        background-color: #f97316;
        color: white;
    }
    .btn-orange:hover {
        background-color: #e65c0d;
    }
    .btn-outline-orange {
        color: #f97316;
        border-color: #f97316;
    }
    .btn-outline-orange:hover {
        background-color: #f97316;
        color: white;
    }
    .btn-outline-orange.active {
        background-color: #f97316;
        color: white;
    }
    
    @media print {
        body * {
            visibility: hidden;
        }
        #monthlyStockChartSection, #monthlyStockChartSection * {
            visibility: visible;
        }
        #monthlyStockChartSection {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 20px;
            margin: 0;
            border: none;
            box-shadow: none;
        }
        .btn-group {
            display: none;
        }
    }
</style>

<script>
    // Initialize chart
    let monthlyStockChart;
    const dailyLabels = <?php echo json_encode($chartLabels); ?>;
    const dailyMasuk = <?php echo json_encode($chartStokMasuk); ?>;
    const dailyKeluar = <?php echo json_encode($chartStokKeluar); ?>;
    
    document.addEventListener('DOMContentLoaded', function() {
        initChart('daily');
        
        // Button event listeners
        document.getElementById('btnDaily').addEventListener('click', function() {
            this.classList.add('active');
            document.getElementById('btnWeekly').classList.remove('active');
            initChart('daily');
        });
        
        document.getElementById('btnWeekly').addEventListener('click', function() {
            this.classList.add('active');
            document.getElementById('btnDaily').classList.remove('active');
            initChart('weekly');
        });
    });

    function initChart(type) {
        const ctx = document.getElementById('monthlyStockChart').getContext('2d');
        
        if (monthlyStockChart) {
            monthlyStockChart.destroy();
        }
        
        let labels, masukData, keluarData;
        
        if (type === 'weekly') {
            // Group data by week
            [labels, masukData, keluarData] = groupByWeek();
        } else {
            // Daily data
            labels = dailyLabels;
            masukData = dailyMasuk;
            keluarData = dailyKeluar;
        }
        
        monthlyStockChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Stok Masuk',
                        data: masukData,
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Stok Keluar',
                        data: keluarData,
                        borderColor: '#dc3545',
                        backgroundColor: 'rgba(220, 53, 69, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Perkembangan Stok 30 Hari Terakhir',
                        font: { size: 16 }
                    },
                    legend: { position: 'top' },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah Stok' }
                    },
                    x: {
                        title: { display: true, text: 'Tanggal' }
                    }
                }
            }
        });
    }

    function groupByWeek() {
        const weeklyLabels = [];
        const weeklyMasuk = [];
        const weeklyKeluar = [];
        
        // Group data by week (7 days)
        for (let i = 0; i < dailyLabels.length; i += 7) {
            const weekEnd = i + 6 < dailyLabels.length ? i + 6 : dailyLabels.length - 1;
            weeklyLabels.push(`${dailyLabels[i]} - ${dailyLabels[weekEnd]}`);
            
            // Sum values for the week
            let sumMasuk = 0;
            let sumKeluar = 0;
            
            for (let j = i; j <= weekEnd && j < dailyMasuk.length; j++) {
                sumMasuk += dailyMasuk[j];
                sumKeluar += dailyKeluar[j];
            }
            
            weeklyMasuk.push(sumMasuk);
            weeklyKeluar.push(sumKeluar);
        }
        
        return [weeklyLabels, weeklyMasuk, weeklyKeluar];
    }

    function printDashboard() {
        const now = new Date();
        const printTitle = document.createElement('div');
        printTitle.innerHTML = `
            <h2 class="text-center mb-3">Laporan Dashboard Inventaris</h2>
            <p class="text-center mb-4">Dicetak pada: ${now.toLocaleString()}</p>
        `;
        printTitle.style.textAlign = 'center';
        printTitle.style.marginBottom = '20px';
        
        const container = document.querySelector('.container-fluid');
        container.insertBefore(printTitle, container.firstChild);
        
        window.print();
        container.removeChild(printTitle);
    }

    function printMonthlyStockChart() {
        const now = new Date();
        const oneMonthAgo = new Date();
        oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);
        
        const printTitle = document.createElement('div');
        printTitle.innerHTML = `
            <h2 class="text-center mb-2">Laporan Perkembangan Stok Bulanan</h2>
            <h4 class="text-center mb-3">${oneMonthAgo.toLocaleDateString()} s/d ${now.toLocaleDateString()}</h4>
            <p class="text-center mb-4">Dicetak pada: ${now.toLocaleString()}</p>
            <div class="d-flex justify-content-center mb-3">
                <span class="badge bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-arrow-down me-1"></i> Total: <?php echo e($totalStokMasukBulanan); ?>

                </span>
                <span class="badge bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-arrow-up me-1"></i> Total: <?php echo e($totalStokKeluarBulanan); ?>

                </span>
            </div>
        `;
        printTitle.style.textAlign = 'center';
        printTitle.style.marginBottom = '20px';
        
        const chartSection = document.getElementById('monthlyStockChartSection');
        chartSection.insertBefore(printTitle, chartSection.firstChild);
        
        window.print();
        chartSection.removeChild(printTitle);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/dashboard.blade.php ENDPATH**/ ?>