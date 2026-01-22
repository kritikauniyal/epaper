<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - News Granth Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50, #1a2530);
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 5px;
            margin: 5px 0;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .sidebar a.active {
            background: #3498db;
        }
        
        /* Custom styles for view news page */
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 20px;
        }
        
        .news-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
        }
        
        .news-image {
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .info-value {
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .badge-status {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .section-title {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #495057;
        }
        
        .content-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .btn-custom {
            padding: 10px 25px;
            font-weight: 500;
            margin-right: 10px;
        }
        
        .news-meta {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-custom {
            border-left: 4px solid;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <h4 class="text-white text-center mb-4">EPAPER</h4>
                    <h6 class="text-white-50 px-3">ADMIN PANEL</h6>
                    <ul class="nav flex-column">
                        <li><a href="<?php echo base_url('admin/dashboard'); ?>" class="<?php echo ($page_title == 'Admin Dashboard') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="<?php echo base_url('admin/epaper_edit'); ?>" class="<?php echo ($page_title == 'Epaper Edit Panel') ? 'active' : ''; ?>"><i class="fas fa-newspaper"></i> Epaper Edit</a></li>
                        <li><a href="<?php echo base_url('admin/approvals'); ?>" class="active"><i class="fas fa-check-circle"></i> Approvals</a></li>
                        <li><a href="<?php echo base_url('admin/reporters'); ?>" class="<?php echo ($page_title == 'Manage Reporters') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Reporters</a></li>
                        <li><a href="<?php echo base_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><?php echo $page_title; ?></h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted">Welcome, <?php echo $this->session->userdata('name'); ?></span>
                    </div>
                </div>
                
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
                
                <!-- Back Button -->
                <a href="<?php echo $return_url; ?>" class="btn btn-light mb-4">
                    <i class="fas fa-arrow-left me-2"></i>Back to Approvals
                </a>
                
                <!-- Main Card -->
                <div class="card">
                    <!-- News Header -->
                    <div class="news-header">
                        <h1 class="mb-3"><?php echo $news['title']; ?></h1>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex flex-wrap align-items-center">
                                    <div class="me-3 mb-2">
                                        <i class="fas fa-user me-2"></i>
                                        <strong><?php echo $news['reporter_name']; ?></strong>
                                    </div>
                                    <div class="me-3 mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        <?php echo date('d M Y, h:i A', strtotime($news['created_at'])); ?>
                                    </div>
                                    <div class="mb-2">
                                        <i class="fas fa-tag me-2"></i>
                                        <?php echo $news['category']; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <?php if($news['status'] == 'pending'): ?>
                                    <span class="badge-status bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pending Approval
                                    </span>
                                <?php elseif($news['status'] == 'approved'): ?>
                                    <span class="badge-status bg-success">
                                        <i class="fas fa-check me-1"></i>Approved
                                    </span>
                                <?php elseif($news['status'] == 'rejected'): ?>
                                    <span class="badge-status bg-danger">
                                        <i class="fas fa-times me-1"></i>Rejected
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- News Image -->
                        <?php if(!empty($news['image'])): ?>
                            <div class="text-center mb-4">
                                <img src="<?php echo base_url('uploads/news/'.$news['image']); ?>" 
                                     alt="<?php echo $news['title']; ?>" 
                                     class="news-image w-100">
                            </div>
                        <?php endif; ?>
                        
                        <div class="row">
                            <!-- News Content -->
                            <div class="col-md-8">
                                <h4 class="section-title">Content</h4>
                                <div class="content-box">
                                    <?php echo $news['content']; ?>
                                </div>
                            </div>
                            
                            <!-- Sidebar Info -->
                            <div class="col-md-4">
                                <!-- News Information -->
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h5 class="section-title">News Information</h5>
                                        
                                        <div class="news-meta">
                                            <div class="info-label">Status</div>
                                            <div class="info-value">
                                                <?php if($news['status'] == 'pending'): ?>
                                                    <span class="badge bg-warning">Pending Approval</span>
                                                <?php elseif($news['status'] == 'approved'): ?>
                                                    <span class="badge bg-success">Approved</span>
                                                    <?php if(!empty($news['approved_by_name'])): ?>
                                                        <div class="small text-muted mt-2">
                                                            By: <?php echo $news['approved_by_name']; ?><br>
                                                            On: <?php echo date('d M Y, h:i A', strtotime($news['approved_at'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php elseif($news['status'] == 'rejected'): ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                    <?php if(!empty($news['reviewed_by_name'])): ?>
                                                        <div class="small text-muted mt-2">
                                                            By: <?php echo $news['reviewed_by_name']; ?><br>
                                                            On: <?php echo date('d M Y, h:i A', strtotime($news['reviewed_at'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if(!empty($news['rejection_reason'])): ?>
                                                        <div class="small text-danger mt-2">
                                                            <strong>Reason:</strong><br>
                                                            <?php echo $news['rejection_reason']; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <div class="news-meta">
                                            <div class="info-label">Category</div>
                                            <div class="info-value">
                                                <span class="badge bg-secondary"><?php echo $news['category']; ?></span>
                                            </div>
                                        </div>
                                        
                                        <?php if(isset($news['is_breaking']) && $news['is_breaking'] == 1): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Breaking News</div>
                                            <div class="info-value">
                                                <span class="badge bg-danger">Yes</span>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($news['is_featured']) && $news['is_featured'] == 1): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Featured</div>
                                            <div class="info-value">
                                                <span class="badge bg-warning">Yes</span>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($news['views'])): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Views</div>
                                            <div class="info-value">
                                                <i class="fas fa-eye me-1"></i><?php echo $news['views'] ?? 0; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Reporter Information -->
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h5 class="section-title">Reporter Information</h5>
                                        
                                        <div class="news-meta">
                                            <div class="info-label">Name</div>
                                            <div class="info-value"><?php echo $news['reporter_name']; ?></div>
                                        </div>
                                        
                                        <?php if(!empty($news['reporter_email'])): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Email</div>
                                            <div class="info-value"><?php echo $news['reporter_email']; ?></div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($news['reporter_phone'])): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Phone</div>
                                            <div class="info-value"><?php echo $news['reporter_phone']; ?></div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($news['reporter_designation'])): ?>
                                        <div class="news-meta">
                                            <div class="info-label">Designation</div>
                                            <div class="info-value"><?php echo $news['reporter_designation']; ?></div>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($news['reporter_city'])): ?>
                                        <div class="news-meta">
                                            <div class="info-label">City</div>
                                            <div class="info-value"><?php echo $news['reporter_city']; ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="section-title">Actions</h5>
                                        <div class="d-grid gap-2">
                                            <?php if($news['status'] == 'pending'): ?>
                                                <a href="<?php echo base_url('admin/approve_news/'.$news['id']); ?>" 
                                                   class="btn btn-success btn-custom confirm-action"
                                                   data-confirm="Are you sure you want to approve this news?">
                                                    <i class="fas fa-check me-2"></i>Approve News
                                                </a>
                                                <a href="<?php echo base_url('admin/reject_news_page/'.$news['id']); ?>" 
                                                   class="btn btn-danger btn-custom">
                                                    <i class="fas fa-times me-2"></i>Reject News
                                                </a>
                                            <?php elseif($news['status'] == 'approved'): ?>
                                                <a href="<?php echo base_url('admin/undo_approval/'.$news['id']); ?>" 
                                                   class="btn btn-warning btn-custom confirm-action"
                                                   data-confirm="Send this news back to pending review?">
                                                    <i class="fas fa-undo me-2"></i>Undo Approval
                                                </a>
                                            <?php elseif($news['status'] == 'rejected'): ?>
                                                <a href="<?php echo base_url('admin/approve_rejected_news/'.$news['id']); ?>" 
                                                   class="btn btn-success btn-custom confirm-action"
                                                   data-confirm="Approve this previously rejected news?">
                                                    <i class="fas fa-check me-2"></i>Approve News
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-calendar-plus me-1"></i>
                                    Created: <?php echo date('d M Y, h:i A', strtotime($news['created_at'])); ?>
                                </small>
                            </div>
                            <div>
                                <a href="<?php echo $return_url; ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Close
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Confirmation for actions
        document.querySelectorAll('.confirm-action').forEach(link => {
            link.addEventListener('click', function(e) {
                if(!confirm(this.dataset.confirm)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>