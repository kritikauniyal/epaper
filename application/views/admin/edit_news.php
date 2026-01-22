<div class="card">
    <div class="card-header">
        <h5>Edit News: <?php echo $news['title']; ?></h5>
        <p class="mb-0 text-muted small">
            Submitted by: <?php 
            $reporter = $this->db->get_where('users', array('id' => $news['created_by']))->row_array();
            echo $reporter ? $reporter['name'] : 'Unknown';
            ?> | 
            Date: <?php echo date('d M Y, h:i A', strtotime($news['created_at'])); ?>
        </p>
    </div>
    
    <div class="card-body">
        <form method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
                    </div>
                    
                    <!-- Quill Editor Section -->
                    <div class="mb-3">
                        <label for="content" class="form-label">Content *</label>
                        <!-- Hidden input to store the HTML content -->
                        <input type="hidden" id="content" name="content" value="<?php echo htmlspecialchars($news['content']); ?>">
                        <!-- Quill Editor Container -->
                        <div id="editor-container" style="height: 400px;"></div>
                        <div class="mt-2">
                            <small class="text-muted">Rich text editor with formatting options</small>
                        </div>
                    </div>
                    
                    <!-- Image Upload Section -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">News Image</h6>
                        </div>
                        <div class="card-body">
                            <!-- Current Image Container (Only shows if image exists and not being replaced) -->
                            <?php if($news['image']): ?>
                            <div class="mb-3" id="currentImageContainer">
                                <label class="form-label">Current Image</label><br>
                                <div class="current-image-container mb-3">
                                    <img src="<?php echo base_url($news['image']); ?>" alt="Current Image" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                    <div class="mt-2">
                                        <a href="<?php echo base_url($news['image']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-expand"></i> View Full Size
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCurrentImage()">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                <p class="form-text text-muted small">Current image path: <?php echo $news['image']; ?></p>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="news_image" class="form-label">
                                    <?php echo $news['image'] ? 'Replace Image' : 'Upload Image'; ?> 
                                    <small class="text-muted">(Optional)</small>
                                </label>
                                <input type="file" class="form-control" id="news_image" name="news_image" accept="image/*" onchange="previewImage(event)">
                                <div class="form-text">
                                    Allowed formats: JPG, PNG, GIF | Max size: 2MB
                                </div>
                            </div>
                            
                            <!-- New Image Preview Container (Replaces current image when new image is selected) -->
                            <div class="mb-3" id="newImagePreviewContainer" style="display: none;">
                                <label class="form-label">New Image Preview</label><br>
                                <div class="new-image-preview-wrapper">
                                    <img id="newImagePreview" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewFullSizeImage()">
                                            <i class="fas fa-expand"></i> View Full Size
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="cancelImageUpload()">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                                <p class="form-text text-muted small mt-2">New image selected. Current image will be replaced when you save.</p>
                            </div>
                            
                            <!-- Hidden field for image removal -->
                            <input type="hidden" id="remove_image" name="remove_image" value="0">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Politics" <?php echo ($news['category'] == 'Politics') ? 'selected' : ''; ?>>Politics</option>
                            <option value="Sports" <?php echo ($news['category'] == 'Sports') ? 'selected' : ''; ?>>Sports</option>
                            <option value="Entertainment" <?php echo ($news['category'] == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                            <option value="Business" <?php echo ($news['category'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                            <option value="Technology" <?php echo ($news['category'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                            <option value="Health" <?php echo ($news['category'] == 'Health') ? 'selected' : ''; ?>>Health</option>
                            <option value="Education" <?php echo ($news['category'] == 'Education') ? 'selected' : ''; ?>>Education</option>
                            <option value="Crime" <?php echo ($news['category'] == 'Crime') ? 'selected' : ''; ?>>Crime</option>
                            <option value="National" <?php echo ($news['category'] == 'National') ? 'selected' : ''; ?>>National</option>
                            <option value="International" <?php echo ($news['category'] == 'International') ? 'selected' : ''; ?>>International</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?php echo ($news['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo ($news['status'] == 'approved') ? 'selected' : ''; ?>>Approve</option>
                        </select>
                    </div>
                    
                    <!-- Assignment Section -->
                    <div class="card mb-3">
                       
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="assign_city" class="form-label">City</label>
                                <select class="form-select" id="assign_city" name="assign_city">
                                    <option value="">Select City</option>
                                    <?php foreach($cities as $city): ?>
                                    <option value="<?php echo $city['city']; ?>"><?php echo $city['city']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="assign_page" class="form-label">Page</label>
                                <select class="form-select" id="assign_page" name="assign_page">
                                    <option value="">Select Page</option>
                                    <?php for($i=1; $i<=8; $i++): ?>
                                    <option value="<?php echo $i; ?>">Page <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            
                            
                            
                        </div>
                    </div>
                    
                    <!-- Preview Card -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Preview</h6>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">Current Status:</p>
                            <span class="badge bg-<?php echo ($news['status'] == 'approved') ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($news['status']); ?>
                            </span>
                            
                            <hr class="my-2">
                            
                            <p class="small text-muted">Submitted:</p>
                            <p class="small"><?php echo date('d M Y, h:i A', strtotime($news['created_at'])); ?></p>
                            
                            <?php if($news['image']): ?>
                            <hr class="my-2">
                            <p class="small text-muted">Image Status:</p>
                            <p class="small">
                                <span class="badge bg-info">Image Attached</span>
                            </p>
                            <?php endif; ?>
                            
                            <?php if($news['approved_at']): ?>
                            <hr class="my-2">
                            <p class="small text-muted">Approved:</p>
                            <p class="small"><?php echo date('d M Y, h:i A', strtotime($news['approved_at'])); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                
                <div>
                    <button type="button" class="btn btn-secondary me-2" onclick="resetForm()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Include Quill library -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
    // Initialize Quill editor
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'script': 'sub'}, { 'script': 'super' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                [{ 'direction': 'rtl' }],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                ['link', 'image', 'video'],
                ['clean']
            ]
        },
        placeholder: 'Write your news content here...',
        readOnly: false
    });
    
    // Set the content from database
    var content = `<?php echo $news['content']; ?>`;
    quill.root.innerHTML = content;
    
    // Store original image preview URL for reset
    var originalImagePreviewUrl = null;
    
    // Image upload preview function
    function previewImage(event) {
        const input = event.target;
        const currentImageContainer = document.getElementById('currentImageContainer');
        const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
        const preview = document.getElementById('newImagePreview');
        const removeImageField = document.getElementById('remove_image');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validate file size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size must be less than 2MB');
                input.value = '';
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, GIF)');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Store the preview URL for reset functionality
                originalImagePreviewUrl = preview.src;
                
                // Set preview image
                preview.src = e.target.result;
                
                // Hide current image and show new image preview
                if (currentImageContainer) {
                    currentImageContainer.style.display = 'none';
                }
                newImagePreviewContainer.style.display = 'block';
                
                // Reset remove image flag if user selects a new file
                removeImageField.value = '0';
            }
            
            reader.readAsDataURL(file);
        }
    }
    
    // Cancel image upload - restore current image
    function cancelImageUpload() {
        const input = document.getElementById('news_image');
        const currentImageContainer = document.getElementById('currentImageContainer');
        const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
        
        input.value = '';
        newImagePreviewContainer.style.display = 'none';
        
        // Restore current image if it exists
        if (currentImageContainer) {
            currentImageContainer.style.display = 'block';
        }
    }
    
    // View full size image for new image preview
    function viewFullSizeImage() {
        const preview = document.getElementById('newImagePreview');
        if (preview.src) {
            window.open(preview.src, '_blank');
        }
    }
    
    // Remove current image
    function removeCurrentImage() {
        if (confirm('Are you sure you want to remove the current image? This action cannot be undone.')) {
            const currentImageContainer = document.getElementById('currentImageContainer');
            const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
            const removeImageField = document.getElementById('remove_image');
            const fileInput = document.getElementById('news_image');
            
            // Hide current image
            if (currentImageContainer) {
                currentImageContainer.style.display = 'none';
            }
            
            // Hide new image preview if visible
            newImagePreviewContainer.style.display = 'none';
            
            // Set remove flag
            removeImageField.value = '1';
            
            // Clear any selected file
            fileInput.value = '';
            
            // Show message
            alert('Current image will be removed when you save changes.');
        }
    }
    
    // Reset form
    function resetForm() {
        if (confirm('Are you sure you want to reset all changes?')) {
            // Reset image fields
            const fileInput = document.getElementById('news_image');
            const currentImageContainer = document.getElementById('currentImageContainer');
            const newImagePreviewContainer = document.getElementById('newImagePreviewContainer');
            const removeImageField = document.getElementById('remove_image');
            
            fileInput.value = '';
            newImagePreviewContainer.style.display = 'none';
            removeImageField.value = '0';
            
            // Restore current image if it exists
            if (currentImageContainer) {
                currentImageContainer.style.display = 'block';
            }
            
            // Reset editor content
            quill.root.innerHTML = content;
            
            // Reset form (you might want to reload the page instead)
            // document.querySelector('form').reset();
        }
    }
    
    // Update hidden input before form submission
    document.querySelector('form').onsubmit = function(e) {
        e.preventDefault();
        
        var htmlContent = quill.root.innerHTML;
        document.getElementById('content').value = htmlContent;
        
        // Validate content
        var plainText = quill.getText().trim();
        if (plainText.length < 10) {
            alert('Please enter meaningful content (at least 10 characters)');
            return false;
        }
        
        // Validate image file size if selected
        const fileInput = document.getElementById('news_image');
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            if (file.size > 2 * 1024 * 1024) {
                alert('Image file size must be less than 2MB');
                return false;
            }
        }
        
        // Show confirmation for image removal
        const removeImage = document.getElementById('remove_image').value;
        const hasNewImage = fileInput.files.length > 0;
        
        if (removeImage === '1' && hasNewImage) {
            if (!confirm('You are replacing the current image. Continue?')) {
                return false;
            }
        } else if (removeImage === '1') {
            if (!confirm('You are removing the current image. Continue?')) {
                return false;
            }
        } else if (hasNewImage && document.getElementById('currentImageContainer')) {
            if (!confirm('Replace current image with new image?')) {
                return false;
            }
        }
        
        // Show loading
        const submitBtn = document.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
        submitBtn.disabled = true;
        
        // Submit form
        setTimeout(() => {
            this.submit();
        }, 500);
        
        return true;
    };
    
    // Auto-save functionality
    let autoSaveTimer;
    quill.on('text-change', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            // Show auto-save indicator
            const saveBtn = document.querySelector('button[type="submit"]');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-sync fa-spin"></i> Auto-saving...';
            
            // Save content to hidden field
            document.getElementById('content').value = quill.root.innerHTML;
            
            // Simulate auto-save delay
            setTimeout(function() {
                saveBtn.innerHTML = originalText;
                saveBtn.classList.add('btn-success');
                setTimeout(function() {
                    saveBtn.classList.remove('btn-success');
                }, 1000);
            }, 500);
        }, 3000);
    });
</script>

<style>
    /* Custom styles for Quill editor */
    #editor-container {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
    }
    
    .ql-toolbar {
        border-top-left-radius: 0.375rem;
        border-top-right-radius: 0.375rem;
        border-bottom: 1px solid #dee2e6;
        background-color: #f8f9fa;
    }
    
    .ql-container {
        border-bottom-left-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
        font-family: inherit;
        font-size: 1rem;
    }
    
    .ql-editor {
        min-height: 350px;
        max-height: 350px;
        overflow-y: auto;
    }
    
    /* Image preview styles */
    .new-image-preview-wrapper {
        text-align: center;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        #editor-container {
            height: 300px !important;
        }
        
        .ql-editor {
            min-height: 250px;
            max-height: 250px;
        }
    }
</style>