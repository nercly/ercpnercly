<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?php echo URLROOT; ?>/projects/tasks" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-2"></i> Geri Dön
    </a>
</div>

<div class="card p-4">
    <h3 class="mb-4">Yeni Görev Atama</h3>
    <form action="<?php echo URLROOT; ?>/projects/add_task" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Proje Seçin</label>
                <select name="project_id" class="form-select bg-dark text-white border-secondary" required>
                    <option value="">Seçiniz...</option>
                    <?php foreach($data['projects'] as $project): ?>
                        <option value="<?php echo $project->id; ?>"><?php echo $project->name; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Sorumlu (Personel ID)</label>
                <input type="number" name="assigned_to" class="form-control bg-dark text-white border-secondary">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Görev Başlığı</label>
                <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Öncelik</label>
                <select name="priority" class="form-select bg-dark text-white border-secondary">
                    <option value="low">Düşük</option>
                    <option value="medium" selected>Orta</option>
                    <option value="high">Yüksek</option>
                    <option value="urgent">Acil</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Son Tarih</label>
                <input type="date" name="due_date" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label">Açıklama</label>
                <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary px-5">Görevi Ata</button>
        </div>
    </form>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
