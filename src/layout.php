<!DOCTYPE html>
<html lang="en-UG">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['desc']) ?>">
<?php if (empty($meta['noindex'])): ?><link rel="canonical" href="<?= $site['url'] . $url ?>"><?php else: ?><meta name="robots" content="noindex"><?php endif ?>
<meta property="og:site_name" content="<?= e($site['name']) ?>">
<meta property="og:type" content="<?= $meta['type'] ?? 'website' ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['desc']) ?>">
<meta property="og:url" content="<?= $site['url'] . $url ?>">
<meta property="og:image" content="<?= $share ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($site['name']) ?>, an inclusive school in Naguru, Kampala">
<meta property="og:locale" content="en_GB">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#14215c">
<link rel="icon" href="<?= u('/favicon.ico') ?>" sizes="32x32">
<link rel="apple-touch-icon" href="<?= u('/assets/img/icon-180.png') ?>">
<link rel="manifest" href="<?= u('/site.webmanifest') ?>">
<link rel="preload" href="<?= $FONT['plus-jakarta-sans'] ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= $FONT['playfair-italic'] ?>" as="font" type="font/woff2" crossorigin>
<script><?= $HEADJS ?></script>
<style><?= $CORE ?></style>
<script src="<?= $JS ?>" defer></script>
<script type="application/ld+json"><?= $jsonld ?></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
<div class="wrap">
<a class="brand" href="<?= u('/') ?>"><img src="<?= $CREST ?>" alt="" width="54" height="60"><span><strong><?= e($site['name']) ?></strong><small><?= e($site['motto']) ?></small></span></a>
<button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu"><span class="bars" aria-hidden="true"></span><span class="menu-word">Menu</span></button>
<nav id="menu" aria-label="Main">
<ul>
<?php foreach (['/' => 'Home', '/about/' => 'About', '/learning/' => 'Learning', '/therapy-support/' => 'Therapy & Support', '/admissions/' => 'Admissions', '/news/' => 'News & Events', '/support-us/' => 'Support Us', '/contact/' => 'Contact'] as $u => $l):
    $here = $u === $url ? ' aria-current="page"' : ($u !== '/' && str_starts_with($url, $u) ? ' aria-current="true"' : ''); ?>
<li><a href="<?= u($u) ?>"<?= $here ?>><?= e($l) ?></a></li>
<?php endforeach ?>
</ul>
<a class="btn btn-dark" href="<?= u('/admissions/#apply') ?>">Apply now</a>
</nav>
</div>
</header>
<main id="main" tabindex="-1">
<?= $body ?>
</main>
<footer class="site-footer">
<div class="wrap">
<div class="foot-about">
<div class="foot-brand"><img src="<?= $CREST ?>" alt="Hill Preparatory School crest" width="58" height="64" loading="lazy"><div><strong><?= e($site['name']) ?></strong><p class="foot-motto"><?= e($site['motto']) ?></p></div></div>
<h2>Our mission</h2><p><?= e($site['mission']) ?></p>
<h2>Our vision</h2><p><?= e($site['vision']) ?></p>
<h2>Our values</h2><ul class="foot-values"><?php foreach ($site['values'] as $v) echo '<li>' . e($v) . '</li>' ?></ul>
</div>
<div><h2>Find us</h2><?= contact_list() ?></div>
<div><h2>Quick links</h2><ul class="links">
<li><a href="<?= u('/admissions/') ?>">Admissions</a></li><li><a href="<?= u('/support-us/') ?>">Support us</a></li><li><a href="<?= u('/gallery/') ?>">Gallery</a></li><li><a href="<?= u('/contact/') ?>">Contact</a></li><li><a href="<?= u('/privacy/') ?>">Privacy</a></li><li><a href="<?= u('/safeguarding/') ?>">Safeguarding</a></li></ul></div>
<div><h2>Follow us</h2><ul class="links foot-social">
<?php foreach ($site['social'] as $n_ => $u_): ?><li><a href="<?= e($u_) ?>" rel="noopener"><?= e($n_) ?> ↗</a></li><?php endforeach ?>
</ul></div>
</div>
<div class="wrap foot-end"><p>© <span data-year><?= date('Y') ?></span> <?= e($site['name']) ?> <span class="foot-sep" aria-hidden="true">·</span> <span class="foot-credit">Developed by <a href="https://blactec.ug" target="_blank" rel="noopener">BlacTec</a></span></p>
<button class="easy-btn" type="button" aria-pressed="false"><?= icon('text') ?> Easy read</button></div>
</footer>
</body>
</html>
