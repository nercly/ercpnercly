<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?php echo URLROOT; ?>/crm" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-2"></i> Geri Dön
    </a>
</div>

<div class="card p-4">
    <h3 class="mb-4">Yeni Müşteri Ekle</h3>
    <form action="<?php echo URLROOT; ?>/crm/add" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Müşteri Türü</label>
                <select name="type" class="form-select bg-dark text-white border-secondary">
                    <option value="individual">Bireysel</option>
                    <option value="corporate">Kurumsal</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ad Soyad / Şirket Ünvanı</label>
                <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vergi Dairesi</label>
                <input type="text" name="tax_office" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vergi / TC No</label>
                <input type="text" name="tax_number" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Adres</label>
                <textarea name="address" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Notlar</label>
                <textarea name="notes" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5">Kaydet</button>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
