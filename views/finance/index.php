<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-success bg-opacity-10 border-success p-3">
            <h6 class="text-success">Toplam Gelir</h6>
            <h3>₺<?php echo number_format($data['summary']->total_income ?? 0, 2); ?></h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-danger bg-opacity-10 border-danger p-3">
            <h6 class="text-danger">Toplam Gider</h6>
            <h3>₺<?php echo number_format($data['summary']->total_expense ?? 0, 2); ?></h3>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Faturalar</h2>
    <a href="<?php echo URLROOT; ?>/finance/transactions" class="btn btn-outline-light">
        <i class="fa fa-exchange-alt me-2"></i> Gelir/Gider Hareketleri
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>Fatura No</th>
                    <th>Müşteri</th>
                    <th>Tutar</th>
                    <th>Vade</th>
                    <th>Durum</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['invoices'] as $invoice) : ?>
                <tr>
                    <td><?php echo $invoice->invoice_number; ?></td>
                    <td><?php echo $invoice->customer_name; ?></td>
                    <td>₺<?php echo number_format($invoice->total_amount, 2); ?></td>
                    <td><?php echo date('d.m.Y', strtotime($invoice->due_date)); ?></td>
                    <td>
                        <span class="badge <?php echo $invoice->status == 'paid' ? 'bg-success' : 'bg-warning'; ?>">
                            <?php echo $invoice->status == 'paid' ? 'Ödendi' : 'Bekliyor'; ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="<?php echo URLROOT; ?>/finance/e_invoice/<?php echo $invoice->id; ?>" class="btn btn-sm btn-outline-info">
                            <i class="fa fa-cloud-upload-alt"></i> E-Fatura
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
