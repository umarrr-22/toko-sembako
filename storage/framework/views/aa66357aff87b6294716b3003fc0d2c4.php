

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Kelompok Barang</h2>
    </div>
    
    <div class="card-body">
        <form action="<?php echo e(route('kelompok-barang.update', $kelompokBarang->id)); ?>" method="POST" class="form-edit">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label for="nama_kelompok" class="form-label">Nama Kelompok</label>
                <input type="text" name="nama_kelompok" id="nama_kelompok" 
                       class="form-control" required
                       value="<?php echo e($kelompokBarang->nama_kelompok); ?>"
                       placeholder="Masukkan nama kelompok barang">
                <div class="form-error" id="nama_kelompok_error"></div>
            </div>
            
            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" 
                          class="form-control" 
                          placeholder="Masukkan deskripsi (opsional)"><?php echo e($kelompokBarang->deskripsi); ?></textarea>
            </div>
            
            <div class="form-actions">
                <a href="<?php echo e(route('kelompok-barang.index')); ?>" class="btn btn-secondary">
                    <i class="fas fa-times mr-2"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-edit {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }
    
    .form-control {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    .form-control:focus {
        border-color: #3b82f6;
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-error {
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 2rem;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.form-edit');
        const namaKelompokInput = document.getElementById('nama_kelompok');
        const namaKelompokError = document.getElementById('nama_kelompok_error');
        
        // Validasi saat form submit
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validasi nama kelompok
            if (namaKelompokInput.value.trim() === '') {
                namaKelompokError.textContent = 'Nama kelompok harus diisi';
                namaKelompokInput.classList.add('border-red-500');
                isValid = false;
            } else {
                namaKelompokError.textContent = '';
                namaKelompokInput.classList.remove('border-red-500');
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        // Live validation
        namaKelompokInput.addEventListener('input', function() {
            if (this.value.trim() === '') {
                namaKelompokError.textContent = 'Nama kelompok harus diisi';
                this.classList.add('border-red-500');
            } else {
                namaKelompokError.textContent = '';
                this.classList.remove('border-red-500');
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\toko-sembako\resources\views/kelompok-barang/edit.blade.php ENDPATH**/ ?>