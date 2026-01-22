<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
        /* Custom styles for approvals page */
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }
        
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
            border: none;
            padding: 12px 25px;
            position: relative;
            border-radius: 0;
            margin-bottom: -2px;
        }
        
        .nav-tabs .nav-link:hover {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            background-color: transparent;
            border-bottom: 3px solid #0d6efd;
        }
        
        .nav-tabs .nav-link .badge {
            font-size: 0.7em;
            margin-left: 5px;
        }
        
        .table th {
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            padding: 12px 15px;
            white-space: nowrap;
        }
        
        .table td {
            vertical-align: middle;
            padding: 12px 15px;
        }
        
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        
        .btn-approve {
            background-color: #28a745;
            color: white;
        }
        
        .btn-approve:hover {
            background-color: #218838;
            color: white;
        }
        
        .btn-reject {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-reject:hover {
            background-color: #c82333;
            color: white;
        }
        
        .btn-view {
            background-color: #0d6efd;
            color: white;
        }
        
        .btn-view:hover {
            background-color: #0b5ed7;
            color: white;
        }
        
        .news-title {
            font-weight: 600;
            color: #212529;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .news-content {
            color: #495057;
            font-size: 0.9rem;
            margin-top: 5px;
            line-height: 1.4;
            max-height: 60px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        
        .category-badge {
            font-size: 0.8rem;
            padding: 4px 10px;
        }
        
        .reporter-name {
            font-weight: 500;
            color: #212529;
            font-size: 0.9rem;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: transform 0.2s;
            height: 100%;
        }
        
        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 15px;
        }
        
        .date-badge {
            background: #e9ecef;
            color: #495057;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            display: inline-block;
            margin-top: 5px;
        }
        
        .rejection-reason {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .btn-outline-custom {
            border: 1px solid #dee2e6;
            color: #495057;
        }
        
        .btn-outline-custom:hover {
            background-color: #f8f9fa;
            border-color: #adb5bd;
        }
        
        .alert-custom {
            border-left: 4px solid;
            border-radius: 8px;
        }
    </style>
                
                <!-- Flash messages -->
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #ffc10720, #ffc10740);" 
                             onclick="showTab('pending')">
                            <div class="stats-icon text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stats-number"><?php echo $stats['pending']; ?></div>
                            <div class="stats-label">Pending Review</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #28a74520, #28a74540);"
                             onclick="showTab('approved')">
                            <div class="stats-icon text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stats-number"><?php echo $stats['approved']; ?></div>
                            <div class="stats-label">Approved News</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #dc354520, #dc354540);"
                             onclick="showTab('rejected')">
                            <div class="stats-icon text-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="stats-number"><?php echo $stats['rejected']; ?></div>
                            <div class="stats-label">Rejected News</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card" style="background: linear-gradient(135deg, #0d6efd20, #0d6efd40);">
                            <div class="stats-icon text-primary">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <div class="stats-number"><?php echo $stats['total']; ?></div>
                            <div class="stats-label">Total News</div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Tabs Card -->
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="approvalTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo ($active_tab == 'pending') ? 'active' : ''; ?>" 
                                        id="pending-tab" data-bs-toggle="tab" 
                                        data-bs-target="#pending-content" type="button" role="tab">
                                    <i class="fas fa-clock me-2"></i>Pending Approval
                                    <span class="badge bg-warning ms-2"><?php echo $stats['pending']; ?></span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo ($active_tab == 'approved') ? 'active' : ''; ?>" 
                                        id="approved-tab" data-bs-toggle="tab" 
                                        data-bs-target="#approved-content" type="button" role="tab">
                                    <i class="fas fa-check-circle me-2"></i>Approved News
                                    <span class="badge bg-success ms-2"><?php echo $stats['approved']; ?></span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo ($active_tab == 'rejected') ? 'active' : ''; ?>" 
                                        id="rejected-tab" data-bs-toggle="tab" 
                                        data-bs-target="#rejected-content" type="button" role="tab">
                                    <i class="fas fa-times-circle me-2"></i>Rejected News
                                    <span class="badge bg-danger ms-2"><?php echo $stats['rejected']; ?></span>
                                </button>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card-body">
                        <div class="tab-content" id="approvalTabContent">
                            
                            <!-- PENDING NEWS TAB -->
                            <div class="tab-pane fade <?php echo ($active_tab == 'pending') ? 'show active' : ''; ?>" 
                                 id="pending-content" role="tabpanel">
                                
                                <!-- Pending News Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="50">#</th>
                                                <th>News Details</th>
                                                <th>Reporter</th>
                                                <th>Submitted</th>
                                                <th>Status</th>
                                                <th width="180">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($pending_news)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <div class="empty-state">
                                                            <i class="fas fa-inbox"></i>
                                                            <h5 class="text-muted mt-3">No Pending News</h5>
                                                            <p class="text-muted">All news submissions have been reviewed</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $counter = 1; ?>
                                                <?php foreach($pending_news as $news): ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <div class="news-title">
                                                            <?php echo substr($news['title'], 0, 60); ?>
                                                            <?php if(strlen($news['title']) > 60): ?>...<?php endif; ?>
                                                        </div>
                                                        <div class="news-content">
                                                            <?php echo substr(strip_tags($news['content']), 0, 120); ?>...
                                                        </div>
                                                        <div class="news-meta">
                                                            <span class="date-badge">
                                                                <i class="fas fa-clock me-1"></i>
                                                                <?php echo date('h:i A', strtotime($news['created_at'])); ?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="reporter-name">
                                                            <?php echo $news['reporter_name']; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d M Y', strtotime($news['created_at'])); ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge-status bg-warning">
                                                            <i class="fas fa-clock me-1"></i>Pending
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            
                                                            <a href="<?php echo base_url('admin/approve_news/'.$news['id']); ?>" 
                                                               class="btn btn-approve btn-action confirm-action"
                                                               data-confirm="Are you sure you want to approve this news?"
                                                               title="Approve">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                            <a href="<?php echo base_url('admin/reject_news_page/'.$news['id']); ?>" 
                                                               class="btn btn-reject btn-action"
                                                               title="Reject">
                                                                <i class="fas fa-times"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- APPROVED NEWS TAB -->
                            <div class="tab-pane fade <?php echo ($active_tab == 'approved') ? 'show active' : ''; ?>" 
                                 id="approved-content" role="tabpanel">
                                
                                <!-- Approved News Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="50">#</th>
                                                <th>News Details</th>
                                                <th>Reporter</th>
                                                <th>Approved At</th>
                                                <th>Status</th>
                                                <th width="120">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           
                                            <?php if(empty($approved_news)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="empty-state">
                                                            <i class="fas fa-check-circle"></i>
                                                            <h5 class="text-muted mt-3">No Approved News</h5>
                                                            <p class="text-muted">No news has been approved yet</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $counter = 1; ?>

                                                <?php foreach($approved_news as $news): ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <div class="news-title">
                                                            <?php echo substr($news['title'], 0, 60); ?>
                                                            <?php if(strlen($news['title']) > 60): ?>...<?php endif; ?>
                                                        </div>
                                                        <div class="news-content">
                                                            <?php echo substr(strip_tags($news['content']), 0, 120); ?>...
                                                        </div>
                                                    </td>
                                                    
                                                    <td>
                                                        <div class="reporter-name">
                                                            <?php echo $news['reporter_name']; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d M Y', strtotime($news['approved_at'])); ?>
                                                        <br>
                                                        <small class="text-muted"><?php echo date('h:i A', strtotime($news['approved_at'])); ?></small>
                                                    </td>
                                                    <!-- <td>
                                                        <div class="reporter-name">
                                                            <?php //echo $news['approved_by_name'] ?: 'admin'; ?>
                                                        </div>
                                                    </td> -->
                                                    <td>
                                                        <span class="badge-status bg-success">
                                                            <i class="fas fa-check me-1"></i>Approved
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="<?php echo base_url('admin/view_news/'.$news['id']); ?>" 
                                                               class="btn btn-view btn-action"
                                                               title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?php echo base_url('admin/undo_approval/'.$news['id']); ?>" 
                                                               class="btn btn-outline-warning btn-action confirm-action"
                                                               data-confirm="Send this news back to pending review?"
                                                               title="Undo Approval">
                                                                <i class="fas fa-undo"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- REJECTED NEWS TAB -->
                            <div class="tab-pane fade <?php echo ($active_tab == 'rejected') ? 'show active' : ''; ?>" 
                                 id="rejected-content" role="tabpanel">
                                
                                <!-- Rejected News Table -->
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="50">#</th>
                                                <th>News Details</th>
                                                <th>Reporter</th>
                                                <th>Rejected On</th>
                                                <th>Status</th>
                                                <th width="120">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($rejected_news)): ?>
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <div class="empty-state">
                                                            <i class="fas fa-times-circle"></i>
                                                            <h5 class="text-muted mt-3">No Rejected News</h5>
                                                            <p class="text-muted">No news has been rejected yet</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <?php $counter = 1; ?>
                                                <?php foreach($rejected_news as $news): ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <div class="news-title">
                                                            <?php echo substr($news['title'], 0, 60); ?>
                                                            <?php if(strlen($news['title']) > 60): ?>...<?php endif; ?>
                                                        </div>
                                                        <div class="news-content">
                                                            <?php echo substr(strip_tags($news['content']), 0, 120); ?>...
                                                        </div>
                                                    </td>
                                                   
                                                    <td>
                                                        <div class="reporter-name">
                                                            <?php echo $news['reporter_name']; ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d M Y', strtotime($news['reviewed_at'])); ?>
                                                        <br>
                                                        <small class="text-muted"><?php echo date('h:i A', strtotime($news['reviewed_at'])); ?></small>
                                                        <br>
                                                        <!-- <small class="text-muted">By: <?php // echo $news['reviewed_by_name'] ?: 'System'; ?></small> -->
                                                    </td>
                                                    <td>
                                                        <span class="badge-status bg-danger">
                                                            <i class="fas fa-times me-1"></i>Rejected
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="<?php echo base_url('admin/view_news/'.$news['id']); ?>" 
                                                               class="btn btn-view btn-action"
                                                               title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?php echo base_url('admin/approve_rejected_news/'.$news['id']); ?>" 
                                                               class="btn btn-approve btn-action confirm-action"
                                                               data-confirm="Approve this previously rejected news?"
                                                               title="Approve">
                                                                <i class="fas fa-check"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    <script>
        // Set active tab based on URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        
        if(tabParam) {
            const tabElement = document.getElementById(tabParam + '-tab');
            if(tabElement) {
                const tab = new bootstrap.Tab(tabElement);
                tab.show();
            }
        }
        
        // Confirmation for action links
        document.querySelectorAll('.confirm-action').forEach(link => {
            link.addEventListener('click', function(e) {
                if(!confirm(this.dataset.confirm)) {
                    e.preventDefault();
                }
            });
        });
        
        // Function to show specific tab
        function showTab(tabName) {
            const tabElement = document.getElementById(tabName + '-tab');
            if(tabElement) {
                const tab = new bootstrap.Tab(tabElement);
                tab.show();
                
                // Update URL without reloading page
                const url = new URL(window.location);
                url.searchParams.set('tab', tabName);
                window.history.pushState({}, '', url);
            }
        }
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tabParam = urlParams.get('tab');
            if(tabParam) {
                showTab(tabParam);
            }
        });
    </script>