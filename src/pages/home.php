<section class="hero">
<div class="wrap">
<div class="hero-text">
<p class="hero-kicker"><span class="hero-kicker-icon" aria-hidden="true"><?= icon('pin') ?></span>Inclusive Nursery &amp; Primary · Naguru, Kampala</p>
<h1>Every child belongs here,<br class="hero-br"> where <em>abilities</em> shine together</h1>
<p class="lead">A nurturing school offering the Ugandan curriculum where children of all abilities learn, play and grow side by side, since <?= $site['founded'] ?>.</p>
<p class="buttons"><a class="btn btn-primary" href="<?= u('/admissions/#apply') ?>">Apply now</a> <a class="btn btn-line" href="<?= u('/admissions/#visit') ?>">Book a visit</a></p>
</div>
</div>
<?php
/* School-life street-block mosaic: varied photo blocks separated by crisp white streets,
   gently panning and crossfading, fading smoothly into white around a bottom-centred gallery pill.
   Group and campus photos only: the single-child close-ups wait for confirmed consent. */
$galleryCount = count(array_filter(data('photos'), fn($p) => !empty($p['gallery'])));
$heroBlocks = [
    ['pool-and-lawn', 'w'],
    ['cultural-dance', 't'],
    ['pupils-garden-path', 't'],
    ['first-aid-lesson', 's'],
    ['basketball-league-trophy', 'w'],
    ['covered-walkway', 'w'],
    ['classroom-lesson', 's'],
    ['school-entrance', 's'],
    ['pool-and-classrooms', 'w'],
    ['pupils-singing-playground', 'lg'],
    ['basketball-match', 't'],
    ['cooking-together', 's'],
    ['campus-flower-garden', 'w'],
    ['basketball-school-court', 'lg'],
    ['swimming-gala-trophies', 's'],
    ['campus-courtyard', 't'],
    ['campus-ramp', 't'],
    ['basketball-champions', 's'],
    ['campus-trees', 'w'],
    ['school-from-the-road', 't'],
    ['school-band-on-stage', 'lg'],
    ['school-vans', 'w'],
    ['cultural-dance', 't'],
    ['nursery-circle-time', 's'],
    ['first-aid-lesson', 's'],
];
$heroSwapPool = array_map(function ($slug) {
    $p = photo($slug);
    return ['slug' => $slug, 'src' => $p['jpg'], 'srcset' => $p['set']];
}, ['pool-and-lawn', 'basketball-league-trophy', 'covered-walkway', 'pool-and-classrooms', 'campus-flower-garden', 'campus-trees', 'school-vans', 'pupils-singing-playground', 'school-band-on-stage', 'basketball-school-court']);
?>
<div class="hero-map" data-hero-pool="<?= e(json_encode($heroSwapPool, JSON_UNESCAPED_SLASHES)) ?>">
<div class="hero-grid" aria-hidden="true"><div class="hero-track">
<?php for ($copy = 0; $copy < 2; $copy++): ?>
<div class="hero-cluster"><?php foreach ($heroBlocks as $idx => [$slug, $kind]):
    $sizes = $kind === 'lg' ? '(min-width: 48rem) 240px, 180px' : '(min-width: 48rem) 180px, 130px';
    $cls = 'hero-tile b' . ($idx + 1) . ($kind === 'lg' ? ' hero-tile-lg' : '') . ($kind === 'w' ? ' hero-tile-w' : '');
    echo img($slug, $sizes, ['class' => $cls, 'alt' => '', 'eager' => $copy === 0 && ($idx === 9 || $idx === 13)]);
endforeach ?></div>
<?php endfor ?>
</div></div>
<a class="hero-chip" href="<?= u('/gallery/') ?>"><span class="hero-chip-count"><?= $galleryCount ?></span> photos of school life <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</div>
</section>
<section class="facts" aria-label="The school in numbers">
<dl class="wrap">
<div><dt>Teaching children for</dt><dd><span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years</dd><dd class="small">Since <?= $site['founded'] ?></dd></div>
<?php if (!is_tbc($site['pupils'])): ?><div><dt>Pupils at the school</dt><dd><?= e($site['pupils']) ?></dd><dd class="small">Nursery to P.6</dd></div><?php endif ?>
<div><dt>Differently abled</dt><dd>About <?= $site['specialNeedsShare'] ?></dd><dd class="small">Of all our pupils</dd></div>
<div><dt>Classes open</dt><dd>Nursery to P.6</dd><dd class="small">Admissions open</dd></div>
</dl>
</section>

<section class="band">
<div class="wrap">
<?= heading('Our approach', 'Three ways to learn, one school', 'We follow the Ugandan curriculum across Nursery and Primary, with flexible support so every child can thrive — in a regular class, in a small group, or one to one. In each picture, the gold circle is your child and the red one is a teacher.') ?>
<ul class="ways">
<li><svg viewBox="50 0 200 110" aria-hidden="true"><circle class="ring-line" cx="100" cy="55" r="46"/><circle class="me" cx="84" cy="58" r="13"/><circle class="adult" cx="117" cy="52" r="17"/></svg>
<h3>One to one</h3><p>Some children learn best individually, with a teacher beside them and work set at their own pace.</p></li>
<li><svg viewBox="50 0 200 110" aria-hidden="true"><circle class="ring-line" cx="100" cy="55" r="46"/><circle class="adult" cx="100" cy="30" r="13"/><circle class="peer" cx="73" cy="52" r="10"/><circle class="me" cx="88" cy="76" r="10"/><circle class="peer" cx="113" cy="76" r="10"/><circle class="peer" cx="127" cy="52" r="10"/></svg>
<h3>Small classes</h3><p>In our Special Needs Centre, a small group learns together with the support each child needs.</p></li>
<li><svg viewBox="14 0 200 110" aria-hidden="true"><rect class="ring-line" x="18" y="9" width="164" height="92" rx="46"/><circle class="adult" cx="100" cy="27" r="11"/><?php foreach ([[46,50],[73,50],[100,52],[127,50],[154,50],[60,76],[87,78],[114,78],[141,76]] as $i => [$x, $y]) echo '<circle class="' . ($i === 6 ? 'me' : 'peer') . "\" cx=\"$x\" cy=\"$y\" r=\"9\"/>" ?></svg>
<h3>In the mainstream</h3><p>Most of our pupils learn in regular Nursery and Primary classes alongside their friends, building strong academics, friendships, and confidence together.</p></li>
</ul>
<p class="buttons"><a class="btn btn-line" href="<?= u('/learning/') ?>">See how learning works</a></p>
</div>
</section>

<section class="band sky">
<div class="wrap split">
<div>
<?= heading('Therapy and support', 'Extra help, under the same roof', 'Worried about how your child speaks, moves, learns or copes? You can talk to us first.') ?>
<p><a class="btn btn-primary" href="<?= u('/therapy-support/') ?>">See all support services</a></p>
</div>
<ul class="service-icons">
<?php foreach (array_slice(data('services'), 0, 6) as $s): ?><li><a href="<?= u('/therapy-support/#' . $s['id']) ?>"><?= icon($s['icon']) ?><span><?= e($s['name']) ?></span></a></li><?php endforeach ?>
</ul>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Life at Hill Prep', 'Sport, music and plenty of cheering', 'Basketball, swimming, football, volleyball, hockey, gymnastics, music, dance and drama.') ?>
<div class="mosaic">
<?= img('basketball-school-court', '(min-width: 60rem) 600px, 92vw') ?>
<?= img('school-band-on-stage', '(min-width: 60rem) 560px, 92vw') ?>
<?= img('pool-and-lawn', '(min-width: 60rem) 280px, 46vw') ?>
<?= img('drum-practice', '(min-width: 60rem) 280px, 46vw') ?>
</div>
<ul class="wins">
<li><?= img('swimming-gala-trophies', '140px', ['class' => 'ring']) ?><div><h3>Second runner-up</h3><p>Inter-Primary Swimming Gala</p></div></li>
<li><?= img('basketball-champions', '140px', ['class' => 'ring']) ?><div><h3>U-10 Championship</h3><p>Basketball</p></div></li>
</ul>
<p class="buttons"><a class="btn btn-line" href="<?= u('/gallery/') ?>">Look through the gallery</a></p>
</div>
</section>

<section class="band cream">
<div class="wrap creed">
<div><h2>Our mission</h2><p class="big"><?= e($site['mission']) ?></p></div>
<div><h2>Our vision</h2><p class="big"><?= e($site['vision']) ?></p></div>
<div class="full"><h2>Our core values</h2><ul class="values"><?php foreach ($site['values'] as $v) echo '<li>' . e($v) . '</li>' ?></ul></div>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('News and events', 'What has been happening') ?>
<div class="cards"><?php foreach (array_slice($news, 0, 2) as $n) echo news_card($n) ?>
<div class="card dates"><div class="dates-head"><span class="dates-icon" aria-hidden="true"><?= icon('calendar') ?></span><div><span class="dates-eyebrow">School calendar</span><h3>Coming up</h3></div></div><div class="dates-body"><?= str_replace(['<h3>', '</h3>'], ['<h4>', '</h4>'], event_list(array_slice($events, 0, 3))) ?><p class="dates-foot"><a class="more" href="<?= u('/contact/#updates') ?>">Get term reminders</a></p></div></div></div>
<p><a class="more" href="<?= u('/news/') ?>">All news and events</a></p>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Help a child learn</h2><p class="lead">Sponsor a child, partner with us or give your time. Tell us what you have in mind and we will call you.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/support-us/') ?>">Ways to support us</a></p>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Our partners', 'Thank you for walking with us') ?>
<?= partners() ?>
</div>
</section>

<section class="band sky">
<div class="wrap split visit">
<?= img('school-from-the-road', '(min-width: 60rem) 420px, 92vw', ['class' => 'frame']) ?>
<div>
<?= heading('Visit us', 'Come and feel the welcome', 'Walk around, meet the teachers and ask us anything.') ?>
<?= contact_list() ?>
<p class="buttons"><a class="btn btn-primary" href="<?= u('/admissions/#visit') ?>">Book a visit</a> <a class="btn btn-line" href="<?= u('/contact/#map') ?>">See the map</a></p>
</div>
</div>
</section>
