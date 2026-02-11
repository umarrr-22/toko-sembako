

<?php $__env->startSection('header', 'Edit Barang'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-3 px-md-4 py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3 p-md-4">
            <form action="<?php echo e(route('barang.update', $barang->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-3">
                    <label for="kelompok_barang_id" class="form-label">Kelompok Barang</label>
                    <select class="form-select border-orange" id="kelompok_barang_id" name="kelompok_barang_id" required>
                        <option value="">Pilih Kelompok Barang</option>
                        <?php $__currentLoopData = $kelompokBarang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kelompok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($kelompok->id); ?>" <?php echo e($barang->kelompok_barang_id == $kelompok->id ? 'selected' : ''); ?>>
                                <?php echo e($kelompok->nama_kelompok); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control border-orange" id="nama_barang" name="nama_barang" 
                        value="<?php echo e($barang->nama_barang); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control border-orange" id="deskripsi" name="deskripsi" rows="3"><?php echo e($barang->deskripsi); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text bg-orange-light border-orange">Rp</span>
                        <input type="number" class="form-control border-orange" id="harga" name="harga" 
                            value="<?php echo e($barang->harga); ?>" min="0" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="foto_barang" class="form-label">Foto Barang</label>
                    <input class="form-control border-orange" type="file" id="foto_barang" name="foto_barang" onchange="previewImage(this)">
                    
                    <div id="imagePreview" class="mt-3">
                        <?php if($barang->foto_barang): ?>
                            <div class="d-flex flex-column align-items-start">
                                <img id="previewImage" src="<?php echo e(asset('storage/' . $barang->foto_barang)); ?>" 
                                    alt="<?php echo e($barang->nama_barang); ?>" 
                                    class="img-thumbnail rounded border-orange cursor-pointer mb-2"
                                    style="max-width: 200px; height: auto;"
                                    onclick="showImageModal('<?php echo e(asset('storage/' . $barang->foto_barang)); ?>', '<?php echo e($barang->nama_barang); ?>')">
                                <div class="form-check">
                                    <input class="form-check-input border-orange" type="checkbox" id="hapus_foto" name="hapus_foto">
                                    <label class="form-check-label" for="hapus_foto">
                                        Hapus foto saat disimpan
                                    </label>
                                </div>
                            </div>
                        <?php else: ?>
                            <img id="previewImage" src="#" alt="Preview" class="img-thumbnail rounded border-orange hidden" style="max-width: 200px; height: auto;">
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-flex flex-column flex-md-row gap-2">
                    <button type="submit" class="btn btn-orange flex-grow-1 flex-md-grow-0">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                    <a href="<?php echo e(route('barang.index')); ?>" class="btn btn-outline-secondary flex-grow-1 flex-md-grow-0">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color: #f97316; color: white;">
                <h5 class="modal-title" id="modalTitle"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="modalImage" src="" alt="" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>

<style>
    .border-orange {
        border-color: #f97316 !important;
    }
    
    .bg-orange-light {
        background-color: rgba(249, 115, 22, 0.1);
    }
    
    .btn-orange {
        background-color: #f97316;
        color: white;
        border-color: #f97316;
    }
    
    .btn-orange:hover {
        background-color: #ea580c;
        border-color: #ea580c;
    }
    
    .img-thumbnail {
        object-fit: contain;
        background-color: #f8f9fa;
    }
    
    @media (max-width: 767.98px) {
        .container-fluid {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .form-control, .form-select, .input-group-text {
            font-size: 0.9rem;
            padding: 0.5rem 0.75rem;
        }
    }
</style>

<script>
    function previewImage(input) {
        const preview = document.getElementById('previewImage');
        const previewContainer = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                
                // Hide delete checkbox if exists
                const hapusFoto = document.getElementById('hapus_foto');
                if (hapusFoto) {
                    hapusFoto.checked = false;
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function showImageModal(src, title) {
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        document.getElementById('modalImage').src = src;
        document.getElementById('modalTitle').textContent = title;
        modal.show();
    }

    // Initialize Bootstrap tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/barang/edit.blade.php ENDPATH**/ ?>