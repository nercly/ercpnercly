<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?php echo URLROOT; ?>/orders" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-2"></i> Geri Dön
    </a>
</div>

<div class="card p-4">
    <h3 class="mb-4">Yeni Sipariş Oluştur</h3>
    <form action="<?php echo URLROOT; ?>/orders/add" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Müşteri Seçin</label>
                <select name="customer_id" class="form-select bg-dark text-white border-secondary" required>
                    <option value="">Seçiniz...</option>
                    <?php foreach($data['customers'] as $customer): ?>
                        <option value="<?php echo $customer->id; ?>"><?php echo $customer->name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Kargo Metodu</label>
                <input type="text" name="shipping_method" class="form-control bg-dark text-white border-secondary" placeholder="Örn: Aras Kargo, Yurtiçi Kargo" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Toplam Tutar (₺)</label>
                <input type="number" step="0.01" name="total_amount" class="form-control bg-dark text-white border-secondary" required>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5">Siparişi Kaydet</button>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
