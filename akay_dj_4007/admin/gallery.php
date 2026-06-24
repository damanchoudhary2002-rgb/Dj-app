<?php
require_once 'auth.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=trim($_POST['title']??''); $status=$_POST['status']??'active'; $imagePath=trim($_POST['image_url']??'');
    if(!empty($_FILES['image']['name'])){
        $dir='../uploads/gallery/'; if(!is_dir($dir)){mkdir($dir,0777,true);} $ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp','gif'])){ $name=time().'_'.uniqid().'.'.$ext; if(move_uploaded_file($_FILES['image']['tmp_name'],$dir.$name)){ $imagePath='uploads/gallery/'.$name; } } else { $message='Only JPG, PNG, WEBP or GIF allowed.'; }
    }
    if(!$message){ if($imagePath){ $stmt=$pdo->prepare('INSERT INTO gallery(title,image,status) VALUES(?,?,?)'); $stmt->execute([$title,$imagePath,$status]); $message='Photo added successfully.'; } else {$message='Please upload image or add image URL.';} }
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $stmt=$pdo->prepare('SELECT image FROM gallery WHERE id=?'); $stmt->execute([$id]); $p=$stmt->fetch(PDO::FETCH_ASSOC); if($p && strpos($p['image'],'uploads/gallery/')===0 && file_exists('../'.$p['image'])) unlink('../'.$p['image']); $pdo->prepare('DELETE FROM gallery WHERE id=?')->execute([$id]); header('Location: gallery.php'); exit; }
$photos=$pdo->query('SELECT * FROM gallery ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gallery</title><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="layout"><?php include 'sidebar.php'; ?><main class="main"><div class="top"><h1>Gallery Photos</h1></div><?php if($message): ?><div class="notice"><?=clean($message)?></div><?php endif; ?><div class="card"><h3>Add Photo</h3><form method="POST" enctype="multipart/form-data"><input class="input" name="title" placeholder="Photo Title"><label>Upload Image</label><input class="input" type="file" name="image" accept="image/*"><label>Or Image URL</label><input class="input" name="image_url" placeholder="https://example.com/image.jpg"><select class="input" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select><button class="btn primary">Add Photo</button></form></div><br><div class="card"><h3>All Photos</h3><table><tr><th>Image</th><th>Title</th><th>Status</th><th>Action</th></tr><?php foreach($photos as $p): ?><tr><td><img class="thumb" src="../<?=clean($p['image'])?>"></td><td><?=clean($p['title'])?></td><td><?=clean($p['status'])?></td><td><a class="btn danger" href="gallery.php?delete=<?=$p['id']?>" onclick="return confirm('Delete this photo?')">Delete</a></td></tr><?php endforeach; ?><?php if(!$photos): ?><tr><td colspan="4">No photos added.</td></tr><?php endif; ?></table></div></main></div></body></html>
