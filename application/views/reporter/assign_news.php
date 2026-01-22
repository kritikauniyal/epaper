<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Assign News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h3>Assign News to Reporter</h3>
    <hr>

    <form method="post">
        <div class="mb-3">
            <label>Reporter</label>
            <select name="reporter_id" class="form-select" required>
                <option value="">Select Reporter</option>
                <?php foreach($reporters as $r): ?>
                    <option value="<?php echo $r['id']; ?>"
                        <?php if($selected_reporter==$r['id']) echo 'selected'; ?>>
                        <?php echo $r['name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>News Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>News Content</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>

        <button class="btn btn-success">Assign</button>
        <a href="<?php echo base_url('reporter'); ?>" class="btn btn-secondary">Back</a>
    </form>

</div>
</body>
</html>
