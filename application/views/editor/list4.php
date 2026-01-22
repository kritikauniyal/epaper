<?php
$page_title = 'E-Paper Editor';
?>

<!-- Mobile Responsive Header -->
<div class="d-block d-md-none mb-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary"></i> E-Paper Editor
                </h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <!-- Filter Section - Always Visible -->
        <div class="card shadow-sm mb-4 no-print">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-filter me-2"></i>
                    <strong>Filter News Articles</strong>
                </div>
                <?php if (!empty($filters) && array_filter($filters)): ?>
                    <div class="filters-summary">
                        <small>
                            <i class="fas fa-filter me-1"></i>
                            Active: 
                            <?php 
                            $activeFilters = [];
                            if (!empty($filters['reporter_id'])) {
                                foreach ($reporters as $r) {
                                    if ($r['id'] == $filters['reporter_id']) {
                                        $activeFilters[] = htmlspecialchars($r['name']);
                                        break;
                                    }
                                }
                            }
                            if (!empty($filters['city'])) {
                                $activeFilters[] = htmlspecialchars($filters['city']);
                            }
                            if (!empty($filters['date'])) {
                                $activeFilters[] = date('d M Y', strtotime($filters['date']));
                            }
                            echo implode(', ', $activeFilters);
                            ?>
                        </small>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <form method="get" class="row g-3 align-items-end" id="filterForm">
                    <!-- Reporter -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label class="form-label"><i class="fas fa-user me-1"></i> Reporter</label>
                        <select name="reporter_id" class="form-select">
                            <option value="">All Reporters</option>
                            <?php foreach ($reporters as $r): ?>
                                <option value="<?= $r['id']; ?>"
                                    <?= ($filters['reporter_id'] ?? '') == $r['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($r['name']); ?> 
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- City -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label"><i class="fas fa-city me-1"></i> City</label>
                        <select name="city" class="form-select">
                            <option value="">All Cities</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= $c['city']; ?>"
                                    <?= ($filters['city'] ?? '') == $c['city'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($c['city']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Headline -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label">
                            <i class="fas fa-heading me-1"></i> News Headline
                        </label>
                        <select name="headline" class="form-select">
                            <option value="">All Headlines</option>
                            <?php foreach ($headlines as $h): ?>
                                <option value="<?= htmlspecialchars($h['title']); ?>"
                                    <?= ($filters['headline'] ?? '') == $h['title'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($h['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label"><i class="fas fa-calendar me-1"></i> Date</label>
                        <input type="date" name="date"
                               value="<?= htmlspecialchars($filters['date'] ?? ''); ?>"
                               class="form-control">
                    </div>
                    
                    <!-- Pages Dropdown -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label">
                            <i class="fas fa-copy me-1"></i> Pages
                        </label>
                        <select class="form-select" id="pageCountSelect" onchange="generatePagesFromNews(this.value)">
                            <?php for($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>" <?= $i == 1 ? 'selected' : '' ?>>
                                    <?= $i ?> Page<?= $i > 1 ? 's' : '' ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 col-md-12 col-lg-3 d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-primary" name="apply" value="1">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addNewsModal">
                            <i class="fas fa-plus me-1"></i> Add News
                        </button>
                        
                        <a href="<?= base_url('editor'); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- News Data Storage (Hidden) -->
<div id="newsData" style="display: none;">
    <?php 
    $news_array = [];
    if (!empty($list)) {
        foreach ($list as $index => $news) {
            // Handle both array and object formats
            $news_id = is_object($news) ? $news->id : $news['id'];
            $news_title = is_object($news) ? $news->title : $news['title'];
            $news_content = is_object($news) ? $news->content : $news['content'];
            $news_image = is_object($news) ? $news->image : $news['image'];
            $news_reporter = is_object($news) ? ($news->reporter_name ?? 'Unknown') : ($news['reporter_name'] ?? 'Unknown');
            $news_city = is_object($news) ? $news->city : $news['city'];
            $news_date = is_object($news) ? ($news->created_at ?? date('Y-m-d')) : ($news['created_at'] ?? date('Y-m-d'));
            
            $news_array[] = [
                'id' => $news_id,
                'title' => htmlspecialchars($news_title ?? ''),
                'content' => htmlspecialchars($news_content ?? ''),
                'image' => !empty($news_image) ? base_url('uploads/news/' . $news_image) : '',
                'reporter' => htmlspecialchars($news_reporter),
                'city' => htmlspecialchars($news_city ?? ''),
                'date' => !empty($news_date) ? date('d M Y', strtotime($news_date)) : date('d M Y'),
                'index' => $index,
                'columnSpan' => 1 // Default column span
            ];
        }
    }
    
    // Convert headlines to JSON for JavaScript use
    $headlines_json = [];
    foreach ($headlines as $h) {
        $headlines_json[] = [
            'id' => $h['id'] ?? $h['title'],
            'title' => $h['title'],
            'reporter_id' => $h['reporter_id'] ?? null,
            'content' => $h['content'] ?? '',
            'image' => isset($h['image']) ? base_url('uploads/' . $h['image']) : '',
            'reporter' => $h['reporter_name'] ?? '',
            'city' => $h['city'] ?? ''
        ];
    }
    ?>
    <div id="newsJson"><?= json_encode($news_array) ?></div>
    <div id="headlinesJson"><?= json_encode($headlines_json) ?></div>
    <div id="totalRecords"><?= $total_records ?></div>
    <div id="filtersApplied"><?= !empty($filters) && array_filter($filters) ? '1' : '0' ?></div>
</div>

<!-- Add News Modal -->
<div class="modal fade" id="addNewsModal" tabindex="-1" aria-labelledby="addNewsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="addNewsModalLabel">
                    <i class="fas fa-plus me-2"></i>Add News to E-Paper
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addNewsForm">
                    <div class="row g-3">
                        <!-- Reporter Filter -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-user me-1"></i> Reporter</label>
                            <select name="reporter_id" id="modalReporter" class="form-select" onchange="loadHeadlinesByReporter(this.value)">
                                <option value="">Select Reporter</option>
                                <?php foreach ($reporters as $r): ?>
                                    <option value="<?= $r['id']; ?>">
                                        <?= htmlspecialchars($r['name']); ?> 
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Headline Filter -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-heading me-1"></i> News Headline</label>
                            <select name="headline" id="modalHeadline" class="form-select" onchange="loadNewsDetails(this.value)">
                                <option value="">Select Headline</option>
                                <!-- Options will be populated by JavaScript -->
                            </select>
                        </div>
                        
                        <!-- Date -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-calendar me-1"></i> Date</label>
                            <input type="date" name="date" id="modalDate" class="form-control" 
                                   value="<?= date('Y-m-d'); ?>">
                        </div>
                        
                        <!-- Page Selection -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-file me-1"></i> Add to Page</label>
                            <select name="page" id="modalPage" class="form-select">
                                <?php for($i = 1; $i <= 10; $i++): ?>
                                    <option value="<?= $i ?>" <?= $i == 1 ? 'selected' : '' ?>>
                                        Page <?= $i ?>
                                    </option>
                                <?php endfor; ?>
                                </select>
                        </div>
                        
                        <!-- Column Span Selection -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-columns me-1"></i> Column Span</label>
                            <select name="columnSpan" id="modalColumnSpan" class="form-select">
                                <option value="1">1 Column</option>
                                <option value="2">2 Columns</option>
                                <option value="3">3 Columns (Full Width)</option>
                            </select>
                        </div>
                        
                        <!-- Position in Column -->
                        <div class="col-12 col-md-6">
                            <label class="form-label"><i class="fas fa-sort me-1"></i> Position</label>
                            <select name="position" id="modalPosition" class="form-select">
                                <option value="top">Top of Page</option>
                                <option value="bottom">Bottom of Page</option>
                                <option value="after">After Selected News</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Preview Section -->
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-eye me-2"></i>Preview
                        </h6>
                        <div id="newsPreview" class="border p-3 rounded" style="min-height: 200px; background: #f8f9fa;">
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-newspaper fa-3x mb-3"></i>
                                <p>Select a headline to preview the news</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- News Content Editor -->
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-edit me-2"></i>Edit Content
                        </h6>
                        <div class="mb-3">
                            <label class="form-label">News Title</label>
                            <input type="text" id="editTitle" class="form-control" placeholder="Enter news title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">News Content</label>
                            <textarea id="editContent" class="form-control" rows="4" placeholder="Enter news content"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image URL (Optional)</label>
                            <input type="text" id="editImage" class="form-control" placeholder="Enter image URL">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="addNewsToPage()">
                    <i class="fas fa-plus me-1"></i>Add to Page
                </button>
                <button type="button" class="btn btn-success" onclick="addAndPreviewNews()">
                    <i class="fas fa-eye me-1"></i>Preview & Add
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Editor Layout -->
<?php if (!empty($_GET['apply'])): ?>
<div class="row">
    <!-- Main Editor Area -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center no-print">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>E-Paper Editor</h5>
                
                <!-- Editor Toolbar -->
                <div class="toolbar">
                    <button class="btn btn-sm btn-success" onclick="handlePrint()">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                    <button class="btn btn-sm btn-primary" onclick="saveLayoutToStorage()">
                        <i class="fas fa-save me-1"></i> Save
                    </button>
                    <button class="btn btn-sm btn-info" onclick="togglePreviewMode()">
                        <i class="fas fa-eye me-1"></i> Preview
                    </button>
                    <button class="btn btn-sm btn-warning" onclick="applyAndPreview()">
                        <i class="fas fa-check-circle me-1"></i> Apply & Preview
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="resetLayout()">
                        <i class="fas fa-redo me-1"></i> Reset Layout
                    </button>
                    <button class="btn btn-danger" onclick="downloadPdf()">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                </div>
                
                <!-- Page Navigation -->
                <div id="pageNavButtons" class="d-flex gap-2">
                    <!-- Buttons will be generated by JavaScript -->
                </div>
            </div>
            
            <!-- Editor Content -->
            <div class="card-body p-0">
                <div class="editor-main-container" id="editorMainContainer">
                    <?php if (!empty($list)): ?>
                        <!-- Display filtered news in newspaper layout -->
                        <div class="editor-container page-1 active">
                            <!-- Fixed Newspaper Header -->
                            <div class="paper-header">
                                <div class="paper-header-top">
                                    <!-- Logo -->
                                    <div class="paper-logo">
                                        <img src="<?= base_url('uploads/logo/logo.jpg'); ?>"
                                            alt="News Granth Logo"
                                            style="max-width: 100%; height: auto;">
                                    </div>

                                    <!-- Title -->
                                    <div class="paper-title">
                                        <div class="paper-name">न्यूज़ ग्रंथ</div>
                                        <div class="paper-tagline">आपका अपना अख़बार</div>
                                        <div class="paper-edition">
                                            <span>संस्करण: मुख्य</span>
                                            <span>मूल्य: ₹5.00</span>
                                            <span>पृष्ठ: 1</span>
                                        </div>
                                    </div>

                                    <!-- Meta Info -->
                                    <div class="paper-meta">
                                        <div class="paper-date">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= date('d F Y, l') ?>
                                        </div>
                                        <div class="paper-weather">
                                            <i class="fas fa-sun me-1"></i> 28°C, साफ
                                        </div>
                                        <div class="paper-website">
                                            <i class="fas fa-globe me-1"></i> www.newsgranth.com
                                        </div>
                                    </div>
                                </div>

                                <!-- Tricolor -->
                                <div class="tricolor">
                                    <span class="saffron"></span>
                                    <span class="white"></span>
                                    <span class="green"></span>
                                </div>
                                
                                <!-- City Tabs -->
                               
                            </div>

                            <!-- Newspaper Content Area -->
                            <div class="newspaper-body">
                                <!-- Lead News (Top Section) -->
                                <div class="lead-news-section">
                                    <?php if(isset($list[0])): 
                                        $lead_news = $list[0];
                                        $lead_news_id = is_object($lead_news) ? $lead_news->id : $lead_news['id'];
                                        $lead_news_title = is_object($lead_news) ? $lead_news->title : $lead_news['title'];
                                        $lead_news_content = is_object($lead_news) ? $lead_news->content : $lead_news['content'];
                                        $lead_news_image = is_object($lead_news) ? $lead_news->image : $lead_news['image'];
                                        $lead_news_reporter = is_object($lead_news) ? ($lead_news->reporter_name ?? 'Unknown') : ($lead_news['reporter_name'] ?? 'Unknown');
                                        $lead_news_city = is_object($lead_news) ? $lead_news->city : $lead_news['city'];
                                    ?>
                                    <div class="lead-article triple-column" data-col-span="3">
                                        <div class="element-controls">
                                            <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                                                <i class="fas fa-times"></i>
                                            </div>
                                            <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                                                <i class="fas fa-copy"></i>
                                            </div>
                                            <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                                                <i class="fas fa-expand-alt"></i>
                                            </button>
                                        </div>
                                        
                                        <h1 class="edit-area edit-headline" contenteditable="true">
                                            <?= htmlspecialchars($lead_news_title) ?>
                                        </h1>
                                        <?php if(!empty($lead_news_image)): ?>
                                        <div class="image-container lead-image">
                                            <img src="<?= base_url('uploads/news/' . $lead_news_image) ?>" 
                                                alt="<?= htmlspecialchars($lead_news_title) ?>">
                                        </div>
                                        <?php endif; ?>
                                        <div class="edit-area edit-content lead-content" contenteditable="true">
                                            <?= htmlspecialchars($lead_news_content) ?>
                                        </div>
                                       

                                    </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Newspaper Grid - 3 Column Layout -->
                                <div class="newspaper-grid">
                                    <div class="grid-column left-column">
                                        <?php 
                                        // Left column articles (odd indices)
                                        for($i = 1; $i < count($list); $i += 2):
                                            if($i >= count($list)) break;
                                            $news = $list[$i];
                                            $news_id = is_object($news) ? $news->id : $news['id'];
                                            $news_title = is_object($news) ? $news->title : $news['title'];
                                            $news_content = is_object($news) ? $news->content : $news['content'];
                                            $news_image = is_object($news) ? $news->image : $news['image'];
                                            $news_reporter = is_object($news) ? ($news->reporter_name ?? 'Unknown') : ($news['reporter_name'] ?? 'Unknown');
                                            $news_city = is_object($news) ? $news->city : $news['city'];
                                        ?>
                                        <div class="news-article single-column drop-zone draggable" 
                                            data-type="news-article"
                                            data-news-id="<?= $news_id ?>"
                                            data-col-span="1">
                                            <div class="element-controls">
                                                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-copy"></i>
                                                </div>
                                                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                                                    <i class="fas fa-expand-alt"></i>
                                                </button>
                                                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                                                    <i class="fas fa-columns"></i>
                                                </button>
                                            </div>
                                            <h3 class="edit-area edit-headline" contenteditable="true">
                                                <?= htmlspecialchars($news_title) ?>
                                            </h3>
                                            <?php if(!empty($news_image)): ?>
                                            <div class="image-container">
                                                <img src="<?= base_url('uploads/news/' . $news_image) ?>" 
                                                    alt="<?= htmlspecialchars($news_title) ?>">
                                            </div>
                                            <?php endif; ?>
                                            <div class="edit-area edit-content" contenteditable="true">
                                                <?= htmlspecialchars($news_content) ?>
                                            </div>
                                            
                                        </div>
                                        <?php endfor; ?>
                                    </div>

                                    <div class="grid-column middle-column">
                                        <?php 
                                        // Middle column articles (even indices, starting from 2)
                                        for($i = 2; $i < count($list); $i += 2):
                                            if($i >= count($list)) break;
                                            $news = $list[$i];
                                            $news_id = is_object($news) ? $news->id : $news['id'];
                                            $news_title = is_object($news) ? $news->title : $news['title'];
                                            $news_content = is_object($news) ? $news->content : $news['content'];
                                            $news_image = is_object($news) ? $news->image : $news['image'];
                                            $news_reporter = is_object($news) ? ($news->reporter_name ?? 'Unknown') : ($news['reporter_name'] ?? 'Unknown');
                                            $news_city = is_object($news) ? $news->city : $news['city'];
                                        ?>
                                        <div class="news-article single-column drop-zone draggable" 
                                            data-type="news-article"
                                            data-news-id="<?= $news_id ?>"
                                            data-col-span="1">
                                            <div class="element-controls">
                                                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-copy"></i>
                                                </div>
                                                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                                                    <i class="fas fa-expand-alt"></i>
                                                </button>
                                                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                                                    <i class="fas fa-columns"></i>
                                                </button>
                                            </div>
                                            <h3 class="edit-area edit-headline" contenteditable="true">
                                                <?= htmlspecialchars($news_title) ?>
                                            </h3>
                                            <?php if(!empty($news_image)): ?>
                                            <div class="image-container">
                                                <img src="<?= base_url('uploads/news/' . $news_image) ?>" 
                                                    alt="<?= htmlspecialchars($news_title) ?>">
                                            </div>
                                            <?php endif; ?>
                                            <div class="edit-area edit-content" contenteditable="true">
                                                <?= htmlspecialchars($news_content) ?>
                                            </div>
                                            
                                        </div>
                                        <?php endfor; ?>
                                    </div>

                                    <div class="grid-column right-column">
                                        <?php 
                                        // Right column articles (remaining indices)
                                        for($i = 3; $i < count($list); $i += 2):
                                            if($i >= count($list)) break;
                                            $news = $list[$i];
                                            $news_id = is_object($news) ? $news->id : $news['id'];
                                            $news_title = is_object($news) ? $news->title : $news['title'];
                                            $news_content = is_object($news) ? $news->content : $news['content'];
                                            $news_image = is_object($news) ? $news->image : $news['image'];
                                            $news_reporter = is_object($news) ? ($news->reporter_name ?? 'Unknown') : ($news['reporter_name'] ?? 'Unknown');
                                            $news_city = is_object($news) ? $news->city : $news['city'];
                                        ?>
                                        <div class="news-article single-column drop-zone draggable" 
                                            data-type="news-article"
                                            data-news-id="<?= $news_id ?>"
                                            data-col-span="1">
                                            <div class="element-controls">
                                                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-times"></i>
                                                </div>
                                                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                                                    <i class="fas fa-copy"></i>
                                                </div>
                                                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                                                    <i class="fas fa-expand-alt"></i>
                                                </button>
                                                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                                                    <i class="fas fa-columns"></i>
                                                </button>
                                            </div>
                                            <h3 class="edit-area edit-headline" contenteditable="true">
                                                <?= htmlspecialchars($news_title) ?>
                                            </h3>
                                            <?php if(!empty($news_image)): ?>
                                            <div class="image-container">
                                                <img src="<?= base_url('uploads/news/' . $news_image) ?>" 
                                                    alt="<?= htmlspecialchars($news_title) ?>">
                                            </div>
                                            <?php endif; ?>
                                            <div class="edit-area edit-content" contenteditable="true">
                                                <?= htmlspecialchars($news_content) ?>
                                            </div>
                                            
                                        </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <!-- Newspaper Footer -->
                                <div class="paper-footer">
                                    
                                    <div class="footer-bottom">
                                        <div class="copyright">
                                            © <?= date('Y') ?> न्यूज़ ग्रंथ. सभी अधिकार सुरक्षित।
                                        </div>
                                        <div class="footer-links">
                                            <span>गोपनीयता नीति</span>
                                            <span>उपयोग की शर्तें</span>
                                            <span>हमारे बारे में</span>
                                            <span>विज्ञापन दें</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Initial state with no data -->
                        <div class="text-center py-5" id="initialState">
                            <div class="empty-state">
                                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No News Articles Loaded</h5>
                                <p class="text-muted">Apply filters to load news articles or use the toolbar to add content.</p>
                                <button class="btn btn-primary mt-3" onclick="loadSampleData()">
                                    <i class="fas fa-download me-1"></i> Load Sample Data
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resize Modal -->
<div class="modal fade resize-modal" id="resizeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-expand-alt me-2"></i>Set Dimensions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="resize-dimension-inputs">
                    <div class="dimension-input">
                        <label>Column Span</label>
                        <div class="dimension-input-group">
                            <select id="resizeColumnSpan" class="form-select" onchange="updateColumnSpanPreview()">
                                <option value="1">1 Column</option>
                                <option value="2">2 Columns</option>
                                <option value="3">3 Columns (Full Width)</option>
                            </select>
                        </div>
                    </div>
                    <div class="dimension-input">
                        <label>Row Span</label>
                        <div class="dimension-input-group">
                            <select id="resizeRowSpan" class="form-select">
                                <option value="1">1 Row</option>
                                <option value="2">2 Rows</option>
                                <option value="3">3 Rows</option>
                            </select>
                        </div>
                    </div>

                    
                    <div class="dimension-input">
                        <label>Width</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizeWidth" class="form-control" min="100" max="1200" step="10">
                            <span class="dimension-unit">px</span>
                        </div>
                    </div>
                    
                    <div class="dimension-input">
                        <label>Height</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizeHeight" class="form-control" min="50" max="800" step="10">
                            <span class="dimension-unit">px</span>
                        </div>
                    </div>
                    
                    <div class="dimension-input">
                        <label>Font Size</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizeFontSize" class="form-control" min="10" max="32" step="1">
                            <span class="dimension-unit">px</span>
                        </div>
                    </div>
                    
                    <div class="dimension-input">
                        <label>Image Size</label>
                        <div class="dimension-input-group">
                            <select id="resizeImageSize" class="form-select">
                                <option value="small">Small</option>
                                <option value="medium" selected>Medium</option>
                                <option value="large">Large</option>
                                <option value="full">Full Width</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="resize-presets mt-3">
                    <label class="form-label">Quick Presets:</label>
                    <div class="btn-group btn-group-sm w-100">
                        <button class="btn btn-outline-primary" onclick="applyPreset('single-column')">
                            1 Column
                        </button>
                        <button class="btn btn-outline-primary" onclick="applyPreset('double-column')">
                            2 Columns
                        </button>
                        <button class="btn btn-outline-primary" onclick="applyPreset('full-width')">
                            Full Width
                        </button>
                    </div>
                </div>
                
                <div class="preview-box mt-4">
                    <div id="resizePreview">
                        <div class="preview-dimensions">
                            <i class="fas fa-ruler me-2"></i>
                            <span id="currentDimensions">Current: 1 Column</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="applyResize()">
                    <i class="fas fa-check me-1"></i>Apply Changes
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Custom CSS -->
<style>
/* Print Styles */
@media print {
    * {
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
    }

    html, body {
        width: 210mm;
        height: 297mm;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden;
    }

    body * {
        visibility: hidden !important;
    }

    .editor-main-container,
    .editor-main-container * {
        visibility: visible !important;
    }

    .editor-main-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 210mm;
        min-height: 297mm;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff;
    }

    .editor-container {
        margin: 0 auto !important;
        width: 100% !important;
    }

    .newspaper-grid {
        display: flex !important;
        justify-content: space-between !important;
    }

    .grid-column {
        width: 32% !important;
    }

    .news-article {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    .element-controls,
    .resizable-handle,
    .resize-icon-btn,
    .no-print {
        display: none !important;
    }

    .paper-header {
        margin-bottom: 5mm !important;
    }

    .paper-footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        margin-top: 10mm !important;
    }

    img {
        max-width: 100% !important;
        height: auto !important;
    }

    @page {
        size: A4;
        margin: 0;
    }
}

/* Preview Mode Styles */
.preview-mode .news-article {
    animation: none !important;
}

.preview-mode .edit-area {
    border: none !important;
    padding: 8px 0 !important;
    background: transparent !important;
    min-height: auto !important;
}

.preview-mode .edit-area:focus {
    outline: none !important;
    box-shadow: none !important;
    border: none !important;
}

.preview-mode .image-container {
    border: 1px solid #ccc !important;
    padding: 3px !important;
}

.preview-mode .element-controls,
.preview-mode .resize-icon-btn,
.preview-mode .resizable-handle {
    display: none !important;
}

/* ============================================
   NEWSPAPER LAYOUT STYLES
   ============================================ */

/* Main Newspaper Container */
.editor-container {
    font-family: "Times New Roman", "Noto Serif Devanagari", serif;
    background: white;
    padding: 0;
    border-radius: 0;
    border: none;
    margin-bottom: 20px;
    position: relative;
    line-height: 1.3;
    color: #000;
    max-width: 1200px;
    margin: 0 auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #ccc;
}

/* Newspaper Header - Traditional Style */
.paper-header {
    background: white;
    padding: 10px 20px 0 20px;
    border-bottom: 3px double #000;
    position: relative;
    user-select: none;
}

.paper-header-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
}

.paper-logo {
    width: 100px;
    height: 100px;
    border: 2px solid #000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: white;
    flex-shrink: 0;
    padding: 5px;
}

.paper-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.paper-title {
    text-align: center;
    flex-grow: 1;
    margin: 0 20px;
}

.paper-name {
    font-size: 48px;
    font-weight: 900;
    line-height: 1;
    color: #000;
    text-transform: uppercase;
    letter-spacing: -0.5px;
    margin-bottom: 5px;
    font-family: "Times New Roman", serif;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.paper-tagline {
    color: #000;
    font-size: 16px;
    font-weight: 700;
    font-style: italic;
    font-family: "Times New Roman", serif;
    border-top: 2px solid #000;
    border-bottom: 2px solid #000;
    padding: 3px 0;
    margin-bottom: 5px;
}

.paper-edition {
    font-size: 12px;
    color: #666;
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 5px;
}

.paper-edition span {
    padding: 0 5px;
}

.paper-meta {
    text-align: right;
    min-width: 200px;
    flex-shrink: 0;
}

.paper-date {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 3px;
    color: #000;
}

.paper-weather {
    font-size: 12px;
    color: #666;
    margin-bottom: 3px;
}

.paper-website {
    font-size: 12px;
    color: #0066cc;
    font-weight: 600;
}

/* Tricolor Banner */
.tricolor {
    display: flex;
    height: 5px;
    margin: 8px 0 5px 0;
    border-radius: 0;
    overflow: hidden;
    box-shadow: 0 2px 3px rgba(0,0,0,0.1);
}

.tricolor span {
    flex: 1;
}

.saffron { background: #FF9933; }
.white { background: #FFFFFF; }
.green { background: #138808; }

/* City Tabs */


.city-tab {
    padding: 6px 15px;
    font-size: 13px;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    border-right: 1px solid #ddd;
    transition: all 0.3s;
}

.city-tab:hover {
    background: #e9ecef;
    color: #000;
}

.city-tab.active {
    background: #007bff;
    color: white;
}

.city-tab:last-child {
    border-right: none;
}

/* Newspaper Body */
.newspaper-body {
    padding: 20px;
}

/* Lead News Section */
.lead-news-section {
    margin-bottom: 25px;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
}

.lead-article {
    position: relative;
    background: #fff;
    padding: 15px;
    border: 1px solid #ddd;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.lead-news-tag {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #dc3545;
    color: white;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: bold;
    border-radius: 3px;
    z-index: 10;
}

.lead-article h1 {
    font-size: 32px !important;
    font-weight: 900 !important;
    line-height: 1.2 !important;
    margin-bottom: 15px !important;
    color: #000 !important;
    text-transform: uppercase;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.lead-image {
    width: 100%;
    height: 400px;
    margin: 15px 0;
    border: 3px solid #ddd;
    padding: 5px;
    background: #f8f9fa;
    overflow: hidden;
}

.lead-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.lead-content {
    font-size: 16px !important;
    line-height: 1.6 !important;
    color: #333 !important;
    text-align: justify !important;
    column-count: 2;
    column-gap: 30px;
}

/* Newspaper Grid - 3 Column Layout */
.newspaper-grid {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    margin: 20px 0;
}

.grid-column {
    width: 32%;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* News Article Styles */
.news-article {
    background: white;
    padding: 4px;
    position: relative;
    transition: all 0.3s ease;
    break-inside: avoid;
    overflow: hidden;
    border-radius: 3px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.news-article:hover {
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.news-article h3 {
    font-size: 18px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
    margin-bottom: 10px !important;
    color: #000 !important;
    padding: 0 !important;
    border: none !important;
    font-family: "Times New Roman", serif !important;
    border-bottom: 1px solid #007bff;
    padding-bottom: 8px;
}

.news-article .image-container {
    width: 100% !important;
    height: 180px !important;
    margin: 10px 0 !important;
    border: 2px solid #ccc !important;
    padding: 5px !important;
    background: white !important;
    position: relative;
    overflow: hidden;
    clear: both;
}

.news-article .image-container img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.3s ease;
}

.news-article .image-container:hover img {
    transform: scale(1.05);
}

.news-article .edit-content {
    font-size: 14px !important;
    line-height: 1.5 !important;
    color: #333 !important;
    text-align: justify !important;
    margin-bottom: 10px !important;
    padding: 0 !important;
    border: none !important;
    font-family: "Times New Roman", serif !important;
}

/* News Meta Information */




.reporter {
    color: #007bff;
}

.city {
    color: #28a745;
}

.time {
    color: #6c757d;
}

/* Newspaper Footer */
.paper-footer {
    background: #f8f9fa;
    border-top: 3px double #000;
    margin-top: 30px;
    padding: 20px;
    color: #333;
}

.footer-top {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #ddd;
}

.footer-section {
    width: 30%;
}

.footer-section h5 {
    font-size: 16px;
    font-weight: 700;
    color: #000;
    margin-bottom: 15px;
    border-bottom: 1px solid #007bff;
    padding-bottom: 5px;
}

.footer-section p {
    font-size: 13px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-section i {
    color: #007bff;
    width: 16px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.social-links span {
    width: 35px;
    height: 35px;
    background: #007bff;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
}

.social-links span:hover {
    background: #0056b3;
    transform: translateY(-3px);
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    color: #666;
}

.copyright {
    font-weight: 600;
}

.footer-links {
    display: flex;
    gap: 20px;
}

.footer-links span {
    cursor: pointer;
    transition: color 0.3s;
}

.footer-links span:hover {
    color: #007bff;
    text-decoration: underline;
}

/* ============================================
   INTERACTIVE ELEMENTS & CONTROLS
   ============================================ */

/* Drag & Drop Styles */
.draggable {
    cursor: move !important;
    user-select: none;
    position: relative;
    z-index: 10;
}

.draggable.dragging {
    opacity: 0.7;
    z-index: 1000;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3) !important;
}

.drop-zone {
    min-height: 50px;
    border: 2px dashed transparent;
    transition: all 0.3s ease;
    position: relative;
}

.drop-zone.highlight {
    border-color: #007bff !important;
    background-color: rgba(0, 123, 255, 0.1) !important;
}

.drop-zone.drop-ready::after {
    content: 'Drop here';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #007bff;
    font-size: 11px;
    font-weight: bold;
    background: white;
    padding: 3px 6px;
    border-radius: 2px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    z-index: 100;
}

/* Resizable Elements */
.resizable-container {
    position: relative;
    display: block;
    max-width: 100%;
    overflow: hidden;
}

.resizable {
    position: relative !important;
    transition: none !important;
}

.resizable-handle {
    position: absolute;
    width: 12px;
    height: 12px;
    background: #007bff;
    border: 2px solid white;
    border-radius: 50%;
    right: -6px;
    bottom: -6px;
    cursor: se-resize;
    opacity: 0;
    transition: opacity 0.3s;
    z-index: 100;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.resizable:hover .resizable-handle {
    opacity: 1;
}

.resizable-handle:hover {
    background: #0056b3;
    transform: scale(1.2);
}

/* Special handle for images */
.image-container .resizable-handle {
    background: #28a745;
}

/* Edit Areas */
.edit-area {
  
    padding: 10px !important;
    border-radius: 3px !important;
    min-height: 50px !important;
    transition: all 0.3s !important;
    position: relative !important;
    background: rgba(255, 255, 255, 0.9) !important;
}

.edit-area:focus {
    border-color: #007bff !important;
    background: #fff !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1) !important;
}

/* Element Controls */
.element-controls {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 20;
    opacity: 0;
    transition: opacity 0.3s;
    background: white;
    border-radius: 3px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 5px;
    display: flex;
    gap: 5px;
}

.news-article:hover .element-controls,
.resizable:hover .element-controls,
.edit-area:hover .element-controls {
    opacity: 1;
}

.control-btn {
    width: 28px;
    height: 28px;
    border-radius: 3px;
    background: white;
    border: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    color: #666;
    transition: all 0.2s;
}

.control-btn:hover {
    background: #007bff;
    color: white;
    border-color: #007bff;
    transform: scale(1.1);
}

/* Special button for column span */
.control-btn:nth-child(4):hover {
    background: #28a745;
    border-color: #28a745;
}

/* Resize Icon Button */
.resize-icon-btn {
    position: absolute;
    top: 10px;
    right: 120px;
    z-index: 25;
    width: 28px;
    height: 28px;
    border-radius: 3px;
    background: white;
    border: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    color: #666;
    transition: all 0.2s;
    opacity: 0;
}

.resize-icon-btn:hover {
    background: #28a745;
    color: white;
    border-color: #28a745;
    transform: scale(1.1);
}

.news-article:hover .resize-icon-btn,
.resizable:hover .resize-icon-btn {
    opacity: 1;
}

/* Resize Modal */
.resize-modal .modal-content {
    border-radius: 4px;
    overflow: hidden;
}

.resize-modal .modal-header {
    background: #007bff;
    color: white;
    padding: 10px 15px;
}

.resize-dimension-inputs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-bottom: 15px;
}

.dimension-input {
    margin-bottom: 10px;
}

.dimension-input label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #495057;
    font-size: 14px;
}

.dimension-input-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.dimension-input-group input,
.dimension-input-group select {
    flex: 1;
    padding: 6px 10px;
    font-size: 14px;
}

.dimension-unit {
    min-width: 50px;
    color: #6c757d;
    font-size: 14px;
}

.preview-box {
    border: 1px dashed #dee2e6;
    padding: 15px;
    text-align: center;
    margin-top: 15px;
    min-height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 3px;
}

.preview-dimensions {
    font-size: 14px;
    color: #666;
    font-weight: 500;
}

/* Toolbar */
.toolbar {
    display: flex;
    gap: 8px;
    align-items: center;
}

.toolbar .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    padding: 5px 10px;
}

/* Empty State */
.empty-state {
    padding: 40px 15px;
}

.empty-state i {
    opacity: 0.5;
}

/* Preview Overlay */
#preview-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

#preview-overlay h3 {
    font-size: 24px;
    margin-bottom: 15px;
}

#preview-overlay p {
    font-size: 16px;
    margin-bottom: 20px;
}

/* Column Classes */
.single-column {
    width: 100%;
}

.double-column {
    width: 100%;
    grid-column: span 2;
}

.triple-column {
    width: 100%;
    grid-column: 1 / -1;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

@media (max-width: 1200px) {
    .editor-container {
        max-width: 100%;
    }
    
    .paper-name {
        font-size: 40px;
    }
    
    .paper-logo {
        width: 80px;
        height: 80px;
    }
    
    .lead-article h1 {
        font-size: 28px !important;
    }
    
    .lead-content {
        column-count: 1;
    }
}

@media (max-width: 992px) {
    .paper-header-top {
        flex-wrap: wrap;
    }
    
    .paper-logo {
        width: 70px;
        height: 70px;
    }
    
    .paper-name {
        font-size: 32px;
    }
    
    .paper-tagline {
        font-size: 14px;
    }
    
    .paper-meta {
        min-width: 150px;
    }
    
    .newspaper-grid {
        flex-direction: column;
        gap: 15px;
    }
    
    .grid-column {
        width: 100%;
    }
    
    .news-article h3 {
        font-size: 16px !important;
    }
    
    .footer-top {
        flex-direction: column;
        gap: 20px;
    }
    
    .footer-section {
        width: 100%;
    }
    
    .lead-image {
        height: 300px;
    }
}

@media (max-width: 768px) {
    .paper-header-top {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .paper-logo {
        margin: 0 auto;
    }
    
    .paper-title {
        margin: 10px 0;
    }
    
    .paper-meta {
        text-align: center !important;
        width: 100%;
    }
    
    .paper-name {
        font-size: 28px;
    }
    
    .paper-city-tabs {
        flex-wrap: wrap;
    }
    
    .city-tab {
        flex: 1;
        min-width: 100px;
        text-align: center;
    }
    
    .toolbar {
        flex-wrap: wrap;
        gap: 5px;
    }
    
    .resize-dimension-inputs {
        grid-template-columns: 1fr;
    }
    
    .news-article .image-container {
        height: 150px !important;
    }
    
    .footer-bottom {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
    
    .lead-article h1 {
        font-size: 24px !important;
    }
    
    .lead-image {
        height: 200px;
    }
}

/* Fade in animation for new elements */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.news-article {
    animation: fadeIn 0.3s ease-out;
}

/* Newspaper drop cap */
.lead-content::first-letter {
    font-size: 48px;
    font-weight: bold;
    float: left;
    line-height: 1;
    margin-right: 8px;
    margin-top: 5px;
    color: #000;
}

/* Newspaper separator */
.news-separator {
    border-top: 1px dashed #ccc;
    margin: 15px 0;
    position: relative;
}

.news-separator::after {
    content: '✣';
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    padding: 0 10px;
    color: #666;
    font-size: 12px;
}
</style>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/interactjs/1.10.11/interact.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
// ===========================
// GLOBAL VARIABLES
// ===========================
let allNews = [];
let allHeadlines = [];
let currentPage = 1;
let totalPages = 1;
let currentDraggedElement = null;
let currentResizeElement = null;
let interactInstances = new Map();
let originalDimensions = {};
let selectedNewsData = null;
let isDragging = false;
const BASE_URL = "<?= base_url(); ?>";

// ===========================
// INITIALIZATION
// ===========================
document.addEventListener('DOMContentLoaded', function() {
    // Load headlines data
    const headlinesJson = document.getElementById('headlinesJson');
    if (headlinesJson) {
        try {
            allHeadlines = JSON.parse(headlinesJson.textContent);
            console.log('Loaded headlines:', allHeadlines.length);
        } catch (error) {
            console.error('Error loading headlines data:', error);
        }
    }
    
    // Check if filters were applied
    <?php if (!empty($_GET['apply'])): ?>
        // Try to load saved layout first
        setTimeout(() => {
            if (!loadSavedLayout()) {
                // Initialize with current layout
                initializeAllElements();
            }
        }, 500);
    <?php endif; ?>
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save layout
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            saveLayoutToStorage();
        }
        // Ctrl+Z to undo
        if (e.ctrlKey && e.key === 'z') {
            e.preventDefault();
            undoLastAction();
        }
        // Ctrl+D to duplicate
        if (e.ctrlKey && e.key === 'd') {
            e.preventDefault();
            const selected = document.querySelector('.news-article:hover');
            if (selected) {
                duplicateElement(selected);
            }
        }
    });
    
    // Initialize modal events
    const addNewsModal = document.getElementById('addNewsModal');
    if (addNewsModal) {
        addNewsModal.addEventListener('hidden.bs.modal', function () {
            resetModalForm();
        });
    }
    
    // Initialize drag and drop
    initializeDragDrop();
});

// ===========================
// NEWSPAPER LAYOUT GENERATION
// ===========================
function generatePagesFromNews(pageCount) {
    const container = document.getElementById('editorMainContainer');
    
    // Clear existing content
    container.innerHTML = '';
    
    // Check if we have news data
    if (!loadNewsData() || allNews.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5" id="initialState">
                <div class="empty-state">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No News Articles Found</h5>
                    <p class="text-muted">Apply filters to load news articles or use the toolbar to add content.</p>
                    <button class="btn btn-primary mt-3" onclick="loadSampleData()">
                        <i class="fas fa-download me-1"></i> Load Sample Data
                    </button>
                </div>
            </div>
        `;
        return;
    }
    
    totalPages = pageCount;
    currentPage = 1;
    
    // Generate pages
    for (let pageNum = 1; pageNum <= pageCount; pageNum++) {
        const newsPerPage = Math.ceil(allNews.length / pageCount);
        const startIndex = (pageNum - 1) * newsPerPage;
        const endIndex = Math.min(startIndex + newsPerPage, allNews.length);
        const pageNews = allNews.slice(startIndex, endIndex);
        
        if (pageNews.length > 0) {
            const pageDiv = document.createElement('div');
            pageDiv.className = `editor-container page-${pageNum} ${pageNum === 1 ? 'active' : ''}`;
            pageDiv.style.display = pageNum === 1 ? 'block' : 'none';
            
            const newspaperHTML = generateNewspaperLayout(pageNum, pageNews);
            pageDiv.innerHTML = newspaperHTML;
            
            container.appendChild(pageDiv);
        }
    }
    
    // Generate page navigation
    generatePageNavigation(pageCount);
    
    // Initialize all interactive elements
    setTimeout(() => {
        initializeAllElements();
    }, 100);
    
    showNotification(`${pageCount} newspaper page(s) generated`, 'success');
}

function generateNewspaperLayout(pageNum, pageNews) {
    // Create columns
    let leftColumnHTML = '';
    let middleColumnHTML = '';
    let rightColumnHTML = '';
    
    // First article is lead news
    const leadNews = pageNews[0];
    let leadNewsHTML = '';
    
    if (leadNews) {
        leadNewsHTML = generateLeadArticleHTML(leadNews, pageNum, 0);
    }
    
    // Distribute remaining articles to columns
    for (let i = 1; i < pageNews.length; i++) {
        const news = pageNews[i];
        const articleHTML = generateRegularArticleHTML(news, pageNum, i);
        
        if ((i - 1) % 3 === 0) {
            leftColumnHTML += articleHTML;
        } else if ((i - 1) % 3 === 1) {
            middleColumnHTML += articleHTML;
        } else {
            rightColumnHTML += articleHTML;
        }
    }
    
    return `
        <!-- Newspaper Header -->
        <div class="paper-header">
            <div class="paper-header-top">
                <div class="paper-logo">
                    <img src="${BASE_URL}uploads/logo/logo.jpg" alt="News Granth Logo">
                </div>
                <div class="paper-title">
                    <div class="paper-name">न्यूज़ ग्रंथ</div>
                    <div class="paper-tagline">आपका अपना अख़बार</div>
                    <div class="paper-edition">
                        <span>संस्करण: मुख्य</span>
                        <span>मूल्य: ₹5.00</span>
                        <span>पृष्ठ: ${pageNum}</span>
                    </div>
                </div>
                <div class="paper-meta">
                    <div class="paper-date">
                        <i class="fas fa-calendar me-1"></i>
                        ${new Date().toLocaleDateString('hi-IN', { 
                            day: 'numeric', 
                            month: 'long', 
                            year: 'numeric',
                            weekday: 'long'
                        })}
                    </div>
                    <div class="paper-weather">
                        <i class="fas fa-sun me-1"></i> 28°C, साफ
                    </div>
                    <div class="paper-website">
                        <i class="fas fa-globe me-1"></i> www.newsgranth.com
                    </div>
                </div>
            </div>
            <div class="tricolor">
                <span class="saffron"></span>
                <span class="white"></span>
                <span class="green"></span>
            </div>
            <div class="paper-city-tabs">
                <span class="city-tab active">राष्ट्रीय</span>
                <span class="city-tab">राज्य</span>
                <span class="city-tab">अंतर्राष्ट्रीय</span>
                <span class="city-tab">खेल</span>
                <span class="city-tab">मनोरंजन</span>
                <span class="city-tab">व्यापार</span>
                <span class="city-tab">टेक्नोलॉजी</span>
                <span class="city-tab">स्वास्थ्य</span>
            </div>
        </div>

        <!-- Newspaper Body -->
        <div class="newspaper-body">
            ${leadNews ? `
                <div class="lead-news-section">
                    ${leadNewsHTML}
                </div>
            ` : ''}
            
            <!-- Newspaper Grid -->
            <div class="newspaper-grid">
                <div class="grid-column left-column">
                    ${leftColumnHTML}
                </div>
                <div class="grid-column middle-column">
                    ${middleColumnHTML}
                </div>
                <div class="grid-column right-column">
                    ${rightColumnHTML}
                </div>
            </div>
            
            <!-- Newspaper Footer -->
            <div class="paper-footer">
                <div class="footer-top">
                    <div class="footer-section">
                        <h5>संपर्क करें</h5>
                        <p><i class="fas fa-map-marker-alt"></i> 123 न्यूज़ स्ट्रीट, दिल्ली</p>
                        <p><i class="fas fa-phone"></i> +91 9876543210</p>
                        <p><i class="fas fa-envelope"></i> contact@newsgranth.com</p>
                    </div>
                    <div class="footer-section">
                        <h5>श्रेणियाँ</h5>
                        <p>राष्ट्रीय</p>
                        <p>अंतर्राष्ट्रीय</p>
                        <p>खेल</p>
                        <p>मनोरंजन</p>
                    </div>
                    <div class="footer-section">
                        <h5>हमें फॉलो करें</h5>
                        <div class="social-links">
                            <span><i class="fab fa-facebook"></i></span>
                            <span><i class="fab fa-twitter"></i></span>
                            <span><i class="fab fa-instagram"></i></span>
                            <span><i class="fab fa-youtube"></i></span>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="copyright">
                        © ${new Date().getFullYear()} न्यूज़ ग्रंथ. सभी अधिकार सुरक्षित।
                    </div>
                    <div class="footer-links">
                        <span>गोपनीयता नीति</span>
                        <span>उपयोग की शर्तें</span>
                        <span>हमारे बारे में</span>
                        <span>विज्ञापन दें</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function generateLeadArticleHTML(news, pageNum, index) {
    const imageSrc = news.image || '';
    
    return `
        <div class="lead-article triple-column drop-zone draggable" 
            data-type="news-article"
            data-news-id="${news.id}"
            data-col-span="3"
            data-page="${pageNum}"
            data-index="${index}">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
            </div>
            <div class="lead-news-tag">मुख्य समाचार</div>
            <h1 class="edit-area edit-headline" contenteditable="true">
                ${news.title}
            </h1>
            ${imageSrc ? `
            <div class="image-container lead-image resizable resizable-container" 
                data-type="image">
                <img src="${imageSrc}" 
                    alt="${news.title}"
                    class="edit-image draggable resizable-image">
                <div class="resizable-handle"></div>
            </div>
            ` : ''}
            <div class="edit-area edit-content lead-content" contenteditable="true">
                ${news.content}
            </div>
            
        </div>
    `;
}

function generateRegularArticleHTML(news, pageNum, index) {
    const imageSrc = news.image || '';
    
    return `
        <div class="news-article single-column drop-zone draggable" 
            data-type="news-article"
            data-news-id="${news.id}"
            data-col-span="1"
            data-page="${pageNum}"
            data-index="${index}">
            <div class="element-controls">
                <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                    <i class="fas fa-times"></i>
                </div>
                <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                    <i class="fas fa-copy"></i>
                </div>
                <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                    <i class="fas fa-expand-alt"></i>
                </button>
                <button class="control-btn" onclick="changeColumnSpan(this.parentElement.parentElement)">
                    <i class="fas fa-columns"></i>
                </button>
            </div>
            <h3 class="edit-area edit-headline" contenteditable="true">
                ${news.title}
            </h3>
            ${imageSrc ? `
            <div class="image-container resizable resizable-container" 
                data-type="image">
                <img src="${imageSrc}" 
                    alt="${news.title}"
                    class="edit-image draggable resizable-image">
                <div class="resizable-handle"></div>
            </div>
            ` : ''}
            <div class="edit-area edit-content" contenteditable="true">
                ${news.content}
            </div>
            
        </div>
    `;
}

// ===========================
// SAVE AND LOAD LAYOUT
// ===========================
function saveLayoutToStorage() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;
    
    const layoutData = {
        page: currentPage,
        articles: [],
        leadArticle: null
    };
    
    // Save lead article
    const leadArticle = currentPageElement.querySelector('.lead-article');
    if (leadArticle) {
        const leadData = {
            id: leadArticle.dataset.newsId,
            title: leadArticle.querySelector('.edit-headline')?.innerHTML || '',
            content: leadArticle.querySelector('.edit-content')?.innerHTML || '',
            image: leadArticle.querySelector('img')?.src || '',
            colSpan: leadArticle.dataset.colSpan,
            position: 'lead'
        };
        layoutData.leadArticle = leadData;
    }
    
    // Save regular articles
    const articles = currentPageElement.querySelectorAll('.news-article:not(.lead-article)');
    articles.forEach((article, index) => {
        const articleData = {
            id: article.dataset.newsId || `article-${Date.now()}-${index}`,
            title: article.querySelector('.edit-headline')?.innerHTML || '',
            content: article.querySelector('.edit-content')?.innerHTML || '',
            image: article.querySelector('img')?.src || '',
            colSpan: article.dataset.colSpan,
            column: article.closest('.grid-column')?.className.includes('left') ? 'left' : 
                    article.closest('.grid-column')?.className.includes('middle') ? 'middle' : 'right',
            position: index
        };
        layoutData.articles.push(articleData);
    });
    
    // Save to localStorage
    localStorage.setItem(`newspaper_layout_page_${currentPage}`, JSON.stringify(layoutData));
    
    showNotification('Newspaper layout saved successfully', 'success');
}

function loadSavedLayout() {
    const savedLayout = localStorage.getItem(`newspaper_layout_page_${currentPage}`);
    if (!savedLayout) return false;
    
    try {
        const layout = JSON.parse(savedLayout);
        const currentPageElement = document.querySelector(`.page-${currentPage}`);
        if (!currentPageElement) return false;
        
        // Check if layout matches current structure
        return true; // Layout loaded from initial HTML
        
    } catch (error) {
        console.error('Error loading saved layout:', error);
        return false;
    }
}

// ===========================
// ADD NEWS MODAL FUNCTIONS
// ===========================
function loadHeadlinesByReporter(reporterId) {
    if (!reporterId) {
        document.getElementById('modalHeadline').innerHTML = '<option value="">Select Headline</option>';
        return;
    }
    
    const headlineSelect = document.getElementById('modalHeadline');
    headlineSelect.innerHTML = '<option value="">Loading headlines...</option>';
    
    setTimeout(() => {
        let options = '<option value="">Select Headline</option>';
        
        if (allHeadlines && allHeadlines.length > 0) {
            const filteredHeadlines = allHeadlines.filter(h => h.reporter_id == reporterId);
            
            if (filteredHeadlines.length > 0) {
                filteredHeadlines.forEach(h => {
                    options += `<option value="${h.id}">${h.title}</option>`;
                });
            } else {
                allHeadlines.forEach(h => {
                    options += `<option value="${h.id}">${h.title}</option>`;
                });
            }
        } else {
            options += `
                <option value="1">Breaking: Major Event Happened</option>
                <option value="2">Sports: Team Wins Championship</option>
                <option value="3">Politics: New Policy Announced</option>
                <option value="4">Business: Market Reaches New High</option>
                <option value="5">Technology: New Innovation Released</option>
            `;
        }
        
        headlineSelect.innerHTML = options;
    }, 300);
}

function loadNewsDetails(headlineId) {
    if (!headlineId) {
        document.getElementById('newsPreview').innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="fas fa-newspaper fa-3x mb-3"></i>
                <p>Select a headline to preview the news</p>
            </div>
        `;
        return;
    }
    
    const previewDiv = document.getElementById('newsPreview');
    previewDiv.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p>Loading news details...</p>
        </div>
    `;
    
    setTimeout(() => {
        let news = null;
        
        if (allNews && allNews.length > 0) {
            news = allNews.find(n => n.id == headlineId);
        }
        
        if (!news && allHeadlines && allHeadlines.length > 0) {
            const headline = allHeadlines.find(h => h.id == headlineId);
            if (headline) {
                news = {
                    id: headline.id,
                    title: headline.title,
                    content: headline.content || 'This is the news content. You can edit it below.',
                    image: headline.image || '',
                    reporter: headline.reporter || 'Unknown Reporter',
                    city: headline.city || 'Unknown City',
                    date: document.getElementById('modalDate').value || new Date().toLocaleDateString()
                };
            }
        }
        
        if (!news) {
            news = {
                id: headlineId,
                title: 'Sample News Title',
                content: 'This is the news content. You can edit it in the content editor below.',
                image: '',
                reporter: 'Reporter Name',
                city: 'City Name',
                date: document.getElementById('modalDate').value || new Date().toLocaleDateString()
            };
        }
        
        selectedNewsData = news;
        displayNewsPreview(news);
        
        document.getElementById('editTitle').value = selectedNewsData.title;
        document.getElementById('editContent').value = selectedNewsData.content;
        document.getElementById('editImage').value = selectedNewsData.image || '';
    }, 500);
}

function displayNewsPreview(news) {
    const previewDiv = document.getElementById('newsPreview');
    
    let previewHTML = `
        <div class="news-preview-item">
            <h5 class="text-primary mb-2">${news.title}</h5>
            ${news.image ? `
                <img src="${news.image}" alt="${news.title}" 
                     class="img-fluid rounded mb-3" style="max-height: 120px; object-fit: cover;">
            ` : ''}
            <p class="mb-2" style="font-size: 13px; line-height: 1.4;">${news.content.substring(0, 150)}${news.content.length > 150 ? '...' : ''}</p>
           
        </div>
    `;
    
    previewDiv.innerHTML = previewHTML;
}

function addNewsToPage() {
    if (!selectedNewsData) {
        Swal.fire({
            icon: 'warning',
            title: 'No Headline Selected',
            text: 'Please select a news headline first'
        });
        return;
    }
    
    const pageNum = parseInt(document.getElementById('modalPage').value) || currentPage;
    const columnSpan = parseInt(document.getElementById('modalColumnSpan').value) || 1;
    const position = document.getElementById('modalPosition').value;
    
    const editedTitle = document.getElementById('editTitle').value || selectedNewsData.title;
    const editedContent = document.getElementById('editContent').value || selectedNewsData.content;
    const editedImage = document.getElementById('editImage').value || selectedNewsData.image;
    
    const newsToAdd = {
        ...selectedNewsData,
        title: editedTitle,
        content: editedContent,
        image: editedImage,
        id: 'custom-' + Date.now(),
        columnSpan: columnSpan
    };
    
    if (pageNum !== currentPage) {
        showPage(pageNum);
    }
    
    const pageElement = document.querySelector(`.page-${pageNum}`);
    if (!pageElement) {
        Swal.fire('Error', 'Page not found!', 'error');
        return;
    }
    
    let targetColumn = pageElement.querySelector('.left-column');
    if (!targetColumn) {
        Swal.fire('Error', 'Newspaper columns not found!', 'error');
        return;
    }
    
    const articleHTML = generateRegularArticleHTML(newsToAdd, pageNum, Date.now());
    const articleElement = createElementFromHTML(articleHTML);
    
    articleElement.style.animation = 'fadeIn 0.5s';
    
    if (position === 'top') {
        targetColumn.insertBefore(articleElement, targetColumn.firstChild);
    } else if (position === 'after') {
        const lastArticle = targetColumn.querySelector('.news-article:last-child');
        lastArticle
            ? targetColumn.insertBefore(articleElement, lastArticle.nextSibling)
            : targetColumn.appendChild(articleElement);
    } else {
        targetColumn.appendChild(articleElement);
    }
    
    initializeElement(articleElement);
    
    // Save layout
    saveLayoutToStorage();

    const modalEl = document.getElementById('addNewsModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();

    resetModalForm();

    Swal.fire({
        icon: 'success',
        title: 'News Added',
        text: `News added to page ${pageNum}`,
        timer: 1800,
        showConfirmButton: false
    });
}

function createElementFromHTML(htmlString) {
    const div = document.createElement('div');
    div.innerHTML = htmlString.trim();
    return div.firstChild;
}

function addAndPreviewNews() {
    addNewsToPage();
    
    setTimeout(() => {
        showNotification('News added. Check the current page layout.', 'info');
    }, 500);
}

function resetModalForm() {
    document.getElementById('modalReporter').value = '';
    document.getElementById('modalHeadline').innerHTML = '<option value="">Select Headline</option>';
    document.getElementById('newsPreview').innerHTML = `
        <div class="text-center text-muted py-5">
            <i class="fas fa-newspaper fa-3x mb-3"></i>
            <p>Select a headline to preview the news</p>
        </div>
    `;
    document.getElementById('editTitle').value = '';
    document.getElementById('editContent').value = '';
    document.getElementById('editImage').value = '';
    selectedNewsData = null;
}

// ===========================
// COLUMN SPAN FUNCTIONALITY
// ===========================
function changeColumnSpan(element) {
    const currentSpan = parseInt(element.getAttribute('data-col-span')) || 1;
    const newSpan = currentSpan < 3 ? currentSpan + 1 : 1;
    
    element.setAttribute('data-col-span', newSpan);
    
    // Update element classes
    element.classList.remove('single-column', 'double-column', 'triple-column');
    
    if (newSpan === 1) {
        element.classList.add('single-column');
    } else if (newSpan === 2) {
        element.classList.add('double-column');
        // Move to span two columns
        element.style.gridColumn = 'span 2';
    } else if (newSpan === 3) {
        element.classList.add('triple-column');
        // Move to full width
        const gridColumn = element.closest('.grid-column');
        if (gridColumn) {
            const newspaperGrid = gridColumn.parentElement;
            newspaperGrid.insertBefore(element, newspaperGrid.firstChild);
            element.style.gridColumn = '1 / -1';
            element.style.width = '100%';
        }
    }
    
    // Adjust headline size
    const headline = element.querySelector('.edit-headline');
    if (headline) {
        if (newSpan === 1) headline.style.fontSize = '18px';
        else if (newSpan === 2) headline.style.fontSize = '22px';
        else if (newSpan === 3) headline.style.fontSize = '26px';
    }
    
    // Adjust image size
    const imageContainer = element.querySelector('.image-container');
    if (imageContainer) {
        if (newSpan === 1) imageContainer.style.height = '180px';
        else if (newSpan === 2) imageContainer.style.height = '250px';
        else if (newSpan === 3) imageContainer.style.height = '350px';
    }
    
    // Save layout
    saveLayoutToStorage();
    
    showNotification(`Changed to ${newSpan} column(s) layout`, 'info');
}

// ===========================
// DRAG AND DROP FUNCTIONALITY
// ===========================
function initializeDragDrop() {
    let draggedElement = null;

    document.addEventListener('dragstart', function (e) {
        if (e.target.classList.contains('draggable')) {
            draggedElement = e.target;
            e.target.classList.add('dragging');
            e.dataTransfer.setData('text/plain', ''); // Required for Firefox
        }
    });

    document.addEventListener('dragend', function (e) {
        if (e.target.classList.contains('draggable')) {
            e.target.classList.remove('dragging');
            draggedElement = null;
        }
    });

    document.querySelectorAll('.drop-zone').forEach(zone => {
        zone.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('over');
        });

        zone.addEventListener('dragleave', function () {
            this.classList.remove('over');
        });

        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('over');

            if (draggedElement && draggedElement !== this) {
                // Find the grid column
                const targetColumn = this.closest('.grid-column');
                const sourceColumn = draggedElement.closest('.grid-column');
                
                if (targetColumn && sourceColumn) {
                    // Move within same column
                    if (targetColumn === sourceColumn) {
                        const thisIndex = Array.from(targetColumn.children).indexOf(this);
                        const dragIndex = Array.from(targetColumn.children).indexOf(draggedElement);
                        
                        if (dragIndex < thisIndex) {
                            targetColumn.insertBefore(draggedElement, this.nextSibling);
                        } else {
                            targetColumn.insertBefore(draggedElement, this);
                        }
                    } else {
                        // Move to different column
                        targetColumn.insertBefore(draggedElement, this);
                    }
                    
                    // Save layout
                    saveLayoutToStorage();
                    showNotification('Article moved', 'success');
                }
            }
        });
    });
}

function initDraggable(element) {
    if (!element || !interact) return;
    
    const existing = interactInstances.get(element);
    if (existing) {
        existing.unset();
    }
    
    const instance = interact(element)
        .draggable({
            inertia: true,
            modifiers: [
                interact.modifiers.restrictRect({
                    restriction: '.newspaper-body',
                    endOnly: true
                })
            ],
            autoScroll: true,
            listeners: {
                start: function(event) {
                    event.target.classList.add('dragging');
                    currentDraggedElement = event.target;
                    event.target.style.zIndex = '1000';
                    isDragging = true;
                },
                move: function(event) {
                    const target = event.target;
                    const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                    const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;
                    
                    target.style.transform = `translate(${x}px, ${y}px)`;
                    target.setAttribute('data-x', x);
                    target.setAttribute('data-y', y);
                },
                end: function(event) {
                    event.target.classList.remove('dragging');
                    event.target.style.zIndex = '';
                    currentDraggedElement = null;
                    isDragging = false;
                    
                    // Snap back to grid
                    event.target.style.transform = '';
                    event.target.removeAttribute('data-x');
                    event.target.removeAttribute('data-y');
                    
                    // Save layout
                    saveLayoutToStorage();
                    showNotification('Article moved', 'info');
                }
            }
        });
    
    interactInstances.set(element, instance);
}

// ===========================
// RESIZE FUNCTIONALITY
// ===========================
function openResizeModal(element) {
    currentResizeElement = element;

    const computedStyle = window.getComputedStyle(element);

    const colSpan = parseInt(element.getAttribute('data-col-span')) || 1;
    const rowSpan = parseInt(element.getAttribute('data-row-span')) || 1;

    originalDimensions = {
        colSpan: colSpan,
        rowSpan: rowSpan,
        width: element.offsetWidth,
        height: element.offsetHeight,
        fontSize: computedStyle.fontSize ? parseInt(computedStyle.fontSize) : 14
    };

    document.getElementById('resizeColumnSpan').value = colSpan;
    document.getElementById('resizeRowSpan').value = rowSpan;
    document.getElementById('resizeWidth').value = originalDimensions.width;
    document.getElementById('resizeHeight').value = originalDimensions.height;
    document.getElementById('resizeFontSize').value = originalDimensions.fontSize;

    updateResizePreview();

    const modal = new bootstrap.Modal(document.getElementById('resizeModal'));
    modal.show();
}

function updateResizePreview() {
    if (!currentResizeElement) return;
    
    const colSpan = document.getElementById('resizeColumnSpan').value || originalDimensions.colSpan;
    const width = document.getElementById('resizeWidth').value || originalDimensions.width;
    const height = document.getElementById('resizeHeight').value || originalDimensions.height;
    const fontSize = document.getElementById('resizeFontSize').value || originalDimensions.fontSize;
    
    document.getElementById('currentDimensions').textContent = 
        `New: ${colSpan} Column(s) | ${width}×${height} px | Font: ${fontSize}px`;
}

function applyResize() {
    if (!currentResizeElement) return;

    const colSpan = parseInt(document.getElementById('resizeColumnSpan').value);
    const width = parseInt(document.getElementById('resizeWidth').value);
    const height = parseInt(document.getElementById('resizeHeight').value);
    const fontSize = parseInt(document.getElementById('resizeFontSize').value);

    // Update column span
    currentResizeElement.setAttribute('data-col-span', colSpan);
    
    // Update classes
    currentResizeElement.classList.remove('single-column', 'double-column', 'triple-column');
    
    if (colSpan === 1) {
        currentResizeElement.classList.add('single-column');
    } else if (colSpan === 2) {
        currentResizeElement.classList.add('double-column');
    } else if (colSpan === 3) {
        currentResizeElement.classList.add('triple-column');
    }

    // Apply dimensions
    currentResizeElement.style.width = width + 'px';
    currentResizeElement.style.height = height + 'px';

    // Apply font size
    const headline = currentResizeElement.querySelector('.edit-headline');
    if (headline) {
        headline.style.fontSize = fontSize + 'px';
    }
    
    // Save layout
    saveLayoutToStorage();

    bootstrap.Modal.getInstance(document.getElementById('resizeModal')).hide();
}

// ===========================
// ELEMENT CONTROLS
// ===========================
function deleteElement(element) {
    Swal.fire({
        title: 'क्या आप सुनिश्चित हैं?',
        text: "इस समाचार को हटाने के बाद इसे पुनर्प्राप्त नहीं किया जा सकता!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'हाँ, हटाएं!',
        cancelButtonText: 'रद्द करें',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            element.remove();
            saveLayoutToStorage();
            showNotification('Article deleted', 'warning');
        }
    });
}

function duplicateElement(element) {
    const clone = element.cloneNode(true);
    const parent = element.parentElement;
    
    clone.removeAttribute('data-x');
    clone.removeAttribute('data-y');
    clone.style.transform = '';
    
    const oldId = clone.id;
    if (oldId) {
        clone.id = oldId + '-copy-' + Date.now();
    }
    
    // Update data-news-id for duplicate
    clone.setAttribute('data-news-id', 'copy-' + Date.now());
    
    element.parentElement.insertBefore(clone, element.nextSibling);
    
    initializeElement(clone);
    saveLayoutToStorage();
    
    showNotification('Article duplicated', 'success');
}

// ===========================
// INITIALIZE ELEMENTS
// ===========================
function initializeElement(element) {
    if (element.classList.contains('draggable')) {
        initDraggable(element);
    }
    
    element.querySelectorAll('.draggable').forEach(el => {
        initDraggable(el);
    });
    
    element.querySelectorAll('[contenteditable="true"]').forEach(el => {
        el.addEventListener('blur', function() {
            saveContent(this);
        });
    });
    
    // Make element droppable
    element.addEventListener('dragover', function(e) {
        e.preventDefault();
        if (currentDraggedElement && currentDraggedElement !== this) {
            this.classList.add('drop-ready');
        }
    });
    
    element.addEventListener('dragleave', function() {
        this.classList.remove('drop-ready');
    });
    
    element.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('drop-ready');
    });
}

function initializeAllElements() {
    interactInstances.forEach(instance => {
        instance.unset();
    });
    interactInstances.clear();
    
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (currentPageElement) {
        currentPageElement.querySelectorAll('.draggable, .drop-zone').forEach(element => {
            initializeElement(element);
        });
    }
}

// ===========================
// PAGE NAVIGATION
// ===========================
function generatePageNavigation(totalPages) {
    const pageNavButtons = document.getElementById('pageNavButtons');
    if (!pageNavButtons) return;
    
    pageNavButtons.innerHTML = '';
    
    if (totalPages <= 1) return;
    
    const prevBtn = document.createElement('button');
    prevBtn.className = 'btn btn-sm btn-outline-secondary me-2';
    prevBtn.innerHTML = '<i class="fas fa-chevron-left me-1"></i>Previous';
    prevBtn.onclick = () => navigatePage('prev');
    pageNavButtons.appendChild(prevBtn);
    
    const select = document.createElement('select');
    select.className = 'form-select form-select-sm me-2';
    select.style.width = 'auto';
    select.onchange = (e) => showPage(parseInt(e.target.value));
    
    for (let i = 1; i <= totalPages; i++) {
        const option = document.createElement('option');
        option.value = i;
        option.textContent = `Page ${i}`;
        if (i === currentPage) option.selected = true;
        select.appendChild(option);
    }
    pageNavButtons.appendChild(select);
    
    const nextBtn = document.createElement('button');
    nextBtn.className = 'btn btn-sm btn-outline-secondary';
    nextBtn.innerHTML = 'Next<i class="fas fa-chevron-right ms-1"></i>';
    nextBtn.onclick = () => navigatePage('next');
    pageNavButtons.appendChild(nextBtn);
}

function showPage(pageNumber) {
    // Save current layout before switching
    saveLayoutToStorage();
    
    document.querySelectorAll('.editor-container').forEach(page => {
        page.style.display = 'none';
        page.classList.remove('active');
    });
    
    const targetPage = document.querySelector(`.page-${pageNumber}`);
    if (targetPage) {
        targetPage.style.display = 'block';
        targetPage.classList.add('active');
    }
    
    currentPage = pageNumber;
    
    generatePageNavigation(totalPages);
    
    // Initialize elements for this page
    setTimeout(() => {
        initializeAllElements();
    }, 50);
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    showNotification(`Page ${pageNumber}`, 'info');
}

function navigatePage(direction) {
    let newPage = currentPage;
    if (direction === 'prev' && currentPage > 1) {
        newPage = currentPage - 1;
    } else if (direction === 'next' && currentPage < totalPages) {
        newPage = currentPage + 1;
    }
    
    if (newPage !== currentPage) {
        showPage(newPage);
    }
}

// ===========================
// UTILITY FUNCTIONS
// ===========================
function loadNewsData() {
    const newsJson = document.getElementById('newsJson');
    if (newsJson) {
        try {
            allNews = JSON.parse(newsJson.textContent);
            console.log('Loaded news:', allNews.length, 'articles');
            
            // Hide initial state if it exists
            const initialState = document.getElementById('initialState');
            if (initialState) {
                initialState.style.display = 'none';
            }
            
            return true;
        } catch (error) {
            console.error('Error loading news data:', error);
            showNotification('Error loading news data', 'error');
            return false;
        }
    }
    return false;
}

function saveContent(element) {
    const id = element.id || element.className + '-' + Date.now();
    const content = element.innerHTML;
    
    localStorage.setItem(`editor_content_${id}`, content);
    
    // Auto-save layout when content changes
    saveLayoutToStorage();
}

function resetLayout() {
    Swal.fire({
        title: 'क्या आप सुनिश्चित हैं?',
        text: "लेआउट रीसेट करने से सभी परिवर्तन हट जाएंगे!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'हाँ, रीसेट करें!',
        cancelButtonText: 'रद्द करें',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Clear saved layouts
            localStorage.removeItem(`newspaper_layout_page_${currentPage}`);
            
            const pageCount = document.getElementById('pageCountSelect').value;
            generatePagesFromNews(pageCount);
            showNotification('Layout reset successfully', 'warning');
        }
    });
}

function handlePrint() {
    window.print();
}

function downloadPdf() {
    window.open(
        "<?= base_url('Editor/download_pdf'); ?>",
        "_blank"
    );
}

function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type] || 'alert-info';
    
    const icon = {
        'success': 'fa-check-circle',
        'error': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    }[type] || 'fa-info-circle';
    
    document.querySelectorAll('.alert-notification').forEach(alert => alert.remove());
    
    const alert = document.createElement('div');
    alert.className = `alert ${alertClass} alert-dismissible fade show alert-notification`;
    alert.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 12px 15px;
        font-size: 14px;
    `;
    alert.innerHTML = `
        <i class="fas ${icon} me-2"></i>
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()" style="padding: 12px;"></button>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 3000);
}

function togglePreviewMode() {
    const editorContainer = document.querySelector('.editor-main-container');
    if (!editorContainer) return;
    
    const isPreview = editorContainer.classList.contains('preview-mode');
    
    if (!isPreview) {
        // Enter preview mode
        editorContainer.classList.add('preview-mode');
        
        // Hide all edit controls
        document.querySelectorAll('.element-controls, .resize-icon-btn, .resizable-handle').forEach(el => {
            el.style.display = 'none';
        });
        
        // Make content non-editable
        document.querySelectorAll('[contenteditable="true"]').forEach(el => {
            el.setAttribute('contenteditable', 'false');
            el.style.border = 'none';
        });
        
        // Add overlay
        let overlay = document.getElementById('preview-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'preview-overlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.7);
                color: white;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            `;
            overlay.innerHTML = `
                <h3><i class="fas fa-eye me-2"></i>Preview Mode</h3>
                <p>Click anywhere to exit preview</p>
                <div class="mt-3">
                    <button class="btn btn-primary me-2" onclick="handlePrint()">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                    <button class="btn btn-secondary" onclick="togglePreviewMode()">
                        <i class="fas fa-times me-1"></i> Exit Preview
                    </button>
                </div>
            `;
            document.body.appendChild(overlay);
        }
        
        showNotification('Preview mode enabled. Click overlay to exit.', 'info');
    } else {
        // Exit preview mode
        editorContainer.classList.remove('preview-mode');
        
        // Show all edit controls
        document.querySelectorAll('.element-controls, .resize-icon-btn, .resizable-handle').forEach(el => {
            el.style.display = '';
        });
        
        // Make content editable again
        document.querySelectorAll('[contenteditable="false"]').forEach(el => {
            el.setAttribute('contenteditable', 'true');
            el.style.border = '1px dashed #ccc';
        });
        
        // Remove overlay
        const overlay = document.getElementById('preview-overlay');
        if (overlay) overlay.remove();
        
        showNotification('Edit mode enabled', 'info');
    }
}

// Add overlay click to exit preview
document.addEventListener('click', function(e) {
    const overlay = document.getElementById('preview-overlay');
    if (overlay && e.target === overlay) {
        togglePreviewMode();
    }
});

function applyAndPreview() {
    // Save current state
    saveLayoutToStorage();
    
    // Show success message
    Swal.fire({
        icon: 'success',
        title: 'Layout Applied!',
        text: 'Your changes have been saved and applied to the preview.',
        timer: 1500,
        showConfirmButton: false
    });
    
    // Switch to preview mode after a delay
    setTimeout(() => {
        togglePreviewMode();
    }, 1600);
}

function loadSampleData() {
    const sampleNews = [
        {
            id: 'sample-1',
            title: 'महत्वपूर्ण खबर: शहर में बड़ा आयोजन',
            content: 'आज शहर के मुख्य मैदान में एक बड़ा सांस्कृतिक कार्यक्रम आयोजित किया गया। हज़ारों लोगों ने इस कार्यक्रम में भाग लिया और सभी ने इसका आनंद उठाया। आयोजकों ने बताया कि यह कार्यक्रम वार्षिक तौर पर आयोजित किया जाता है।',
            image: 'https://via.placeholder.com/600x300?text=Event+Image',
            reporter: 'रमेश शर्मा',
            city: 'दिल्ली',
            date: new Date().toLocaleDateString('hi-IN'),
            columnSpan: 3
        },
        {
            id: 'sample-2',
            title: 'खेल: टीम ने जीता खिताब',
            content: 'स्थानीय क्रिकेट टीम ने राज्य स्तरीय प्रतियोगिता में खिताब जीत लिया है। फाइनल मुकाबला रोमांचक रहा और टीम ने अंतिम ओवर में जीत हासिल की। कप्तान ने शानदार प्रदर्शन किया।',
            image: 'https://via.placeholder.com/400x250?text=Sports+Image',
            reporter: 'सुरेश कुमार',
            city: 'मुंबई',
            date: new Date().toLocaleDateString('hi-IN'),
            columnSpan: 1
        },
        {
            id: 'sample-3',
            title: 'व्यापार: बाजार में नई ऊँचाई',
            content: 'शेयर बाजार ने आज नई ऊँचाई छू ली है। सभी प्रमुख सूचकांकों में तेजी देखने को मिली है। विशेषज्ञों का मानना है कि यह तेजी अगले कुछ दिनों तक जारी रह सकती है।',
            image: '',
            reporter: 'अनिल वर्मा',
            city: 'कोलकाता',
            date: new Date().toLocaleDateString('hi-IN'),
            columnSpan: 1
        },
        {
            id: 'sample-4',
            title: 'टेक्नोलॉजी: नया स्मार्टफोन लॉन्च',
            content: 'प्रमुख टेक कंपनी ने आज अपना नया स्मार्टफोन लॉन्च किया है। इस फोन में कई नई सुविधाएं हैं और यह मध्यम वर्ग के लिए बनाया गया है।',
            image: 'https://via.placeholder.com/400x250?text=Tech+News',
            reporter: 'प्रिया सिंह',
            city: 'बेंगलुरु',
            date: new Date().toLocaleDateString('hi-IN'),
            columnSpan: 1
        },
        {
            id: 'sample-5',
            title: 'स्वास्थ्य: नई दवा का आविष्कार',
            content: 'वैज्ञानिकों ने एक नई दवा का आविष्कार किया है जो कई बीमारियों के इलाज में कारगर साबित हो सकती है। यह दवा जल्द ही बाजार में उपलब्ध होगी।',
            image: '',
            reporter: 'डॉ. अमित शर्मा',
            city: 'चेन्नई',
            date: new Date().toLocaleDateString('hi-IN'),
            columnSpan: 1
        }
    ];
    
    allNews = [...sampleNews, ...allNews];
    
    generatePagesFromNews(1);
    
    showNotification('Sample newspaper data loaded', 'success');
}

function undoLastAction() {
    showNotification('Undo feature would be implemented here', 'info');
}
</script>