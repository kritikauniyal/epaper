<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporters Management | Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- Datepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .badge-draft { background-color: #6c757d; }
        .badge-submitted { background-color: #ffc107; }
        .badge-approved { background-color: #198754; }
        .badge-rejected { background-color: #dc3545; }
        
        .image-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 5px;
            margin-bottom: 5px;
        }
        
        .filter-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h2><i class="fas fa-users me-2"></i>Reporters Management</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="<?php echo base_url('reporter/create'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Add New Reporter
                </a>
              
            </div>
        </div>
        
        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Filters -->
        <div class="card filter-card">
            <div class="card-body">
                <form id="filterForm" method="GET" action="<?php echo base_url('reporter'); ?>">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Reporter ID</label>
                            <input type="number" class="form-control" name="reporter_id" 
                                   value="<?php echo $filters['reporter_id'] ?? ''; ?>" 
                                   placeholder="Enter reporter ID">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">State</label>
                            <select class="form-select" name="state" id="stateFilter">
                                <option value="">All States</option>
                                <?php foreach($states as $state): ?>
                                <option value="<?php echo $state['state']; ?>" 
                                    <?php echo ($filters['state'] ?? '') == $state['state'] ? 'selected' : ''; ?>>
                                    <?php echo $state['state']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">City</label>
                            <select class="form-select" name="city" id="cityFilter">
                                <option value="">All Cities</option>
                                <?php foreach($cities as $city): ?>
                                <option value="<?php echo $city['city']; ?>" 
                                    <?php echo ($filters['city'] ?? '') == $city['city'] ? 'selected' : ''; ?>>
                                    <?php echo $city['city']; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="">All Status</option>
                                <option value="1" <?php echo ($filters['status'] ?? '') == '1' ? 'selected' : ''; ?>>Active</option>
                                <option value="0" <?php echo ($filters['status'] ?? '') == '0' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date From</label>
                            <input type="date" class="form-control" name="date_from" 
                                   value="<?php echo $filters['date_from'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date To</label>
                            <input type="date" class="form-control" name="date_to" 
                                   value="<?php echo $filters['date_to'] ?? ''; ?>">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i>Apply Filters
                            </button>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <a href="<?php echo base_url('reporter'); ?>" class="btn btn-secondary w-100">
                                <i class="fas fa-times me-1"></i>Clear Filters
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Reporters Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reporters List</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="reportersTable" class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Reporter</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Articles</th>
                                <th>Last Article</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reporters as $reporter): ?>
                            <tr>
                                <td>#<?php echo $reporter['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if(!empty($reporter['profile_image'])): ?>
                                            <img src="<?php echo base_url($reporter['profile_image']); ?>" 
                                                 class="avatar me-3" alt="<?php echo $reporter['name']; ?>">
                                        <?php else: ?>
                                            <div class="avatar me-3">
                                                <?php echo strtoupper(substr($reporter['name'], 0, 2)); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                    </div>
                                </td>
                                
                                <td>
                                    <div>
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo $reporter['city'] ?? 'N/A'; ?>, <?php echo $reporter['state'] ?? 'N/A'; ?>
                                    </div>
                                    <?php if(!empty($reporter['address'])): ?>
                                        <small class="text-muted"><?php echo substr($reporter['address'], 0, 30); ?>...</small>
                                    <?php endif; ?>
                                </td>
                              
                                <td>
                                    <?php if($reporter['status'] == 1): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-circle me-1"></i>Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-circle me-1"></i>Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <strong><?php echo $reporter['articles_count'] ?? 0; ?></strong><br>
                                        <small class="text-muted">articles</small>
                                    </div>
                                </td>
                                <td>
                                    <?php if(!empty($reporter['last_article_date'])): ?>
                                        <?php echo date('d M Y', strtotime($reporter['last_article_date'])); ?><br>
                                        <small class="text-muted"><?php echo date('h:i A', strtotime($reporter['last_article_date'])); ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">No articles</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <!-- <a href="<?php echo base_url('reporter/view/' . $reporter['id']); ?>" 
                                           class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a> -->
                                        <a href="<?php echo base_url('reporter/edit/' . $reporter['id']); ?>" 
                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- <a href="<?php echo base_url('reporter/assign_news/' . $reporter['id']); ?>" 
                                           class="btn btn-sm btn-outline-success" title="Assign News">
                                            <i class="fas fa-newspaper"></i>
                                        </a> -->
                                        <button onclick="deleteReporter(<?php echo $reporter['id']; ?>)" 
                                                class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- Datepicker -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#reportersTable').DataTable({
                "pageLength": 25,
                "order": [[0, "desc"]],
                "responsive": true,
                "language": {
                    "search": "Search reporters:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries"
                }
            });
            
            // State-City dependency
            $('#stateFilter').on('change', function() {
                var state = $(this).val();
                if (state) {
                    $.ajax({
                        url: '<?php echo base_url("reporter/get_cities_by_state"); ?>',
                        method: 'POST',
                        data: { state: state },
                        success: function(response) {
                            var cities = JSON.parse(response);
                            var citySelect = $('#cityFilter');
                            citySelect.empty().append('<option value="">All Cities</option>');
                            $.each(cities, function(index, city) {
                                citySelect.append('<option value="' + city.city + '">' + city.city + '</option>');
                            });
                        }
                    });
                }
            });
            
            // Initialize datepickers
            flatpickr("input[type=date]", {
                dateFormat: "Y-m-d",
            });
        });
        
        function deleteReporter(id) {
            if (confirm('Are you sure you want to delete this reporter? This action cannot be undone.')) {
                window.location.href = '<?php echo base_url("reporter/delete/"); ?>' + id;
            }
        }
    </script>
</body>
</html>