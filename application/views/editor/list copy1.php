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
                <button class="btn btn-sm btn-outline-primary" onclick="toggleEditorView()">
                    <i class="fas fa-exchange-alt"></i> Toggle View
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section - Always Visible -->
<div class="row">
    <div class="col-12">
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
                'image' => !empty($news_image) ? base_url('uploads/' . $news_image) : 'https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'reporter' => htmlspecialchars($news_reporter),
                'city' => htmlspecialchars($news_city ?? ''),
                'date' => !empty($news_date) ? date('d M Y', strtotime($news_date)) : date('d M Y'),
                'index' => $index
            ];
        }
    }
    ?>
    <div id="newsJson"><?= json_encode($news_array) ?></div>
    <div id="totalRecords"><?= $total_records ?></div>
</div>

<!-- Only show editor content if filters are applied -->
<?php if (!empty($_GET['apply'])): ?>
<div class="row">
    <!-- Main Editor Area -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center no-print">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>E-Paper Editor</h5>
                
                <!-- Editor Toolbar -->
                <div class="toolbar">
                    <button class="btn btn-sm btn-outline-primary me-2" onclick="addHeadline()">
                        <i class="fas fa-heading me-1"></i> Add Headline
                    </button>
                    <button class="btn btn-sm btn-outline-primary me-2" onclick="addNewsItem()">
                        <i class="fas fa-newspaper me-1"></i> Add News
                    </button>
                    <button class="btn btn-sm btn-outline-primary me-2" onclick="addImage()">
                        <i class="fas fa-image me-1"></i> Add Image
                    </button>
                    <button class="btn btn-sm btn-outline-warning me-2" onclick="resetLayout()">
                        <i class="fas fa-redo me-1"></i> Reset
                    </button>
                    <button class="btn btn-sm btn-success" onclick="handlePrint()">
                        <i class="fas fa-print me-1"></i> Print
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
                    <!-- Pages will be generated dynamically here -->
                    <div class="text-center py-5" id="loadingIndicator">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading editor...</p>
                    </div>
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
                        <label>Width</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizeWidth" class="form-control" min="100" max="800" step="10">
                            <span class="dimension-unit">px</span>
                        </div>
                    </div>
                    
                    <div class="dimension-input">
                        <label>Height</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizeHeight" class="form-control" min="50" max="600" step="10">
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
                        <label>Padding</label>
                        <div class="dimension-input-group">
                            <input type="number" id="resizePadding" class="form-control" min="0" max="50" step="5">
                            <span class="dimension-unit">px</span>
                        </div>
                    </div>
                </div>
                
                <div class="resize-presets mt-3">
                    <label class="form-label">Quick Presets:</label>
                    <div class="btn-group btn-group-sm w-100">
                        <button class="btn btn-outline-primary" onclick="applyPreset('small')">
                            Small (300x150)
                        </button>
                        <button class="btn btn-outline-primary" onclick="applyPreset('medium')">
                            Medium (500x250)
                        </button>
                        <button class="btn btn-outline-primary" onclick="applyPreset('large')">
                            Large (700x350)
                        </button>
                    </div>
                </div>
                
                <div class="preview-box mt-4">
                    <div id="resizePreview">
                        <div class="preview-dimensions">
                            <i class="fas fa-ruler me-2"></i>
                            <span id="currentDimensions">Current: 300x200 px</span>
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
        border: none !important;
        box-shadow: none !important;
    }

    .no-print,
    .toolbar,
    .pagination,
    .resizable-handle,
    .element-controls,
    .drop-zone::after,
    .resize-icon-btn {
        display: none !important;
    }

    .editor-container {
        padding: 0 !important;
        margin: 0 !important;
    }

    body {
        background: #fff !important;
        color: #000 !important;
    }
}

/* Main Newspaper Styles */
.editor-container {
    font-family: "Noto Serif Devanagari", serif;
    background: white;
    padding: 20px;
    border-radius: 4px;
    border: 1px solid #dee2e6;
    margin-bottom: 20px;
    position: relative;
    min-height: 800px;
}

/* Newspaper Header (Fixed - Not Editable) */
.paper-header {
    background: white;
    padding: 15px;
    border-bottom: 3px double #333;
    margin-bottom: 20px;
    position: relative;
    user-select: none;
}

.paper-header-top {
    display: grid;
    grid-template-columns: 100px 1fr 150px;
    gap: 20px;
    align-items: center;
}

.paper-logo {
    width: 100px;
    height: 100px;
    border: 2px solid #333;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f8f9fa;
    padding: 5px;
}

.paper-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.paper-title {
    text-align: center;
}

.paper-name {
    font-size: 72px;
    font-weight: 900;
    line-height: 1;
    color: #000;
    text-transform: uppercase;
    letter-spacing: -2px;
    margin-bottom: 5px;
    font-family: "Times New Roman", serif;
}

.paper-name::after {
    content: '';
    display: inline-block;
    width: 16px;
    height: 16px;
    background: #c00;
    border-radius: 50%;
    margin-left: 10px;
    position: relative;
    top: -30px;
}

.paper-tagline {
    color: #333;
    font-size: 18px;
    font-weight: 700;
    font-style: italic;
    margin-top: 3px;
    font-family: "Times New Roman", serif;
}

.paper-meta {
    text-align: right;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #333;
    padding: 8px;
    background: #f8f9fa;
}

.tricolor {
    display: flex;
    height: 6px;
    margin-top: 15px;
    border-radius: 3px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.tricolor span {
    flex: 1;
}

.saffron { background: #FF9933; }
.white { background: #FFFFFF; border-left: 1px solid #333; border-right: 1px solid #333; }
.green { background: #138808; }

/* Newspaper Grid Layout */
.newspaper-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 20px;
}

/* Column Styles */
.newspaper-col {
    border-right: 1px solid #dee2e6;
    padding-right: 20px;
    min-height: 600px;
}

.newspaper-col:last-child {
    border-right: none;
}

/* News Article Styles */
.news-article {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px dashed #ccc;
    position: relative;
    transition: all 0.3s ease;
}

.news-article:hover {
    background: rgba(0, 123, 255, 0.05);
}

.news-headline {
    font-size: 20px;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 8px;
    color: #000;
    font-family: "Times New Roman", serif;
}

.news-subhead {
    font-size: 14px;
    color: #666;
    font-style: italic;
    margin-bottom: 10px;
    border-left: 3px solid #c00;
    padding-left: 10px;
}

.news-content {
    font-size: 13px;
    line-height: 1.6;
    color: #333;
    text-align: justify;
    margin-bottom: 10px;
}

.news-image {
    width: 100%;
    height: auto;
    margin: 10px 0;
    border: 1px solid #ddd;
    padding: 3px;
    background: white;
}

.news-meta {
    font-size: 11px;
    color: #666;
    border-top: 1px solid #eee;
    padding-top: 5px;
    margin-top: 10px;
}

.news-meta span {
    margin-right: 15px;
}

.news-meta .city {
    color: #c00;
    font-weight: bold;
}

.news-meta .reporter {
    font-style: italic;
}

.news-meta .date {
    float: right;
}

/* Lead Story (First Column) */
.lead-story {
    border-right: 2px solid #333;
    padding-right: 25px;
}

.lead-story .news-headline {
    font-size: 28px;
    color: #c00;
}

.lead-story .news-subhead {
    font-size: 16px;
    color: #333;
}

.lead-story .news-content {
    font-size: 14px;
    column-count: 2;
    column-gap: 20px;
}

.lead-story .news-image {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
}

/* Regular Columns */
.regular-col {
    min-height: 500px;
}

/* Special Story Box */
.special-story {
    background: #f8f9fa;
    border: 2px solid #333;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 3px 3px 0px rgba(0,0,0,0.1);
}

.special-story .news-headline {
    color: #000;
    font-size: 18px;
}

/* Sidebar Column */
.sidebar-col {
    background: #f8f9fa;
    padding: 15px;
    border-left: 1px solid #dee2e6;
}

.sidebar-col .news-article {
    border-bottom: 1px solid #dee2e6;
}

/* Advertisement Box */
.ad-box {
    background: #fff;
    border: 2px dashed #ccc;
    padding: 20px;
    text-align: center;
    margin: 15px 0;
    font-style: italic;
    color: #666;
    min-height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Classifieds Section */
.classifieds {
    background: #f0f0f0;
    padding: 15px;
    margin-top: 20px;
    border-top: 3px double #333;
}

.classifieds h6 {
    text-transform: uppercase;
    color: #333;
    font-size: 12px;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.classified-item {
    font-size: 11px;
    padding: 5px 0;
    border-bottom: 1px dotted #ccc;
}

/* Drag & Drop and Resizable Styles */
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
    margin-bottom: 10px;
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
    font-size: 12px;
    font-weight: bold;
    background: white;
    padding: 4px 8px;
    border-radius: 3px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 100;
}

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
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.resizable:hover .resizable-handle {
    opacity: 1;
}

.resizable-handle:hover {
    background: #0056b3;
    transform: scale(1.1);
}

/* Edit Areas */
.edit-area {
    border: 1px dashed #ccc !important;
    padding: 10px !important;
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

/* Headline Edit Styles */
.edit-headline {
    font-size: 20px !important;
    font-weight: bold !important;
    color: #000 !important;
    line-height: 1.3 !important;
}

.edit-content {
    font-size: 13px !important;
    line-height: 1.6 !important;
    color: #333 !important;
    text-align: justify !important;
}

.edit-image {
    display: inline-block !important;
    max-width: 100% !important;
    border: 2px dashed #ccc !important;
    padding: 5px !important;
    background: #f8f9fa !important;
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

.draggable:hover .element-controls,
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

.draggable:hover .resize-icon-btn,
.resizable:hover .resize-icon-btn {
    opacity: 1;
}

/* Modal for resize dimensions */
.resize-modal .modal-content {
    border-radius: 8px;
    overflow: hidden;
}

.resize-modal .modal-header {
    background: #007bff;
    color: white;
}

.resize-dimension-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr;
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
}

.dimension-input-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.dimension-input-group input {
    flex: 1;
}

.dimension-unit {
    min-width: 60px;
    color: #6c757d;
}

.preview-box {
    border: 2px dashed #dee2e6;
    padding: 20px;
    text-align: center;
    margin-top: 15px;
    min-height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 4px;
}

.preview-dimensions {
    font-size: 14px;
    color: #666;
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

/* Loading indicator */
#loadingIndicator {
    min-height: 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

/* Page indicator */
.page-indicator {
    position: absolute;
    top: -10px;
    left: 20px;
    background: #007bff;
    color: white;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    z-index: 10;
}

/* Responsive */
@media (max-width: 1200px) {
    .newspaper-grid {
        grid-template-columns: repeat(3, 1fr);
    }
    .lead-story {
        grid-column: span 3;
    }
    .paper-name {
        font-size: 60px;
    }
}

@media (max-width: 992px) {
    .newspaper-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .lead-story {
        grid-column: span 2;
    }
    .paper-name {
        font-size: 48px;
    }
    .paper-header-top {
        grid-template-columns: 80px 1fr 120px;
    }
}

@media (max-width: 768px) {
    .newspaper-grid {
        grid-template-columns: 1fr;
    }
    .lead-story {
        grid-column: span 1;
    }
    .paper-name {
        font-size: 36px;
    }
    .paper-header-top {
        grid-template-columns: 60px 1fr;
        grid-template-rows: auto auto;
    }
    .paper-meta {
        grid-column: span 2;
        text-align: center !important;
        margin-top: 10px;
    }
    .toolbar {
        flex-wrap: wrap;
        gap: 5px;
    }
    .lead-story .news-content {
        column-count: 1;
    }
    .resize-dimension-inputs {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/interactjs/1.10.11/interact.min.js"></script>

<script>
// ===========================
// GLOBAL VARIABLES
// ===========================
let allNews = [];
let currentPage = 1;
let totalPages = 1;
let currentDraggedElement = null;
let currentResizeElement = null;
let interactInstances = new Map();
let originalDimensions = {};

// ===========================
// INITIALIZATION
// ===========================
document.addEventListener('DOMContentLoaded', function() {
    // Load news from hidden div
    loadNewsData();
    
    // Only initialize editor if we're in filter mode
    <?php if (!empty($_GET['apply'])): ?>
        generatePagesFromNews(1);
    <?php endif; ?>
    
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
        // Alt+R to open resize modal
        if (e.altKey && e.key === 'r') {
            e.preventDefault();
            const selectedElement = document.querySelector('.element-controls:has(.resize-icon-btn:hover)')?.parentElement;
            if (selectedElement) {
                openResizeModal(selectedElement);
            }
        }
    });
});

function loadNewsData() {
    const newsJson = document.getElementById('newsJson');
    if (newsJson) {
        try {
            allNews = JSON.parse(newsJson.textContent);
            console.log('Loaded news:', allNews.length, 'articles');
            
            // Hide loading indicator
            const loadingIndicator = document.getElementById('loadingIndicator');
            if (loadingIndicator) {
                loadingIndicator.style.display = 'none';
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
// NEWSPAPER LAYOUT GENERATION
// ===========================
function generatePagesFromNews(pageCount) {
    const container = document.getElementById('editorMainContainer');
    const pageNavButtons = document.getElementById('pageNavButtons');
    
    if (!container) return;
    
    // Show loading indicator
    container.innerHTML = `
        <div class="text-center py-5" id="loadingIndicator">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Generating ${pageCount} newspaper page${pageCount > 1 ? 's' : ''}...</p>
        </div>
    `;
    
    // Clear existing navigation
    if (pageNavButtons) {
        pageNavButtons.innerHTML = '';
    }
    
    // Check if we have news data
    if (!loadNewsData()) {
        return;
    }
    
    totalPages = pageCount;
    currentPage = 1;
    
    // Clear container for new content
    container.innerHTML = '';
    
    // Generate pages
    for (let pageNum = 1; pageNum <= pageCount; pageNum++) {
        const startIndex = (pageNum - 1) * 10; // 10 news per page
        const endIndex = Math.min(startIndex + 10, allNews.length);
        const pageNews = allNews.slice(startIndex, endIndex);
        
        const pageDiv = document.createElement('div');
        pageDiv.className = `editor-container page-${pageNum} ${pageNum === 1 ? 'active' : ''}`;
        pageDiv.style.display = pageNum === 1 ? 'block' : 'none';
        
        const newspaperHTML = generateNewspaperLayout(pageNum, pageNews, pageCount);
        pageDiv.innerHTML = newspaperHTML;
        
        container.appendChild(pageDiv);
    }
    
    // Generate page navigation
    if (pageNavButtons) {
        generatePageNavigation(pageCount);
    }
    
    // Initialize all interactive elements
    setTimeout(() => {
        initializeAllElements();
    }, 100);
    
    showNotification(`${pageCount} newspaper page(s) generated`, 'success');
}

function generateNewspaperLayout(pageNum, pageNews, totalPages) {
    // Split news into 3 columns
    const itemsPerColumn = Math.ceil(pageNews.length / 3);
    const col1News = pageNews.slice(0, itemsPerColumn);
    const col2News = pageNews.slice(itemsPerColumn, itemsPerColumn * 2);
    const col3News = pageNews.slice(itemsPerColumn * 2);
    
    return `
        <!-- Fixed Newspaper Header -->
        <div class="paper-header">
            <div class="paper-header-top">
                <!-- Logo -->
                <div class="paper-logo">
                    <img src="<?= base_url('uploads/logo/logo.jpg'); ?>"
                        alt="News Granth Logo"
                        style="max-width: 100%; height: 100%;">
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
                    <div>पेज ${pageNum} / ${totalPages}</div>
                </div>
            </div>

            <!-- Tricolor -->
            <div class="tricolor">
                <span class="saffron"></span>
                <span class="white"></span>
                <span class="green"></span>
            </div>
        </div>

        <!-- Newspaper Grid -->
        <div class="newspaper-grid">
            <!-- Column 1 -->
            <div class="newspaper-col lead-story">
                ${generateColumnNews(col1News, pageNum, 'col1')}
            </div>
            
            <!-- Column 2 -->
            <div class="newspaper-col regular-col">
                ${generateColumnNews(col2News, pageNum, 'col2')}
            </div>
            
            <!-- Column 3 -->
            <div class="newspaper-col regular-col">
                ${generateColumnNews(col3News, pageNum, 'col3')}
                ${generateAdvertisement(pageNum)}
            </div>
        </div>
    `;
}

function generateColumnNews(newsList, pageNum, colId) {
    let html = '';
    newsList.forEach((news, index) => {
        html += `
            <div class="news-article regular-article drop-zone draggable resizable resizable-container"
                data-type="regular-news"
                id="news-${pageNum}-${colId}-${index}"
                style="position: relative;">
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
                
                <h3 class="edit-area edit-headline" contenteditable="true"
                    data-type="headline"
                    style="font-size: 18px; margin-bottom: 8px; color: #000;">
                    ${news.title}
                </h3>
                
                ${news.image ? `
                <div class="image-container resizable resizable-container" 
                    data-type="image"
                    style="width: 100%; height: 200px; margin: 10px 0;">
                    <img src="${news.image}" 
                        alt="${news.title}"
                        class="edit-image draggable"
                        style="width: 100%; height: 100%; object-fit: cover;">
                    <div class="resizable-handle"></div>
                </div>
                ` : ''}
                
                <div class="edit-area edit-content" contenteditable="true"
                    data-type="content"
                    style="font-size: 13px; line-height: 1.6; text-align: justify; margin-bottom: 10px;">
                    ${news.content}
                </div>
                
                <div class="news-meta">
                    <span class="city"><i class="fas fa-map-marker-alt me-1"></i>${news.city}</span>
                    <span class="reporter"><i class="fas fa-user me-1"></i>${news.reporter}</span>
                    <span class="date"><i class="fas fa-calendar me-1"></i>${news.date}</span>
                </div>
            </div>
        `;
    });
    
    // Add a drop zone for new items
    html += `
        <div class="drop-zone empty-drop-zone" 
            style="min-height: 100px; border: 2px dashed #ccc; border-radius: 5px; margin-top: 20px;"
            ondrop="dropInEmptyZone(event, this)"
            ondragover="allowDrop(event)">
            <div class="text-center text-muted py-4">
                <i class="fas fa-plus fa-2x mb-2"></i>
                <p>Drag and drop news items here</p>
            </div>
        </div>
    `;
    
    return html;
}

function generateAdvertisement(pageNum) {
    return `
        <div class="ad-box drop-zone draggable resizable resizable-container"
            data-type="advertisement"
            id="ad-${pageNum}"
            style="position: relative; margin-top: 20px;">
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
            
            <div class="edit-area" contenteditable="true"
                data-type="ad-content"
                style="font-size: 14px; color: #333;">
                <strong>विज्ञापन</strong><br>
                यहाँ आपका विज्ञापन यहाँ हो सकता है<br>
                संपर्क: 9876543210
            </div>
        </div>
    `;
}

// ===========================
// TOOLBAR FUNCTIONS
// ===========================
function addHeadline() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    // Find the first column
    const firstColumn = currentPageElement.querySelector('.newspaper-col');
    if (!firstColumn) return;

    const headlineDiv = document.createElement('div');
    headlineDiv.className = 'news-article drop-zone draggable resizable resizable-container';
    headlineDiv.style.position = 'relative';
    headlineDiv.style.marginBottom = '20px';
    headlineDiv.style.background = '#f8f9fa';
    headlineDiv.style.padding = '15px';
    headlineDiv.style.border = '2px solid #333';
    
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
        </div>
        <h1 class="edit-area edit-headline" contenteditable="true" 
            data-type="headline"
            style="font-size: 24px; color: #c00; border-left: 4px solid #c00; padding-left: 10px; text-align: center;">
            नई हेडलाइन यहाँ लिखें
        </h1>
        <div class="edit-area edit-content" contenteditable="true"
            data-type="subheadline"
            style="font-size: 16px; color: #333; text-align: center; font-style: italic; margin-top: 10px;">
            उपशीर्षक यहाँ लिखें
        </div>
    `;
    
    // Insert at the beginning of the column
    firstColumn.insertBefore(headlineDiv, firstColumn.firstChild);
    
    // Initialize interactivity
    initializeElement(headlineDiv);
    showNotification('Headline added to first column', 'success');
}

function addNewsItem() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    // Find all columns
    const columns = currentPageElement.querySelectorAll('.newspaper-col');
    if (columns.length === 0) return;

    // Find the column with least content
    let minHeightColumn = columns[0];
    let minHeight = minHeightColumn.scrollHeight;
    
    columns.forEach(col => {
        if (col.scrollHeight < minHeight) {
            minHeight = col.scrollHeight;
            minHeightColumn = col;
        }
    });

    const newsDiv = document.createElement('div');
    newsDiv.className = 'news-article drop-zone draggable resizable resizable-container';
    newsDiv.style.position = 'relative';
    newsDiv.style.marginTop = '20px';
    newsDiv.style.padding = '15px';
    newsDiv.style.border = '1px solid #dee2e6';
    newsDiv.style.borderRadius = '5px';
    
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
        </div>
        <h3 class="edit-area edit-headline" contenteditable="true"
            data-type="headline"
            style="font-size: 18px; margin-bottom: 10px; color: #000;">
            नई खबर शीर्षक
        </h3>
        <div class="edit-area edit-content" contenteditable="true"
            data-type="content"
            style="font-size: 14px; line-height: 1.6; text-align: justify;">
            यहाँ खबर का विवरण लिखें...
        </div>
        <div class="news-meta">
            <span class="city"><i class="fas fa-map-marker-alt me-1"></i>शहर</span>
            <span class="reporter"><i class="fas fa-user me-1"></i>संवाददाता</span>
            <span class="date"><i class="fas fa-calendar me-1"></i>${new Date().toLocaleDateString('hi-IN')}</span>
        </div>
    `;
    
    // Add before the empty drop zone if it exists
    const emptyZone = minHeightColumn.querySelector('.empty-drop-zone');
    if (emptyZone) {
        minHeightColumn.insertBefore(newsDiv, emptyZone);
    } else {
        minHeightColumn.appendChild(newsDiv);
    }
    
    // Initialize interactivity
    initializeElement(newsDiv);
    showNotification('News item added to column ' + (Array.from(columns).indexOf(minHeightColumn) + 1), 'success');
}

function addImage() {
    const currentPageElement = document.querySelector(`.page-${currentPage}`);
    if (!currentPageElement) return;

    // Find the middle column (column 2)
    const columns = currentPageElement.querySelectorAll('.newspaper-col');
    if (columns.length < 2) return;
    const middleColumn = columns[1];

    const imageDiv = document.createElement('div');
    imageDiv.className = 'image-container drop-zone draggable resizable resizable-container';
    imageDiv.style.position = 'relative';
    imageDiv.style.marginTop = '20px';
    imageDiv.style.textAlign = 'center';
    imageDiv.style.padding = '10px';
    imageDiv.style.background = '#f8f9fa';
    imageDiv.style.border = '1px solid #ddd';
    
    imageDiv.innerHTML = `
        <div class="element-controls">
            <div class="control-btn" onclick="deleteElement(this.parentElement.parentElement)">
                <i class="fas fa-times"></i>
            </div>
            <div class="control-btn" onclick="duplicateElement(this.parentElement.parentElement)">
                <i class="fas fa-copy"></i>
            </div>
            <div class="control-btn" onclick="changeImage(this.parentElement.parentElement)">
                <i class="fas fa-image"></i>
            </div>
            <button class="resize-icon-btn" onclick="openResizeModal(this.parentElement.parentElement)">
                <i class="fas fa-expand-alt"></i>
            </button>
        </div>
        <img src="https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
            alt="नई छवि"
            class="edit-image draggable"
            style="width: 100%; max-width: 100%; height: 250px; object-fit: cover; border: 2px dashed #ccc;">
        <div class="resizable-handle"></div>
        <div class="edit-area" contenteditable="true"
            data-type="image-caption"
            style="font-size: 12px; color: #666; margin-top: 10px; text-align: center;">
            छवि का विवरण यहाँ लिखें
        </div>
    `;
    
    // Add before the empty drop zone if it exists
    const emptyZone = middleColumn.querySelector('.empty-drop-zone');
    if (emptyZone) {
        middleColumn.insertBefore(imageDiv, emptyZone);
    } else {
        middleColumn.appendChild(imageDiv);
    }
    
    // Initialize interactivity
    initializeElement(imageDiv);
    showNotification('Image added to middle column', 'success');
}

// ===========================
// DRAG AND DROP FUNCTIONALITY
// ===========================
function allowDrop(event) {
    event.preventDefault();
}

function dropInEmptyZone(event, targetZone) {
    event.preventDefault();
    
    if (currentDraggedElement) {
        targetZone.parentElement.insertBefore(currentDraggedElement, targetZone);
        showNotification('Element moved', 'success');
    }
}

// ===========================
// RESIZE FUNCTIONALITY
// ===========================
function openResizeModal(element) {
    currentResizeElement = element;
    
    // Store original dimensions
    const computedStyle = window.getComputedStyle(element);
    originalDimensions = {
        width: element.offsetWidth,
        height: element.offsetHeight,
        fontSize: computedStyle.fontSize ? parseInt(computedStyle.fontSize) : 14,
        padding: computedStyle.paddingTop ? parseInt(computedStyle.paddingTop) : 15
    };
    
    // Set current values in inputs
    document.getElementById('resizeWidth').value = originalDimensions.width;
    document.getElementById('resizeHeight').value = originalDimensions.height;
    document.getElementById('resizeFontSize').value = originalDimensions.fontSize;
    document.getElementById('resizePadding').value = originalDimensions.padding;
    
    // Update preview
    updateResizePreview();
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('resizeModal'));
    modal.show();
    
    // Add event listeners for real-time preview
    document.getElementById('resizeWidth').addEventListener('input', updateResizePreview);
    document.getElementById('resizeHeight').addEventListener('input', updateResizePreview);
    document.getElementById('resizeFontSize').addEventListener('input', updateResizePreview);
    document.getElementById('resizePadding').addEventListener('input', updateResizePreview);
}

// ... (rest of the JavaScript functions remain the same as in the original code)

// ===========================
// PAGE NAVIGATION
// ===========================
function generatePageNavigation(totalPages) {
    const pageNavButtons = document.getElementById('pageNavButtons');
    if (!pageNavButtons) return;
    
    pageNavButtons.innerHTML = '';
    
    if (totalPages <= 1) return;
    
    // Add Previous button
    const prevBtn = document.createElement('button');
    prevBtn.className = 'btn btn-sm btn-outline-secondary me-2';
    prevBtn.innerHTML = '<i class="fas fa-chevron-left me-1"></i>Previous';
    prevBtn.onclick = () => navigatePage('prev');
    pageNavButtons.appendChild(prevBtn);
    
    // Add page number dropdown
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
    
    // Add Next button
    const nextBtn = document.createElement('button');
    nextBtn.className = 'btn btn-sm btn-outline-secondary';
    nextBtn.innerHTML = 'Next<i class="fas fa-chevron-right ms-1"></i>';
    nextBtn.onclick = () => navigatePage('next');
    pageNavButtons.appendChild(nextBtn);
}

function showPage(pageNumber) {
    // Hide all pages
    document.querySelectorAll('.editor-container').forEach(page => {
        page.style.display = 'none';
        page.classList.remove('active');
    });
    
    // Show selected page
    const targetPage = document.querySelector(`.page-${pageNumber}`);
    if (targetPage) {
        targetPage.style.display = 'block';
        targetPage.classList.add('active');
    }
    
    currentPage = pageNumber;
    
    // Update page navigation
    generatePageNavigation(totalPages);
    
    // Initialize elements for the new page
    setTimeout(() => {
        initializeAllElements();
    }, 50);
    
    // Scroll to top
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
// OTHER FUNCTIONS (remain the same as original)
// ===========================
// ... (include all other functions from the original code like:
// initDraggable, initResizable, deleteElement, duplicateElement, 
// initializeElement, initializeAllElements, saveLayout, resetLayout,
// handlePrint, showNotification, toggleEditorView, etc.)
// These functions remain exactly the same as in your original code

// Note: Due to character limits, I've kept the essential functions.
// The complete implementation would include all the JavaScript functions
// from your original code, just adapted for the new layout structure.
</script>