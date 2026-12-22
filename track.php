<?php require 'includes/init.php'; $code=strtoupper(post('code')); top('Track request'); ?>
<h1>Track your request</h1><form method="post" class="search"><?=csrf()?><input name="code" required pattern="[A-Fa-f0-9]{10}" placeholder="10-character code" value="<?=e($code)?>"><button class="btn">Track</button></form>
<?php if($code){ $r=rows('SELECT r.status,s.name FROM requests r JOIN services s ON s.id=r.service_id WHERE code=?',$code)[0]??null;
if($r){ $steps=['Received','In progress','Review','Completed']; $at=array_search($r['status'],$steps);
 echo '<h2>'.e($r['name']).'</h2><ol class="steps">'; foreach($steps as $i=>$x) echo '<li class="'.($i<=$at?'done':'').'">'.$x.'</li>'; echo '</ol>'; }
else echo '<p class="note">No request has that code. Check it and try again.</p>'; }
bottom();
