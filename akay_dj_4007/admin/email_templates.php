<?php
require_once 'auth.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $stmt=$pdo->prepare("INSERT INTO email_templates (title, subject, body) VALUES (?, ?, ?)");
    $stmt->execute([$title, $subject, $body]);
    $message='Saved successfully.';
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $stmt=$pdo->prepare('DELETE FROM email_templates WHERE id=?'); $stmt->execute([$id]); header('Location: email_templates.php'); exit; }
$rows=$pdo->query('SELECT * FROM email_templates ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Email Templates</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="layout"><?php include 'sidebar.php'; ?><main class="main"><div class="top"><h1>Email Templates</h1></div><?php if($message): ?><div class="notice"><?=clean($message)?></div><?php endif; ?><div class="card"><h3>Add New</h3><form method="POST"><input class="input" type="text" name="title" placeholder="Template Title" required>
<input class="input" type="text" name="subject" placeholder="Email Subject" required>
<textarea class="input" name="body" placeholder="Email Body"></textarea><button class="btn primary" type="submit">Save</button></form></div><br><div class="card"><h3>All Records</h3><table><tr><th>Title</th><th>Subject</th><th>Action</th></tr><?php foreach($rows as $row): ?><tr><td><?= clean($row['title'] ?? '') ?></td><td><?= clean($row['subject'] ?? '') ?></td><td><a class="btn danger" href="email_templates.php?delete=<?=$row['id']?>" onclick="return confirm('Delete this record?')">Delete</a></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="6">No records found.</td></tr><?php endif; ?></table></div></main></div></body></html>
