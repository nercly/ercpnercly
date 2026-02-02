<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?php echo URLROOT; ?>/inventory" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-2"></i> Geri Dön
    </a>
</div>

<div class="card p-4">
    <h3 class="mb-4">Yeni Ürün Ekle</h3>
    <form action="<?php echo URLROOT; ?>/inventory/add" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select bg-dark text-white border-secondary">
                    <option value="">Seçiniz...</option>
                    <?php foreach($data['categories'] as $cat): ?>
                        <option value="<?php echo $cat->id; ?>"><?php echo $cat->name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Kodu (SKU)</label>
                <input type="text" name="sku" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Ürün Adı</label>
                <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Fiyat (₺)</label>
                <input type="number" step="0.01" name="price" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stok Miktarı</label>
                <input type="number" name="stock_quantity" class="form-control bg-dark text-white border-secondary" value="0">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Birim</label>
                <input type="text" name="unit" class="form-control bg-dark text-white border-secondary" value="Adet">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Min. Stok Uyarısı</label>
                <input type="number" name="min_stock_level" class="form-control bg-dark text-white border-secondary" value="5">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5">Ürünü Kaydet</button>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
