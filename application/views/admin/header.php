<?php
if (!isset($page_title)) {
    $page_title = 'Admin Panel';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - News Granth Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Devanagari:wght@400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #138808;
            --danger-color: #ff3b30;
            --light-bg: #f5f5f5;
            --sidebar-bg: linear-gradient(180deg, #2c3e50, #1a2530);
            --card-shadow: 0 2px 10px rgba(0,0,0,0.1);
            --border-radius: 8px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
        }
        
        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            transition: all 0.3s;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: fixed;
                top: 0;
                left: -100%;
                width: 280px;
                z-index: 1050;
                box-shadow: 3px 0 10px rgba(0,0,0,0.2);
            }
            .sidebar.active {
                left: 0;
                height: 100%;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 5px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        
        .sidebar a:hover {
            background: #34495e;
            transform: translateX(5px);
        }
        
        .sidebar a.active {
            background: var(--primary-color);
            box-shadow: 0 2px 5px rgba(74, 144, 226, 0.3);
        }
        
        .sidebar a i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        
        .sidebar .logo {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .logo h4 {
            color: white;
            margin: 0;
            font-weight: 700;
        }
        
        
        /* Desktop sidebar collapse */
.sidebar.collapsed {
    width: 280px;
    left: 0;
    height: 100%;
}

.sidebar.collapsed a span {
    /* display: none; */
}

.sidebar.collapsed .logo h4 {
    /* font-size: 14px;
    text-align: center; */
}

/* Main content shift */
.main-content {
    transition: margin-left 0.3s;
}

.main-content.expanded {
    margin-left: 70px !important;
}

        @media (max-width: 768px) {
           
            .main-content {
                padding-left: 0 !important;
            }
        }
        
        .main-content {
            padding-left: 15px;
        }
        
        .page-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--card-shadow);
        }
        
        .stat-card {
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            color: white;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.pending { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-card.approved { background: linear-gradient(135deg, #27ae60, #229954); }
        .stat-card.reporters { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-card.placements { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        
        .alert {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: var(--card-shadow);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #3a7bc8;
        }
    </style>
</head>
<body>


    
    <div class="container-fluid">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-block sidebar" id="sidebar">
                <div class="position-sticky">
                    <div class="logo">
                        <h4 class="text-center">EPAPER</h4>
                    </div>
                    <ul class="nav flex-column mt-3">
                        <li><a href="<?php echo base_url('admin/dashboard'); ?>" class="<?php echo ($page_title == 'Admin Dashboard') ? 'active' : ''; ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a></li>
                        </a></li> 
                        <li><a href="<?php echo base_url('admin/approvals'); ?>" class="<?php echo ($page_title == 'Pending Approvals') ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Approvals
                        </a></li>
                        <li><a href="<?php echo base_url('reporter/'); ?>" class="<?php echo ($page_title == 'Manage Reporters') ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> Reporters
                        </a></li>
                        <li><a href="<?php echo base_url('editor/'); ?>" class="<?php echo ($page_title == 'Manage Editor') ? 'active' : ''; ?>">
                            <i class="fas fa-edit"></i> Editor
                        </a></li>
                        <li><a href="<?php echo base_url('auth/logout'); ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto main-content">
                <div class="page-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <div>
                            <div class="d-flex align-items-center gap-3">
                                <button id="sidebarToggle" type="button" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-bars"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <div class="btn-group" role="group">
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Flash messages -->
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const mainContent = document.querySelector('.main-content');

        if (!sidebarToggle || !sidebar || !overlay) {
            return;
        }

        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth > 568) {
                sidebar.classList.toggle('collapsed');
                if (mainContent) {
                    mainContent.classList.toggle('expanded');
                }
            } else {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            }
        });

        overlay.addEventListener('click', function () {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    });
</script>

                <!-- Content will be loaded here -->