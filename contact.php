<?php require 'includes/init.php'; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $n=post('name');$m=post('email');$t=post('message');
 if(strlen($n)<2||strlen($n)>80||!filter_var($m,FILTER_VALIDATE_EMAIL)||strlen($m)>120||strlen($t)<10||strlen($t)>2000) $msg='Enter a name, a valid email and a message of 10 to 2000 characters.';
 else { q('INSERT INTO messages(name,email,message) VALUES(?,?,?)',$n,$m,$t); $msg='Message sent.'; }
}
top('Contact'); ?><h1>Contact us</h1><?php if($msg) echo '<p class="note">'.e($msg).'</p>'; ?>
<form method="post" class="card"><?=csrf()?><label>Name<input name="name" required minlength="2" maxlength="80"></label><label>Email<input type="email" name="email" required maxlength="120"></label><label>Message<textarea name="message" required minlength="10" maxlength="2000" rows="5"></textarea></label><button class="btn">Send message</button></form><?php bottom();
