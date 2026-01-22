<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Reporter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h3>Reporter Details</h3>
    <hr>

    <table class="table table-bordered">
        <tr><th>Name</th><td><?php echo $reporter['name']; ?></td></tr>
        <tr><th>Email</th><td><?php echo $reporter['email']; ?></td></tr>
        <tr><th>Phone</th><td><?php echo $reporter['phone']; ?></td></tr>
        <tr><th>Location</th><td><?php echo $reporter['city'].', '.$reporter['state']; ?></td></tr>
        <tr><th>Status</th>
            <td>
                <?php echo $reporter['status'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'; ?>
            </td>
        </tr>
    </table>

    <h5 class="mt-4">Articles</h5>
    <ul class="list-group">
        <?php if($articles): foreach($articles as $a): ?>
            <li class="list-group-item"><?php echo $a['title']; ?></li>
        <?php endforeach; else: ?>
            <li class="list-group-item text-muted">No articles</li>
        <?php endif; ?>
    </ul>

    <a href="<?php echo base_url('reporter'); ?>" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
