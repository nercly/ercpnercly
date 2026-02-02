<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stok Listesi</h2>
    <div>
        <a href="<?php echo URLROOT; ?>/inventory/categories" class="btn btn-outline-info me-2">
            <i class="fa fa-list"></i> Kategoriler
        </a>
        <a href="<?php echo URLROOT; ?>/inventory/add" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Yeni Ürün
        </a>
    </div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Ürün Adı</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Birim</th>
                    <th>Fiyat</th>
                    <th>Durum</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data['products'] as $product) : ?>
                <tr>
                    <td><?php echo $product->sku; ?></td>
                    <td><?php echo $product->name; ?></td>
                    <td><?php echo $product->category_name ?? 'Genel'; ?></td>
                    <td><?php echo $product->stock_quantity; ?></td>
                    <td><?php echo $product->unit; ?></td>
                    <td>₺<?php echo number_format($product->price, 2); ?></td>
                    <td>
                        <?php if($product->stock_quantity <= $product->min_stock_level): ?>
                            <span class="badge bg-danger">Kritik Stok</span>
                        <?php else: ?>
                            <span class="badge bg-success">Yeterli</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-warning"><i class="fa fa-edit"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
