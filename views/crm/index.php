<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Müşteri Listesi</h2>
    <a href="<?php echo URLROOT; ?>/crm/add" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i> Yeni Müşteri
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Ad / Ünvan</th>
                    <th>Tür</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Kayıt Tarihi</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['customers'] as $customer) : ?>
                <tr>
                    <td><?php echo $customer->name; ?></td>
                    <td>
                        <span class="badge <?php echo $customer->type == 'corporate' ? 'bg-info' : 'bg-secondary'; ?>">
                            <?php echo $customer->type == 'corporate' ? 'Kurumsal' : 'Bireysel'; ?>
                        </span>
                    </td>
                    <td><?php echo $customer->email; ?></td>
                    <td><?php echo $customer->phone; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($customer->created_at)); ?></td>
                    <td class="text-end">
                        <a href="<?php echo URLROOT; ?>/crm/edit/<?php echo $customer->id; ?>" class="btn btn-sm btn-outline-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <form action="<?php echo URLROOT; ?>/crm/delete/<?php echo $customer->id; ?>" method="POST" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($data['customers'])) : ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Müşteri bulunamadı.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
