


<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>My News Articles</h5>
        <a href="<?php echo base_url('reporter/add_news'); ?>" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New
        </a>
    </div>
    <div class="card-body">
        
        <?php  if(empty($news)): ?>
            <div class="text-center py-5">
                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No news articles found</h5>
                <p>Start by adding your first news article</p>
                <a href="<?php echo base_url('reporter/add_news'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First News
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">#</th>
                <th>Title</th>
                <th>Reporter Name</th>
                <th>Category</th>
                <th>Content</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $counter = 1; ?>
            <?php foreach($news as $item): ?>
            <tr>
                <td><?php echo $counter++; ?></td>
                <td>
                    <strong><?php echo substr($item['title'], 0, 50); ?><?php echo strlen($item['title']) > 50 ? '...' : ''; ?></strong>
                    <?php if($item['image']): ?>
                    <br><small><i class="fas fa-image text-primary"></i> Has Image</small>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if(!empty($item['reporter'])): ?>
                    <span class="text-primary">
                        <i class="fas fa-user me-1"></i>
                        <?php echo $item['reporter']; ?>
                    </span>
                    <?php else: ?>
                    <span class="text-muted">Not specified</span>
                    <?php endif; ?>
                </td>
                <td><span class="badge bg-secondary"><?php echo $item['category']; ?></span></td>
                <td>
                    <?php if($item['content']): ?>
                    <small class="text-muted"><?php echo substr(strip_tags($item['content']), 0, 100); ?><?php echo strlen(strip_tags($item['content'])) > 100 ? '...' : ''; ?></small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?php echo ($item['status'] == 'approved') ? 'success' : (($item['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                        <?php echo ucfirst($item['status']); ?>
                    </span>
                </td>
                <td>
                    <?php echo date('d M Y', strtotime($item['created_at'])); ?>
                    <br>
                    <small class="text-muted"><?php echo date('h:i A', strtotime($item['created_at'])); ?></small>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <!-- Edit Button -->
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $item['id']; ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <!-- View Button -->
                        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $item['id']; ?>">
                            <i class="fas fa-eye"></i>
                        </button>
                        
                        <!-- Delete Button -->
                        <?php if($item['status'] == 'pending'): ?>
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $item['id']; ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    
                    <!-- EDIT MODAL -->
                    <div class="modal fade" id="editModal<?php echo $item['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="<?php echo base_url('reporter/update_news/'.$item['id']); ?>" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit News: <?php echo $item['title']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="title<?php echo $item['id']; ?>" class="form-label">Title *</label>
                                                    <input type="text" class="form-control" id="title<?php echo $item['id']; ?>" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="category<?php echo $item['id']; ?>" class="form-label">Category *</label>
                                                    <select class="form-control" id="category<?php echo $item['id']; ?>" name="category" required>
                                                        <option value="">Select Category</option>
                                                        <option value="National" <?php echo ($item['category'] == 'National') ? 'selected' : ''; ?>>National</option>
                                                        <option value="International" <?php echo ($item['category'] == 'International') ? 'selected' : ''; ?>>International</option>
                                                        <option value="Politics" <?php echo ($item['category'] == 'Politics') ? 'selected' : ''; ?>>Politics</option>
                                                        <option value="Business" <?php echo ($item['category'] == 'Business') ? 'selected' : ''; ?>>Business</option>
                                                        <option value="Sports" <?php echo ($item['category'] == 'Sports') ? 'selected' : ''; ?>>Sports</option>
                                                        <option value="Entertainment" <?php echo ($item['category'] == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                                                        <option value="Technology" <?php echo ($item['category'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                                                        <option value="Health" <?php echo ($item['category'] == 'Health') ? 'selected' : ''; ?>>Health</option>
                                                        <option value="Education" <?php echo ($item['category'] == 'Education') ? 'selected' : ''; ?>>Education</option>
                                                        <option value="Lifestyle" <?php echo ($item['category'] == 'Lifestyle') ? 'selected' : ''; ?>>Lifestyle</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="reporter<?php echo $item['id']; ?>" class="form-label">Reporter Name</label>
                                                    <input type="text" class="form-control" id="reporter<?php echo $item['id']; ?>" name="reporter" value="<?php echo htmlspecialchars($item['reporter']); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="state<?php echo $item['id']; ?>" class="form-label">State</label>
                                                    <select class="form-control" id="state<?php echo $item['id']; ?>" name="state">
                                                        <option value="">Select State</option>
                                                        <option value="MH" <?php echo ($item['state'] == 'MH') ? 'selected' : ''; ?>>Maharashtra</option>
                                                        <option value="DL" <?php echo ($item['state'] == 'DL') ? 'selected' : ''; ?>>Delhi</option>
                                                        <option value="TN" <?php echo ($item['state'] == 'TN') ? 'selected' : ''; ?>>Tamil Nadu</option>
                                                        <option value="KA" <?php echo ($item['state'] == 'KA') ? 'selected' : ''; ?>>Karnataka</option>
                                                        <option value="UP" <?php echo ($item['state'] == 'UP') ? 'selected' : ''; ?>>Uttar Pradesh</option>
                                                        <option value="GJ" <?php echo ($item['state'] == 'GJ') ? 'selected' : ''; ?>>Gujarat</option>
                                                        <option value="RJ" <?php echo ($item['state'] == 'RJ') ? 'selected' : ''; ?>>Rajasthan</option>
                                                        <option value="WB" <?php echo ($item['state'] == 'WB') ? 'selected' : ''; ?>>West Bengal</option>
                                                        <option value="PB" <?php echo ($item['state'] == 'PB') ? 'selected' : ''; ?>>Punjab</option>
                                                        <option value="AP" <?php echo ($item['state'] == 'AP') ? 'selected' : ''; ?>>Andhra Pradesh</option>
                                                        <option value="TS" <?php echo ($item['state'] == 'TS') ? 'selected' : ''; ?>>Telangana</option>
                                                        <option value="KL" <?php echo ($item['state'] == 'KL') ? 'selected' : ''; ?>>Kerala</option>
                                                        <option value="MP" <?php echo ($item['state'] == 'MP') ? 'selected' : ''; ?>>Madhya Pradesh</option>
                                                        <option value="HR" <?php echo ($item['state'] == 'HR') ? 'selected' : ''; ?>>Haryana</option>
                                                        <option value="BR" <?php echo ($item['state'] == 'BR') ? 'selected' : ''; ?>>Bihar</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="city<?php echo $item['id']; ?>" class="form-label">City</label>
                                                    <input type="text" class="form-control" id="city<?php echo $item['id']; ?>" name="city" value="<?php echo htmlspecialchars($item['city']); ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="status<?php echo $item['id']; ?>" class="form-label">Status</label>
                                                    <select class="form-control" id="status<?php echo $item['id']; ?>" name="status">
                                                        <option value="pending" <?php echo ($item['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="approved" <?php echo ($item['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                                        <option value="rejected" <?php echo ($item['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="content<?php echo $item['id']; ?>" class="form-label">Content *</label>
                                            <textarea class="form-control" id="content<?php echo $item['id']; ?>" name="content" rows="8" required><?php echo htmlspecialchars($item['content']); ?></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="image<?php echo $item['id']; ?>" class="form-label">Feature Image</label>
                                            <?php if($item['image']): ?>
                                            <div class="mb-2">
                                                <img src="<?php echo base_url($item['image']); ?>" class="img-thumbnail" style="max-height: 150px;" alt="Current Image">
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage<?php echo $item['id']; ?>">
                                                    <label class="form-check-label" for="removeImage<?php echo $item['id']; ?>">
                                                        Remove current image
                                                    </label>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <input type="file" class="form-control" id="image<?php echo $item['id']; ?>" name="image" accept="image/*">
                                            <small class="text-muted">Leave empty to keep current image. Max size: 2MB. Allowed: jpg, jpeg, png, gif</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update News</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- VIEW MODAL -->
                    <div class="modal fade" id="viewModal<?php echo $item['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">View News: <?php echo $item['title']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <?php if($item['image']): ?>
                                            <img src="<?php echo base_url($item['image']); ?>" class="img-fluid rounded mb-3" alt="<?php echo $item['title']; ?>">
                                            <?php endif; ?>
                                            
                                            <h4 class="mb-3"><?php echo $item['title']; ?></h4>
                                            
                                            <div class="news-content mb-4">
                                                <?php echo $item['content']; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="mb-0">News Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <table class="table table-sm">
                                                        <tr>
                                                            <th>ID:</th>
                                                            <td>#<?php echo $item['id']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Category:</th>
                                                            <td><span class="badge bg-secondary"><?php echo $item['category']; ?></span></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Reporter:</th>
                                                            <td><?php echo !empty($item['reporter']) ? $item['reporter'] : 'Not specified'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Location:</th>
                                                            <td>
                                                                <?php echo !empty($item['state']) ? $item['state'] : ''; ?>
                                                                <?php echo (!empty($item['state']) && !empty($item['city'])) ? ', ' : ''; ?>
                                                                <?php echo !empty($item['city']) ? $item['city'] : ''; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Page:</th>
                                                            <td><?php echo !empty($item['page_number']) ? 'Page ' . $item['page_number'] : 'Not assigned'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Field:</th>
                                                            <td><?php echo !empty($item['field_id']) ? 'Field ' . $item['field_id'] : 'Not assigned'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status:</th>
                                                            <td>
                                                                <span class="badge bg-<?php echo ($item['status'] == 'approved') ? 'success' : (($item['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                                                                    <?php echo ucfirst($item['status']); ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Created:</th>
                                                            <td><?php echo date('d M Y, h:i A', strtotime($item['created_at'])); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th>Approved:</th>
                                                            <td>
                                                                <?php if(!empty($item['approved_at'])): ?>
                                                                <?php echo date('d M Y, h:i A', strtotime($item['approved_at'])); ?>
                                                                <?php else: ?>
                                                                <span class="text-muted">Not approved yet</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Content Length:</th>
                                                            <td><?php echo strlen(strip_tags($item['content'])); ?> characters</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Has Image:</th>
                                                            <td>
                                                                <?php if($item['image']): ?>
                                                                <span class="text-success">Yes</span>
                                                                <?php else: ?>
                                                                <span class="text-muted">No</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Created By:</th>
                                                            <td>User ID: <?php echo $item['created_by']; ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <a href="#editModal<?php echo $item['id']; ?>" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $item['id']; ?>" data-bs-dismiss="modal">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- DELETE MODAL -->
                    <div class="modal fade" id="deleteModal<?php echo $item['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="<?php echo base_url('reporter/delete_news/'.$item['id']); ?>" method="post">
                                    <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                    
                                    <div class="modal-header">
                                        <h5 class="modal-title text-danger">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-3">
                                            <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                                            <h5>Are you sure you want to delete this news?</h5>
                                        </div>
                                        
                                        <div class="card">
                                            <div class="card-body">
                                                <h6 class="card-title">News Details</h6>
                                                <p><strong>Title:</strong> <?php echo $item['title']; ?></p>
                                                <p><strong>Category:</strong> <?php echo $item['category']; ?></p>
                                                <p><strong>Reporter:</strong> <?php echo !empty($item['reporter']) ? $item['reporter'] : 'Not specified'; ?></p>
                                                <p><strong>Created:</strong> <?php echo date('d M Y, h:i A', strtotime($item['created_at'])); ?></p>
                                                <p class="text-danger"><strong>Note:</strong> This action cannot be undone. All news data including images will be permanently deleted.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Delete Permanently</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add CSS for better modal display -->
<style>
    .modal-xl {
        max-width: 1200px;
    }
    .news-content img {
        max-width: 100%;
        height: auto;
    }
    .news-content p {
        margin-bottom: 1rem;
    }
    .news-content h1, 
    .news-content h2, 
    .news-content h3, 
    .news-content h4, 
    .news-content h5, 
    .news-content h6 {
        margin-top: 1.5rem;
        margin-bottom: 1rem;
    }
    .news-content ul, 
    .news-content ol {
        padding-left: 2rem;
        margin-bottom: 1rem;
    }
</style>
        <?php endif; ?>
    </div>
</div>