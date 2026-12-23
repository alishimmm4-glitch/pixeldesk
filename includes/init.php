
<?php
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ---------- Database Connection ---------- */

$db = new mysqli(
    'sql111.infinityfree.com',
    'if0_43759023',
    'YOUR_NEW_MYSQL_PASSWORD',
    'if0_43759023_pixeldesk',
    3306
);

$db->set_charset('utf8mb4');

/* ---------- Security ---------- */

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES);
}

function q($sql, ...$p) {
    global $db;

    $s = $db->prepare($sql);

    if ($p) {
        $s->bind_param(str_repeat('s', count($p)), ...$p);
    }

    $s->execute();

    return $s;
}

function rows($sql, ...$p) {
    return q($sql, ...$p)->get_result()->fetch_all(MYSQLI_ASSOC);
}

function post($k) {
    return is_string($_POST[$k] ?? null)
        ? trim($_POST[$k])
        : '';
}

function csrf() {
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !hash_equals($_SESSION['csrf'], post('csrf'))
) {
    die('Session expired. Go back and reload the page.');
}

/* ---------- Header ---------- */

function top($title) {
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title><?=e($title)?> | PixelDesk</title>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header>
    <a class="logo" href="index.php"><b>P</b>PixelDesk</a>

    <button id="menu" aria-label="Open menu">☰</button>

    <nav>
    <?php
    foreach ([
        'index' => 'Home',
        'services' => 'Services',
        'portfolio' => 'Portfolio',
        'request' => 'Start a project',
        'track' => 'Track',
        'about' => 'About',
        'contact' => 'Contact',
        'admin' => 'Admin'
    ] as $f => $n) {
        echo "<a href='$f.php'" .
        (basename($_SERVER['SCRIPT_NAME']) === "$f.php"
            ? " class='on'"
            : '') .
        ">$n</a>";
    }
    ?>
    </nav>
</header>

<main>
<?php
}

/* ---------- Images ---------- */

function img($c) {
    $c = strtolower($c);

    $n = strpos($c, 'store') !== false
        ? 'store'
        : (strpos($c, 'app') !== false
            ? 'app'
            : (strpos($c, 'design') !== false
                ? 'design'
                : 'web'));

    return "assets/images/$n.svg";
}

function photo($n) {
    return is_file(__DIR__ . "/../assets/images/$n.jpg")
        ? "assets/images/$n.jpg"
        : "assets/images/team.svg";
}

/* ---------- Footer ---------- */

function bottom() {
?>
</main>

<div class="wave"></div>

<footer>

<div class="cta">
    <h2>Let’s make something lovely</h2>
    <p>Tell us your idea and follow it from day one.</p>
    <a class="btn" href="request.php">Start a project</a>
</div>

<div class="foot">

<div>
    <h3>✿ PixelDesk</h3>
    <p>
    A small web studio building websites, online stores
    and web apps. Every client gets a private tracking code,
    so progress is never a mystery.
    </p>
</div>

<div>
    <h4>Services</h4>
    <?php
    foreach (rows('SELECT id,name FROM services') as $s) {
        echo '<a href="request.php?service=' .
        (int)$s['id'] . '">' .
        e($s['name']) . '</a>';
    }
    ?>
</div>

<div>
    <h4>Explore</h4>
    <a href="about.php">About us</a>
    <a href="portfolio.php">Portfolio</a>
    <a href="track.php">Track request</a>
    <a href="contact.php">Contact</a>
</div>

<div>
    <h4>Get in touch</h4>
    <p>
    ✉ hello@pixeldesk.example<br>
    ⌂ Lahore, Pakistan<br>
    ◷ Mon to Fri, 9 am to 6 pm
    </p>
</div>

</div>

<div class="how">
    <span>1. Send your brief</span>
    <span>2. Get a tracking code</span>
    <span>3. Review the work</span>
    <span>4. Launch</span>
</div>

<p class="copy">
    &copy; <?=date('Y')?> PixelDesk. Made with care.
</p>

</footer>

<script src="assets/js/main.js"></script>

</body>
</html>
<?php
}

/* ---------- Project Cards ---------- */

function cards($list) {
    echo '<div class="grid">';

    foreach ($list as $p) {
        echo '<a class="card tilt" href="project.php?id=' .
            (int)$p['id'] . '">';

        echo '<img class="shot" src="' .
            img($p['category']) . '" alt="">';

        echo '<h3>' . e($p['title']) . '</h3>';

        echo '<p>' . e($p['category']) . '</p>';

        echo '</a>';
    }

    echo $list
        ? '</div>'
        : '<p>No projects found. Try another search.</p></div>';
}
