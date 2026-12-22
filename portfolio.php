<?php require 'includes/init.php'; top('Portfolio');
$s=is_string($_GET['s']??null)?trim($_GET['s']):''; $like="%$s%"; ?>
<h1>Portfolio</h1><form class="search"><input name="s" value="<?=e($s)?>" placeholder="Search by name or category"><button class="btn">Search</button></form>
<?php cards(rows('SELECT * FROM projects WHERE title LIKE ? OR category LIKE ? ORDER BY id DESC',$like,$like)); bottom();
