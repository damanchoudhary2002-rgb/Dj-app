<?php
require_once 'auth.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $stmt=$pdo->prepare("INSERT INTO led_packages (title, price, description, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $price, $description, $status]);
    $message='Saved successfully.';
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $stmt=$pdo->prepare('DELETE FROM led_packages WHERE id=?'); $stmt->execute([$id]); header('Location: led_packages.php'); exit; }
$rows=$pdo->query('SELECT * FROM led_packages ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>LED Wall Packages</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="layout"><?php include 'sidebar.php'; ?><main class="main"><div class="top"><h1>LED Wall Packages</h1></div><?php if($message): ?><div class="notice"><?=clean($message)?></div><?php endif; ?><div class="card"><h3>Add New</h3><form method="POST"><input class="input" type="text" name="title" placeholder="Package Title" required>
<input class="input" type="text" name="price" placeholder="Price" required>
<textarea class="input" name="description" placeholder="Description"></textarea>
<select class="input" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select><button class="btn primary" type="submit">Save</button></form></div><br><div class="card"><h3>All Records</h3><table><tr><th>Title</th><th>Price</th><th>Status</th><th>Action</th></tr><?php foreach($rows as $row): ?><tr><td><?= clean($row['title'] ?? '') ?></td><td><?= clean($row['price'] ?? '') ?></td><td><?= clean($row['status'] ?? '') ?></td><td><a class="btn danger" href="led_packages.php?delete=<?=$row['id']?>" onclick="return confirm('Delete this record?')">Delete</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="6">No records found.</td></tr><?php endif; ?></table></div></main></div></body></html>
