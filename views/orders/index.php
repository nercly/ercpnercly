<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Sipariş Takibi</h2>
    <a href="<?php echo URLROOT; ?>/orders/add" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i> Yeni Sipariş
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Müşteri</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>Kargo Metodu</th>
                    <th>Takip No</th>
                    <th>Tarih</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['orders'] as $order) : ?>
                <tr>
                    <td><?php echo $order->order_number; ?></td>
                    <td><?php echo $order->customer_name; ?></td>
                    <td>₺<?php echo number_format($order->total_amount, 2); ?></td>
                    <td>
                        <?php
                        $badge = 'bg-secondary';
                        switch($order->status) {
                            case 'pending': $badge = 'bg-warning text-dark'; break;
                            case 'processing': $badge = 'bg-info'; break;
                            case 'shipped': $badge = 'bg-primary'; break;
                            case 'delivered': $badge = 'bg-success'; break;
                            case 'cancelled': $badge = 'bg-danger'; break;
                        }
                        ?>
                        <span class="badge <?php echo $badge; ?>"><?php echo $order->status; ?></span>
                    </td>
                    <td><?php echo $order->shipping_method; ?></td>
                    <td><?php echo $order->tracking_number ?? '-'; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($order->created_at)); ?></td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $order->id; ?>">
                            <i class="fa fa-truck"></i>
                        </button>
                    </td>
                </tr>

                <!-- Status Update Modal -->
                <div class="modal fade" id="statusModal<?php echo $order->id; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content bg-dark text-white">
                            <form action="<?php echo URLROOT; ?>/orders/update_status/<?php echo $order->id; ?>" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <div class="modal-header border-secondary">
                                    <h5 class="modal-title">Sipariş Durumunu Güncelle</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Durum</label>
                                        <select name="status" class="form-select bg-dark text-white border-secondary">
                                            <option value="pending" <?php echo $order->status == 'pending' ? 'selected' : ''; ?>>Beklemede</option>
                                            <option value="processing" <?php echo $order->status == 'processing' ? 'selected' : ''; ?>>Hazırlanıyor</option>
                                            <option value="shipped" <?php echo $order->status == 'shipped' ? 'selected' : ''; ?>>Kargoya Verildi</option>
                                            <option value="delivered" <?php echo $order->status == 'delivered' ? 'selected' : ''; ?>>Teslim Edildi</option>
                                            <option value="cancelled" <?php echo $order->status == 'cancelled' ? 'selected' : ''; ?>>İptal Edildi</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kargo Takip No</label>
                                        <input type="text" name="tracking_number" class="form-control bg-dark text-white border-secondary" value="<?php echo $order->tracking_number; ?>">
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                    <button type="submit" class="btn btn-primary">Güncelle</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
