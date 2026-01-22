<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publish News Article</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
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
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e6ed;
        }

        h1 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h1 i {
            color: #4a6ee0;
        }

        .back-btn {
            text-decoration: none;
            color: #4a6ee0;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background-color: #f0f4ff;
            color: #3a5bd0;
        }

        .publish-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: 25px;
        }

        .card-header {
            background: linear-gradient(135deg, #4a6ee0, #6a5af9);
            color: white;
            padding: 25px;
            border-bottom: 1px solid #e0e6ed;
        }

        .card-title {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            font-size: 20px;
        }

        .card-body {
            padding: 30px;
        }

        .article-preview {
            background: #f8fafd;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #4a6ee0;
        }

        .article-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 14px;
        }

        .meta-item i {
            color: #4a6ee0;
        }

        .article-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .article-content {
            line-height: 1.8;
            color: #475569;
            font-size: 16px;
        }

        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 20px 0;
        }

        .article-tags {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .tag {
            background: #e0e7ff;
            color: #4a6ee0;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .publish-form {
            background: #f8fafd;
            border-radius: 12px;
            padding: 25px;
            margin-top: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 10px;
            display: block;
        }

        .form-control, .form-select {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s;
            width: 100%;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #4a6ee0;
            box-shadow: 0 0 0 3px rgba(74, 110, 224, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .form-check-label {
            cursor: pointer;
            color: #475569;
        }

        .publish-options {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .publish-options h5 {
            color: #334155;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4a6ee0, #6a5af9);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3a5bd0, #5a4ae9);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(74, 110, 224, 0.2);
            color: white;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
            color: white;
        }

        .btn-outline {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-outline:hover {
            background: #f8fafd;
            color: #475569;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #0da271, #2bb884);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-left: 15px;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge.approved {
            background: #d1fae5;
            color: #059669;
        }

        .date-time-picker {
            display: flex;
            gap: 15px;
        }

        .date-time-picker .form-control {
            flex: 1;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .date-time-picker {
                flex-direction: column;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .notification-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .badge-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
            100% {
                opacity: 1;
            }
        }

        .confirmation-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .modal-body {
            color: #64748b;
            margin-bottom: 25px;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <a href="<?= base_url('admin/news') ?>" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <h1><i class="fas fa-paper-plane"></i> Publish News Article</h1>
            </div>
            <div class="notification-badge">
                <span class="badge-dot"></span>
                <span class="status-badge pending">
                    <i class="fas fa-clock"></i> Pending Review
                </span>
            </div>
        </div>

        <div class="publish-card">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-file-alt"></i> Article Review & Publication
                </h2>
            </div>
            
            <div class="card-body">
                <!-- Article Preview -->
                <div class="article-preview">
                    <div class="article-meta">
                        <div class="meta-item">
                            <i class="fas fa-hashtag"></i>
                            <span>ID: #<?= $news['id'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-user"></i>
                            <span>Author: <?= $news['author'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>City: <?= $news['city'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-file"></i>
                            <span>Page: <?= $news['page_number'] ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            <span>Created: <?= date('d M Y', strtotime($news['created_at'])) ?></span>
                        </div>
                    </div>
                    
                    <h2 class="article-title"><?= $news['title'] ?></h2>
                    
                    <div class="article-content">
                        <?php if($news['image']): ?>
                        <div style="text-align: center; margin: 25px 0;">
                            <img src="<?= base_url('uploads/' . $news['image']) ?>" alt="<?= $news['title'] ?>" 
                                 style="max-height: 400px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                            <p style="font-size: 14px; color: #64748b; margin-top: 10px;">
                                <i class="fas fa-image"></i> Featured Image
                            </p>
                        </div>
                        <?php endif; ?>
                        
                        <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>
                    </div>
                    
                    <?php if($news['tags']): ?>
                    <div class="article-tags">
                        <?php 
                        $tags = explode(',', $news['tags']);
                        foreach($tags as $tag):
                        ?>
                        <span class="tag"><?= trim($tag) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Publish Form -->
                <div class="publish-form">
                    <h4 style="color: #334155; margin-bottom: 25px;">
                        <i class="fas fa-cogs"></i> Publication Settings
                    </h4>
                    
                    <form id="publishForm" action="<?= base_url('admin/news/publish/' . $news['id']) ?>" method="POST">
                        <div class="form-group">
                            <label class="form-label">Publication Date & Time</label>
                            <div class="date-time-picker">
                                <input type="datetime-local" 
                                       class="form-control" 
                                       name="publish_date" 
                                       value="<?= date('Y-m-d\TH:i') ?>"
                                       required>
                            </div>
                            <small style="color: #64748b; margin-top: 8px; display: block;">
                                <i class="fas fa-info-circle"></i> Select when this article should be published
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Featured Position</label>
                            <select class="form-select" name="featured_position">
                                <option value="normal">Normal Article</option>
                                <option value="featured">Featured (Top of page)</option>
                                <option value="breaking">Breaking News (Banner)</option>
                            </select>
                        </div>

                        <div class="publish-options">
                            <h5><i class="fas fa-bell"></i> Notifications</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="notify_subscribers" name="notify_subscribers" checked>
                                <label class="form-check-label" for="notify_subscribers">
                                    Notify email subscribers about this publication
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="social_media" name="social_media" checked>
                                <label class="form-check-label" for="social_media">
                                    Post to social media platforms
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="homepage_highlight" name="homepage_highlight" checked>
                                <label class="form-check-label" for="homepage_highlight">
                                    Highlight on website homepage
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Editor's Notes (Optional)</label>
                            <textarea class="form-control" 
                                      name="editor_notes" 
                                      rows="3" 
                                      placeholder="Add any notes or comments about this publication..."></textarea>
                        </div>

                        <div class="form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms_agreement" name="terms_agreement" required>
                                <label class="form-check-label" for="terms_agreement">
                                    I confirm that I have reviewed this article and it meets all publication guidelines
                                </label>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <a href="<?= base_url('admin/edit_news/' . $news['id']) ?>" class="btn btn-outline">
                                <i class="fas fa-edit"></i> Edit Article
                            </a>
                            <a href="<?= base_url('admin/news/show/' . $news['id']) ?>" class="btn btn-secondary">
                                <i class="fas fa-eye"></i> Preview
                            </a>
                            <button type="button" class="btn btn-success" id="publishBtn">
                                <i class="fas fa-paper-plane"></i> Publish Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="confirmation-modal" id="confirmationModal">
        <div class="modal-content">
            <h3 class="modal-title">
                <i class="fas fa-check-circle" style="color: #10b981;"></i> Confirm Publication
            </h3>
            <div class="modal-body">
                <p>Are you sure you want to publish this article?</p>
                <p><strong>"<?= $news['title'] ?>"</strong></p>
                <p style="font-size: 14px; color: #64748b; margin-top: 15px;">
                    <i class="fas fa-info-circle"></i> This will make the article publicly available to all readers.
                </p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" id="cancelPublish">
                    Cancel
                </button>
                <button type="submit" form="publishForm" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Confirm & Publish
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const publishBtn = document.getElementById('publishBtn');
            const cancelBtn = document.getElementById('cancelPublish');
            const confirmationModal = document.getElementById('confirmationModal');
            const publishForm = document.getElementById('publishForm');
            
            // Show confirmation modal
            publishBtn.addEventListener('click', function(e) {
                e.preventDefault();
                confirmationModal.style.display = 'flex';
            });
            
            // Hide confirmation modal
            cancelBtn.addEventListener('click', function() {
                confirmationModal.style.display = 'none';
            });
            
            // Close modal when clicking outside
            confirmationModal.addEventListener('click', function(e) {
                if (e.target === confirmationModal) {
                    confirmationModal.style.display = 'none';
                }
            });
            
            // Form submission with loading state
            publishForm.addEventListener('submit', function(e) {
                const submitBtn = publishForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publishing...';
                submitBtn.disabled = true;
                
                // Simulate API call (remove this in production)
                setTimeout(() => {
                    // In production, remove this timeout and let the form submit normally
                    console.log('Form submitted');
                }, 2000);
            });
            
            // Set default publish time to now
            const now = new Date();
            const timezoneOffset = now.getTimezoneOffset() * 60000;
            const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
            document.querySelector('input[name="publish_date"]').value = localISOTime;
            
            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl/Cmd + Enter to publish
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                    e.preventDefault();
                    publishBtn.click();
                }
                
                // Escape to cancel
                if (e.key === 'Escape') {
                    confirmationModal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>