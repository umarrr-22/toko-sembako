

<?php $__env->startSection('title', 'Daftar Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-3 px-md-4 py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div class="mb-3 mb-md-0">
            <h4 class="mb-0 text-orange">
                <i class="fas fa-box-open me-2"></i>Daftar Barang
            </h4>
            <p class="text-muted mb-0">Kelola inventaris barang Anda</p>
        </div>
        <div class="d-flex flex-column flex-md-row w-100 w-md-auto">
            <form action="<?php echo e(route('barang.filter')); ?>" method="GET" class="me-md-2 mb-2 mb-md-0 w-100">
                <select name="kelompok_id" onchange="this.form.submit()" 
                        class="form-select form-select-sm border-orange w-100">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = $kelompokBarang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelompok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kelompok->id); ?>" <?php echo e(request('kelompok_id') == $kelompok->id ? 'selected' : ''); ?>>
                        <?php echo e($kelompok->nama_kelompok); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </form>
            <a href="<?php echo e(route('barang.create')); ?>" class="btn btn-orange btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr style="background-color: #f97316; color: white;">
                            <th width="5%" class="ps-3">#</th>
                            <th width="8%">Foto</th>
                            <th width="12%" class="d-none d-md-table-cell">Kode</th>
                            <th>Barang</th>
                            <th class="d-none d-md-table-cell">Kategori</th>
                            <th width="12%" class="d-none d-md-table-cell">Harga</th>
                            <th width="8%">Stok</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $barang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-bottom">
                            <td class="ps-3"><?php echo e($loop->iteration); ?></td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <?php if($item->foto_barang && Storage::disk('public')->exists($item->foto_barang)): ?>
                                    <div class="photo-container bg-orange-light rounded-circle d-flex align-items-center justify-content-center"
                                         onclick="showImageModal('<?php echo e(asset("storage/$item->foto_barang")); ?>', '<?php echo e($item->nama_barang); ?>')">
                                        <img src="<?php echo e(asset("storage/$item->foto_barang")); ?>" 
                                             alt="<?php echo e($item->nama_barang); ?>" 
                                             class="img-thumbnail rounded-circle border-orange"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    </div>
                                    <?php else: ?>
                                    <div class="photo-container bg-orange-light rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-box text-orange" style="font-size: 1.5rem;"></i>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-muted d-none d-md-table-cell"><?php echo e($item->kode_barang); ?></td>
                            <td class="fw-bold">
                                <div><?php echo e($item->nama_barang); ?></div>
                                <div class="d-md-none text-muted small"><?php echo e($item->kode_barang); ?></div>
                                <div class="d-md-none">
                                    <span class="badge bg-white text-orange border border-orange">
                                        <?php echo e($item->kelompokBarang->nama_kelompok); ?>

                                    </span>
                                </div>
                                <div class="d-md-none text-nowrap">Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="badge bg-white text-orange border border-orange">
                                    <?php echo e($item->kelompokBarang->nama_kelompok); ?>

                                </span>
                            </td>
                            <td class="text-nowrap d-none d-md-table-cell">Rp <?php echo e(number_format($item->harga, 0, ',', '.')); ?></td>
                            <td>
                                <span class="badge <?php echo e($item->stok > 10 ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning'); ?>">
                                    <?php echo e($item->stok); ?> pcs
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <a href="<?php echo e(route('barang.edit', $item->id)); ?>" 
                                       class="btn btn-sm btn-outline-orange btn-icon me-1"
                                       data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('barang.destroy', $item->id)); ?>" method="POST" 
                                          class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon"
                                                data-bs-toggle="tooltip" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Tidak ada data barang</p>
                                    <a href="<?php echo e(route('barang.create')); ?>" class="btn btn-orange btn-sm mt-2">
                                        <i class="fas fa-plus me-1"></i> Tambah Barang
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
</div>

<!-- Modal Image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #f97316; color: white;">
                <h5 class="modal-title" id="modalImageTitle"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <img id="modalImagePreview" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<style>
    .photo-container {
        width: 50px;
        height: 50px;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .photo-container:hover {
        transform: scale(1.05);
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
    
    @media (max-width: 767.98px) {
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .table td, .table th {
            padding: 0.75rem 0.5rem;
        }
        
        .btn-icon {
            width: 28px;
            height: 28px;
            font-size: 0.8rem;
        }
    }
</style>

<script>
    function showImageModal(src, title) {
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        document.getElementById('modalImagePreview').src = src;
        document.getElementById('modalImageTitle').textContent = title;
        modal.show();
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/barang/index.blade.php ENDPATH**/ ?>