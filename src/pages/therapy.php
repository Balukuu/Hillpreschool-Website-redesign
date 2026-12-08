<?php
$services = data('services');
$catMap = [
    'speech-therapy' => 'Therapies',
    'occupational-therapy' => 'Therapies',
    'music-therapy' => 'Therapies',
    'aqua-therapy' => 'Therapies',
    'academic-assessment' => 'Learning support',
    'guidance-and-counselling' => 'Learning support',
    'transcribing' => 'Learning support',
    'pre-vocational-skills' => 'Learning support',
    'home-visits' => 'Family & community',
    'outreach-programmes' => 'Family & community',
];
$serviceCats = ['Therapies', 'Learning support', 'Family & community'];
?>
<section class="page-head about-hero therapy-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>Support that builds on <em>every</em> ability</h1>
<p class="lead">If you are worried about how your child speaks, moves, learns or copes, you are not alone — and you do not need a formal diagnosis before talking to us.</p>
<p class="buttons"><a class="btn btn-primary" href="<?= u('/admissions/?service=academic-assessment#visit') ?>">Book an assessment</a> <a class="btn btn-line" href="<?= wa('Hello, I would like to ask about support for my child.') ?>"><?= icon('chat') ?> Ask on WhatsApp</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('pool-and-lawn', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('speech') ?></span>
<div>
<p class="about-motto-label">Open to every family</p>
<p class="about-motto-quote">No diagnosis needed to start</p>
</div>
</div>
</div>
</div>
<div class="wrap">
<ul class="therapy-promises" aria-label="What families can expect">
<li><?= icon('heart') ?><div><strong>No labels or rush</strong><span>Come as you are — we listen carefully to you and meet your child gently.</span></div></li>
<li><?= icon('home') ?><div><strong>Woven into school life</strong><span>Teachers and therapists share one campus, so classroom and therapy work together.</span></div></li>
<li><?= icon('people') ?><div><strong>Parents as partners</strong><span>We share practical ideas you can also use comfortably at home every day.</span></div></li>
</ul>
</div>
</section>

<section class="band" id="services" data-filter>
<div class="wrap">
<?= heading('Our services', 'How we can help', 'Explore all ' . count($services) . ' services below, or filter by area. Choosing “Ask about this” pre-selects that service on our visit form.') ?>
<div class="filters" role="group" aria-label="Filter support services">
<button type="button" aria-pressed="true" data-show="">All (<?= count($services) ?>)</button>
<?php foreach ($serviceCats as $c): ?>
<button type="button" aria-pressed="false" data-show="<?= e($c) ?>"><?= e($c) ?></button>
<?php endforeach ?>
</div>
<p class="sr" role="status"></p>
<ul class="services">
<?php foreach ($services as $s): $cat = $catMap[$s['id']] ?? 'Therapies'; ?>
<li class="service" id="<?= e($s['id']) ?>" data-cat="<?= e($cat) ?>">
<div class="service-top">
<span class="service-icon" aria-hidden="true"><?= icon($s['icon']) ?></span>
<div class="service-head">
<span class="service-cat"><?= e($cat) ?></span>
<h3><?= e($s['name']) ?></h3>
</div>
</div>
<p class="service-what"><?= e($s['what']) ?></p>
<dl class="service-meta">
<div><dt>Who it helps</dt><dd><?= e($s['who']) ?></dd></div>
<div><dt>How often</dt><dd><?= e($s['often']) ?></dd></div>
</dl>
<p class="service-foot"><a class="more" href="<?= u('/admissions/?service=' . $s['id'] . '#visit') ?>">Ask about this<span class="sr"> (<?= e($s['name']) ?>)</span></a></p>
</li>
<?php endforeach ?>
</ul>
</div>
</section>

<section class="band cream">
<div class="wrap split top">
<div class="prose">
<p class="eyebrow">Calm, familiar spaces</p>
<h2>Support that feels like play, not a clinic</h2>
<p>Children make their best progress when they feel relaxed, safe and proud of what they can do. That is why therapy at <?= e($site['shortName']) ?> happens in welcoming spaces pupils already enjoy — from guided movement in our campus swimming pool to rhythm and instruments in music sessions.</p>
<p>When a child needs wider medical or specialist input, we also collaborate closely with trusted partners in Kampala, including Mulago, Makerere, Butabika and Kyambogo.</p>
<p class="buttons"><a class="btn btn-line" href="<?= u('/learning/#special-needs-centre') ?>">See our Special Needs Centre</a></p>
</div>
<div class="stage-card">
<div class="stage-card-main"><?= img('pool-and-classrooms', '(min-width: 60rem) 460px, 92vw') ?></div>
<div class="stage-inset">
<?= img('school-band-on-stage', '120px', ['class' => 'ring']) ?>
<div>
<strong>Water, music &amp; everyday skills</strong>
<p>Aqua therapy in our school pool, music sessions and hands-on daily routines build confidence naturally.</p>
</div>
</div>
</div>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('How to book', 'What happens when you ask', 'Reaching out is simple and carries no obligation.') ?>
<ol class="steps">
<li><h3>Tell us a little</h3><p>Send our short visit request or call us directly. Share only what you feel comfortable sharing.</p></li>
<li><h3>We call you back</h3><p>We speak with you by phone or WhatsApp to agree a calm day and time that suits your family.</p></li>
<li><h3>We meet your child</h3><p>Together we look at what is going well, talk through what would help and agree clear next steps.</p></li>
</ol>
<div class="snc-callout therapy-contact-bar">
<div class="snc-callout-text">
<h3>Prefer to speak to someone today?</h3>
<p>Call our school office during hours (<?= e($site['hours']) ?>) or send us a WhatsApp message anytime.</p>
</div>
<p class="buttons"><a class="btn btn-primary" href="<?= tel($site['phones'][0]) ?>"><?= icon('phone') ?> Call <?= e($site['phones'][0]) ?></a> <a class="btn btn-line" href="<?= u('/admissions/?service=academic-assessment#visit') ?>">Request a visit online</a></p>
</div>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Want to work with our pupils?</h2><p class="lead">We welcome therapists, volunteers and student teachers on school practice.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/support-us/#volunteer') ?>">Volunteer or train with us</a> <a class="btn btn-line" href="<?= u('/contact/') ?>">Get in touch</a></p>
</div>
</section>
