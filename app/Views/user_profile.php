<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Picture & Paging</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f9f9f9; }
        .container { max-width: 600px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .error { color: red; } .success { color: green; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        img { max-width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        .form-group { margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Hands-On Activity: Profile & Paging</h2>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <p class="success"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="error"><?= implode('', session()->getFlashdata('errors')) ?></div>
    <?php endif; ?>

    <!-- 1. Create Upload Form (CHOOSE FILE & UPLOAD PICTURE ARE HERE) -->
    <form action="<?= base_url('user/upload') ?>" method="post" enctype="multipart/form-data" style="background: #f0f4f8; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
        <?= csrf_field() ?>
        <div class="form-group">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Choose Profile Picture:</label>
            <input type="file" name="avatar" required>
        </div>
        <button type="submit" style="background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer;">Upload Picture</button>
    </form>

    <hr>

    <h3>User Directory</h3>

    <!-- Optional Search Filtering -->
    <form action="<?= base_url('user') ?>" method="get" style="margin-bottom: 15px; display: flex; gap: 10px;">
        <input type="text" name="search" value="<?= esc($keyword ?? '') ?>" placeholder="Search by name...">
        <button type="submit">Search</button>
        <?php if (!empty($keyword)): ?>
            <a href="<?= base_url('user') ?>" style="padding: 5px 10px; background: #eee; text-decoration: none; border-radius: 3px; color: #333; font-size: 13px;">Clear</a>
        <?php endif; ?>
    </form>

    <!-- 3. Paginate User List Display -->
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Avatar</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= esc($user['name']) ?></td>
                        <td>
                            <!-- Handles check for images sitting inside the public/uploads folder -->
                            <img src="<?= base_url($user['avatar']) ?>" alt="Avatar">
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2">No profiles uploaded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- CodeIgniter Pagination Links -->
    <div style="margin-top: 15px;">
        <?= $pager->links() ?>
    </div>
</div>

</body>
</html>