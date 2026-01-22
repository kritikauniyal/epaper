<table class="table table-hover" id="approvedTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>News Details</th>
            <th>Reporter</th>
            <th>Category</th>
            <th>Approved On</th>
            <th>Approved By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($approved_news)): ?>
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h6 class="text-muted">No Approved News</h6>
                        <p class="text-muted small">No news has been approved yet</p>
                    </div>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach($approved_news as $news): ?>
            <tr>
                <td>#<?php echo $news['id']; ?></td>
                <td>
                    <div class="news-title">
                        <?php echo substr($news['title'], 0, 50); ?>
                        <?php if(strlen($news['title']) > 50): ?>...<?php endif; ?>
                    </div>
                    <div class="news-excerpt">
                        <?php echo substr(strip_tags($news['content']), 0, 60); ?>...
                    </div>
                </td>
                <td>
                    <div class="news-meta">
                        <strong><?php echo $news['reporter_name']; ?></strong>
                        <div class="small text-muted"><?php echo $news['reporter_email']; ?></div>
                    </div>
                </td>
                <td>
                    <span class="badge bg-secondary"><?php echo $news['category']; ?></span>
                    <?php if($news['is_breaking']): ?>
                        <br><span class="badge bg-danger mt-1">Breaking</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php echo date('d M Y', strtotime($news['approved_at'])); ?>
                    <br>
                    <small class="text-muted"><?php echo date('h:i A', strtotime($news['approved_at'])); ?></small>
                </td>
                <td>
                    <div class="news-meta">
                        <?php echo $news['approved_by_name']; ?>
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-view btn-action" 
                                onclick="viewNewsDetails(<?php echo $news['id']; ?>)"
                                title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-outline-warning btn-action" 
                                onclick="undoApproval(<?php echo $news['id']; ?>)"
                                title="Undo Approval">
                            <i class="fas fa-undo"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>