<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Ziyaretçi Takibi</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#visitorModal">
        <i class="fa fa-plus me-2"></i> Yeni Kayıt
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Ad Soyad</th>
                    <th>Firma</th>
                    <th>Amaç</th>
                    <th>Giriş</th>
                    <th>Çıkış</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['visitors'] as $v) : ?>
                <tr>
                    <td><?php echo $v->name; ?></td>
                    <td><?php echo $v->company; ?></td>
                    <td><?php echo $v->purpose; ?></td>
                    <td><?php echo date('d.m.Y H:i', strtotime($v->entry_time)); ?></td>
                    <td><?php echo $v->exit_time ? date('d.m.Y H:i', strtotime($v->exit_time)) : '<span class="text-warning">İçeride</span>'; ?></td>
                    <td class="text-end">
                        <?php if(!$v->exit_time): ?>
                        <a href="<?php echo URLROOT; ?>/visitors/exit/<?php echo $v->id; ?>" class="btn btn-sm btn-outline-danger">Çıkış Yap</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Visitor Modal -->
<div class="modal fade" id="visitorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form action="<?php echo URLROOT; ?>/visitors/add" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Yeni Ziyaretçi Kaydı</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ad Soyad</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Firma</label>
                        <input type="text" name="company" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ziyaret Amacı</label>
                        <textarea name="purpose" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
