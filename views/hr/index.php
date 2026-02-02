<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>İzin Yönetimi</h2>
    <div>
        <a href="<?php echo URLROOT; ?>/hr/payroll" class="btn btn-outline-info me-2">
            <i class="fa fa-money-check-alt"></i> Bordrolar
        </a>
        <a href="<?php echo URLROOT; ?>/hr/leave_add" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> İzin Talebi
        </a>
    </div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Personel</th>
                    <th>Tür</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['leaves'] as $leave) : ?>
                <tr>
                    <td><?php echo $leave->user_name; ?></td>
                    <td><?php echo $leave->type; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($leave->start_date)); ?></td>
                    <td><?php echo date('d.m.Y', strtotime($leave->end_date)); ?></td>
                    <td>
                        <?php
                        $badge = 'bg-secondary';
                        switch($leave->status) {
                            case 'pending': $badge = 'bg-warning text-dark'; break;
                            case 'approved': $badge = 'bg-success'; break;
                            case 'rejected': $badge = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?php echo $badge; ?>"><?php echo $leave->status; ?></span>
                    </td>
                    <td><?php echo date('d.m.Y', strtotime($leave->created_at)); ?></td>
                    <td class="text-end">
                        <?php if($_SESSION['role'] == 'admin' && $leave->status == 'pending'): ?>
                        <a href="<?php echo URLROOT; ?>/hr/leave_status/<?php echo $leave->id; ?>/approved" class="btn btn-sm btn-outline-success">Onayla</a>
                        <a href="<?php echo URLROOT; ?>/hr/leave_status/<?php echo $leave->id; ?>/rejected" class="btn btn-sm btn-outline-danger">Reddet</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
