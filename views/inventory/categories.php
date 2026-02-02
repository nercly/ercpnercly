<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="mb-3">Yeni Kategori Ekle</h5>
            <form action="<?php echo URLROOT; ?>/inventory/categories" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <div class="mb-3">
                    <label class="form-label">Kategori Adı</label>
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ekle</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-3">Kategoriler</h5>
            <div class="table-responsive">
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th>Kategori Adı</th>
                            <th class="text-end">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['categories'] as $cat): ?>
                        <tr>
                            <td><?php echo $cat->name; ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
