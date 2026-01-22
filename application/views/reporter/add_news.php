<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News - News Editor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <!-- Add this in the <head> section after your other CSS links -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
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
        
        /* Preview Panel */
        .preview-panel {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid var(--primary-color);
        }
        
        .preview-item {
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .preview-label {
            font-weight: 600;
            color: #495057;
            font-size: 13px;
            margin-bottom: 4px;
        }
        
        .preview-value {
            color: #6c757d;
            font-size: 14px;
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
        
        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            background: #e7f5ff;
            color: #0066cc;
        }
        
        .status-saving {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-saved {
            background: #d4edda;
            color: #155724;
        }
        
        /* Stats Bar */
        .stats-bar {
            display: flex;
            gap: 25px;
            margin-top: 20px;
            padding: 15px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            border: 1px solid #e9ecef;
        }
        
        .stat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        /* Notification */
        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: var(--border-radius);
            background: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            animation: slideInUp 0.3s ease;
            max-width: 350px;
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .notification.success {
            border-left: 4px solid #28a745;
        }
        
        .notification.error {
            border-left: 4px solid #dc3545;
        }
        
        .notification.warning {
            border-left: 4px solid #ffc107;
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

<div class="editor-container">
 

    <!-- Header -->
    <div class="editor-header">
        <h1><i class="fas fa-newspaper me-2"></i>News Article</h1>
        
    </div>

    <!-- Form -->
        <!-- Form -->
        
    <form id="newsEditorForm" method="post" enctype="multipart/form-data">
        <!-- Hidden Fields -->
        <input type="hidden" name="content" id="editorContent">
        <input type="hidden" name="page_number" id="pageNumber" value="1">
        <input type="hidden" name="field_id" id="fieldId" value="1">
        <input type="hidden" name="reporter_id"  id="reporter_id" value="<?php echo $this->session->userdata('user_id'); ?>">
        
        <!-- Main Editor Grid -->
        <div class="editor-grid">
            <!-- Left Column: Meta Information -->
            <div class="editor-card">
                <div class="section-title">
                    <i class="fas fa-info-circle"></i>Article Information
                </div>
                
                <!-- Title -->
                <div class="form-group">
                    <label class="form-label" for="newsTitle">
                        <i class="fas fa-heading"></i>Headline <span class="required">*</span>
                    </label>
                    <input type="text" class="form-control" id="newsTitle" name="title" 
                           placeholder="Enter news headline..." required>
                </div>
                
                <!-- Category -->
                <div class="form-group">
                    <label class="form-label" for="newsCategory">
                        <i class="fas fa-tag"></i>Category <span class="required">*</span>
                    </label>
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
                
              
                
                <!-- Reporter -->
                <div class="form-group">
                    <label class="form-label" for="newsReporter">
                        <i class="fas fa-user-edit"></i>Reporter
                    </label>
                    <input type="text" class="form-control" id="newsReporter" name="reporter" 
                           placeholder="Reporter's name">
                </div>
                
                <!-- Featured Image -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image"></i>Featured Image
                    </label>
                    <div class="image-upload-area" onclick="document.getElementById('imageUpload').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p class="mb-1">Click to upload image</p>
                        <small class="text-muted">JPG, PNG or GIF (Max 2MB)</small>
                    </div>
                    <input type="file" class="d-none" id="imageUpload" name="image" accept="image/*">
                    <img id="imagePreview" class="image-preview" alt="Preview">
                </div>
                
               
            </div>
            
            <!-- Right Column: Editor Content -->
            <div class="editor-card">
                <div class="section-title">
                    <i class="fas fa-edit"></i>News Content
                </div>
                
                <!-- Rich Text Editor -->
                <div id="quillEditor"></div>
                
                
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button type="button" class="btn btn-outline-danger" id="clearBtn">
                        <i class="fas fa-trash-alt"></i> Clear All
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-check"></i> Update News
                    </button>
                    
                </div>
                <div>
                  
                    
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<!-- Add this before the closing </body> tag, after other scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Initialize Quill editor
    const quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Write your news story here...',
        modules: {
            toolbar: [
                [{ 'header': [2, 3, 4, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'color': [] }, { 'background': [] }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // State and city data
    const indianCities = {
        'MH': ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Aurangabad'],
        'DL': ['New Delhi', 'Delhi NCR'],
        'TN': ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli'],
        'KA': ['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru'],
        'UP': ['Lucknow', 'Kanpur', 'Varanasi', 'Agra', 'Prayagraj'],
        'GJ': ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot'],
        'RJ': ['Jaipur', 'Jodhpur', 'Kota', 'Bikaner'],
        'WB': ['Kolkata', 'Asansol', 'Siliguri', 'Durgapur']
    };

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initializeEventListeners();
        
        
        // Update stats on content change
        quill.on('text-change', updateStats);
        
        
    });

    // Event Listeners
    function initializeEventListeners() {
       

        // Image upload preview
        document.getElementById('imageUpload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showNotification('File size must be less than 2MB', 'error');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                    updatePreview();
                };
                reader.readAsDataURL(file);
            }
        });

        // Form inputs - update preview
        const previewInputs = ['newsTitle', 'newsCategory',  'newsReporter'];
        previewInputs.forEach(id => {
            document.getElementById(id).addEventListener('input', updatePreview);
        });

        // Clear button
        document.getElementById('clearBtn').addEventListener('click', clearForm);



        // Form submit
        document.getElementById('newsEditorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            // false = publish (not draft) so it inserts and redirects
            saveFormData(true);
        });
    }

    // Update city options based on state
    function updateCityOptions(state) {
        const citySelect = document.getElementById('newsCity');
        citySelect.innerHTML = '<option value="">Select city</option>';
        
        if (state && indianCities[state]) {
            indianCities[state].forEach(city => {
                const option = document.createElement('option');
                option.value = city.toLowerCase().replace(/\s+/g, '-');
                option.textContent = city;
                citySelect.appendChild(option);
            });
        }
    }

    // Update preview panel
    function updatePreview() {
        const title = document.getElementById('newsTitle').value;
        const category = document.getElementById('newsCategory').value;
        const reporter = document.getElementById('newsReporter').value;
        
        
    }

    // Update stats
    function updateStats() {
        const text = quill.getText().trim();
        const words = text.split(/\s+/).filter(word => word.length > 0);
        const images = quill.root.querySelectorAll('img').length;
       
    }

   

    // Save form data
       // Save form data
     // Save form data
// Save form data
    // Save form data with SweetAlert notifications
    async function saveFormData(isDraft = true) {
        // Get content from Quill editor
        const content = quill.root.innerHTML.trim();
        const title = document.getElementById('newsTitle').value.trim();
        const category = document.getElementById('newsCategory').value;
        const reporterId = document.getElementById('reporter_id').value;
        
        // Enhanced validation
        if (!title) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please enter a headline',
                confirmButtonColor: '#4361ee'
            });
            return;
        }
        
        if (title.length < 5) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Title must be at least 5 characters long',
                confirmButtonColor: '#4361ee'
            });
            return;
        }
        
        if (!category) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please select a category',
                confirmButtonColor: '#4361ee'
            });
            return;
        }
        
        // Check if content is empty or just contains default <p><br></p>
        const cleanContent = content.replace(/<p><br><\/p>/g, '').trim();
        if (!cleanContent || cleanContent === '<p></p>') {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please enter news content',
                confirmButtonColor: '#4361ee'
            });
            return;
        }
        
        // Validate reporter ID
        if (!reporterId || reporterId === '0') {
            Swal.fire({
                icon: 'error',
                title: 'Authentication Error',
                text: 'Reporter ID is missing. Please refresh the page.',
                confirmButtonColor: '#4361ee'
            });
            return;
        }

        // Show loading SweetAlert
        Swal.fire({
            title: isDraft ? 'Saving Draft...' : 'Publishing News...',
            text: 'Please wait while we save your article',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            // Update hidden content field
            document.getElementById('editorContent').value = content;
            
            // Prepare form data
            const formData = new FormData(document.getElementById('newsEditorForm'));
            formData.append('is_draft', isDraft ? '1' : '0');
            
            // Add reporter name if available
            const reporterName = document.getElementById('newsReporter').value;
            if (reporterName) {
                formData.append('reporter', reporterName);
            }
            
            // If there's an image preview, add it to form data
            const imageFile = document.getElementById('imageUpload').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }
            
            // Send data to CI3 controller via AJAX
            const response = await fetch('<?php echo site_url("reporter/save_news"); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            // Parse response
            let result;
            try {
                result = await response.json();
            } catch (jsonError) {
                console.error('JSON parse error:', jsonError);
                throw new Error('Invalid response from server');
            }

            if (!result.success) {
                throw new Error(result.message || 'Failed to save news');
            }

            // Save to localStorage for draft only
            const dataToSave = {
                title: title,
                category: category,
                reporter: reporterName,
                content: content,
                image: document.getElementById('imagePreview').src || null,
                lastSaved: new Date().toISOString(),
                isDraft: isDraft
            };
            
            localStorage.setItem('news_draft', JSON.stringify(dataToSave));
            
            // Show success SweetAlert
            await Swal.fire({
                icon: 'success',
                title: isDraft ? 'Draft Saved!' : 'News Published!',
                text: result.message || 'Your article has been successfully saved.',
                confirmButtonColor: '#4361ee',
                confirmButtonText: 'OK',
                timer: isDraft ? 3000 : 2000,
                timerProgressBar: true
            });
            
            // If not draft (published), redirect after success
            if (!isDraft) {
                // Clear local draft on publish
                localStorage.removeItem('news_draft');
                
                // Show redirect confirmation
                await Swal.fire({
                    icon: 'success',
                    title: 'Published Successfully!',
                    text: 'Redirecting to your news list...',
                    confirmButtonColor: '#4361ee',
                    confirmButtonText: 'Continue',
                    allowOutsideClick: false
                });
                
                // Redirect to news list
                window.location.href = '<?php echo base_url("reporter/my_news"); ?>';
            }
            
        } catch (error) {
            console.error('Error saving data:', error);
            
            // Show error SweetAlert
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Error saving data. Please try again.',
                confirmButtonColor: '#4361ee'
            });
        }
    }
    
    // Clear form
    // Clear form with SweetAlert confirmation
    function clearForm() {
        Swal.fire({
            title: 'Clear All Content?',
            text: 'This will remove all form data. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4361ee',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, clear it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('newsEditorForm').reset();
                const cityEl = document.getElementById('newsCity');
                if (cityEl) {
                    cityEl.innerHTML = '<option value="">Select city</option>';
                }
                quill.root.innerHTML = '';
                document.getElementById('imagePreview').style.display = 'none';
                localStorage.removeItem('news_draft');
                updatePreview();
                updateStats();
                
                Swal.fire({
                    title: 'Cleared!',
                    text: 'Form has been cleared successfully.',
                    icon: 'success',
                    confirmButtonColor: '#4361ee',
                    timer: 2000,
                    timerProgressBar: true
                });
            }
        });
    }   

    // Format time
    function formatTime(date) {
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Show/hide loading
    function showLoading(show) {
        document.getElementById('loadingOverlay').style.display = 
            show ? 'flex' : 'none';
    }

    // Show notification
    function showNotification(message, type = 'info') {
        // Remove existing notification
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        
        let icon = 'info-circle';
        if (type === 'success') icon = 'check-circle';
        if (type === 'error') icon = 'exclamation-circle';
        if (type === 'warning') icon = 'exclamation-triangle';
        
        notification.innerHTML = `
            <i class="fas fa-${icon} ${type === 'success' ? 'text-success' : type === 'error' ? 'text-danger' : 'text-warning'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }
</script>
</body>
</html>