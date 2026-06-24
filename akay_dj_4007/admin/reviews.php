<?php
require_once 'auth.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $client_name = trim($_POST['client_name'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $review = trim($_POST['review'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $stmt=$pdo->prepare("INSERT INTO reviews (client_name, rating, review, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$client_name, $rating, $review, $status]);
    $message='Saved successfully.';
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $stmt=$pdo->prepare('DELETE FROM reviews WHERE id=?'); $stmt->execute([$id]); header('Location: reviews.php'); exit; }
$rows=$pdo->query('SELECT * FROM reviews ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Customer Reviews</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="layout"><?php include 'sidebar.php'; ?><main class="main"><div class="top"><h1>Customer Reviews</h1></div><?php if($message): ?><div class="notice"><?=clean($message)?></div><?php endif; ?><div class="card"><h3>Add New</h3><form method="POST"><input class="input" type="text" name="client_name" placeholder="Client Name" required>
<input class="input" type="number" name="rating" placeholder="Rating 1-5" required>
<textarea class="input" name="review" placeholder="Review"></textarea>
<select class="input" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select><button class="btn primary" type="submit">Save</button></form></div><br><div class="card"><h3>All Records</h3><table><tr><th>Client Name</th><th>Rating</th><th>Status</th><th>Action</th></tr><?php foreach($rows as $row): ?><tr><td><?= clean($row['client_name'] ?? '') ?></td><td><?= clean($row['rating'] ?? '') ?></td><td><?= clean($row['status'] ?? '') ?></td><td><a class="btn danger" href="reviews.php?delete=<?=$row['id']?>" onclick="return confirm('Delete this record?')">Delete</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="6">No records found.</td></tr><?php endif; ?></table></div></main></div></body></html>
