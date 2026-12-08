<?php
$serviceCount = count(data('services'));
$valueNotes = [
    'Child-focused' => 'We shape the pace, class setting and support around each individual learner.',
    'Integrity' => 'Honest communication, clear guidance and trusted care for every family.',
    'Empathy' => 'Listening with patience and celebrating children of every ability.',
    'Excellence' => 'Aiming high in Ugandan curriculum academics, sport, music and life skills.',
    'Teamwork' => 'Teachers, therapists and parents working side by side as one team.',
];
?>
<section class="page-head about-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>One school for <em>every</em> child</h1>
<p class="lead">For <span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years, <?= e($site['name']) ?> has brought children with and without special needs together to learn, play and grow under one roof.</p>
<p class="buttons"><a class="btn btn-primary" href="<?= u('/admissions/#visit') ?>">Book a school visit</a> <a class="btn btn-line" href="<?= u('/learning/') ?>">How learning works</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('school-entrance', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<img src="<?= $CREST ?>" alt="" width="44" height="49">
<div>
<p class="about-motto-label">Our school motto</p>
<p class="about-motto-quote">“<?= e($site['motto']) ?>”</p>
</div>
</div>
</div>
</div>
<div class="wrap">
<dl class="about-stats" aria-label="Hill Preparatory School at a glance">
<div><dt>Established</dt><dd><?= $site['founded'] ?></dd><dd class="small"><span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years in Naguru</dd></div>
<?php if (!is_tbc($site['pupils'])): ?><div><dt>School community</dt><dd><?= e($site['pupils']) ?> pupils</dd><dd class="small"><?= e($site['classes']) ?></dd></div><?php endif ?>
<div><dt>Inclusive mix</dt><dd>About <?= e($site['specialNeedsShare']) ?></dd><dd class="small">Differently abled learners</dd></div>
<div><dt>On-site support</dt><dd><?= $serviceCount ?> services</dd><dd class="small">Therapy, assessment &amp; care</dd></div>
</dl>
</div>
</section>

<section class="band">
<div class="wrap split top about-story">
<div class="prose">
<p class="eyebrow">Our story</p>
<h2>Nearly four decades of learning side by side</h2>
<p><?= e($site['name']) ?> opened in <?= $site['founded'] ?> in Naguru, Kampala, built on a conviction that was rare at the time and remains vital today: children of different abilities belong in school together, not apart.</p>
<p>Today, <?= is_tbc($site['pupils']) ? 'hundreds of pupils' : e($site['pupils']) . ' pupils' ?> learn across our Nursery, Primary Section (P.1 to P.6) and Special Needs Centre. Every child follows a path that honours who they are while sharing assemblies, playgrounds, music, sports and friendships as one school family.</p>
<blockquote class="about-quote">
<p>We use a dual model of inclusion and integration — in plain words, we fit the learning to the child rather than forcing the child to fit one mould.</p>
</blockquote>
</div>
<ol class="about-pillars">
<li>
<span class="pillar-icon" aria-hidden="true"><?= icon('people') ?></span>
<div>
<h3>Inclusion &amp; integration</h3>
<p>Whether a child thrives in a mainstream class, a small group in our Special Needs Centre, or one-to-one teaching, they remain part of the same warm community — with room to move as they grow.</p>
</div>
</li>
<li>
<span class="pillar-icon" aria-hidden="true"><?= icon('book') ?></span>
<div>
<h3>Whole-child Ugandan curriculum</h3>
<p>Strong literacy, numeracy, science and social studies go hand in hand with <?= $serviceCount ?> specialist support services, sport, music, drama and practical life skills.</p>
</div>
</li>
<li>
<span class="pillar-icon" aria-hidden="true"><?= icon('heart') ?></span>
<div>
<h3>Building God-fearing citizens</h3>
<p>Moral guidance, kindness and respect are woven into daily school life alongside lessons and play, so every child is known by name and taught to care for others.</p>
</div>
</li>
</ol>
</div>
</section>

<section class="band cream">
<div class="wrap">
<?= heading('What guides us', 'Mission, vision and values', 'Everything we do in the classroom, therapy room and playground comes back to these commitments.') ?>
<div class="purpose-grid">
<article class="purpose-card">
<span class="service-icon" aria-hidden="true"><?= icon('clipboard') ?></span>
<h2>Our mission</h2>
<p class="big"><?= e($site['mission']) ?></p>
</article>
<article class="purpose-card">
<span class="service-icon" aria-hidden="true"><?= icon('wave') ?></span>
<h2>Our vision</h2>
<p class="big"><?= e($site['vision']) ?></p>
</article>
</div>
<h3 class="about-subhead">Our five core values</h3>
<ul class="value-cards">
<?php foreach ($site['values'] as $idx => $v): ?>
<li>
<span class="value-num" aria-hidden="true">0<?= $idx + 1 ?></span>
<h4><?= e($v) ?></h4>
<p><?= e($valueNotes[$v] ?? 'Practised every day across our classrooms and campus.') ?></p>
</li>
<?php endforeach ?>
</ul>
</div>
</section>

<section class="band">
<div class="wrap">
<div class="about-campus-head">
<?= heading('The school today', 'A green, welcoming campus in Naguru', 'Set on ' . e($site['streetAddress']) . ', our campus gives children space to study, swim, play sport and move around safely.') ?>
<p class="buttons"><a class="btn btn-line" href="<?= u('/gallery/') ?>">Explore full gallery</a></p>
</div>
<div class="about-bento">
<figure class="bento-main">
<?= img('pupils-singing-playground', '(min-width: 60rem) 640px, 92vw') ?>
<figcaption>Shared assemblies, music and joyful school life</figcaption>
</figure>
<figure class="bento-wide">
<?= img('pool-and-classrooms', '(min-width: 60rem) 520px, 92vw') ?>
<figcaption>Swimming pool, gardens and four-storey classroom block</figcaption>
</figure>
<figure>
<?= img('campus-ramp', '(min-width: 60rem) 260px, 46vw') ?>
<figcaption>Wide step-free ramps</figcaption>
</figure>
<figure>
<?= img('campus-courtyard', '(min-width: 60rem) 260px, 46vw') ?>
<figcaption>Tree-lined courtyards</figcaption>
</figure>
</div>
<ul class="campus-chips" aria-label="Campus highlights">
<li><?= icon('home') ?><span>Nursery, Primary &amp; Special Needs Centre</span></li>
<li><?= icon('wave') ?><span>Swimming pool &amp; basketball court</span></li>
<li><?= icon('speech') ?><span>On-site speech, occupational &amp; aqua therapy</span></li>
<li><?= icon('pin') ?><span>School shuttle vans across Kampala</span></li>
</ul>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('Walking together', 'Our partners and network', 'We work alongside leading Ugandan and international organisations in inclusive education, child health, sport and assessment.') ?>
<?= partners() ?>
</div>
</section>

<section class="band">
<div class="wrap about-trust">
<div class="about-trust-card">
<span class="service-icon" aria-hidden="true"><?= icon('heart') ?></span>
<div>
<h2>Safeguarding every learner</h2>
<p>Every child’s safety, dignity and privacy come first — in school and in how we share stories online.</p>
</div>
<a class="btn btn-line" href="<?= u('/safeguarding/') ?>">Read safeguarding policy</a>
</div>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Come and feel the welcome</h2><p class="lead">Walk around the campus, meet our teachers and talk with us about your child.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/admissions/#visit') ?>">Book a visit</a> <a class="btn btn-line" href="<?= u('/contact/') ?>">Contact us</a></p>
</div>
</section>
