<?php require 'includes/init.php'; $p=rows('SELECT * FROM projects WHERE id=?',(int)($_GET['id']??0))[0]??null; top($p['title']??'Not found');
if($p): ?><h1><?=e($p['title'])?></h1><div class="card"><img class="shot big" src="<?=img($p['category'])?>" alt=""><p><?=e($p['category'])?></p><p><?=nl2br(e($p['description']))?></p></div>
<?php else: ?><h1>Project not found</h1><?php endif; echo '<p><a href="portfolio.php">Back to portfolio</a></p>'; bottom();
