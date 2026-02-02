<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?php echo URLROOT; ?>/hr" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-2"></i> İzinler
    </a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Maaş & Bordro Yönetimi</h2>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Personel</th>
                    <th>Dönem</th>
                    <th>Baz Maaş</th>
                    <th>Prim/Ek</th>
                    <th>Kesinti</th>
                    <th>Net Maaş</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['payroll'] as $p) : ?>
                <tr>
                    <td><?php echo $p->user_name; ?></td>
                    <td><?php echo $p->month . '/' . $p->year; ?></td>
                    <td>₺<?php echo number_format($p->base_salary, 2); ?></td>
                    <td>₺<?php echo number_format($p->bonuses, 2); ?></td>
                    <td>₺<?php echo number_format($p->deductions, 2); ?></td>
                    <td class="text-success fw-bold">₺<?php echo number_format($p->net_salary, 2); ?></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-light"><i class="fa fa-print"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
