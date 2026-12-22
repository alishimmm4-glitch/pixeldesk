<?php require 'includes/init.php'; top('Services'); ?><h1>Services</h1><div class="grid">
<?php foreach(rows('SELECT * FROM services') as $s): ?><div class="card tilt"><img class="shot" src="<?=img($s['name'])?>" alt=""><h3><?=e($s['name'])?></h3><p><?=e($s['description'])?></p><p><b>From Rs <?=number_format($s['price'])?></b></p><a class="btn" href="request.php?service=<?=(int)$s['id']?>">Request this</a></div><?php endforeach; ?>
</div><?php bottom();
