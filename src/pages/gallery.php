<?php
$galleryItems = array_filter(data('photos'), fn($p) => !empty($p['gallery']));
$totalPhotos = count($galleryItems);
$catCounts = [];
foreach ($galleryItems as $p) foreach ($p['gallery'] as $g) $catCounts[$g] = ($catCounts[$g] ?? 0) + 1;
// A category appears as soon as it has at least one photo (the Special Needs Centre has none yet).
$cats = array_values(array_filter(['Classroom', 'Special Needs Centre', 'Sports', 'Swimming', 'Music & Drama', 'Events', 'Campus'], fn($c) => !empty($catCounts[$c])));
$wideSlugs = ['pupils-singing-playground', 'basketball-school-court', 'pool-and-lawn', 'pool-and-classrooms', 'covered-walkway', 'campus-trees'];
?>
<section class="page-head about-hero gallery-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>Life at <?= e($site['shortName']) ?>, <em>in</em> pictures</h1>
<p class="lead">Step inside our classrooms, music stage, sports courts, swimming pool and green Naguru campus — moments of children learning, cheering and growing side by side.</p>
<p class="buttons"><a class="btn btn-primary" href="#photos">Explore photos</a> <a class="btn btn-line" href="<?= u('/admissions/#visit') ?>">Book a campus visit</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('cultural-dance', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('trophy') ?></span>
<div>
<p class="about-motto-label"><?= count($cats) ?> photo collections</p>
<p class="about-motto-quote"><?= $totalPhotos ?> moments of school life</p>
</div>
</div>
</div>
</div>
</section>

<section class="band learn-section" id="photos" data-filter>
<div class="wrap">
<?= heading('Photo gallery', 'Moments across our school', 'Filter by collection below, or select any photo to open the full-screen viewer.') ?>
<div class="filters" role="group" aria-label="Show photos of">
<button type="button" aria-pressed="true" data-show="">All <span class="filter-count"><?= $totalPhotos ?></span></button>
<?php foreach ($cats as $c): ?><button type="button" aria-pressed="false" data-show="<?= e($c) ?>"><?= e($c) ?> <span class="filter-count"><?= $catCounts[$c] ?></span></button><?php endforeach ?>
</div>
<p class="sr" role="status"></p>
<ul class="gallery" data-lightbox>
<?php foreach ($galleryItems as $slug => $p):
    $ph = photo($slug);
    $isWide = in_array($slug, $wideSlugs, true) && $ph['w'] >= 960;
    $cls = trim(($isWide ? 'gal-wide ' : '') . ($ph['w'] < 480 ? 'tiny' : ''));
    $sizes = $ph['w'] < 480 ? '280px' : ($isWide ? '(min-width: 60rem) 560px, (min-width: 40rem) 62vw, 92vw' : '(min-width: 60rem) 320px, (min-width: 40rem) 46vw, 92vw');
?>
<li data-cat="<?= e(implode('|', $p['gallery'])) ?>"<?= $cls ? ' class="' . $cls . '"' : '' ?>>
<a class="gal-item" href="<?= $ph['full'] ?>">
<?= img($slug, $sizes) ?>
<span class="gal-tag" aria-hidden="true"><?= e($p['gallery'][0]) ?></span>
<span class="gal-overlay" aria-hidden="true">
<span class="gal-cap"><?= e($p['alt']) ?></span>
<span class="gal-zoom"><svg class="icon" viewBox="0 0 24 24"><path d="M15 4h5v5M20 4l-6 6M9 20H4v-5M4 20l6-6"/></svg></span>
</span>
</a>
</li>
<?php endforeach ?>
</ul>

<div class="about-trust-card gallery-care">
<span class="service-icon" aria-hidden="true"><?= icon('heart') ?></span>
<div>
<h3>Shared with care &amp; respect</h3>
<p>Every photo on our website has camera and location data removed, and we take care never to name pupils online.</p>
</div>
<a class="btn btn-line" href="<?= u('/safeguarding/') ?>">How we protect children online</a>
</div>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Come and see the school in person</h2><p class="lead">Pictures show a glimpse — walking around our Naguru campus feels even warmer.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/admissions/#visit') ?>">Book a school visit</a> <a class="btn btn-line" href="<?= u('/admissions/#apply') ?>">Apply online</a></p>
</div>
</section>
