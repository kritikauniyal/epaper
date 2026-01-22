<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Account Information</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h4><?php echo $user['name']; ?></h4>
                <p class="text-muted"><?php echo ucfirst($user['role']); ?></p>
                <hr>
                <p><i class="fas fa-envelope"></i> <?php echo $user['email']; ?></p>
                <?php if(isset($reporter['mobile']) && $reporter['mobile']): ?>
                <p><i class="fas fa-phone"></i> <?php echo $reporter['mobile']; ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Quick Stats</h5>
            </div>
            <div class="card-body">
                <?php 
                $stats = $this->db->query("
                    SELECT 
                        (SELECT COUNT(*) FROM news WHERE created_by = ".$user['id'].") as total,
                        (SELECT COUNT(*) FROM news WHERE created_by = ".$user['id']." AND status = 'pending') as pending,
                        (SELECT COUNT(*) FROM news WHERE created_by = ".$user['id']." AND status = 'approved') as approved
                ")->row();
                ?>
                <p><strong>Total News:</strong> <?php echo $stats->total; ?></p>
                <p><strong>Pending:</strong> <?php echo $stats->pending; ?></p>
                <p><strong>Approved:</strong> <?php echo $stats->approved; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <h6 class="mb-3 border-bottom pb-2">Personal Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $user['name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="mobile" class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" id="mobile" name="mobile" value="<?php echo isset($reporter['mobile']) ? $reporter['mobile'] : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="designation" class="form-label">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="<?php echo isset($reporter['designation']) ? $reporter['designation'] : ''; ?>">
                        </div>
                    </div>
                    
                    <h6 class="mb-3 border-bottom pb-2 mt-4">Location Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" class="form-control" id="state" name="state" value="<?php echo isset($reporter['state']) ? $reporter['state'] : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="<?php echo isset($reporter['city']) ? $reporter['city'] : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?php echo isset($reporter['address']) ? $reporter['address'] : ''; ?></textarea>
                    </div>
                    
                    <h6 class="mb-3 border-bottom pb-2 mt-4">Change Password</h6>
                    <div class="alert alert-info">
                        <small>Leave password fields empty if you don't want to change password</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo base_url('reporter'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Password match validation
    document.querySelector('form').addEventListener('submit', function(e) {
        var password = document.getElementById('password').value;
        var confirmPassword = document.getElementById('confirm_password').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
        
        return true;
    });
</script>