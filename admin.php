<?php require 'includes/init.php'; $msg='';
$first=!rows('SELECT id FROM admins LIMIT 1'); $a=post('action');
if($first && !in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1'])) die('Create the first admin from the server computer.');
if($a==='login'){ $u=post('username');$p=post('password');
 if($first){ if(strlen($u)>=3 && strlen($p)>=8){ q('INSERT INTO admins(username,password) VALUES(?,?)',$u,password_hash($p,PASSWORD_DEFAULT)); $msg='Admin created. Log in now.'; $first=false; } else $msg='Use 3+ characters for username and 8+ for password.'; }
 else { $x=rows('SELECT * FROM admins WHERE username=?',$u)[0]??null;
  if($x && password_verify($p,$x['password'])){ session_regenerate_id(true); $_SESSION['admin']=$x['id']; header('Location: admin.php'); exit; }
  $msg='Wrong username or password.'; } }
$in=!empty($_SESSION['admin']);
if($in && $a){ $id=(int)post('id');
 if($a==='logout'){ session_destroy(); header('Location: admin.php'); exit; }
 if($a==='status' && in_array(post('status'),['Received','In progress','Review','Completed'])) q('UPDATE requests SET status=? WHERE id=?',post('status'),$id);
 if($a==='delete') q('DELETE FROM projects WHERE id=?',$id);
 if($a==='save'){ $t=post('title');$c=post('category');$d=post('description');
  if($t===''||$c===''||$d===''||strlen($t)>100||strlen($c)>30) die('Invalid project data.');
  if($id) q('UPDATE projects SET title=?,category=?,description=? WHERE id=?',$t,$c,$d,$id); else q('INSERT INTO projects(title,category,description) VALUES(?,?,?)',$t,$c,$d); }
 header('Location: admin.php'); exit; }
top('Admin');
if(!$in): ?><h1><?=$first?'Create admin account':'Admin login'?></h1><p class="note"><?=e($msg?:'Staff only.')?></p>
<form method="post" class="card"><?=csrf()?><input type="hidden" name="action" value="login"><label>Username<input name="username" required minlength="3" maxlength="50"></label><label>Password<input type="password" name="password" required <?=$first?'minlength="8"':''?>></label><button class="btn"><?=$first?'Create account':'Log in'?></button></form>
<?php else: $edit=rows('SELECT * FROM projects WHERE id=?',(int)($_GET['edit']??0))[0]??null; ?>
<h1>Dashboard</h1><form method="post"><?=csrf()?><button class="btn alt" name="action" value="logout">Log out</button></form>
<h2>Requests</h2><div class="scroll"><table><tr><th>Client</th><th>Service</th><th>Details</th><th>Status</th></tr>
<?php foreach(rows('SELECT r.*,s.name service FROM requests r JOIN services s ON s.id=r.service_id ORDER BY r.id DESC') as $r){ echo '<tr><td>'.e($r['name']).'<br>'.e($r['email']).'<br>'.e($r['code']).'</td><td>'.e($r['service']).'</td><td>'.e($r['details']).'</td><td><form method="post">'.csrf().'<input type="hidden" name="action" value="status"><input type="hidden" name="id" value="'.(int)$r['id'].'"><select name="status">'; foreach(['Received','In progress','Review','Completed'] as $x) echo '<option'.($x===$r['status']?' selected':'').'>'.$x.'</option>'; echo '</select><button class="btn">Update</button></form></td></tr>'; } ?></table></div>
<h2><?=$edit?'Edit project':'Add project'?></h2><form method="post" class="card"><?=csrf()?><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>"><label>Title<input name="title" required maxlength="100" value="<?=e($edit['title']??'')?>"></label><label>Category<input name="category" required maxlength="30" value="<?=e($edit['category']??'')?>"></label><label>Description<textarea name="description" required maxlength="5000"><?=e($edit['description']??'')?></textarea></label><button class="btn" name="action" value="save">Save project</button></form>
<h2>Projects</h2><?php foreach(rows('SELECT * FROM projects') as $p) echo '<form method="post" class="search confirm">'.csrf().'<input type="hidden" name="id" value="'.(int)$p['id'].'"><b>'.e($p['title']).'</b><a href="admin.php?edit='.(int)$p['id'].'">Edit</a><button class="btn alt" name="action" value="delete">Delete</button></form>';
echo '<h2>Messages</h2>'; foreach(rows('SELECT * FROM messages ORDER BY id DESC') as $m) echo '<p class="card"><b>'.e($m['name']).'</b> ('.e($m['email']).')<br>'.e($m['message']).'</p>';
endif; bottom();
