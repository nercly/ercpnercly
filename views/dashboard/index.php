<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted small text-uppercase">Toplam Müşteri</h6>
                    <h3><?php echo $data['customer_count']; ?></h3>
                </div>
                <div class="text-primary fs-2">
                    <i class="fa fa-users"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-success small"><i class="fa fa-arrow-up"></i> 12%</span> <small class="text-muted">bu ay</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted small text-uppercase">Aktif Projeler</h6>
                    <h3><?php echo $data['project_count']; ?></h3>
                </div>
                <div class="text-warning fs-2">
                    <i class="fa fa-project-diagram"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-success small"><i class="fa fa-plus"></i> 2</span> <small class="text-muted">yeni</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted small text-uppercase">Aylık Gelir</h6>
                    <h3>₺<?php echo number_format($data['summary']->total_income ?? 0, 2); ?></h3>
                </div>
                <div class="text-success fs-2">
                    <i class="fa fa-lira-sign"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-danger small"><i class="fa fa-arrow-down"></i> 5%</span> <small class="text-muted">geçen aya göre</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted small text-uppercase">Açık Görevler</h6>
                    <h3>42</h3>
                </div>
                <div class="text-info fs-2">
                    <i class="fa fa-tasks"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-danger small">12 tanesinin vadesi geçti</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- BI & Smart Analytics -->
    <div class="col-md-4 mb-4">
        <div class="card p-4 border-0 bg-primary bg-opacity-10">
            <h5 class="mb-4"><i class="fa fa-brain me-2"></i> Akıllı Öngörüler (AI)</h5>
            <div class="mb-3">
                <small class="text-muted d-block">Gelecek Ay Beklenen Gelir</small>
                <h4 class="text-primary">₺<?php echo number_format($data['forecast']['expected_income_next_month'], 2); ?></h4>
                <div class="progress bg-dark" style="height: 5px;">
                    <div class="progress-bar bg-primary" style="width: 75%;"></div>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="d-flex align-items-center mb-3">
                <div class="flex-shrink-0 bg-danger rounded-circle p-2 me-3">
                    <i class="fa fa-user-minus text-white"></i>
                </div>
                <div>
                    <p class="mb-0 small fw-bold"><?php echo $data['forecast']['churn_risk_customers']; ?> Müşteri Kayıp Riski</p>
                    <small class="text-muted">Son 30 gündür aktivite yok.</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0 bg-warning rounded-circle p-2 me-3">
                    <i class="fa fa-exclamation-triangle text-dark"></i>
                </div>
                <div>
                    <p class="mb-0 small fw-bold"><?php echo $data['forecast']['inventory_optimization_alerts']; ?> Stok Önerisi</p>
                    <small class="text-muted">Minimum stok seviyesi altında ürünler.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5>Satış Analizi & Trend Tahmini</h5>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-secondary active">Gelir</button>
                    <button class="btn btn-outline-secondary">Gider</button>
                </div>
            </div>
            <canvas id="salesChart" height="280"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card p-4 border-0">
            <h5>Müşteri Segmentasyonu</h5>
            <div class="d-flex justify-content-center">
                <canvas id="segmentChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card p-4 border-0">
            <h5>Son Aktiviteler</h5>
            <ul class="list-group list-group-flush bg-transparent">
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-3">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1 fw-bold text-info">#TK-2023-01 Teklif Gönderildi</h6>
                        <small class="text-muted">10 dk önce</small>
                    </div>
                    <p class="mb-1 small text-muted">Müşteri: Arterion Ltd. Şti.</p>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-3">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1 fw-bold text-success">Yeni Tahsilat: ₺12.500</h6>
                        <small class="text-muted">2 saat önce</small>
                    </div>
                    <p class="mb-1 small text-muted">Banka Havalesi / Akbank</p>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0 py-3">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1 fw-bold text-warning">Kritik Stok Uyarısı: MacBook Air</h6>
                        <small class="text-muted">4 saat önce</small>
                    </div>
                    <p class="mb-1 small text-muted">Kalan miktar: 2 Adet</p>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran'],
                datasets: [{
                    label: 'Mevcut Satışlar',
                    data: [12000, 19000, 13000, 15000, 22000, 30000],
                    borderColor: '#3f51b5',
                    backgroundColor: 'rgba(63, 81, 181, 0.2)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Trend Tahmini',
                    data: [null, null, null, null, null, 30000, 35000, 42000],
                    borderColor: '#ff9800',
                    borderDash: [5, 5],
                    tension: 0.4,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { grid: { color: '#333' }, ticks: { color: '#b0b0b0' } },
                    x: { grid: { color: '#333' }, ticks: { color: '#b0b0b0' } }
                },
                plugins: { legend: { labels: { color: '#b0b0b0' } } }
            }
        });

        // Segment Chart
        const sctx = document.getElementById('segmentChart').getContext('2d');
        new Chart(sctx, {
            type: 'doughnut',
            data: {
                labels: ['Kurumsal', 'Bireysel', 'VIP'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: ['#3f51b5', '#009688', '#ff9800'],
                    borderWidth: 0
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom', labels: { color: '#b0b0b0' } } }
            }
        });
    });
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
