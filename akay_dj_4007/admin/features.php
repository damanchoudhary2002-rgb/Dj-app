<?php require_once 'auth.php';
$edit=null;
if(isset($_GET['delete'])){$pdo->prepare('DELETE FROM features WHERE id=?')->execute([(int)$_GET['delete']]);flash('msg','Feature deleted');header('Location: features.php');exit;}
if(isset($_GET['edit'])){$s=$pdo->prepare('SELECT * FROM features WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch(PDO::FETCH_ASSOC);} 
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!empty($_POST['id'])){$pdo->prepare('UPDATE features SET title=?,description=? WHERE id=?')->execute([clean($_POST['title']),clean($_POST['description']),(int)$_POST['id']]);flash('msg','Feature updated');}
    else{$pdo->prepare('INSERT INTO features(title,description) VALUES(?,?)')->execute([clean($_POST['title']),clean($_POST['description'])]);flash('msg','Feature added');}
    header('Location: features.php');exit;
}
$rows=$pdo->query('SELECT * FROM features ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Features</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="layout"><?php include 'sidebar.php'; ?><main class="main"><h1>Manage Frontend Features</h1><?php if($m=flash('msg')): ?><div class="notice"><?=$m?></div><?php endif; ?><form class="card" method="POST"><input type="hidden" name="id" value="<?=$edit['id']??''?>"><input class="input" name="title" placeholder="Feature / Service Title" value="<?=clean($edit['title']??'')?>" required><textarea name="description" placeholder="Feature Description" required><?=clean($edit['description']??'')?></textarea><button class="btn primary">Save Feature</button></form><h2>All Features</h2><table><tr><th>Title</th><th>Description</th><th>Action</th></tr><?php foreach($rows as $r): ?><tr><td><?=clean($r['title'])?></td><td><?=clean($r['description'])?></td><td><a class="btn primary" href="?edit=<?=$r['id']?>">Edit</a> <a class="btn danger" onclick="return confirm('Delete?')" href="?delete=<?=$r['id']?>">Delete</a></td></tr><?php endforeach; ?></table></main></div></body></html>
