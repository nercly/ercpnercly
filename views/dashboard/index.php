<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted">Toplam Müşteri</h6>
                    <h3>128</h3>
                </div>
                <div class="text-primary fs-2">
                    <i class="fa fa-users"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-success"><i class="fa fa-arrow-up"></i> 12%</span> <small>bu ay</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted">Aktif Projeler</h6>
                    <h3>15</h3>
                </div>
                <div class="text-warning fs-2">
                    <i class="fa fa-project-diagram"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-success"><i class="fa fa-plus"></i> 2</span> <small>yeni</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted">Aylık Gelir</h6>
                    <h3>₺45.200</h3>
                </div>
                <div class="text-success fs-2">
                    <i class="fa fa-lira-sign"></i>
                </div>
            </div>
            <div class="mt-2">
                <span class="text-danger"><i class="fa fa-arrow-down"></i> 5%</span> <small>geçen aya göre</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted">Açık Görevler</h6>
                    <h3>42</h3>
                </div>
                <div class="text-info fs-2">
                    <i class="fa fa-tasks"></i>
                </div>
            </div>
            <div class="mt-2">
                <small>12 tanesinin vadesi geçti</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card p-4">
            <h5>Satış Analizi</h5>
            <canvas id="salesChart" height="300"></canvas>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card p-4">
            <h5>Son Aktiviteler</h5>
            <ul class="list-group list-group-flush bg-transparent">
                <li class="list-group-item bg-transparent text-white border-secondary px-0">
                    <small class="text-muted">10 dk önce</small>
                    <p class="mb-0">Yeni bir teklif oluşturuldu: <strong>#TK-2023-01</strong></p>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0">
                    <small class="text-muted">2 saat önce</small>
                    <p class="mb-0">"Web Tasarım" projesi tamamlandı.</p>
                </li>
                <li class="list-group-item bg-transparent text-white border-secondary px-0">
                    <small class="text-muted">4 saat önce</small>
                    <p class="mb-0">Yeni müşteri kaydı: <strong>Ahmet Yılmaz</strong></p>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran'],
                datasets: [{
                    label: 'Satışlar (₺)',
                    data: [12000, 19000, 3000, 5000, 22000, 30000],
                    borderColor: '#3f51b5',
                    backgroundColor: 'rgba(63, 81, 181, 0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#333' },
                        ticks: { color: '#b0b0b0' }
                    },
                    x: {
                        grid: { color: '#333' },
                        ticks: { color: '#b0b0b0' }
                    }
                },
                plugins: {
                    legend: { labels: { color: '#b0b0b0' } }
                }
            }
        });
    });
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
