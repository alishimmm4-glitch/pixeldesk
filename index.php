<?php require 'includes/init.php'; top('Home'); ?>
<section class="hero"><div class="rise"><span class="pill">✨ Web studio with live project tracking</span><h1>We turn ideas into <span>beautiful</span> websites</h1><p>Design, development and online stores, with every step visible to you.</p>
<a class="btn" href="request.php">Start a project</a> <a class="btn line" href="portfolio.php">See our work</a></div>
<div class="scene" aria-hidden="true"><div class="stack"><i></i><i></i><i></i></div><b class="float a">🎨 Design</b><b class="float b">⚡ Fast</b><b class="float c">📱 Responsive</b></div></section>
<h2>What we <span>create</span></h2><div class="grid">
<?php foreach(rows('SELECT * FROM services') as $s) echo '<a class="card tilt" href="request.php?service='.(int)$s['id'].'"><img class="shot" src="'.img($s['name']).'" alt=""><h3>'.e($s['name']).'</h3><p>'.e($s['description']).'</p></a>'; ?></div>
<h2>Our recent <span>work</span></h2>
<?php cards(rows('SELECT * FROM projects ORDER BY id DESC LIMIT 3')); bottom();
