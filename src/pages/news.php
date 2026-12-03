<?php
foreach ($events as $ev) if ($ev['date']) $schema[] = array_filter(['@type' => 'Event', 'name' => $ev['title'], 'startDate' => $ev['date'], 'endDate' => $ev['endDate'] ?: $ev['date'], 'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode', 'location' => ['@type' => 'Place', 'name' => $ev['place'] ?: $site['name'], 'address' => $site['address']], 'organizer' => ['@id' => $site['url'] . '/#school']]);
$used = array_values(array_filter($CATEGORIES, fn($c) => in_array($c, array_column($news, 'category'), true)));
?>
<?= page_head('News and events', 'Term dates, results and stories from school life.') ?>

<section class="band" id="events">
<div class="wrap">
<h2>Coming up</h2>
<?= event_list($events) ?>
<p><a class="more" href="<?= u('/contact/#updates') ?>">Get dates by WhatsApp or email</a></p>
</div>
</section>

<section class="band sky" data-filter>
<div class="wrap">
<h2>Latest news</h2>
<div class="filters" role="group" aria-label="Show news about"><button type="button" aria-pressed="true" data-show="">All</button><?php foreach ($used as $c): ?><button type="button" aria-pressed="false" data-show="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach ?></div>
<p class="sr" role="status"></p>
<div class="cards"><?php foreach ($news as $n) echo news_card($n) ?></div>
</div>
</section>

<section class="band">
<div class="wrap"><h2>More from us</h2><p>See photos and videos on our social pages.</p>
<ul class="partners"><?php foreach ($site['social'] as $k => $u) echo '<li><a href="' . e($u) . '" rel="noopener">' . e($k) . '</a></li>' ?></ul></div>
</section>
