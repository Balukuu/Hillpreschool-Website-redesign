<?php
$used = array_unique(array_merge(...array_values(array_map(fn($p) => $p['gallery'] ?? [], data('photos')))));
// A category appears as soon as it has at least one photo (the Special Needs Centre has none yet).
$cats = array_values(array_filter(['Classroom', 'Special Needs Centre', 'Sports', 'Swimming', 'Music & Drama', 'Events', 'Campus'], fn($c) => in_array($c, $used, true)));
?>
<?= page_head('Gallery', 'Lessons, sport, music and our green campus in Naguru.') ?>

<section class="band" data-filter>
<div class="wrap">
<h2 class="sr">Photos</h2>
<div class="filters" role="group" aria-label="Show photos of"><button type="button" aria-pressed="true" data-show="">All</button><?php foreach ($cats as $c): ?><button type="button" aria-pressed="false" data-show="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach ?></div>
<p class="sr" role="status"></p>
<ul class="gallery" data-lightbox>
<?php foreach (data('photos') as $slug => $p): if (empty($p['gallery'])) continue; $ph = photo($slug); ?>
<li data-cat="<?= e(implode('|', $p['gallery'])) ?>"<?= $ph['w'] < 480 ? ' class="tiny"' : '' ?>><a href="<?= $ph['full'] ?>"><?= img($slug, $ph['w'] < 480 ? '280px' : '(min-width: 60rem) 280px, (min-width: 40rem) 31vw, 46vw') ?></a></li>
<?php endforeach ?>
</ul>
<p>We choose photos with care. Read <a href="<?= u('/safeguarding/') ?>">how we protect children online</a>.</p>
</div>
</section>
