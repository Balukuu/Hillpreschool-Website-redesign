<?php
foreach ($events as $ev) if ($ev['date']) $schema[] = array_filter(['@type' => 'Event', 'name' => $ev['title'], 'startDate' => $ev['date'], 'endDate' => $ev['endDate'] ?: $ev['date'], 'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'location' => ['@type' => 'Place', 'name' => $ev['place'] ?: $site['name'], 'address' => $site['address']], 'organizer' => ['@id' => $site['url'] . '/#school']]);
$used = array_values(array_filter($CATEGORIES, fn($c) => in_array($c, array_column($news, 'category'), true)));
?>
<section class="page-head about-hero news-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>Stories, milestones &amp; <em>school</em> dates</h1>
<p class="lead">Follow sports results, inclusion awareness days, cultural celebrations and upcoming term dates from life at <?= e($site['name']) ?>.</p>
<p class="buttons"><a class="btn btn-primary" href="#stories">Read latest stories</a> <a class="btn btn-line" href="#events">Upcoming dates</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('basketball-league-trophy', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('trophy') ?></span>
<div>
<p class="about-motto-label">Happening at <?= e($site['shortName']) ?></p>
<p class="about-motto-quote"><?= count($news) ?> stories &amp; term updates</p>
</div>
</div>
</div>
</div>
</section>

<section class="band cream learn-section" id="events">
<div class="wrap news-events-grid">
<div>
<?= heading('School calendar', 'Upcoming dates & reminders', 'Plan ahead for the term. Sign up for parent updates and we will send confirmed dates and reminders straight to your WhatsApp or email.') ?>
<p class="buttons"><a class="btn btn-primary" href="<?= u('/contact/#updates') ?>">Get updates by WhatsApp or email</a></p>
</div>
<div class="events-panel">
<h3>Coming up</h3>
<?= str_replace(['<h3>', '</h3>'], ['<h4>', '</h4>'], event_list($events)) ?>
</div>
</div>
</section>

<section class="band learn-section" id="stories" data-filter>
<div class="wrap">
<?= heading('Latest news', 'Stories from school life', 'Filter by topic to read about sports, inclusion, events and everyday campus moments.') ?>
<div class="filters" role="group" aria-label="Show news about">
<button type="button" aria-pressed="true" data-show="">All (<?= count($news) ?>)</button>
<?php foreach ($used as $c): ?><button type="button" aria-pressed="false" data-show="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach ?>
</div>
<p class="sr" role="status"></p>
<div class="cards"><?php foreach ($news as $n) echo news_card($n, 'h3') ?></div>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('Follow along', 'More from Hill Prep online', 'See everyday photos, celebration clips and community updates on our official social channels.') ?>
<ul class="social-cards">
<?php foreach ($site['social'] as $k => $link): ?>
<li>
<a href="<?= e($link) ?>" rel="noopener">
<span class="social-badge"><?= social_logo($k) ?></span>
<div>
<strong><?= e($k) ?></strong>
<span>Follow us on <?= e($k) ?>&nbsp;↗</span>
</div>
</a>
</li>
<?php endforeach ?>
</ul>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Never miss a school date</h2><p class="lead">Sign up once and receive term dates, sports galas and parent meeting reminders.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/contact/#updates') ?>">Sign up for parent updates</a> <a class="btn btn-line" href="<?= u('/gallery/') ?>">Browse photo gallery</a></p>
</div>
</section>
