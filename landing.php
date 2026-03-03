<?php
// index.php
require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';

// CHECK IF EDIT MODE
$editUser = null;
if (!empty($_GET['edit'])) {
    $users_id = (int) $_GET['edit'];
    // Ensure $pdo exists (select.php should create $users)
    if (!isset($pdo)) require 'config.php';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
    $stmt->execute([$users_id]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Simple PDO CRUD - Khaki UI</title>
<style>
    :root{
        --khaki:#f0e68c;
        --khaki-dark:#e6db6d;
        --muted:#6b6b6b;
        --card-bg:#fffaf0;
        --accent:#b59f3b;
        --shadow: 0 6px 18px rgba(0,0,0,0.08);
        --radius:10px;
        --max-width:1100px;
    }
    *{box-sizing:border-box}
    body{
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        background: linear-gradient(180deg, #fbf9e6 0%, #fffef8 100%);
        color:#222;
        margin:0;
        padding:24px;
        display:flex;
        justify-content:center;
    }
    .container{
        width:100%;
        max-width:var(--max-width);
        background: linear-gradient(180deg, var(--card-bg), #fff);
        border-radius:var(--radius);
        box-shadow:var(--shadow);
        padding:20px;
        border:1px solid rgba(0,0,0,0.03);
    }
    header{
        display:flex;
        align-items:center;
        gap:16px;
        margin-bottom:12px;
    }
    .logo{
        width:56px; height:56px;
        background:var(--khaki);
        border-radius:10px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:700;
        color:#444;
        box-shadow: inset 0 -4px 0 rgba(0,0,0,0.03);
        border:1px solid rgba(0,0,0,0.04);
    }
    h1{font-size:1.25rem; margin:0}
    p.lead{margin:4px 0 0; color:var(--muted); font-size:0.95rem}

    .grid{
        display:grid;
        grid-template-columns: 360px 1fr;
        gap:20px;
        margin-top:18px;
    }
    @media (max-width:880px){
        .grid{ grid-template-columns: 1fr; }
    }

    .card{
        background: linear-gradient(180deg, var(--khaki) 0%, var(--khaki-dark) 100%);
        padding:14px;
        border-radius:10px;
        box-shadow:var(--shadow);
        color:#222;
    }
    .card.light{
        background: #ffffff;
    }
    .form-row{ margin-bottom:10px; }
    label{ display:block; font-weight:600; margin-bottom:6px; font-size:0.95rem; }
    input[type="text"],
    input[type="email"],
    input[type="number"]{
        width:100%;
        padding:8px 10px;
        border-radius:8px;
        border:1px solid rgba(0,0,0,0.08);
        font-size:0.95rem;
        background:rgba(255,255,255,0.9);
    }
    .btn{
        display:inline-block;
        padding:10px 14px;
        border-radius:8px;
        border:none;
        cursor:pointer;
        font-weight:600;
    }
    .btn-primary{
        background:var(--accent);
        color:#fff;
        box-shadow: 0 6px 12px rgba(181,159,59,0.18);
    }
    .btn-outline{
        background:transparent;
        border:1px solid rgba(0,0,0,0.06);
        color:#333;
    }

    .table-card{
        background:#fff;
        padding:12px;
        border-radius:10px;
        box-shadow:var(--shadow);
    }
    table{
        width:100%;
        border-collapse:collapse;
        font-size:0.95rem;
    }
    thead th{
        text-align:left;
        padding:10px 8px;
        background:linear-gradient(180deg,#fbf8df,#f7f3d0);
        border-bottom:1px solid rgba(0,0,0,0.04);
    }
    tbody td{
        padding:10px 8px;
        border-bottom:1px solid rgba(0,0,0,0.04);
    }
    tbody tr:hover{ background: linear-gradient(90deg, rgba(240,230,140,0.06), rgba(255,255,255,0)); }

    .actions a{
        margin-right:8px;
        text-decoration:none;
        color:#2b2b2b;
        font-weight:600;
        padding:6px 8px;
        border-radius:6px;
    }
    .edit{ background: rgba(40, 116, 240, 0.06); border:1px solid rgba(40,116,240,0.08); color:#2874f0; }
    .del{ background: rgba(220,20,60,0.06); border:1px solid rgba(220,20,60,0.08); color:#dc143c; }

    .muted{ color:var(--muted); font-size:0.9rem; }

    footer{ margin-top:14px; color:var(--muted); font-size:0.9rem; text-align:center; }
</style>
</head>
<body>
<div class="container">
    <header>
        <div class="logo">K</div>
        <div>
            <h1>Simple PDO CRUD</h1>
            <p class="lead">A small khaki-themed management panel</p>
        </div>
    </header>

    <div class="grid">
        <!-- Left: Form -->
        <div class="card">
            <h3 style="margin-top:0; margin-bottom:8px; font-size:1.05rem;">
                <?= !empty($editUser) ? 'Update User' : 'Add User' ?>
            </h3>
            <p class="muted"><?= !empty($editUser) ? 'Edit details and save changes.' : 'Add a new user and an order.' ?></p>

            <form method="POST" style="margin-top:12px;">
                <?php if (!empty($editUser)): ?>
                    <input type="hidden" name="users_id" value="<?= htmlspecialchars($editUser['users_id']) ?>">
                <?php endif; ?>

                <div class="form-row">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= !empty($editUser) ? htmlspecialchars($editUser['name']) : '' ?>" required>
                </div>

                <div class="form-row">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= !empty($editUser) ? htmlspecialchars($editUser['email']) : '' ?>" required>
                </div>

                <div class="form-row">
                    <label>Product</label>
                    <input type="text" name="product" placeholder="Product" required>
                </div>

                <div class="form-row">
                    <label>Amount</label>
                    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
                </div>

                <div style="margin-top:12px;">
                    <?php if (!empty($editUser)): ?>
                        <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
                        <a href="index.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add" class="btn btn-primary">Add User</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Right: Table -->
        <div>
            <div class="table-card">
                <h3 style="margin-top:0;">User List</h3>
                <p class="muted" style="margin-top:4px; margin-bottom:8px;">Click Edit to modify a user or Delete to remove them.</p>

                <div style="overflow:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:80px;">ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th style="width:160px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>#<?= htmlspecialchars($user['users_id']) ?></td>
                                        <td><?= htmlspecialchars($user['name']) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($user['email']) ?>"><?= htmlspecialchars($user['email']) ?></a></td>
                                        <td class="actions">
                                            <a class="edit" href="?edit=<?= htmlspecialchars($user['users_id']) ?>">Edit</a>
                                            <a class="del" href="?delete=<?= htmlspecialchars($user['users_id']) ?>" onclick="return confirm('Delete <?= htmlspecialchars(addslashes($user['name'])) ?>?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; padding:18px;" class="muted">No users found. Add one to get started.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <footer>
                &copy; <?= date('Y') ?> Simple PDO CRUD — Khaki UI
            </footer>
        </div>
    </div>
</div>
</body>
</html>