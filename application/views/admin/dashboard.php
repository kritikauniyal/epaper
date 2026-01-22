<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card pending">
            <h4><i class="fas fa-clock"></i> <?php echo $stats->pending_news; ?></h4>
            <p>Pending News</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card approved">
            <h4><i class="fas fa-check"></i> <?php echo $stats->approved_news; ?></h4>
            <p>Approved News</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card reporters">
            <h4><i class="fas fa-user"></i> <?php echo $stats->total_reporters; ?></h4>
            <p>Total Reporters</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card placements">
            <h4><i class="fas fa-file-alt"></i> <?php echo $stats->today_placements; ?></h4>
            <p>Today's Placements</p>
        </div>
    </div>
</div>

<!-- Pending News -->
<div class="card mt-4 d-none">
    <div class="card-header">
        <h5>Recent Pending News</h5>
    </div>
    <div class="card-body">
        <?php if(empty($pending_news)): ?>
            <p class="text-muted">No pending news</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Reporter</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pending_news as $news): ?>
                        <tr>
                            <td><?php echo substr($news['title'], 0, 50); ?>...</td>
                            <td><?php echo $news['reporter_name']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $news['category']; ?></span></td>
                            <td><?php echo date('d M Y', strtotime($news['created_at'])); ?></td>
                            <td>
                                <a href="<?php echo base_url('admin/edit_news/'.$news['id']); ?>" class="btn btn-sm btn-primary">Review</a>
                                <a href="<?php echo base_url('admin/approve_news/'.$news['id']); ?>" class="btn btn-sm btn-success">Approve</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>