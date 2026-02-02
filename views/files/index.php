<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dosya Yönetimi</h2>
    <form action="<?php echo URLROOT; ?>/files/upload" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
        <div class="input-group">
            <input type="file" class="form-control bg-dark text-white border-secondary" id="inputGroupFile04" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
            <button class="btn btn-primary" type="submit" id="inputGroupFileAddon04">Yükle</button>
        </div>
    </form>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Dosya Adı</th>
                    <th>Tür</th>
                    <th>Boyut</th>
                    <th>Yükleyen</th>
                    <th>Tarih</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['files'] as $f) : ?>
                <tr>
                    <td><i class="fa fa-file-pdf me-2 text-danger"></i> <?php echo $f->file_name; ?></td>
                    <td><?php echo $f->file_type; ?></td>
                    <td><?php echo round($f->file_size / 1024, 2); ?> KB</td>
                    <td><?php echo $f->user_name; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($f->created_at)); ?></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-light me-1"><i class="fa fa-download"></i></button>
                        <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
