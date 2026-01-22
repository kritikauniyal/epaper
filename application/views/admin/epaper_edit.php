<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-paper Page Planner - Edit Mode</title>
    
    <!-- CSS Links -->
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    
    <!-- JavaScript Libraries -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif; 
               margin: 0; padding: 20px; background: #f5f5f5; color: #333; }
        .wrap { max-width: 1400px; margin: 0 auto; display: flex; gap: 20px; }
        
        /* Filters Section */
        .filters { 
            width: 280px; 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .filters h4 { margin-top: 0; margin-bottom: 20px; color: #2c3e50; }
        .field { margin-bottom: 15px; }
        .field label { display: block; font-weight: 600; margin-bottom: 5px; color: #555; }
        .field input, .field select { width: 100%; padding: 8px 12px; border: 1px solid #ddd; 
                                     border-radius: 4px; font-size: 14px; }
        .hint { font-size: 12px; color: #666; margin-top: 10px; }
        
        /* Main Content */
        .main-content { flex: 1; }
        
        /* Planner Card */
        .planner-card { 
            background: white; 
            padding: 25px; 
            border-radius: 8px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .planner-head { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
            padding-bottom: 15px; 
            border-bottom: 1px solid #eee; 
        }
        
        .planner-head div:first-child { 
            font-size: 24px; 
            color: #2c3e50; 
        }
        
        .btn { 
            padding: 8px 16px; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 14px; 
            font-weight: 600; 
            border: none; 
            transition: all 0.2s; 
            margin-left: 8px;
        }
        
        .btn.fill { 
            background: #3498db; 
            color: white; 
        }
        
        .btn.fill:hover { 
            background: #2980b9; 
        }
        
        .btn.outline { 
            background: white; 
            color: #3498db; 
            border: 2px solid #3498db; 
        }
        
        .btn.outline:hover { 
            background: #f8f9fa; 
        }
        
        .btn.danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn.danger:hover {
            background: #c0392b;
        }
        
        /* Grid Layout */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(12, 1fr); 
            gap: 12px; 
            margin-bottom: 20px; 
        }
        
        .cell { 
            border: 2px solid; 
            padding: 15px; 
            border-radius: 6px; 
            cursor: pointer; 
            background: #fff; 
            transition: transform 0.2s, box-shadow 0.2s; 
            min-height: 150px;
            position: relative;
        }
        
        .cell:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
        }
        
        .cell .top { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 10px; 
        }
        
        .cell h6 { 
            margin: 0; 
            font-size: 14px; 
            color: #2c3e50; 
        }
        
        .cell .place { 
            font-size: 12px; 
            color: #7f8c8d; 
        }
        
        .cell .body { 
            min-height: 60px; 
        }
        
        .cell .body img { 
            max-width: 100%; 
            height: auto; 
            border-radius: 4px; 
            margin-bottom: 8px; 
        }
        
        .span-3 { grid-column: span 3; }
        .span-6 { grid-column: span 6; }
        .row-2 { grid-row: span 2; }
        
        /* Tabs */
        .tabs { 
            display: flex; 
            border-top: 1px solid #eee; 
            padding-top: 15px; 
            overflow-x: auto;
        }
        
        .tab { 
            padding: 8px 16px; 
            margin-right: 8px; 
            background: #ecf0f1; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 14px; 
            white-space: nowrap;
        }
        
        .tab.active {
            background: #3498db;
            color: white;
        }
        
        .tab:hover { 
            background: #d5dbdb; 
        }
        
        /* Modal Editor */
        .modal { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.5); 
            z-index: 1000; 
            overflow-y: auto;
        }
        
        .modal.open { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px;
        }
        
        .sheet { 
            background: white; 
            width: 90%; 
            max-width: 1200px; 
            border-radius: 8px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            overflow: hidden; 
        }
        
        .sheet header { 
            padding: 20px; 
            background: #2c3e50; 
            color: white; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        
        .sheet .content { 
            padding: 20px; 
        }
        
        .sheet .footer { 
            padding: 20px; 
            background: #f8f9fa; 
            display: flex; 
            justify-content: flex-end; 
            gap: 10px; 
        }
        
        .editor-wrap { 
            display: grid; 
            grid-template-columns: 350px 1fr; 
            gap: 20px; 
        }
        
        .meta .field { 
            margin-bottom: 15px; 
        }
        
        .meta .field label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 5px; 
            color: #555;
        }
        
        .meta .field input, 
        .meta .field select,
        .meta .field textarea { 
            width: 100%; 
            padding: 8px 12px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 14px; 
            box-sizing: border-box;
        }
        
        .meta .field textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .image-preview {
            margin-top: 10px;
            max-width: 100%;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        #editor { 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            min-height: 400px;
        }
        
        /* News item in cell - UPDATED FOR SINGLE ITEM */
        .news-item {
            padding: 8px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        /* Top section: heading + reporter name */
        .news-header {
            margin-bottom: 6px;
        }
        
        .news-title {
            font-weight: 700;
            margin-bottom: 4px;
            color: #2c3e50;
            font-size: 14px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .news-reporter {
            font-size: 11px;
            color: #555;
        }
        
        /* Middle row: category on left, status on right */
        .news-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: #7f8c8d;
            margin-bottom: 6px;
        }
        
        .news-category {
            font-weight: 500;
        }
        
        /* Optional short content preview */
        .news-preview {
            font-size: 11px;
            color: #666;
            margin-bottom: 6px;
            line-height: 1.3;
            max-height: 3.2em;
            overflow: hidden;
        }
        
        .news-actions {
            display: flex;
            gap: 5px;
            margin-top: auto;
        }
        
        .btn-small {
            padding: 4px 8px;
            font-size: 11px;
        }
        
        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            margin-left: 5px;
        }
        
        .status-pending {
            background-color: #ffd700;
            color: #333;
        }
        
        .status-approved {
            background-color: #29c77f;
            color: white;
        }
        
        .status-rejected {
            background-color: #ff6b6b;
            color: white;
        }
        
        /* Current image display */
        .current-image {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
            font-size: 13px;
        }
        
        .current-image img {
            max-width: 100px;
            margin-top: 5px;
            border-radius: 4px;
        }
        
        /* Empty state */
        .empty-field {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }
        
        /* Field info */
        .field-info {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0,0,0,0.1);
            color: #666;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <!-- Filters Section -->
        <section class="filters">
            <h4>Filter News</h4>
            <form id="filter-form">
                <div class="field">
                    <label>Date</label>
                    <input type="date" id="flt-date" name="date" />
                </div>
                <div class="field">
                    <label>State</label>
                    <select id="flt-state" name="state">
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Odisha">Odisha</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="Uttarakhand">Uttarakhand</option>
                        <option value="West Bengal">West Bengal</option>
                        <!-- Union Territories -->
                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                        <option value="Ladakh">Ladakh</option>
                        <option value="Lakshadweep">Lakshadweep</option>
                        <option value="Puducherry">Puducherry</option>
                    </select>
                </div>
                <div class="field">
                    <label>City</label>
                    <select id="flt-city" name="city">
                        <option value="">Select City</option>
                    </select>
                </div>
                <div class="field">
                    <label>Page</label>
                    <select id="flt-page" name="page">
                        <option value="1" selected>Page 1</option>
                        <option value="2">Page 2</option>
                        <option value="3">Page 3</option>
                        <option value="4">Page 4</option>
                        <option value="5">Page 5</option>
                        <option value="6">Page 6</option>
                        <option value="7">Page 7</option>
                        <option value="8">Page 8</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select id="flt-status" name="status">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <button type="button" class="btn fill filter-btn" onclick="applyFilters()">
                    Load News
                </button>
            </form>
            
            <div class="filter-results" id="filter-results" style="display: none;">
                <strong>Active Filters:</strong>
                <div id="active-filters"></div>
            </div>
            
            <div class="hint">
                Tip: Apply filters to load news for editing. Click on any field to edit its content.
            </div>
        </section>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Planner -->
            <section>
                <div class="planner-card" id="planner">
                    <div class="planner-head">
                        <div style="font-weight:800">EDIT PAGE </div>
                        <div>
                            <button class="btn outline" onclick="openPDF()">Export PDF</button>
                            <button class="btn fill" onclick="exportPNG()">Export PNG</button>
                            <button class="btn danger" onclick="clearAllFilters()">Clear All</button>
                        </div>
                    </div>

                    <div class="grid">
                        <!-- 10 predefined fields with different spans -->
                        <div class="cell span-6 row-2" data-field="1" style="border-color:#29c77f" onclick="openFieldEditor(1)">
                            <div class="top">
                                <h6>Field 1 (Main Story)</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-1"></div>
                        </div>
                        <div class="cell span-3" data-field="2" style="border-color:#ffc042" onclick="openFieldEditor(2)">
                            <div class="top">
                                <h6>Field 2</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-2"></div>
                        </div>
                        <div class="cell span-3" data-field="7" style="border-color:#ff6b6b" onclick="openFieldEditor(7)">
                            <div class="top">
                                <h6>Field 7</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-7"></div>
                        </div>

                        <div class="cell span-3" data-field="4" style="border-color:#3a86ff" onclick="openFieldEditor(4)">
                            <div class="top">
                                <h6>Field 4</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-4"></div>
                        </div>
                        <div class="cell span-3" data-field="8" style="border-color:#f6b135" onclick="openFieldEditor(8)">
                            <div class="top">
                                <h6>Field 8</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-8"></div>
                        </div>
                        <div class="cell span-3" data-field="3" style="border-color:#ff4d72" onclick="openFieldEditor(3)">
                            <div class="top">
                                <h6>Field 3</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-3"></div>
                        </div>
                        <div class="cell span-3" data-field="5" style="border-color:#26c281" onclick="openFieldEditor(5)">
                            <div class="top">
                                <h6>Field 5</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-5"></div>
                        </div>
                        <div class="cell span-3" data-field="6" style="border-color:#d44a7e" onclick="openFieldEditor(6)">
                            <div class="top">
                                <h6>Field 6</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-6"></div>
                        </div>
                        <div class="cell span-3" data-field="10" style="border-color:#ff6b6b" onclick="openFieldEditor(10)">
                            <div class="top">
                                <h6>Field 10</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-10"></div>
                        </div>
                        <div class="cell span-3" data-field="9" style="border-color:#3a86ff" onclick="openFieldEditor(9)">
                            <div class="top">
                                <h6>Field 9</h6>
                                <span class="field-info">1 news</span>
                            </div>
                            <div class="body" id="field-9"></div>
                        </div>
                    </div>

                    <div class="tabs">
                        <div class="tab active" onclick="changePage(1)">Page 1</div>
                        <div class="tab" onclick="changePage(2)">Page 2</div>
                        <div class="tab" onclick="changePage(3)">Page 3</div>
                        <div class="tab" onclick="changePage(4)">Page 4</div>
                        <div class="tab" onclick="changePage(5)">Page 5</div>
                        <div class="tab" onclick="changePage(6)">Page 6</div>
                        <div class="tab" onclick="changePage(7)">Page 7</div>
                        <div class="tab" onclick="changePage(8)">Page 8</div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Modal Editor -->
    <div class="modal" id="modal">
        <div class="sheet">
            <form id="news-form" enctype="multipart/form-data">
                <header>
                    <div>✏️ Edit News - Field <span id="modal-field">1</span></div>
                    <button type="button" class="btn outline" onclick="closeEditor()">Close</button>
                </header>
                <div class="content">
                    <div class="editor-wrap">
                        <!-- Meta form -->
                        <div class="meta">
                            <input type="hidden" id="news-id" name="news_id">
                            <input type="hidden" id="field-id" name="field_id">
                            <input type="hidden" id="page-number" name="page_number">
                            <input type="hidden" id="existing-image" name="existing_image">
                            
                            <div class="field">
                                <label>Title *</label>
                                <input type="text" id="meta-title" name="title" placeholder="Headline" required>
                            </div>
                            
                            <div class="field">
                                <label>Category *</label> 
                            <select class="form-select" id="newsCategory" name="category" required>
                                <option value="">Select category</option>
                                <option value="National">National</option>
                                <option value="International">International</option>
                                <option value="Politics">Politics</option>
                                <option value="Business">Business</option>
                                <option value="Sports">Sports</option>
                                <option value="Entertainment">Entertainment</option>
                                <option value="Technology">Technology</option>
                                <option value="Health">Health</option>
                                <option value="Education">Education</option>
                                <option value="Lifestyle">Lifestyle</option>
                            </select>
                            </div>
                            
                            <div class="field">
                                <label>Reporter </label>
                                <select id="meta-rep" name="reporter_id" >
                                    <option value="">Select Reporter</option>
                                </select>
                            </div>
                            
                            
                            
                            <div class="field">
                                <label>Content Preview</label>
                                <textarea id="meta-content" name="content_preview" placeholder="Brief content preview" rows="4"></textarea>
                            </div>
                            
                            <div class="field">
                                <label>Feature Image</label>
                                <div id="current-image" class="current-image" style="display: none;">
                                    <strong>Current Image:</strong>
                                    <div id="current-image-name"></div>
                                    <img id="current-image-preview" src="" alt="Current Image">
                                </div>
                                <input type="file" id="meta-img" name="image" accept="image/*">
                                <div class="hint">Leave empty to keep current image</div>
                            </div>
                            
                            <div class="hint">
                                * Required fields. Make changes and click "Update News" to save.
                            </div>
                        </div>
                        <!-- Quill editor -->
                        <div>
                            <div id="toolbar"></div>
                            <div id="editor" style="height:400px;background:#fff"></div>
                        </div>
                    </div>
                </div>
                <div class="footer">
                    <button type="button" class="btn danger" onclick="deleteNews()">Delete</button>
                    <button type="button" class="btn outline" onclick="closeEditor()">Cancel</button>
                    <button type="submit" class="btn fill">Update News</button>
                </div>
            </form>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
<script>
    // Global variables
    let currentNewsId = null;
    let currentField = null;
    const modal = document.getElementById('modal');
    
    // Quill editor setup
    const toolbarOptions = [
        [{font: []}], [{size: ['small', false, 'large', 'huge']}],
        ['bold','italic','underline','strike'],
        [{color: []}, {background: []}],
        [{script:'sub'},{script:'super'}],
        [{header:1},{header:2}],
        [{list:'ordered'},{list:'bullet'}],
        [{indent:'-1'},{indent:'+1'}],
        [{align: []}],
        ['link','image','clean']
    ];
    
    const quill = new Quill('#editor', { 
        theme: 'snow', 
        modules: { 
            toolbar: toolbarOptions 
        } 
    });
    
    // Initialize on page load
    $(document).ready(function() {
        loadReporters();
        setupEventListeners();
        loadStoredFilters();
        applyFilters(); // Load news on page load
    });
    
    // Event listeners
    function setupEventListeners() {
        // State change - load cities
        $('#flt-state').change(function() {
            const state = $(this).val();
            if(state) {
                loadCities(state);
            } else {
                $('#flt-city').html('<option value="">Select City</option>');
            }
        });
        
        // Image preview
        $('#meta-img').change(function(e) {
            const file = e.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#current-image').hide();
                    $('#current-image-preview').attr('src', e.target.result);
                    $('#current-image-preview').show();
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Form submission for updating
        $('#news-form').submit(function(e) {
            e.preventDefault();
            updateNews();
        });
    }
    
    // Load reporters dropdown from users table
    function loadReporters() {
        $.ajax({
            url: '<?php echo base_url("admin/get_reporters_dropdown"); ?>',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                const select = $('#meta-rep');
                select.html('<option value="">Select Reporter</option>');
                
                data.forEach(function(reporter) {
                    select.append(`<option value="${reporter.id}">${reporter.name} </option>`);
                });
            },
            error: function() {
                console.error('Failed to load reporters');
            }
        });
    }
    
  const stateCityMap = {
    "Uttar Pradesh": ["Lucknow","Kanpur","Varanasi","Agra","Noida","Ghaziabad","Prayagraj"],
    "Uttarakhand": ["Dehradun","Haridwar","Roorkee","Haldwani","Rishikesh","Nainital"],
    "Delhi": ["New Delhi","North Delhi","South Delhi","East Delhi","West Delhi"],
    "Maharashtra": ["Mumbai","Pune","Nagpur","Nashik","Thane"],
    "Bihar": ["Patna","Gaya","Bhagalpur","Muzaffarpur"],
    "Rajasthan": ["Jaipur","Jodhpur","Udaipur","Ajmer","Kota"],
    "Punjab": ["Chandigarh","Ludhiana","Amritsar","Jalandhar"],
    "Haryana": ["Gurgaon","Faridabad","Panipat","Karnal"],
    "Madhya Pradesh": ["Bhopal","Indore","Gwalior","Jabalpur"],
    "Gujarat": ["Ahmedabad","Surat","Vadodara","Rajkot"]
};

/* ======================================================
   LOAD CITIES (PURE JS)
====================================================== */
function loadCities(state, selectedCity = '') {
    const select = $('#flt-city');
    select.html('<option value="">Select City</option>');

    if (!stateCityMap[state]) return;

    stateCityMap[state].forEach(city => {
        select.append(`<option value="${city}">${city}</option>`);
    });

    if (selectedCity) {
        select.val(selectedCity);
    }
}

/* ======================================================
   EVENTS
====================================================== */
$('#flt-state').on('change', function () {
    const state = $(this).val();
    if (state) {
        loadCities(state);
    } else {
        $('#flt-city').html('<option value="">Select City</option>');
    }
});

/* ======================================================
   APPLY FILTERS (YOUR EXISTING AJAX)
====================================================== */
function applyFilters() {
    const filters = {
        state: $('#flt-state').val(),
        city: $('#flt-city').val(),
        page: $('#flt-page').val()
    };

    console.log('Filters:', filters);

    $.ajax({
        url: '<?php echo base_url("admin/get_news_for_edit_one_per_field"); ?>',
        type: 'POST',
        data: filters,
        dataType: 'json',
        success: function(res) {
            console.log(res);
        }
    });

    localStorage.setItem('planner_filters', JSON.stringify(filters));
}

/* ======================================================
   LOAD STORED FILTERS
====================================================== */
$(document).ready(function () {
    const stored = localStorage.getItem('planner_filters');
    if (stored) {
        const f = JSON.parse(stored);
        $('#flt-state').val(f.state || '');
        if (f.state) loadCities(f.state, f.city || '');
        $('#flt-page').val(f.page || '1');
    }
});
    
    // Apply filters to load news
    function applyFilters() {
        const filters = {
            date: $('#flt-date').val(),
            state: $('#flt-state').val(),
            city: $('#flt-city').val(),
            page: $('#flt-page').val(),
            status: $('#flt-status').val()
        };
        
        $.ajax({
            url: '<?php echo base_url("admin/get_news_for_edit_one_per_field"); ?>',
            type: 'POST',
            data: filters,
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    displayNewsInPlanner(response.news);
                    updateActiveFilters(filters);
                    
                    // Store filters in local storage
                    localStorage.setItem('planner_filters', JSON.stringify(filters));
                } else {
                    Swal.fire('Error', response.message || 'Failed to load news', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to load news', 'error');
            }
        });
    }
    
    // Display ONE news item per field
    function displayNewsInPlanner(news) {
        // Clear all fields first
        for(let i = 1; i <= 10; i++) {
            $(`#field-${i}`).html('');
        }
        
        // Create a map of field_id -> news item
        const fieldNewsMap = {};
        news.forEach(item => {
            fieldNewsMap[item.field_id] = item;
        });
        
        // Populate each field with ONE news item
        for(let fieldId = 1; fieldId <= 10; fieldId++) {
            const field = $(`#field-${fieldId}`);
            const newsItem = fieldNewsMap[fieldId];
            
            if(newsItem) {
                // Get status class
                let statusClass = 'status-pending';
                if(newsItem.status === 'approved') statusClass = 'status-approved';
                if(newsItem.status === 'rejected') statusClass = 'status-rejected';
                
                // Truncate title for display
                let displayTitle = newsItem.title || '';
                if(displayTitle.length > 60) {
                    displayTitle = displayTitle.substring(0, 57) + '...';
                }
                
                // Build short preview from content/content_preview if available
                let previewText = '';
                if (newsItem.content_preview) {
                    previewText = newsItem.content_preview;
                } else if (newsItem.content_plain) {
                    previewText = newsItem.content_plain;
                }
                if (previewText.length > 90) {
                    previewText = previewText.substring(0, 87) + '...';
                }
                
                const html = `
                    <div class="news-item">
                        <div class="news-header">
                            <div class="news-title">${displayTitle}</div>
                            <div class="news-reporter">${newsItem.reporter_name ? 'By ' + newsItem.reporter_name : ''}</div>
                        </div>
                        <div class="news-meta-row">
                            <span class="news-category">${newsItem.category || ''}</span>
                            <span class="status-badge ${statusClass}"></span>
                        </div>
                        ${previewText ? `<div class="news-preview">${previewText}</div>` : ''}
                        <div class="news-actions">
                            <button class="btn btn-small outline" onclick="event.stopPropagation(); openEditorForNews(${newsItem.id}, ${fieldId})">Edit</button>
                            <button class="btn btn-small danger" onclick="event.stopPropagation(); clearField(${fieldId})">Clear</button>
                        </div>
                    </div>
                `;
                field.html(html);
            } else {
                field.html(`
                    <div class="news-item">
                        <div class="empty-field">Empty Field</div>
                        <div class="news-actions">
                            <button class="btn btn-small fill" onclick="event.stopPropagation(); addNewsToField(${fieldId})">Add News</button>
                        </div>
                    </div>
                `);
            }
        }
    }
    
    // Open field editor (when clicking on field)
    function openFieldEditor(fieldId) {
        currentField = fieldId;
        
        // Check if there's news in this field
        const fieldElement = $(`#field-${fieldId}`);
        const newsItem = fieldElement.find('.news-item');
        
        if(newsItem.length > 0 && !fieldElement.find('.empty-field').length) {
            // Get the news ID from data attribute or find it
            $.ajax({
                url: '<?php echo base_url("admin/get_news_by_field"); ?>',
                type: 'POST',
                data: { 
                    field_id: fieldId,
                    page: $('#flt-page').val()
                },
                dataType: 'json',
                success: function(response) {
                    if(response.status === 'success' && response.news) {
                        openEditorForNews(response.news.id, fieldId);
                    } else {
                        // No news found, open empty editor
                        openEmptyEditor(fieldId);
                    }
                }
            });
        } else {
            // Empty field, open empty editor
            openEmptyEditor(fieldId);
        }
    }
    
    // Open empty editor for adding new news
    function openEmptyEditor(fieldId) {
        currentField = fieldId;
        currentNewsId = null;
        
        // Set modal title
        $('#modal-field').text(fieldId);
        
        // Clear form
        clearEditor();
        
        // Set field ID and page number
        $('#field-id').val(fieldId);
        $('#page-number').val($('#flt-page').val());
        
        // Show modal
        modal.classList.add('open');
        
        // Change button text for adding
        $('.footer .fill').text('Add News');
        $('.footer .danger').hide();
    }
    
    // Open editor for specific news item
    function openEditorForNews(newsId, fieldId) {
        currentNewsId = newsId;
        currentField = fieldId;
        
        // Set modal title
        $('#modal-field').text(fieldId);
        
        $.ajax({
            url: '<?php echo base_url("admin/get_news_by_id"); ?>',
            type: 'POST',
            data: { news_id: newsId },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    const news = response.news;
                    
                    // Fill form fields
                    $('#news-id').val(news.id);
                    $('#field-id').val(news.field_id);
                    $('#page-number').val(news.page_number);
                    $('#meta-title').val(news.title);
                    $('#meta-cat').val(news.category);
                    $('#meta-rep').val(news.reporter_id);
                    $('#meta-status').val(news.status);
                    $('#meta-content').val(news.content_preview || '');
                    
                    // Set Quill editor content
                    quill.root.innerHTML = news.content || '';
                    
                    // Handle existing image
                    if(news.feature_image) {
                        $('#existing-image').val(news.feature_image);
                        $('#current-image-name').text(news.feature_image);
                        $('#current-image').show();
                        $('#current-image-preview').attr('src', '<?php echo base_url("uploads/news/"); ?>' + news.feature_image);
                    } else {
                        $('#existing-image').val('');
                        $('#current-image').hide();
                    }
                    
                    // Show delete button and update text
                    $('.footer .danger').show();
                    $('.footer .fill').text('Update News');
                    
                    // Show modal
                    modal.classList.add('open');
                } else {
                    Swal.fire('Error', response.message || 'Failed to load news data', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to load news data', 'error');
            }
        });
    }
    
    // Close editor
    function closeEditor() {
        modal.classList.remove('open');
        currentNewsId = null;
        currentField = null;
        clearEditor();
    }
    
    // Clear editor
    function clearEditor() {
        quill.setText('');
        $('#news-id').val('');
        $('#meta-title').val('');
        $('#meta-cat').val('');
        $('#meta-rep').val('');
        $('#meta-status').val('pending');
        $('#meta-content').val('');
        $('#meta-img').val('');
        $('#existing-image').val('');
        $('#current-image').hide();
    }
    
    // Update news (or add new)
    function updateNews() {
        const formData = new FormData($('#news-form')[0]);
        
        // Add Quill HTML content
        formData.append('content', quill.root.innerHTML);
        
        const url = currentNewsId ? 
            '<?php echo base_url("admin/update_news"); ?>' : 
            '<?php echo base_url("admin/add_news_to_field"); ?>';
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    closeEditor();
                    Swal.fire({
                        icon: 'success',
                        title: currentNewsId ? 'Updated!' : 'Added!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    
                    // Refresh the view
                    applyFilters();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Something went wrong while saving'
                });
            }
        });
    }
    
    // Delete news
    function deleteNews() {
        if(!currentNewsId) {
            Swal.fire('Error', 'No news selected for deletion', 'error');
            return;
        }
        
        Swal.fire({
            title: 'Delete News?',
            text: "This will remove the news from database!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url("admin/delete_news"); ?>',
                    type: 'POST',
                    data: { news_id: currentNewsId },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            closeEditor();
                            Swal.fire('Deleted!', response.message, 'success');
                            applyFilters();
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Failed to delete news', 'error');
                    }
                });
            }
        });
    }
    
    // Clear field (remove news from field but keep in database)
    function clearField(fieldId) {
        Swal.fire({
            title: 'Clear Field?',
            text: "This will remove the news from this field but keep it in database.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, clear it'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo base_url("admin/clear_field"); ?>',
                    type: 'POST',
                    data: { 
                        field_id: fieldId,
                        page: $('#flt-page').val()
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            Swal.fire('Cleared!', response.message, 'success');
                            applyFilters();
                        }
                    }
                });
            }
        });
    }
    
    // Add news to empty field
    function addNewsToField(fieldId) {
        currentField = fieldId;
        openEmptyEditor(fieldId);
    }
    
    // Update active filters display
    function updateActiveFilters(filters) {
        let html = '';
        if(filters.date) html += `<div>Date: ${filters.date}</div>`;
        if(filters.state) html += `<div>State: ${filters.state}</div>`;
        if(filters.city) html += `<div>City: ${filters.city}</div>`;
        if(filters.page) html += `<div>Page: ${filters.page}</div>`;
        if(filters.status) html += `<div>Status: ${filters.status}</div>`;
        
        if(html) {
            $('#active-filters').html(html);
            $('#filter-results').show();
        } else {
            $('#filter-results').hide();
        }
    }
    
    // Load stored filters from local storage
    function loadStoredFilters() {
        const stored = localStorage.getItem('planner_filters');
        if(stored) {
            const filters = JSON.parse(stored);
            $('#flt-date').val(filters.date || '');
            $('#flt-state').val(filters.state || '');
            
            if(filters.state) {
                // Load cities for stored state, then select stored city
                loadCities(filters.state, filters.city || '');
            }
            
            $('#flt-page').val(filters.page || '1');
            $('#flt-status').val(filters.status || '');
        }
    }
    
    // Clear all filters
    function clearAllFilters() {
        $('#filter-form')[0].reset();
        $('#filter-results').hide();
        localStorage.removeItem('planner_filters');
        
        // Clear all fields
        for(let i = 1; i <= 10; i++) {
            $(`#field-${i}`).html('');
        }
    }
    
    // Change page
    function changePage(page) {
        // Update active tab
        $('.tab').removeClass('active');
        $(`.tab:nth-child(${page})`).addClass('active');
        
        // Update page select
        $('#flt-page').val(page);
        
        // Re-apply filters for new page
        applyFilters();
    }
    
    // Export PNG
    async function exportPNG() {
        const node = document.getElementById('planner');
        if(!window.html2canvas){ 
            alert('html2canvas not loaded'); 
            return; 
        }
        
        const canvas = await html2canvas(node, {scale:2});
        const link = document.createElement('a');
        const city = $('#flt-city').val() || 'all';
        const page = $('#flt-page').val() || '1';
        
        link.download = `epaper-${city}-page${page}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
</script>
<script>
function openPDF() {
    const city  = document.getElementById('flt-city').value || '';
    const page  = document.getElementById('flt-page').value || 1;
    const state = document.getElementById('flt-state').value || '';

    const url = "<?= base_url('admin/epaper_print'); ?>?state="
        + encodeURIComponent(state)
        + "&city=" + encodeURIComponent(city)
        + "&page=" + page;

    window.open(url, '_blank'); // open in new tab
}
</script>

</body>
</html>