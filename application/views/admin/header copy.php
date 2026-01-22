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
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            color: white;
        }
        .stat-card.pending { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-card.approved { background: linear-gradient(135deg, #27ae60, #229954); }
        .stat-card.reporters { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-card.placements { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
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
                        <li><a href="<?php echo base_url('admin/approvals'); ?>" class="<?php echo ($page_title == 'Pending Approvals') ? 'active' : ''; ?>"><i class="fas fa-check-circle"></i> Approvals</a></li>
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
                    <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
                <?php endif; ?>