<?php require 'includes/init.php'; $msg='';
$services=rows('SELECT * FROM services');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $n=post('name');$m=post('email');$d=post('details');$sid=(int)post('service');
 if(strlen($n)<2||strlen($n)>80||!filter_var($m,FILTER_VALIDATE_EMAIL)||strlen($m)>120||strlen($d)<20||strlen($d)>2000||!in_array($sid,array_column($services,'id'))) $msg='Check your name, email, service and details (20 to 2000 characters).';
 else { $code=strtoupper(bin2hex(random_bytes(5)));
  q('INSERT INTO requests(code,name,email,service_id,details) VALUES(?,?,?,?,?)',$code,$n,$m,$sid,$d);
  $msg="Request sent. Save your tracking code: $code"; $_POST=[]; }
}
top('Start a project'); ?><h1>Start a project</h1><?php if($msg) echo '<p class="note">'.e($msg).'</p>'; ?>
<form method="post" class="card"><?=csrf()?>
<label>Name<input name="name" required minlength="2" maxlength="80" value="<?=e(post('name'))?>"></label>
<label>Email<input type="email" name="email" required maxlength="120" value="<?=e(post('email'))?>"></label>
<label>Service<select name="service" id="service"><?php foreach($services as $s) echo '<option value="'.(int)$s['id'].'" data-price="'.(int)$s['price'].'"'.($s['id']==(int)($_GET['service']??post('service'))?' selected':'').'>'.e($s['name']).'</option>'; ?></select></label>
<p id="price"></p>
<label>Project details<textarea name="details" id="details" required minlength="20" maxlength="2000" rows="5"><?=e(post('details'))?></textarea></label><small id="count"></small>
<button class="btn">Send request</button></form><?php bottom();
