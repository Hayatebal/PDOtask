<?php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

// CHECK IF EDIT MODE
$editUser = null;

if (isset($_GET['edit'])) {
    $users_id = (int) $_GET['edit'];
    if (!isset($pdo)) require 'config.php';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
    $stmt->execute([$users_id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Simple PDO CRUD - Khaki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root{
            --khaki-50: #fbf8e6;
            --khaki-100: #f6f0c9;
            --khaki-200: #f0e6a8;
            --khaki-300: #e6db6d;
            --khaki-400: #d8c94a;
            --khaki-500: #b59f3b;
            --muted: #6b6b6b;
        }

        body{
            background: linear-gradient(180deg, var(--khaki-50), #ffffff);
            color: #222;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        /* Card headers with khaki accent */
        .card .card-header {
            background: linear-gradient(90deg, rgba(181,159,59,0.12), rgba(230,219,109,0.06));
        }

        /* Left form card uses a stronger khaki */
        .form-card {
            background: linear-gradient(180deg, rgba(240,230,140,0.16), rgba(240,230,140,0.04));
        }

        .form-card .card-body {
            background: rgba(255,255,255,0.6);
        }

        /* Buttons */
        .btn-khaki {
            background: var(--khaki-500);
            border-color: rgba(0,0,0,0.06);
            color: #fff;
        }
        .btn-khaki:hover {
            background: var(--khaki-400);
            color: #fff;
        }
        .btn-outline-khaki {
            background: transparent;
            color: var(--khaki-500);
            border: 1px solid rgba(181,159,59,0.16);
        }
        .btn-outline-khaki:hover {
            background: rgba(181,159,59,0.06);
        }

        /* Table styles */
        .table-hover tbody tr:hover {
            background: rgba(230,219,109,0.06);
        }
        .table thead th {
            background: linear-gradient(180deg, rgba(245,240,200,0.8), rgba(240,230,140,0.5));
            color: #2b2b2b;
            border-bottom: 1px solid rgba(0,0,0,0.04);
        }

        .badge-khaki {
            background: linear-gradient(180deg, var(--khaki-300), var(--khaki-500));
            color: #fff;
            font-weight:600;
        }

        .text-khaki {
            color: var(--khaki-500) !important;
        }

        .muted { color: var(--muted); }

        /* Responsive tweaks */
        @media (max-width: 991px) {
            .card { margin-bottom: 12px; }
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card form-card h-100">
                <div class="card-header bg-white pb-0 border-0">
                    <h4 class="mb-0 <?= $editUser ? 'text-khaki' : 'text-khaki' ?>">
                        <i class="bi <?= $editUser ? 'bi-pencil-square' : 'bi-person-plus-fill' ?>"></i>
                        <?= $editUser ? 'Update User' : 'Add New User' ?>
                    </h4>
                    <small class="muted"><?= $editUser ? 'Edit existing user' : 'Create a new user and order' ?></small>
                </div>
                <hr class="my-2">
                <div class="card-body">
                    <form method="POST">
                        <?php if (!empty($editUser)): ?>
                            <input type="hidden" name="users_id" value="<?= htmlspecialchars($editUser['users_id']) ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="John Doe" value="<?= !empty($editUser) ? htmlspecialchars($editUser['name']) : '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="john@example.com" value="<?= !empty($editUser) ? htmlspecialchars($editUser['email']) : '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Product</label>
                            <input type="text" class="form-control" name="product" placeholder="e.g. Premium Plan" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" step="0.01" name="amount" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <?php if (!empty($editUser)): ?>
                                <button type="submit" name="update" class="btn btn-khaki">
                                    <i class="bi bi-save"></i> Save Changes
                                </button>
                                <a href="landing.php" class="btn btn-outline-khaki">Cancel</a>
                            <?php else: ?>
                                <button type="submit" name="add" class="btn btn-khaki">
                                    <i class="bi bi-plus-circle"></i> Add User
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header bg-white pb-0 border-0 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-people-fill text-muted"></i> <span class="text-khaki">User List</span></h4>
                    <small class="muted">Manage users and orders</small>
                </div>
                <hr class="my-2">
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width:90px;">ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th class="text-center" style="width:170px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><span class="badge badge-khaki">#<?= htmlspecialchars($user['users_id']) ?></span></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($user['name']) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($user['email']) ?></a></td>
                                        <td class="text-center">
                                            <a href="?edit=<?= $user['users_id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <a href="?delete=<?= $user['users_id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($user['name']) ?>?');">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No users found. Add one to get started!</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>