<table class="table table-hover" id="pendingTable">
    <thead>
        <tr>
            <th width="40">
                <input type="checkbox" id="selectAllPending" onchange="selectAllPending()">
            </th>
            <th>ID</th>
            <th>News Details</th>
            <th>Reporter</th>
            <th>Category</th>
            <th>Submitted</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($pending_news)): ?>
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h6 class="text-muted">No Pending News</h6>
                        <p class="text-muted small">All news submissions have been reviewed</p>
                    </div>
                </td>
            </tr>
        <?php else: ?>
            <?php foreach($pending_news as $news): ?>
            <tr>
                <td>
                    <input type="checkbox" class="pending-checkbox" value="<?php echo $news['id']; ?>">
                </td>
                <td>#<?php echo $news['id']; ?></td>
                <td>
                    <div class="news-title">
                        <?php echo substr($news['title'], 0, 50); ?>
                        <?php if(strlen($news['title']) > 50): ?>...<?php endif; ?>
                    </div>
                    <div class="news-excerpt">
                        <?php echo substr(strip_tags($news['content']), 0, 60); ?>...
                    </div>
                    <div class="news-meta">
                        <span class="date-badge">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo date('h:i A', strtotime($news['created_at'])); ?>
                        </span>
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
                    <?php echo date('d M Y', strtotime($news['created_at'])); ?>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-view btn-action" 
                                onclick="viewNewsDetails(<?php echo $news['id']; ?>)"
                                title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-approve btn-action" 
                                onclick="approveSingleNews(<?php echo $news['id']; ?>)"
                                title="Approve">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn btn-reject btn-action" 
                                onclick="showRejectModal(<?php echo $news['id']; ?>)"
                                title="Reject">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>