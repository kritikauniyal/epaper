<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Reporter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h3>Edit Reporter</h3>
    <hr>

    <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

    <form method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Name *</label>
                <input type="text" name="name" value="<?php echo $reporter['name']; ?>" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo $reporter['mobile']; ?>" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>State</label>
                <input type="text" name="state" value="<?php echo $reporter['state']; ?>" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>City</label>
                <input type="text" name="city" value="<?php echo $reporter['city']; ?>" class="form-control">
            </div>

          

            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="1" <?php if($reporter['status']==1) echo 'selected'; ?>>Active</option>
                    <option value="0" <?php if($reporter['status']==0) echo 'selected'; ?>>Inactive</option>
                </select>
            </div>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="<?php echo base_url('reporter'); ?>" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
