<section class="hero">
<div class="wrap">
<div class="hero-text">
<h1>Every Child <img class="hero-crest" src="<?= $CREST ?>" alt="" width="34" height="38"> Belongs Here,<br class="hero-br"> Where <em>Abilities</em> Shine Together <span class="hero-pill" aria-hidden="true"><?= img('school-band-on-stage', '160px', ['eager' => true]) ?></span></h1>
<p class="lead">A nurturing Nursery and Primary school in Naguru, Kampala, offering the Ugandan curriculum where children of all abilities learn and grow together, since <?= $site['founded'] ?>.</p>
<p class="buttons"><a class="btn btn-dark" href="<?= u('/admissions/#apply') ?>">Apply now</a> <a class="btn btn-line" href="<?= u('/admissions/#visit') ?>">Book a school visit</a></p>
</div>
<?php
$heroPool = array_map(function ($slug) {
    $p = photo($slug);
    return ['src' => $p['jpg'], 'srcset' => $p['set'], 'alt' => alt($slug)];
}, ['pupils-singing-square', 'drum-practice', 'cultural-dance', 'basketball-school-court', 'bass-guitar-practice', 'school-band-on-stage', 'basketball-league-trophy', 'pupils-garden-path', 'basketball-match', 'pool-and-lawn', 'school-entrance', 'campus-courtyard']);
?>
<div class="hero-cards" data-hero-pool="<?= e(json_encode($heroPool, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>">
<?= img('pupils-singing-square', '(min-width: 48rem) 240px, 44vw', ['class' => 'hero-card', 'eager' => true]) ?>
<?= img('drum-practice', '(min-width: 48rem) 240px, 44vw', ['class' => 'hero-card', 'eager' => true]) ?>
<?= img('cultural-dance', '(min-width: 48rem) 240px, 44vw', ['class' => 'hero-card']) ?>
<?= img('basketball-school-court', '(min-width: 48rem) 240px, 44vw', ['class' => 'hero-card']) ?>
</div>
</div>
</section>
<section class="facts" aria-label="The school in numbers">
<dl class="wrap">
<div><dt>Teaching children for</dt><dd><span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years</dd><dd class="small">Since <?= $site['founded'] ?></dd></div>
<div><dt>Pupils at the school</dt><dd><?= tbc('exact number') ?></dd><dd class="small">Nursery to P.6</dd></div>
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
<p><a class="btn btn-navy" href="<?= u('/therapy-support/') ?>">See all support services</a></p>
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
<div class="card dates"><h3>Coming up</h3><?= str_replace(['<h3>', '</h3>'], ['<h4>', '</h4>'], event_list(array_slice($events, 0, 3))) ?></div></div>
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
<p class="buttons"><a class="btn btn-red" href="<?= u('/admissions/#visit') ?>">Book a visit</a> <a class="btn btn-line" href="<?= u('/contact/#map') ?>">See the map</a></p>
</div>
</div>
</section>
