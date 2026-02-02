<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Teklif Yönetimi</h2>
    <a href="<?php echo URLROOT; ?>/sales/create_proposal" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i> Yeni Teklif
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Müşteri</th>
                    <th>Tutar</th>
                    <th>Geçerlilik</th>
                    <th>Durum</th>
                    <th>Tarih</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['proposals'] as $proposal) : ?>
                <tr>
                    <td><?php echo $proposal->customer_name; ?></td>
                    <td>₺<?php echo number_format($proposal->total_amount, 2); ?></td>
                    <td><?php echo date('d.m.Y', strtotime($proposal->valid_until)); ?></td>
                    <td>
                        <?php
                        $badge = 'bg-secondary';
                        $statusText = 'Taslak';
                        switch($proposal->status) {
                            case 'sent': $badge = 'bg-info'; $statusText = 'Gönderildi'; break;
                            case 'accepted': $badge = 'bg-success'; $statusText = 'Onaylandı'; break;
                            case 'rejected': $badge = 'bg-danger'; $statusText = 'Reddedildi'; break;
                        }
                        ?>
                        <span class="badge <?php echo $badge; ?>"><?php echo $statusText; ?></span>
                    </td>
                    <td><?php echo date('d.m.Y', strtotime($proposal->created_at)); ?></td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                İşlem
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark">
                                <li><a class="dropdown-item text-success" href="<?php echo URLROOT; ?>/sales/status/<?php echo $proposal->id; ?>/accepted">Onayla</a></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo URLROOT; ?>/sales/status/<?php echo $proposal->id; ?>/rejected">Reddet</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#">PDF İndir</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
