<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reject News | Epaper Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border: none;
            max-width: 800px;
            margin: 40px auto;
        }
        
        .card-header {
            background: linear-gradient(135deg, #dc3545, #fd7e14);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        
        .news-preview {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        
        .reason-option {
            margin-bottom: 10px;
            cursor: pointer;
        }
        
        .reason-option:hover {
            background-color: #f8f9fa;
        }
        
        .btn-custom {
            padding: 10px 25px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="fas fa-times-circle me-2"></i>Reject News Article
                </h3>
            </div>
            
            <div class="card-body">
                <!-- News Preview -->
                <div class="news-preview">
                    <h5><?php echo $news['title']; ?></h5>
                    <div class="text-muted mb-3">
                        <i class="fas fa-user me-1"></i>
                        <strong><?php echo $news['reporter_name']; ?></strong>
                        <span class="mx-2">•</span>
                        <i class="fas fa-calendar me-1"></i>
                        <?php echo date('d M Y', strtotime($news['created_at'])); ?>
                        <span class="mx-2">•</span>
                        <i class="fas fa-tag me-1"></i>
                        <?php echo $news['category']; ?>
                    </div>
                    <p class="mb-0">
                        <?php echo substr(strip_tags($news['content']), 0, 200); ?>...
                    </p>
                </div>
                
                <!-- Rejection Form -->
                <?php echo form_open('admin/reject_news_action/'.$news['id']); ?>
                <input type="hidden" name="return_url" value="<?php echo $return_url; ?>">
                
                <div class="mb-4">
                    <h5 class="mb-3">Select Rejection Reason</h5>
                    
                    <div class="mb-3">
                        <?php $reasons = [
                            'Poor quality content',
                            'Inaccurate information',
                            'Plagiarism detected',
                            'Not relevant to category',
                            'Inappropriate language',
                            'Missing important details',
                            'Needs better structure',
                            'Insufficient evidence',
                            'Duplicate content',
                            'Violates editorial guidelines'
                        ]; ?>
                        
                        <?php foreach($reasons as $reason): ?>
                        <div class="form-check reason-option">
                            <input class="form-check-input" type="radio" name="reason_option" 
                                   id="reason_<?php echo str_replace(' ', '_', $reason); ?>" 
                                   value="<?php echo $reason; ?>" required>
                            <label class="form-check-label" for="reason_<?php echo str_replace(' ', '_', $reason); ?>">
                                <?php echo $reason; ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="form-check reason-option">
                            <input class="form-check-input" type="radio" name="reason_option" 
                                   id="reason_other" value="other" required>
                            <label class="form-check-label" for="reason_other">
                                Other (specify below)
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Custom Reason (Required if "Other" selected)</label>
                        <textarea class="form-control" name="custom_reason" rows="4" 
                                  placeholder="Provide detailed reason for rejection..."></textarea>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="<?php echo $return_url; ?>" class="btn btn-outline-secondary btn-custom">
                        <i class="fas fa-arrow-left me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-danger btn-custom">
                        <i class="fas fa-times me-2"></i>Confirm Rejection
                    </button>
                </div>
                
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const customReasonTextarea = document.querySelector('textarea[name="custom_reason"]');
            const otherRadio = document.getElementById('reason_other');
            
            // When custom reason textarea is focused, select "other" radio
            customReasonTextarea.addEventListener('focus', function() {
                otherRadio.checked = true;
            });
            
            // Validate form before submission
            document.querySelector('form').addEventListener('submit', function(e) {
                const selectedReason = document.querySelector('input[name="reason_option"]:checked');
                const customReason = customReasonTextarea.value;
                
                if(!selectedReason) {
                    e.preventDefault();
                    alert('Please select a rejection reason.');
                    return;
                }
                
                if(selectedReason.value === 'other' && !customReason.trim()) {
                    e.preventDefault();
                    alert('Please provide a custom rejection reason.');
                    return;
                }
            });
        });
    </script>
</body>
</html>