<?php require APPROOT . '/views/layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Projeler</h2>
    <a href="#" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i> Yeni Proje
    </a>
</div>

<div class="row">
    <?php foreach($data['projects'] as $project) : ?>
    <div class="col-md-4 mb-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <h5><?php echo $project->name; ?></h5>
                <span class="badge bg-info"><?php echo $project->status; ?></span>
            </div>
            <p class="text-muted small mt-2"><?php echo $project->customer_name; ?></p>
            <p><?php echo substr($project->description, 0, 100); ?>...</p>
            <div class="mt-auto">
                <div class="progress bg-dark mb-2" style="height: 10px;">
                    <div class="progress-bar bg-primary" style="width: 45%;"></div>
                </div>
                <div class="d-flex justify-content-between small text-muted">
                    <span>Vade: <?php echo date('d.m.Y', strtotime($project->end_date)); ?></span>
                    <span>45%</span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
