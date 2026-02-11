

<?php $__env->startSection('title', 'Stok Keluar'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 text-orange">
            <i class="fas fa-arrow-up me-2"></i>Daftar Stok Keluar
        </h4>
        <p class="text-muted mb-0">Kelola pencatatan stok keluar barang</p>
    </div>
    <div>
        <button class="btn btn-outline-orange btn-sm me-2" onclick="printStokKeluar()">
            <i class="fas fa-print me-1"></i> Cetak
        </button>
        <a href="<?php echo e(route('stok-keluar.create')); ?>" class="btn btn-orange btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success mb-4">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm" id="printableArea">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr style="background-color: #f97316; color: white;">
                        <th width="5%" class="ps-3">#</th>
                        <th>Barang</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">Tanggal</th>
                        <th>Petugas</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $stokKeluar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-bottom">
                        <td class="ps-3"><?php echo e($loop->iteration); ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="photo-container bg-orange-light rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php if($item->barang->foto_barang && Storage::disk('public')->exists($item->barang->foto_barang)): ?>
                                        <img src="<?php echo e(asset('storage/'.$item->barang->foto_barang)); ?>" 
                                             alt="<?php echo e($item->barang->nama_barang); ?>" 
                                             class="img-thumbnail rounded-circle border-orange"
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <i class="fas fa-box text-orange"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo e($item->barang->nama_barang); ?></div>
                                    <small class="text-muted"><?php echo e($item->barang->kode_barang); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger">
                                -<?php echo e(number_format($item->jumlah)); ?> pcs
                            </span>
                        </td>
                        <td class="text-muted"><?php echo e($item->tanggal_keluar->format('d/m/Y')); ?></td>
                        <td><?php echo e($item->user->name); ?></td>
                        <td class="text-center">
                            <form action="<?php echo e(route('stok-keluar.destroy', $item->id)); ?>" method="POST" 
                                  class="d-inline" onsubmit="return confirm('Hapus data stok keluar ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-icon"
                                        data-bs-toggle="tooltip" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada data stok keluar</p>
                                <a href="<?php echo e(route('stok-keluar.create')); ?>" class="btn btn-orange btn-sm mt-2">
                                    <i class="fas fa-plus me-1"></i> Tambah Stok Keluar
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .photo-container {
        width: 40px;
        height: 40px;
    }
    
    .bg-orange-light {
        background-color: rgba(249, 115, 22, 0.1);
    }
    
    .text-orange {
        color: #f97316;
    }
    
    .border-orange {
        border-color: #f97316;
    }
    
    .btn-icon {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
        border-color: #f3f4f6;
    }
    
    .badge {
        font-weight: 500;
        padding: 5px 10px;
        font-size: 0.8rem;
        border-radius: 50px;
    }

    /* Print Styles */
    @media print {
        body * {
            visibility: hidden;
        }
        #printableArea, #printableArea * {
            visibility: visible;
        }
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 15px;
            margin: 0;
            border: none;
        }
        .btn, .btn-icon, .alert {
            display: none !important;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .table th {
            background-color: #f97316 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .photo-container {
            width: 30px !important;
            height: 30px !important;
        }
    }
</style>

<script>
    function printStokKeluar() {
        // Create print title
        const now = new Date();
        const printTitle = document.createElement('div');
        printTitle.innerHTML = `
            <h3 class="text-center mb-2">Laporan Stok Keluar</h3>
            <p class="text-center mb-3">Dicetak pada: ${now.toLocaleString()}</p>
            <hr class="mb-4">
        `;
        
        // Insert title
        const printableArea = document.getElementById('printableArea');
        printableArea.insertBefore(printTitle, printableArea.firstChild);
        
        // Print
        window.print();
        
        // Remove title
        printableArea.removeChild(printTitle);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/stok-keluar/index.blade.php ENDPATH**/ ?>