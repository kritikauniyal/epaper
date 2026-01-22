<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #34495e, #2c3e50);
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
            background: #4a6572;
        }
        .sidebar a.active {
            background: #3498db;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
        }
        .stat-card.total { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-card.pending { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-card.approved { background: linear-gradient(135deg, #27ae60, #229954); }
        .news-card {
            transition: transform 0.3s;
            margin-bottom: 15px;
        }
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News - News Editor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Quill CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #7209b7;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --border-radius: 10px;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        
        .editor-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header Styles */
        .editor-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 25px 30px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
        }
        
        .editor-header h1 {
            font-weight: 600;
            margin: 0;
            font-size: 28px;
        }
        
        .editor-header .subtitle {
            opacity: 0.9;
            margin-top: 8px;
            font-size: 15px;
        }
        
        /* Main Layout */
        .editor-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        @media (max-width: 992px) {
            .editor-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Card Styles */
        .editor-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e9ecef;
            height: 100%;
        }
        /* FIX editor overflow issue */
        .editor-card {
            display: flex;
            flex-direction: column;
        }

        /* Limit editor height */
        #quillEditor {
            flex: 1;
            max-height: 420px;   /* adjust if needed */
            overflow: hidden;
        }

        /* Enable scrolling inside editor */
        .ql-container {
            height: 100%;
            max-height: 380px;
            overflow-y: auto;
        }

        /* Keep stats always visible */
        .editor-card .mt-3 {
            margin-top: 10px !important;
        }

        /* Ensure action buttons are never hidden */
        .action-buttons {
            position: sticky;
            bottom: 0;
            z-index: 10;
        }

        
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            font-size: 20px;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .form-label .required {
            color: #dc3545;
        }
        
        .form-control, .form-select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s;
            background: #fff;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
            outline: none;
        }
        
        /* Image Upload */
        .image-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .image-upload-area:hover {
            border-color: var(--primary-color);
            background: #f0f2ff;
        }
        
        .image-upload-area i {
            font-size: 48px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .image-preview {
            max-width: 100%;
            max-height: 200px;
            border-radius: 6px;
            margin-top: 15px;
            display: none;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Quill Editor Custom */
        #quillEditor {
            min-height: 350px;
            border-radius: 8px;
        }
        
        .ql-toolbar {
            border-radius: 8px 8px 0 0;
            border: 1px solid #dee2e6 !important;
            background: #f8f9fa;
        }
        
        .ql-container {
            border-radius: 0 0 8px 8px;
            border: 1px solid #dee2e6 !important;
            border-top: none !important;
        }
        
        .ql-editor {
            min-height: 250px;
            font-size: 15px;
        }
        
        /* Action Buttons */
        .action-buttons {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e9ecef;
            margin-top: 20px;
        }
        
        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-outline-secondary {
            border: 1px solid #dee2e6;
            color: #6c757d;
        }
        
        .btn-outline-secondary:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
        }
        
        .btn-outline-danger {
            border: 1px solid #dc3545;
            color: #dc3545;
        }
        
        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
        }
        
        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 99999;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .back-button:hover {
            color: var(--secondary-color);
            transform: translateX(-5px);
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
                    <h6 class="text-white-50 px-3">REPORTER PANEL</h6>
                    <ul class="nav flex-column">
                        <li><a href="<?php echo base_url('reporter/dashboard'); ?>" class="<?php echo ($page_title == 'Reporter Dashboard') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="<?php echo base_url('reporter/add_news'); ?>" class="<?php echo ($page_title == 'Add News') ? 'active' : ''; ?>"><i class="fas fa-plus-circle"></i> Add News</a></li>
                        <li><a href="<?php echo base_url('reporter/my_news'); ?>" class="<?php echo ($page_title == 'My News') ? 'active' : ''; ?>"><i class="fas fa-newspaper"></i> My News</a></li>
                        <li><a href="<?php echo base_url('reporter/profile'); ?>" class="<?php echo ($page_title == 'My Profile') ? 'active' : ''; ?>"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a href="<?php echo base_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-10 ms-sm-auto px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h2><?php echo $page_title; ?></h2>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="d-flex align-items-center">
                            <span class="text-muted me-2">Welcome, <?php echo $this->session->userdata('name'); ?></span>
                            <a href="<?php echo base_url('reporter/profile'); ?>" class="btn btn-outline-secondary btn-sm" title="Profile">
                                <i class="fas fa-user"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Flash messages -->
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>