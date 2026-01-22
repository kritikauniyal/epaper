<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Management Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e0e6ed;
        }

        h2 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h2 i {
            color: #4a6ee0;
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }

        .stats-icon.pending { background: linear-gradient(135deg, #ff9500, #ff5e3a); }
        .stats-icon.approved { background: linear-gradient(135deg, #34c759, #00b894); }
        .stats-icon.total { background: linear-gradient(135deg, #4a6ee0, #6a5af9); }
        .stats-icon.scheduled { background: linear-gradient(135deg, #9c27b0, #673ab7); }

        .stats-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stats-info p {
            color: #7a7f9a;
            font-size: 14px;
            font-weight: 500;
        }

        .filters-section {
            background: white;
            border-radius: 16px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .filters-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filters-title i {
            color: #4a6ee0;
        }

        .filter-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .filter-item {
            flex: 1;
            min-width: 200px;
        }

        .filter-item label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            font-size: 14px;
        }

        .filter-select, .filter-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #dee2e9;
            border-radius: 10px;
            font-size: 14px;
            color: #4a5568;
            background: white;
            transition: all 0.3s;
        }

        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: #4a6ee0;
            box-shadow: 0 0 0 3px rgba(74, 110, 224, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-filter {
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
        }

        .btn-apply {
            background: linear-gradient(135deg, #4a6ee0, #6a5af9);
            color: white;
        }

        .btn-reset {
            background: #f8fafd;
            color: #4a5568;
            border: 1px solid #dee2e9;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: 25px;
        }

        .card-header {
            background-color: #f8fafd;
            border-bottom: 1px solid #eef2f7;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }

        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dee2e9;
            border-radius: 10px;
            padding: 8px 15px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #4a6ee0;
            box-shadow: 0 0 0 3px rgba(74, 110, 224, 0.1);
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #dee2e9;
            border-radius: 10px;
            padding: 8px 15px;
            font-size: 14px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: 1px solid #dee2e9 !important;
            border-radius: 8px !important;
            padding: 8px 15px !important;
            margin: 0 4px !important;
            color: #4a5568 !important;
            background: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4a6ee0 !important;
            color: white !important;
            border-color: #4a6ee0 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1f5f9 !important;
            border-color: #cbd5e0 !important;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge.pending {
            background-color: #fff8e1;
            color: #ff9500;
            border: 1px solid #ffecb3;
        }

        .badge.approved {
            background-color: #e8f5e9;
            color: #34c759;
            border: 1px solid #c8e6c9;
        }

        .badge.draft {
            background-color: #f5f5f5;
            color: #757575;
            border: 1px solid #e0e0e0;
        }

        .badge.scheduled {
            background-color: #f3e5f5;
            color: #9c27b0;
            border: 1px solid #e1bee7;
        }

        .date-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .publish-date {
            font-weight: 600;
            color: #2c3e50;
        }

        .update-date {
            font-size: 12px;
            color: #718096;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            font-size: 14px;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            color: white;
        }

        .action-btn.view {
            background: linear-gradient(135deg, #4a6ee0, #6a5af9);
        }

        .action-btn.edit {
            background: linear-gradient(135deg, #ff9500, #ff5e3a);
        }

        .action-btn.publish {
            background: linear-gradient(135deg, #34c759, #00b894);
        }

        .action-btn.unpublish {
            background: linear-gradient(135deg, #ff3b30, #ff375f);
        }

        .action-btn.schedule {
            background: linear-gradient(135deg, #9c27b0, #673ab7);
        }

        table.dataTable {
            border-collapse: collapse !important;
            margin-top: 0 !important;
        }

        table.dataTable thead th {
            border-bottom: 2px solid #eef2f7;
            background-color: #f8fafd;
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            position: relative;
        }

        table.dataTable thead th.sorting:after,
        table.dataTable thead th.sorting_asc:after,
        table.dataTable thead th.sorting_desc:after {
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            content: "\f0dc";
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #a0a7c2;
        }

        table.dataTable thead th.sorting_asc:after {
            content: "\f0de";
            color: #4a6ee0;
        }

        table.dataTable thead th.sorting_desc:after {
            content: "\f0dd";
            color: #4a6ee0;
        }

        table.dataTable tbody td {
            padding: 18px 20px;
            font-size: 14.5px;
            color: #4a5568;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        table.dataTable tbody tr:hover {
            background-color: #f8fafd !important;
        }

        .title-cell {
            max-width: 300px;
            font-weight: 500;
            color: #2d3748;
        }

        .date-cell {
            color: #718096;
            white-space: nowrap;
        }

        .dataTables_info {
            color: #718096;
            font-size: 14px;
            padding: 20px 0;
        }

        @media (max-width: 1200px) {
            .stats-card {
                padding: 15px;
            }
            
            .card {
                border-radius: 12px;
            }
            
            .filter-group {
                flex-direction: column;
            }
            
            .filter-item {
                min-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .card-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .action-buttons {
                flex-wrap: wrap;
            }
        }

        /* Custom styling for DataTable */
        .dataTables_wrapper {
            padding: 0 25px;
        }

        .dt-buttons {
            margin-bottom: 15px;
        }

        .dt-buttons .btn {
            background: white;
            border: 1px solid #dee2e9;
            color: #4a5568;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 14px;
            margin-right: 8px;
            transition: all 0.2s;
        }

        .dt-buttons .btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-newspaper"></i> News Management Dashboard</h2>
            <div class="stats-card">
                <div class="stats-icon total">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stats-info">
                    <h3 id="totalNews">0</h3>
                    <p>Total News</p>
                </div>
            </div>
        </div>

        <div class="stats-row" style="display: flex; gap: 20px; margin-bottom: 30px;">
            <div class="stats-card" style="flex: 1;">
                <div class="stats-icon pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stats-info">
                    <h3 id="pendingNews">0</h3>
                    <p>Pending Review</p>
                </div>
            </div>
            <div class="stats-card" style="flex: 1;">
                <div class="stats-icon approved">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-info">
                    <h3 id="publishedNews">0</h3>
                    <p>Published</p>
                </div>
            </div>
            <div class="stats-card" style="flex: 1;">
                <div class="stats-icon scheduled">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stats-info">
                    <h3 id="scheduledNews">0</h3>
                    <p>Scheduled</p>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <div class="filters-title">
                <i class="fas fa-filter"></i> Filter News
            </div>
            <div class="filter-group">
                <div class="filter-item">
                    <label for="filterDate"><i class="far fa-calendar"></i> Publish Date Range</label>
                    <input type="text" id="filterDate" class="filter-input" placeholder="Select date range...">
                </div>
                <div class="filter-item">
                    <label for="filterCity"><i class="fas fa-city"></i> City</label>
                    <select id="filterCity" class="filter-select">
                        <option value="">All Cities</option>
                        <?php 
                        $cities = array_unique(array_column($news, 'city'));
                        sort($cities);
                        foreach($cities as $city): ?>
                            <option value="<?= $city ?>"><?= $city ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="filterStatus"><i class="fas fa-info-circle"></i> Status</label>
                    <select id="filterStatus" class="filter-select">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Published</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
            </div>
            <div class="filter-buttons">
                <button class="btn-filter btn-apply" id="applyFilter">
                    <i class="fas fa-search"></i> Apply Filter
                </button>
                <button class="btn-filter btn-reset" id="resetFilter">
                    <i class="fas fa-redo"></i> Reset Filter
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">All News Articles</h5>
                <div>
                    <a href="<?= base_url('admin/add_news') ?>" class="btn btn-primary" id="addNewsBtn">
                        <i class="fas fa-plus"></i> Add New Article
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <table id="newsTable" class="table table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>City</th>
                            <th>Page</th>
                            <th>Status</th>
                            <th>Publish Date</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php   foreach($news as $n){ 
                            $publishDate = !empty($n['publish_date']) ? $n['publish_date'] : $n['created_at'];
                            $isScheduled = strtotime($publishDate) > time();
                        ?>
                        <tr>
                            <td><strong>#<?= $n['id'] ?></strong></td>
                            <td class="title-cell"><?= $n['title'] ?></td>
                            <td class="city-cell"><?= $n['city'] ?></td>
                            <td class="page-cell">Page <?= $n['page_number'] ?></td>
                            <td>
                                <span class="badge <?= $isScheduled ? 'scheduled' : $n['status'] ?>">
                                    <?php 
                                        if($isScheduled) {
                                            echo '<i class="fas fa-calendar-alt"></i> Scheduled';
                                        } else {
                                            if($n['status'] == 'pending') echo '<i class="fas fa-clock"></i> ';
                                            elseif($n['status'] == 'approved') echo '<i class="fas fa-check-circle"></i> ';
                                            else echo '<i class="fas fa-edit"></i> ';
                                            echo ucfirst($n['status']);
                                        }
                                    ?>
                                </span>
                            </td>
                            <td class="date-cell">
                                <div class="date-info">
                                    <span class="publish-date">
                                        <i class="far fa-calendar-alt" style="margin-right: 5px;"></i>
                                        <?= date('d M Y', strtotime($publishDate)) ?>
                                    </span>
                                    <?php if($isScheduled): ?>
                                        <span class="update-date">
                                            <i class="far fa-clock"></i> Future Date
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="date-cell">
                                <div class="date-info">
                                    <span class="update-date">
                                        <i class="fas fa-history" style="margin-right: 5px;"></i>
                                        <?= date('d M Y H:i', strtotime($n['updated_at'] ?? $n['created_at'])) ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?= base_url('admin/news/show/'.$n['id']) ?>" class="action-btn view" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('admin/edit_news/'.$n['id']) ?>" class="action-btn edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <?php if($isScheduled): ?>
                                        <a href="<?= base_url('admin/publish/'.$n['id']) ?>" class="action-btn schedule" title="Schedule">
                                            <i class="fas fa-calendar-alt"></i>
                                        </a>
                                    <?php elseif($n['status'] == 'pending'): ?>
                                        <a href="<?= base_url('admin/publish/'.$n['id']) ?>" class="action-btn publish" title="Publish">
                                            <i class="fas fa-paper-plane"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('admin/news/unpublish/'.$n['id']) ?>" class="action-btn unpublish" title="Unpublish">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Flatpickr for date range -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- DataTables Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize date range picker
            flatpickr("#filterDate", {
                mode: "range",
                dateFormat: "Y-m-d",
                placeholder: "Select date range...",
                maxDate: "today"
            });

            // Initialize DataTable
            var table = $('#newsTable').DataTable({
                "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                       "<'row'<'col-sm-12'tr>>" +
                       "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "order": [[0, 'asc']],
                "language": {
                    "search": "<i class='fas fa-search'></i> Search:",
                    "lengthMenu": "Show _MENU_ entries",
                    "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "infoEmpty": "Showing 0 to 0 of 0 entries",
                    "infoFiltered": "(filtered from _MAX_ total entries)",
                    "paginate": {
                        "first": '<i class="fas fa-angle-double-left"></i>',
                        "last": '<i class="fas fa-angle-double-right"></i>',
                        "next": '<i class="fas fa-angle-right"></i>',
                        "previous": '<i class="fas fa-angle-left"></i>'
                    }
                },
                "columnDefs": [
                    {
                        "targets": [7], // Actions column
                        "orderable": false,
                        "searchable": false
                    },
                    {
                        "targets": [0], // ID column
                        "width": "5%"
                    },
                    {
                        "targets": [3, 4], // Page and Status columns
                        "width": "10%"
                    },
                    {
                        "targets": [5, 6], // Date columns
                        "width": "15%"
                    },
                    {
                        "targets": [7], // Actions column
                        "width": "12%"
                    }
                ],
                "initComplete": function() {
                    // Update statistics
                    updateStatistics();
                }
            });

            // Function to update statistics
            function updateStatistics() {
                var total = table.rows().count();
                var pending = table.rows().filter(function() {
                    var status = $(this).find('.badge').attr('class').split(' ')[1];
                    return status === 'pending';
                }).count();
                
                var published = table.rows().filter(function() {
                    var status = $(this).find('.badge').attr('class').split(' ')[1];
                    return status === 'approved';
                }).count();
                
                var scheduled = table.rows().filter(function() {
                    var status = $(this).find('.badge').attr('class').split(' ')[1];
                    return status === 'scheduled';
                }).count();
                
                $('#totalNews').text(total);
                $('#pendingNews').text(pending);
                $('#publishedNews').text(published);
                $('#scheduledNews').text(scheduled);
            }

            // Apply Filter
            $('#applyFilter').on('click', function() {
                var dateRange = $('#filterDate').val();
                var city = $('#filterCity').val();
                var status = $('#filterStatus').val();
                
                // Clear previous filters
                table.search('').columns().search('').draw();
                
                // Apply city filter
                if(city) {
                    table.column(2).search(city).draw();
                }
                
                // Apply status filter
                if(status) {
                    table.column(4).search(status).draw();
                }
                
                // Apply date range filter
                if(dateRange) {
                    var dates = dateRange.split(' to ');
                    var startDate = dates[0];
                    var endDate = dates[1] || dates[0];
                    
                    // Custom filtering for date range
                    $.fn.dataTable.ext.search.push(
                        function(settings, data, dataIndex) {
                            var publishDate = data[5]; // Publish date column
                            var dateParts = publishDate.match(/\d{1,2} \w{3} \d{4}/);
                            
                            if(!dateParts) return true;
                            
                            var rowDate = new Date(dateParts[0]);
                            var filterStart = new Date(startDate);
                            var filterEnd = new Date(endDate);
                            
                            filterStart.setHours(0, 0, 0, 0);
                            filterEnd.setHours(23, 59, 59, 999);
                            
                            return (rowDate >= filterStart && rowDate <= filterEnd);
                        }
                    );
                    
                    table.draw();
                    
                    // Remove the custom filter after drawing
                    $.fn.dataTable.ext.search.pop();
                }
                
                updateStatistics();
            });

            // Reset Filter
            $('#resetFilter').on('click', function() {
                $('#filterDate').val('');
                $('#filterCity').val('');
                $('#filterStatus').val('');
                
                table.search('').columns().search('').draw();
                updateStatistics();
            });

            // Update statistics when table data changes
            table.on('draw', function() {
                updateStatistics();
            });
        });
    </script>
</body>
</html>