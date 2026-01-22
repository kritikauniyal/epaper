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
                        <!-- Display filtered news in flexible column layout -->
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
                                    </div>

                                    <!-- Meta Info -->
                                    <div class="paper-meta">
                                        <div>www.newsgranth.com</div>
                                        <div><?= date('d F Y') ?></div>
                                        <div>Page 1</div>
                                    </div>
                                </div>

                                <!-- Tricolor -->
                                <div class="tricolor">
                                    <span class="saffron"></span>
                                    <span class="white"></span>
                                    <span class="green"></span>
                                </div>
                            </div>

                            <!-- Flexible Newspaper Grid -->
                            <div class="newspaper-grid">
                                <?php
                                // Start with a flexible grid container
                                ?>
                                <div class="newspaper-content-area">
                                    <?php 
                                    $col_count = 0;
                                    $max_cols = 3; // Maximum columns per row
                                    ?>
                                    
                                    <?php foreach($list as $index => $news): ?>
                                        <?php
                                        // Handle both array and object formats
                                        $news_id = is_object($news) ? $news->id : $news['id'];
                                        $news_title = is_object($news) ? $news->title : $news['title'];
                                        $news_content = is_object($news) ? $news->content : $news['content'];
                                        $news_image = is_object($news) ? $news->image : $news['image'];
                                        $news_reporter = is_object($news) ? ($news->reporter_name ?? 'Unknown') : ($news['reporter_name'] ?? 'Unknown');
                                        $news_city = is_object($news) ? $news->city : $news['city'];
                                        $news_date = is_object($news) ? ($news->created_at ?? date('Y-m-d')) : ($news['created_at'] ?? date('Y-m-d'));
                                        $formatted_date = !empty($news_date) ? date('d M Y', strtotime($news_date)) : date('d M Y');
                                        ?>
                                        
                                        <div class="news-article drop-zone draggable resizable resizable-container" 
                                            data-type="news-article"
                                            data-news-id="<?= $news_id ?>"
                                            data-col-span="1"
                                            style="position: relative; grid-column: span 1;">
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
                                            
                                            <?php if($index === 0): ?>
                                                <!-- First news gets special styling -->
                                                <h1 class="edit-area edit-headline text-left" contenteditable="true" 
                                                    data-type="headline">
                                                    <?= htmlspecialchars($news_title) ?>
                                                </h1>
                                                
                                                <?php if(!empty($news_image)): ?>
                                                <div class="image-container resizable resizable-container" 
                                                    data-type="image">
                                                    <img src="<?= base_url('uploads/news/' . $news_image) ?>" 
                                                        alt="<?= htmlspecialchars($news_title) ?>"
                                                        class="edit-image draggable resizable-image">
                                                    <div class="resizable-handle"></div>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <div class="edit-area edit-content text-justify" contenteditable="true" 
                                                    data-type="content">
                                                    <?= htmlspecialchars($news_content) ?>
                                                </div>
                                            <?php else: ?>
                                                <!-- Regular news styling -->
                                                <h3 class="edit-area edit-headline text-left" contenteditable="true"
                                                    data-type="headline">
                                                    <?= htmlspecialchars($news_title) ?>
                                                </h3>
                                                
                                                <?php if(!empty($news_image)): ?>
                                                <div class="image-container resizable resizable-container" 
                                                    data-type="image">
                                                    <img src="<?= base_url('uploads/news/' . $news_image) ?>" 
                                                        alt="<?= htmlspecialchars($news_title) ?>"
                                                        class="edit-image draggable resizable-image">
                                                    <div class="resizable-handle"></div>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <div class="edit-area edit-content text-justify" contenteditable="true"
                                                    data-type="content">
                                                    <?= htmlspecialchars($news_content) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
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

    /* RESET EVERYTHING */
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

    /* Hide everything */
    body * {
        visibility: hidden !important;
    }

    /* Show only newspaper */
    .editor-main-container,
    .editor-main-container * {
        visibility: visible !important;
    }

    /* Position newspaper at TOP */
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

    /* CENTER PAGE CONTENT */
    .editor-container {
        margin: 0 auto !important;
        width: 100% !important;
    }

    /* FIX NEWSPAPER GRID */
    .newspaper-content-area {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        column-gap: 10px;
    }

    /* PREVENT COLUMN BREAK ISSUES */
    .news-article {
        break-inside: avoid;
        page-break-inside: avoid;
    }

    /* REMOVE EDITOR UI */
    .element-controls,
    .resizable-handle,
    .resize-icon-btn,
    .newspaper-columns {
        display: none !important;
    }

    /* PAPER HEADER FIX */
    .paper-header {
        margin-bottom: 8mm !important;
    }

    /* IMAGE FIX */
    img {
        max-width: 100% !important;
        height: auto !important;
    }

    /* PAGE SETTINGS */
    @page {
        size: A4;
        margin: 0;
    }
}





/* ============================================
   NEWSPAPER LAYOUT STYLES - NO GAPS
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
}

/* Newspaper Header - Traditional Style */
.paper-header {
    background: white;
    padding: 5px 0 10px 0;
    border-bottom: 3px double #000;
    margin-bottom: 0;
    position: relative;
    user-select: none;
}

.paper-header-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 5px;
    margin-bottom: 5px;
}

.paper-logo {
    width: 70px;
    height: 70px;
    border: 1px solid #000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: white;
    flex-shrink: 0;
}

.paper-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.paper-title {
    text-align: center;
    flex-grow: 1;
    margin: 0 15px;
}

.paper-name {
    font-size: 36px;
    font-weight: 900;
    line-height: 1;
    color: #000;
    text-transform: uppercase;
    letter-spacing: -0.5px;
    margin-bottom: 2px;
    font-family: "Times New Roman", serif;
}

.paper-tagline {
    color: #000;
    font-size: 14px;
    font-weight: 700;
    font-style: italic;
    font-family: "Times New Roman", serif;
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    padding: 2px 0;
    margin-top: 2px;
}

.paper-meta {
    text-align: right;
    font-size: 10px;
    font-weight: 600;
    min-width: 100px;
    flex-shrink: 0;
    line-height: 1.2;
}

/* Tricolor Banner */
.tricolor {
    display: flex;
    height: 3px;
    margin: 5px 0;
    border-radius: 0;
    overflow: hidden;
}

.tricolor span {
    flex: 1;
}

.saffron { background: #FF9933; }
.white { background: #FFFFFF; }
.green { background: #138808; }

/* ============================================
   NEWSPAPER GRID LAYOUT - NO GAPS
   ============================================ */

.newspaper-grid {
    width: 100%;
    background: white;
}

.newspaper-content-area {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* Fixed 3 columns like real newspaper */
    gap: 0 !important; /* NO GAPS BETWEEN ARTICLES */
    margin-top: 0;
    border-top: 1px solid #e0e0e0;
}

/* News Article - Seamless */
.news-article {
    background: white;
    margin: 0 !important; /* NO MARGIN */
    padding: 4px;
    position: relative;
    transition: all 0.3s ease;
    break-inside: avoid;
    min-height: 200px;
    overflow: hidden;
    box-sizing: border-box;
}

/* Remove right border for last column */
.news-article:nth-child(3n) {
    border-right: none;
}

/* Remove bottom border for last row */
.news-article:last-child,
.news-article:nth-last-child(2),
.news-article:nth-last-child(3) {
    border-bottom: none;
}

/* Column span styles */
.news-article[data-col-span="1"] {
    grid-column: span 1;
}

.news-article[data-col-span="2"] {
    grid-column: span 2;
}

.news-article[data-col-span="3"] {
    grid-column: 1 / -1; /* Full width */
    border-right: none !important;
}

/* Special border handling for multi-column articles */


/* Headline Styles */
.news-article .edit-headline {
    font-size: 16px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    margin-bottom: 10px !important;
    color: #000 !important;
    padding: 0 !important;
    border: none !important;
    font-family: "Times New Roman", serif !important;
    text-transform: uppercase;
}

/* Adjust headline size based on column span */
.news-article[data-col-span="2"] .edit-headline,
.news-article[data-col-span="3"] .edit-headline {
    font-size: 20px !important;
}

/* First article special styling */
.news-article:first-child .edit-headline {
    font-size: 24px !important;
    font-weight: 900 !important;
}

/* Content Styles */
.news-article .edit-content {
    font-size: 13px !important;
    line-height: 1.5 !important;
    color: #333 !important;
    text-align: justify !important;
    margin-bottom: 5px !important;
    padding: 0 !important;
    border: none !important;
    font-family: "Times New Roman", serif !important;
}

/* Image Container - Seamless */
.news-article .image-container {
    width: 100% !important;
    margin: 10px 0 !important;
    border: 1px solid #ccc !important;
    padding: 3px !important;
    background: white !important;
    position: relative;
    overflow: hidden;
    clear: both;
}

/* Different image sizes based on column span */
.news-article[data-col-span="1"] .image-container {
    height: 120px !important;
}

.news-article[data-col-span="2"] .image-container {
    height: 180px !important;
}

.news-article[data-col-span="3"] .image-container {
    height: 220px !important;
}

.news-article .edit-image {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    display: block !important;
    transition: transform 0.3s ease;
}

/* Newspaper-style paragraph indentation */
.news-article .edit-content::first-line {
    font-weight: normal !important;
}

.news-article .edit-content p:first-child::first-letter {
    font-size: 24px;
    font-weight: bold;
    float: left;
    line-height: 1;
    margin-right: 5px;
    margin-top: 3px;
    color: #000;
}

/* Text Alignment Classes */
.text-left { text-align: left !important; }
.text-center { text-align: center !important; }
.text-right { text-align: right !important; }
.text-justify { text-align: justify !important; }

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
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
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
    border: 1px dashed #ccc !important;
    padding: 8px !important;
    border-radius: 3px !important;
    min-height: 40px !important;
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
    top: 5px;
    right: 5px;
    z-index: 20;
    opacity: 0;
    transition: opacity 0.3s;
    background: white;
    border-radius: 3px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    padding: 3px;
    display: flex;
    gap: 3px;
}

.news-article:hover .element-controls,
.resizable:hover .element-controls,
.edit-area:hover .element-controls {
    opacity: 1;
}

.control-btn {
    width: 24px;
    height: 24px;
    border-radius: 3px;
    background: white;
    border: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 11px;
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
    top: 5px;
    right: 35px;
    z-index: 25;
    width: 24px;
    height: 24px;
    border-radius: 3px;
    background: white;
    border: 1px solid #ddd;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 11px;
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

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

@media (max-width: 1200px) {
    .editor-container {
        max-width: 100%;
        padding: 0;
    }
    
    .newspaper-content-area {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .paper-name {
        font-size: 32px;
    }
    
    .news-article {
        padding: 4px;
    }
}

@media (max-width: 992px) {
    .newspaper-content-area {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .news-article:nth-child(2n) {
        border-right: none;
    }
    
    .news-article:nth-child(2n+1) {
        border-right: 1px solid #e0e0e0;
    }
    
    .paper-header-top {
        flex-wrap: wrap;
    }
    
    .paper-logo {
        width: 60px;
        height: 60px;
    }
    
    .paper-name {
        font-size: 28px;
    }
    
    .paper-tagline {
        font-size: 12px;
    }
    
    .news-article .edit-headline {
        font-size: 15px !important;
    }
    
    .news-article[data-col-span="2"] .edit-headline,
    .news-article[data-col-span="3"] .edit-headline {
        font-size: 18px !important;
    }
}

@media (max-width: 768px) {
    .newspaper-content-area {
        grid-template-columns: 1fr;
    }
    
    .news-article {
        border-right: none !important;
    }
    
   
    
    /* Force single column on mobile */
    .news-article[data-col-span="2"],
    .news-article[data-col-span="3"] {
        grid-column: span 1 !important;
    }
    
    .paper-header-top {
        flex-direction: column;
        text-align: center;
        gap: 8px;
    }
    
    .paper-logo {
        margin: 0 auto;
    }
    
    .paper-title {
        margin: 0;
    }
    
    .paper-meta {
        text-align: center !important;
        width: 100%;
        margin-top: 5px;
    }
    
    .paper-name {
        font-size: 24px;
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

/* Newspaper column lines for visual reference */
.newspaper-columns {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    pointer-events: none;
    display: flex;
    justify-content: space-between;
    padding: 0;
}

.column-line {
    width: 1px;
    background: rgba(0, 123, 255, 0.1);
    height: 100%;
}
</style>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/interactjs/1.10.11/interact.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        generatePagesFromNews(1);
    <?php endif; ?>
    
    // Initialize any existing elements
    setTimeout(() => {
        initializeAllElements();
    }, 500);
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save layout
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            saveLayout();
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
});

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

// ===========================
// NEWSPAPER LAYOUT GENERATION - NO GAPS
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
    
    // Clear container for new content
    container.innerHTML = '';
    
    // Calculate news per page
    const newsPerPage = Math.ceil(allNews.length / pageCount);
    
    // Generate pages
    for (let pageNum = 1; pageNum <= pageCount; pageNum++) {
        const startIndex = (pageNum - 1) * newsPerPage;
        const endIndex = Math.min(startIndex + newsPerPage, allNews.length);
        const pageNews = allNews.slice(startIndex, endIndex);
        
        if (pageNews.length > 0) {
            const pageDiv = document.createElement('div');
            pageDiv.className = `editor-container page-${pageNum} ${pageNum === 1 ? 'active' : ''}`;
            pageDiv.style.display = pageNum === 1 ? 'block' : 'none';
            
            const newspaperHTML = generateNewspaperLayout(pageNum, pageNews, pageCount);
            pageDiv.innerHTML = newspaperHTML;
            
            container.appendChild(pageDiv);
        }
    }
    
    // Generate page navigation
    generatePageNavigation(pageCount);
    
    // Initialize all interactive elements
    setTimeout(() => {
        initializeAllElements();
        adjustBorders(); // Adjust borders after layout
    }, 100);
    
    showNotification(`${pageCount} newspaper page(s) generated with seamless layout`, 'success');
}

function generateNewspaperLayout(pageNum, pageNews, totalPages) {
    // Generate articles HTML
    let articlesHTML = '';
    
    pageNews.forEach((news, index) => {
        articlesHTML += generateNewsArticleHTML(news, index, pageNum);
    });
    
    // Add column lines for visual reference
    const columnLines = `
        <div class="newspaper-columns">
            <div class="column-line"></div>
            <div class="column-line"></div>
            <div class="column-line"></div>
        </div>
    `;
    
    return `
        <!-- Newspaper Header -->
        <div class="paper-header">
            <div class="paper-header-top">
                <!-- Logo -->
                <div class="paper-logo">
                    <img src="${BASE_URL}uploads/logo/logo.jpg"
                        alt="News Granth Logo">
                </div>

                <!-- Title -->
                <div class="paper-title">
                    <div class="paper-name">न्यूज़ ग्रंथ</div>
                    <div class="paper-tagline">आपका अपना अख़बार</div>
                </div>

                <!-- Meta Info -->
                <div class="paper-meta">
                    <div>www.newsgranth.com</div>
                    <div>${new Date().toLocaleDateString('hi-IN', { day: 'numeric', month: 'long', year: 'numeric' })}</div>
                    <div>पृष्ठ ${pageNum}</div>
                </div>
            </div>

            <!-- Tricolor -->
            <div class="tricolor">
                <span class="saffron"></span>
                <span class="white"></span>
                <span class="green"></span>
            </div>
        </div>

        <!-- Newspaper Grid - No Gaps -->
        <div class="newspaper-grid">
            ${columnLines}
            <div class="newspaper-content-area">
                ${articlesHTML}
            </div>
        </div>
    `;
}

function generateNewsArticleHTML(news, index, pageNum) {
    const isFirstArticle = index === 0;
    const imageSrc = news.image ? (news.image.startsWith('http') ? news.image : BASE_URL + 'uploads/news/' + news.image) : '';
    
    return `
        <div class="news-article drop-zone draggable resizable resizable-container" 
            data-type="news-article"
            data-news-id="${news.id}"
            data-col-span="${news.columnSpan || 1}"
            data-page="${pageNum}"
            data-index="${index}"
            id="news-${pageNum}-${index}"
            style="position: relative; grid-column: span ${news.columnSpan || 1};">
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
            
            ${isFirstArticle ? `
                <!-- First article - larger headline -->
                <h1 class="edit-area edit-headline text-left" contenteditable="true" 
                    data-type="headline">
                    ${news.title}
                </h1>
                
                ${imageSrc ? `
                <div class="image-container resizable resizable-container" 
                    data-type="image">
                    <img src="${imageSrc}" 
                        alt="${news.title}"
                        class="edit-image draggable resizable-image">
                    <div class="resizable-handle"></div>
                </div>
                ` : ''}
                
                <div class="edit-area edit-content text-justify" contenteditable="true" 
                    data-type="content">
                    ${news.content}
                </div>
            ` : `
                <!-- Regular article -->
                <h3 class="edit-area edit-headline text-left" contenteditable="true"
                    data-type="headline">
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
                
                <div class="edit-area edit-content text-justify" contenteditable="true"
                    data-type="content">
                    ${news.content}
                </div>
            `}
        </div>
    `;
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
            <div class="news-meta text-muted small mt-3">
                <span class="me-3"><i class="fas fa-user me-1"></i>${news.reporter}</span>
                <span class="me-3"><i class="fas fa-city me-1"></i>${news.city}</span>
                <span><i class="fas fa-calendar me-1"></i>${news.date}</span>
            </div>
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
    
    const contentArea = pageElement.querySelector('.newspaper-content-area');
    if (!contentArea) {
        Swal.fire('Error', 'Content area not found!', 'error');
        return;
    }
    
    const newsArticleHTML = generateModalNewsArticleHTML(newsToAdd, columnSpan);
    const newsElement = createElementFromHTML(newsArticleHTML);
    
    newsElement.style.animation = 'fadeIn 0.5s';
    
    if (position === 'top') {
        contentArea.insertBefore(newsElement, contentArea.firstChild);
    } else if (position === 'after') {
        const lastNews = contentArea.querySelector('.news-article:last-child');
        lastNews
            ? contentArea.insertBefore(newsElement, lastNews.nextSibling)
            : contentArea.appendChild(newsElement);
    } else {
        contentArea.appendChild(newsElement);
    }
    
    initializeElement(newsElement);
    adjustBorders(); // Adjust borders after adding

    const modalEl = document.getElementById('addNewsModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    modal.hide();

    resetModalForm();

    Swal.fire({
        icon: 'success',
        title: 'News Added',
        text: `News added to page ${pageNum} with ${columnSpan} column(s) span`,
        timer: 1800,
        showConfirmButton: false
    });
}

function generateModalNewsArticleHTML(news, columnSpan) {
    const imageSrc = news.image ? (news.image.startsWith('http') ? news.image : BASE_URL + 'uploads/news/' + news.image) : '';
    
    return `
        <div class="news-article drop-zone draggable resizable resizable-container" 
            data-type="news-article"
            data-news-id="${news.id}"
            data-col-span="${columnSpan}"
            id="news-custom-${Date.now()}"
            style="position: relative; grid-column: span ${columnSpan};">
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
            
            <h1 class="edit-area edit-headline text-left" contenteditable="true" 
                data-type="headline">
                ${news.title}
            </h1>
            
            ${imageSrc ? `
            <div class="image-container resizable resizable-container" 
                data-type="image">
                <img src="${imageSrc}" 
                    alt="${news.title}"
                    class="edit-image draggable resizable-image">
                <div class="resizable-handle"></div>
            </div>
            ` : ''}
            
            <div class="edit-area edit-content text-justify" contenteditable="true" 
                data-type="content">
                ${news.content}
            </div>
        </div>
    `;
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
// BORDER ADJUSTMENT FUNCTION
// ===========================
function adjustBorders() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;
    
    const contentArea = currentPageElement.querySelector('.newspaper-content-area');
    if (!contentArea) return;
    
    const articles = Array.from(contentArea.querySelectorAll('.news-article'));
    const gridComputedStyle = window.getComputedStyle(contentArea);
    const columns = parseInt(gridComputedStyle.gridTemplateColumns.split(' ').length);
    
    // Reset all borders first
    articles.forEach(article => {
        article.style.borderRight = '1px solid #e0e0e0';
        article.style.borderBottom = '1px solid #e0e0e0';
    });
    
    // Remove right border for last column items
    for (let i = columns - 1; i < articles.length; i += columns) {
        const article = articles[i];
        if (article) {
            article.style.borderRight = 'none';
        }
    }
    
    // Remove bottom border for last row
    const startOfLastRow = Math.floor((articles.length - 1) / columns) * columns;
    for (let i = startOfLastRow; i < articles.length; i++) {
        const article = articles[i];
        if (article) {
            article.style.borderBottom = 'none';
        }
    }
    
    // Handle multi-column articles
    articles.forEach((article, index) => {
        const colSpan = parseInt(article.getAttribute('data-col-span')) || 1;
        
        if (colSpan > 1) {
            // Remove right border for multi-column articles
            article.style.borderRight = '1px solid #e0e0e0';
            
            // If article spans multiple columns, add left border to next article
            if (colSpan === 2) {
                const nextArticle = articles[index + 1];
                if (nextArticle) {
                    nextArticle.style.borderLeft = '1px solid #e0e0e0';
                }
            } else if (colSpan === 3) {
                article.style.borderRight = 'none';
                // Remove right borders for next two articles if they exist
                const nextArticle1 = articles[index + 1];
                const nextArticle2 = articles[index + 2];
                if (nextArticle1) nextArticle1.style.borderRight = 'none';
                if (nextArticle2) nextArticle2.style.borderRight = 'none';
            }
        }
    });
}

// ===========================
// RESIZE FUNCTIONALITY WITH COLUMN SPAN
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

    document.getElementById('resizeColumnSpan').addEventListener('change', updateResizePreview);
    document.getElementById('resizeRowSpan').addEventListener('change', updateResizePreview);
    document.getElementById('resizeWidth').addEventListener('input', updateResizePreview);
    document.getElementById('resizeHeight').addEventListener('input', updateResizePreview);
    document.getElementById('resizeFontSize').addEventListener('input', updateResizePreview);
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

function updateColumnSpanPreview() {
    updateResizePreview();
}

function applyResize() {
    if (!currentResizeElement) return;

    const colSpan = parseInt(document.getElementById('resizeColumnSpan').value);
    const rowSpan = parseInt(document.getElementById('resizeRowSpan').value);
    const width = parseInt(document.getElementById('resizeWidth').value);
    const height = parseInt(document.getElementById('resizeHeight').value);
    const fontSize = parseInt(document.getElementById('resizeFontSize').value);

    // Store spans
    currentResizeElement.setAttribute('data-col-span', colSpan);
    currentResizeElement.setAttribute('data-row-span', rowSpan);

    // Grid span
    currentResizeElement.style.gridColumn = `span ${colSpan}`;
    currentResizeElement.style.gridRow = `span ${rowSpan}`;

    // Dimensions
    currentResizeElement.style.width = width + 'px';
    currentResizeElement.style.height = height + 'px';

    // Font
    currentResizeElement.style.fontSize = fontSize + 'px';

    bootstrap.Modal.getInstance(document.getElementById('resizeModal')).hide();
}

function applyPreset(preset) {
    const presets = {
        'single-column': { colSpan: 1, width: 300, height: 200, fontSize: 14, imageSize: 'medium' },
        'double-column': { colSpan: 2, width: 600, height: 250, fontSize: 16, imageSize: 'large' },
        'full-width': { colSpan: 3, width: 900, height: 300, fontSize: 18, imageSize: 'full' }
    };
    
    const presetData = presets[preset];
    if (presetData) {
        document.getElementById('resizeColumnSpan').value = presetData.colSpan;
        document.getElementById('resizeWidth').value = presetData.width;
        document.getElementById('resizeHeight').value = presetData.height;
        document.getElementById('resizeFontSize').value = presetData.fontSize;
        document.getElementById('resizeImageSize').value = presetData.imageSize;
        updateResizePreview();
        showNotification(`${preset} preset applied`, 'info');
    }
}

// ===========================
// COLUMN SPAN FUNCTIONALITY
// ===========================
function changeColumnSpan(element) {
    const currentSpan = parseInt(element.getAttribute('data-col-span')) || 1;
    const newSpan = currentSpan < 3 ? currentSpan + 1 : 1;
    
    element.setAttribute('data-col-span', newSpan);
    element.style.gridColumn = `span ${newSpan}`;
    
    // Adjust headline size based on column span
    const headline = element.querySelector('.edit-headline');
    if (headline) {
        headline.style.fontSize = (16 + (newSpan * 2)) + 'px';
    }
    
    // Adjust image size based on column span
    const imageContainer = element.querySelector('.image-container');
    if (imageContainer) {
        switch(newSpan) {
            case 1:
                imageContainer.style.height = '150px';
                break;
            case 2:
                imageContainer.style.height = '200px';
                break;
            case 3:
                imageContainer.style.height = '250px';
                break;
        }
    }
    
    // Re-adjust borders
    setTimeout(() => {
        adjustBorders();
    }, 50);
    
    showNotification(`Changed to ${newSpan} column(s) span`, 'info');
}

// ===========================
// TOOLBAR FUNCTIONS
// ===========================
function addHeadline() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    const contentArea = currentPageElement.querySelector('.newspaper-content-area');
    if (!contentArea) return;

    const headlineDiv = document.createElement('div');
    headlineDiv.className = 'news-article drop-zone draggable resizable resizable-container';
    headlineDiv.style.position = 'relative';
    headlineDiv.setAttribute('data-col-span', '1');
    headlineDiv.style.gridColumn = 'span 1';
    
    headlineDiv.innerHTML = `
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
        <h1 class="edit-area edit-headline text-left" contenteditable="true" 
            data-type="headline">
            नई हेडलाइन यहाँ लिखें
        </h1>
        <div class="edit-area edit-content text-justify" contenteditable="true"
            data-type="content">
            यहाँ खबर का विवरण लिखें...
        </div>
    `;
    
    contentArea.appendChild(headlineDiv);
    
    initializeElement(headlineDiv);
    adjustBorders();
    showNotification('Headline added', 'success');
}

function addNewsItem() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    const contentArea = currentPageElement.querySelector('.newspaper-content-area');
    if (!contentArea) return;

    const newsDiv = document.createElement('div');
    newsDiv.className = 'news-article drop-zone draggable resizable resizable-container';
    newsDiv.style.position = 'relative';
    newsDiv.setAttribute('data-col-span', '1');
    newsDiv.style.gridColumn = 'span 1';
    
    newsDiv.innerHTML = `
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
        <h3 class="edit-area edit-headline text-left" contenteditable="true"
            data-type="headline">
            नई खबर शीर्षक
        </h3>
        <div class="edit-area edit-content text-justify" contenteditable="true"
            data-type="content">
            यहाँ खबर का विवरण लिखें...
        </div>
    `;
    
    contentArea.appendChild(newsDiv);
    
    initializeElement(newsDiv);
    adjustBorders();
    showNotification('News item added', 'success');
}

function addImage() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    const contentArea = currentPageElement.querySelector('.newspaper-content-area');
    if (!contentArea) return;

    const imageDiv = document.createElement('div');
    imageDiv.className = 'news-article drop-zone draggable resizable resizable-container';
    imageDiv.style.position = 'relative';
    imageDiv.setAttribute('data-col-span', '2');
    imageDiv.style.gridColumn = 'span 2';
    imageDiv.style.textAlign = 'center';
    
    imageDiv.innerHTML = `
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
        <div class="image-container resizable resizable-container" 
            data-type="image"
            style="height: 250px;">
            <img src="https://via.placeholder.com/600x400?text=Insert+News+Image"
                alt="नई छवि"
                class="edit-image draggable resizable-image">
            <div class="resizable-handle"></div>
        </div>
        <div class="edit-area edit-content text-center" contenteditable="true"
            data-type="image-caption"
            style="font-size: 12px; color: #666; margin-top: 8px;">
            छवि का विवरण यहाँ लिखें
        </div>
    `;
    
    contentArea.appendChild(imageDiv);
    
    initializeElement(imageDiv);
    adjustBorders();
    showNotification('Image article added (2 columns)', 'success');
}

// ===========================
// DRAG AND DROP FUNCTIONALITY
// ===========================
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
                    restriction: '.newspaper-content-area',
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
                    
                    highlightDropZones(target);
                },
                end: function(event) {
                    event.target.classList.remove('dragging');
                    event.target.style.zIndex = '';
                    currentDraggedElement = null;
                    isDragging = false;
                    
                    document.querySelectorAll('.drop-zone.highlight').forEach(zone => {
                        zone.classList.remove('highlight');
                    });
                    
                    // Snap back to grid
                    event.target.style.transform = '';
                    event.target.removeAttribute('data-x');
                    event.target.removeAttribute('data-y');
                    
                    savePosition(event.target);
                    adjustBorders();
                    showNotification('Element moved', 'info');
                }
            }
        });
    
    interactInstances.set(element, instance);
}

function highlightDropZones(draggedElement) {
    const dropZones = document.querySelectorAll('.drop-zone:not(.dragging)');
    const rect = draggedElement.getBoundingClientRect();
    
    dropZones.forEach(zone => {
        const zoneRect = zone.getBoundingClientRect();
        
        if (rect.left < zoneRect.right &&
            rect.right > zoneRect.left &&
            rect.top < zoneRect.bottom &&
            rect.bottom > zoneRect.top) {
            zone.classList.add('highlight');
        } else {
            zone.classList.remove('highlight');
        }
    });
}

// ===========================
// RESIZABLE FUNCTIONALITY FOR IMAGES
// ===========================
function initResizable(element) {
    if (!element || !interact) return;
    
    const existing = interactInstances.get(element);
    if (existing) {
        existing.unset();
    }
    
    const instance = interact(element)
        .resizable({
            edges: {
                bottom: '.resizable-handle',
                right: '.resizable-handle'
            },
            modifiers: [
                interact.modifiers.restrictSize({
                    min: { width: 100, height: 50 }
                }),
                interact.modifiers.restrictEdges({
                    outer: '.newspaper-content-area'
                })
            ],
            inertia: true,
            listeners: {
                move: function (event) {
                    const target = event.target;
                    
                    target.style.width = event.rect.width + 'px';
                    target.style.height = event.rect.height + 'px';
                    
                    const img = target.querySelector('img');
                    if (img) {
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                    }
                    
                    // If it's an image container, adjust parent column span
                    if (target.classList.contains('image-container')) {
                        const article = target.closest('.news-article');
                        if (article) {
                            const newWidth = event.rect.width;
                            if (newWidth > 600) {
                                article.setAttribute('data-col-span', '3');
                                article.style.gridColumn = 'span 3';
                            } else if (newWidth > 400) {
                                article.setAttribute('data-col-span', '2');
                                article.style.gridColumn = 'span 2';
                            } else {
                                article.setAttribute('data-col-span', '1');
                                article.style.gridColumn = 'span 1';
                            }
                        }
                    }
                },
                end: function(event) {
                    setTimeout(() => {
                        adjustBorders();
                    }, 50);
                    showNotification('Element resized', 'info');
                }
            }
        });
    
    interactInstances.set(element, instance);
}

// ===========================
// ELEMENT CONTROLS
// ===========================
function deleteElement(element) {
    Swal.fire({
        title: 'क्या आप सुनिश्चित हैं?',
        text: "इस तत्व को हटाने के बाद इसे पुनर्प्राप्त नहीं किया जा सकता!",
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
            adjustBorders();
            showNotification('Element deleted', 'warning');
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
    
    element.parentElement.insertBefore(clone, element.nextSibling);
    
    initializeElement(clone);
    adjustBorders();
    
    showNotification('Element duplicated', 'success');
}

// ===========================
// INITIALIZE ELEMENTS
// ===========================
function initializeElement(element) {
    if (element.classList.contains('draggable')) {
        initDraggable(element);
    }
    
    if (element.classList.contains('resizable')) {
        initResizable(element);
    }
    
    element.querySelectorAll('.draggable').forEach(el => {
        initDraggable(el);
    });
    
    element.querySelectorAll('.resizable').forEach(el => {
        initResizable(el);
    });
    
    element.querySelectorAll('[contenteditable="true"]').forEach(el => {
        el.addEventListener('blur', function() {
            saveContent(this);
        });
    });
    
    if (!element.querySelector('.resize-icon-btn') && element.querySelector('.element-controls')) {
        const resizeBtn = document.createElement('button');
        resizeBtn.className = 'resize-icon-btn';
        resizeBtn.innerHTML = '<i class="fas fa-expand-alt"></i>';
        resizeBtn.onclick = () => openResizeModal(element);
        element.querySelector('.element-controls').appendChild(resizeBtn);
    }
    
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
        
        if (currentDraggedElement && currentDraggedElement !== this) {
            const parent = this.parentElement;
            const thisIndex = Array.from(parent.children).indexOf(this);
            const dragIndex = Array.from(parent.children).indexOf(currentDraggedElement);
            
            if (dragIndex < thisIndex) {
                parent.insertBefore(currentDraggedElement, this.nextSibling);
            } else {
                parent.insertBefore(currentDraggedElement, this);
            }
            
            adjustBorders();
            showNotification('Element reordered', 'success');
        }
    });
}

function initializeAllElements() {
    interactInstances.forEach(instance => {
        instance.unset();
    });
    interactInstances.clear();
    
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (currentPageElement) {
        currentPageElement.querySelectorAll('.draggable, .resizable, .drop-zone').forEach(element => {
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
    
    setTimeout(() => {
        initializeAllElements();
        adjustBorders();
    }, 50);
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    showNotification(`Page ${pageNumber} of ${totalPages}`, 'info');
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
function saveContent(element) {
    const id = element.id || element.className + '-' + Date.now();
    const content = element.innerHTML;
    
    localStorage.setItem(`editor_content_${id}`, content);
    console.log('Content saved:', id);
}

function savePosition(element) {
    const id = element.id || element.className + '-' + Date.now();
    const colSpan = element.getAttribute('data-col-span') || 1;
    
    localStorage.setItem(`editor_position_${id}`, JSON.stringify({colSpan}));
}

function saveLayout() {
    const layout = {
        pages: [],
        elements: []
    };
    
    document.querySelectorAll('.editor-container').forEach((page, pageIndex) => {
        const pageData = {
            page: pageIndex + 1,
            elements: []
        };
        
        page.querySelectorAll('.news-article').forEach(element => {
            const elementData = {
                id: element.id,
                type: element.dataset.type,
                content: element.innerHTML,
                colSpan: element.getAttribute('data-col-span') || 1,
                style: {
                    width: element.style.width,
                    height: element.style.height
                }
            };
            pageData.elements.push(elementData);
        });
        
        layout.pages.push(pageData);
    });
    
    localStorage.setItem('newspaper_layout', JSON.stringify(layout));
    showNotification('Layout saved successfully', 'success');
}

function loadLayout() {
    const saved = localStorage.getItem('newspaper_layout');
    if (saved) {
        const layout = JSON.parse(saved);
        showNotification('Layout loaded', 'success');
    }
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
            const pageCount = document.getElementById('pageCountSelect').value;
            generatePagesFromNews(pageCount);
            showNotification('Layout reset successfully', 'warning');
        }
    });
}

function handlePrint() {
    window.print();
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

function toggleEditorView() {
    const editorContainer = document.querySelector('.editor-main-container');
    if (editorContainer) {
        editorContainer.classList.toggle('preview-mode');
        const isPreview = editorContainer.classList.contains('preview-mode');
        
        if (isPreview) {
            document.querySelectorAll('.resizable-handle, .element-controls, .edit-area, .resize-icon-btn, .newspaper-columns').forEach(el => {
                el.style.display = 'none';
            });
            showNotification('Preview mode enabled', 'info');
        } else {
            document.querySelectorAll('.resizable-handle, .element-controls, .edit-area, .resize-icon-btn, .newspaper-columns').forEach(el => {
                el.style.display = '';
            });
            showNotification('Edit mode enabled', 'info');
        }
    }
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
            columnSpan: 2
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
        }
    ];
    
    allNews = [...sampleNews, ...allNews];
    
    generatePagesFromNews(1);
    
    showNotification('Sample data loaded with seamless layout', 'success');
}

function undoLastAction() {
    showNotification('Undo feature would be implemented here', 'info');
}

// Initialize drag and drop events

let draggedElement = null;

document.addEventListener('dragstart', function (e) {
    if (e.target.classList.contains('draggable')) {
        draggedElement = e.target;
        e.target.classList.add('dragging');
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
        e.preventDefault(); // REQUIRED
        this.classList.add('over');
    });

    zone.addEventListener('dragleave', function () {
        this.classList.remove('over');
    });

    zone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.classList.remove('over');

        if (draggedElement) {
            this.appendChild(draggedElement);
        }
    });

});


</script>
<script>
function downloadPdf() {
    window.open(
        "<?= base_url('Editor/download_pdf'); ?>",
        "_blank"
    );
}
</script>
