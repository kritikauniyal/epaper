<!-- Stats Cards -->
<div class="row">
    <div class="col-md-4">
        <div class="stat-card total">
            <h3><i class="fas fa-file-alt"></i> <?php echo $total_news; ?></h3>
            <p>Total News</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card pending">
            <h3><i class="fas fa-clock"></i> <?php echo $pending_news; ?></h3>
            <p>Pending Approval</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card approved">
            <h3><i class="fas fa-check-circle"></i> <?php echo $approved_news; ?></h3>
            <p>Approved News</p>
        </div>
    </div>
</div>

<!-- Recent News -->
<div class="card mt-4">
    <div class="card-header">
        <h5>Recent News</h5>
        <a href="<?php echo base_url('reporter/add_news'); ?>" class="btn btn-primary btn-sm float-end">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>
    <div class="card-body">
        <?php if(empty($recent_news)): ?>
            <div class="text-center py-5">
                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No news submitted yet</h5>
                <p>Start by adding your first news article</p>
                <a href="<?php echo base_url('reporter/add_news'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First News
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($recent_news as $news): ?>
                <div class="col-md-6">
                    <div class="card news-card">
                        <div class="card-body">
                            <h6 class="card-title"><?php echo substr($news['title'], 0, 60); ?><?php echo strlen($news['title']) > 60 ? '...' : ''; ?></h6>
                            <p class="card-text text-muted small">
                                <i class="fas fa-tag"></i> <?php echo $news['category']; ?> | 
                                <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($news['created_at'])); ?>
                            </p>
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-<?php echo ($news['status'] == 'approved') ? 'success' : 'warning'; ?>">
                                    <?php echo ucfirst($news['status']); ?>
                                </span>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-footer text-center">
        <a href="<?php echo base_url('reporter/my_news'); ?>" class="btn btn-link">View All News <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

<!-- Quick Actions -->
