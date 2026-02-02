<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="mb-3">Yeni Gelir/Gider Ekle</h5>
            <form action="<?php echo URLROOT; ?>/finance/add_transaction" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <div class="mb-3">
                    <label class="form-label">Tür</label>
                    <select name="type" class="form-select bg-dark text-white border-secondary">
                        <option value="income">Gelir (+)</option>
                        <option value="expense">Gider (-)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control bg-dark text-white border-secondary" placeholder="Örn: Kira, Satış, Maaş">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tutar (₺)</label>
                    <input type="number" step="0.01" name="amount" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tarih</label>
                    <input type="date" name="date" class="form-control bg-dark text-white border-secondary" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Açıklama</label>
                    <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Kaydet</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-3">Son Hareketler</h5>
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>Tarih</th>
                            <th>Kategori</th>
                            <th>Açıklama</th>
                            <th>Tutar</th>
                            <th>Tür</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['transactions'] as $t): ?>
                        <tr>
                            <td><?php echo date('d.m.Y', strtotime($t->date)); ?></td>
                            <td><?php echo $t->category; ?></td>
                            <td><?php echo $t->description; ?></td>
                            <td class="<?php echo $t->type == 'income' ? 'text-success' : 'text-danger'; ?>">
                                ₺<?php echo number_format($t->amount, 2); ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $t->type == 'income' ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo $t->type == 'income' ? 'Gelir' : 'Gider'; ?>
                                </span>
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
