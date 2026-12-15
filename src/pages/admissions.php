<?php
$faqs = [
    ['Do you welcome children of all learning abilities?', 'Yes. We welcome every child across our Nursery and Primary classes. Where a learner benefits from extra support, we meet your child first so that we can plan the right learning environment together.'],
    ['Can I visit before I apply?', 'Yes, please do. Use the visit form on this page, or call us. You are welcome to bring your child.'],
    ['Will my child learn in a regular class?', 'Many children do. Others learn one to one, or in a small class in our Special Needs Centre. Some do a mix. We talk it through with you after the assessment.'],
    ['How big are the classes?', 'Classes in the Special Needs Centre are small. Please ask us about the class your child would join.'],
    ['Is there transport?', 'Yes, the school has shuttle vans. Please ask us about routes, times and cost for your area.'],
    ['How much are the fees?', 'Please call or send us a WhatsApp message for the current fee structure. This website does not take payments.'],
];
$schema[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
$termEvents = array_values(array_filter($events, fn($ev) => $ev['type'] === 'Term dates'));
?>
<section class="page-head about-hero adm-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>Join the <?= e($site['shortName']) ?> <em>family</em></h1>
<p class="lead">We are delighted that you are considering us for your child. We welcome learners with and without special needs across Nursery, Primary (P.1 to P.6) and our Special Needs Centre.</p>
<p class="buttons"><a class="btn btn-primary" href="#apply">Apply online</a> <a class="btn btn-line" href="#visit">Book a visit or assessment</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('pupils-garden-path', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('heart') ?></span>
<div>
<p class="about-motto-label">Every ability welcome</p>
<p class="about-motto-quote">Apply online in about 5 minutes</p>
</div>
</div>
</div>
</div>
<div class="wrap">
<div class="adm-paths">
<a class="adm-path" href="#apply">
<span class="service-icon" aria-hidden="true"><?= icon('pencil') ?></span>
<div>
<span class="jump-tag">Option 1 · Ready to apply</span>
<strong>Fill in the application form</strong>
<p>Takes about 5 minutes online and gives you an instant reference number.</p>
</div>
</a>
<a class="adm-path" href="#visit">
<span class="service-icon" aria-hidden="true"><?= icon('calendar') ?></span>
<div>
<span class="jump-tag">Option 2 · Come and see us first</span>
<strong>Book a tour or assessment</strong>
<p>Walk around the school, meet our team or request an academic or therapy assessment.</p>
</div>
</a>
</div>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Open entry points', 'Classes open now', 'Children can join across every stage, with mainstream classes and tailored support under one roof.') ?>
<ul class="adm-classes">
<li>
<span class="jump-tag">Early years</span>
<h3>Nursery</h3>
<p>Safe, play-based early learning where young children build language, friendships and confidence.</p>
</li>
<li>
<span class="jump-tag">Lower Primary</span>
<h3>P.1 · P.2 · P.3</h3>
<p>Strong Ugandan curriculum foundations in reading, writing, numeracy and everyday skills.</p>
</li>
<li>
<span class="jump-tag">Upper Primary</span>
<h3>P.4 · P.5 · P.6</h3>
<p>Deeper subject mastery, teamwork, co-curricular sport, music and growing independence.</p>
</li>
<li>
<span class="jump-tag">Individualised pace</span>
<h3>Special Needs Centre</h3>
<p>Small-group or one-to-one teaching alongside 10 on-site therapies, connected to mainstream life.</p>
</li>
</ul>

<?= heading('How to apply', 'Four simple steps') ?>
<ol class="steps adm-steps">
<li><h3>Visit or call</h3><p>Come and see the campus, meet our teachers and ask any questions on your mind.</p></li>
<li><h3>Send an application</h3><p>Complete the online form on this page, or fill in a paper copy at the school office.</p></li>
<li><h3>Friendly assessment</h3><p>Every child has a calm assessment so we know where to begin. Bring any past reports you have.</p></li>
<li><h3>Offer and joining</h3><p>We talk through the right class and support with you, share fee details and agree a start date.</p></li>
</ol>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('Before you join', 'Practical details for parents') ?>
<div class="adm-info-grid">
<article class="adm-info-card">
<span class="service-icon" aria-hidden="true"><?= icon('clipboard') ?></span>
<h3>What to bring</h3>
<ul class="ticks">
<li>Your child’s previous school reports (if moving from another school)</li>
<li>Any medical, therapy or assessment notes that help us support your child</li>
</ul>
<p class="small">Starting school for the first time? No reports are needed — just bring your child.</p>
</article>
<article class="adm-info-card">
<span class="service-icon" aria-hidden="true"><?= icon('phone') ?></span>
<h3>School fees</h3>
<p>Contact the school office for our current fee structure. Guided by <em>“<?= e($site['tagline']) ?>”</em>, we work hard to keep quality education affordable. This website does not take payments.</p>
<p class="buttons"><a class="btn btn-primary" href="<?= tel($site['phones'][0]) ?>"><?= icon('phone') ?> Call us</a> <a class="btn btn-line" href="<?= wa('Hello, please send me the current fee structure.') ?>"><?= icon('chat') ?> WhatsApp</a></p>
</article>
<article class="adm-info-card">
<span class="service-icon" aria-hidden="true"><?= icon('calendar') ?></span>
<h3>Term dates</h3>
<?= str_replace(['<h3>', '</h3>'], ['<h4>', '</h4>'], event_list($termEvents)) ?>
<p class="adm-info-foot"><a class="more" href="<?= u('/contact/#updates') ?>">Get term reminders</a></p>
</article>
</div>
</div>
</section>

<section class="band cream learn-section" id="apply">
<div class="wrap">
<?= heading('Apply online', 'Application form', 'It takes about 5 minutes. You will receive a reference number as soon as we get it.') ?>
<div class="adm-form-grid">
<div class="adm-form-main"><?= form('apply') ?></div>
<aside class="adm-side" aria-label="Application help">
<h3>Good to know</h3>
<ul class="adm-side-list">
<li><?= icon('clipboard') ?><span><strong>Instant reference:</strong> write down your <code>HPS</code> reference number when you submit<?= FORMS_ENDPOINT !== '' ? '.' : ' — we also email it if you include an email address.' ?></span></li>
<li><?= icon('heart') ?><span><strong>Private &amp; respectful:</strong> learning or health details are optional and read only by our admissions team.</span></li>
<li><?= icon('home') ?><span><strong>Apply in person too:</strong> you are always welcome to apply directly at our Naguru office (<?= e($site['hours']) ?>).</span></li>
</ul>
<div class="adm-side-contact">
<h4>Need a hand?</h4>
<?php if (!empty($site['phoneContacts'])): foreach ($site['phoneContacts'] as $c): ?>
<p><strong><?= e($c['label']) ?>:</strong><br><?php foreach ($c['numbers'] as $idx => $p): ?><?= $idx ? ', ' : '' ?><a href="<?= tel($p) ?>"><?= e($p) ?></a><?php endforeach ?></p>
<?php endforeach; endif ?>
<p><a class="more" href="<?= wa('Hello, I have a question about applying to Hill Preparatory School.') ?>">Message admissions on WhatsApp</a></p>
</div>
</aside>
</div>
</div>
</section>

<section class="band sky learn-section" id="visit">
<div class="wrap">
<?= heading('Visits and assessments', 'Book a school visit or assessment', 'Tell us when you would like to come. This is a request — we will confirm the day and time by phone or WhatsApp.') ?>
<div class="adm-form-grid">
<div class="adm-form-main"><?= form('visit') ?></div>
<aside class="adm-side" aria-label="Visit information">
<h3>Planning your visit</h3>
<ul class="adm-side-list">
<li><?= icon('people') ?><span><strong>Bring your child:</strong> children are warmly welcome on tours and assessments.</span></li>
<li><?= icon('clock') ?><span><strong>Weekday mornings &amp; afternoons:</strong> <?= e($site['hours']) ?>.</span></li>
<li><?= icon('pin') ?><span><strong>Where to find us:</strong> <?= e($site['streetAddress']) ?>, Naguru, Kampala.</span></li>
</ul>
<p class="buttons"><a class="btn btn-line" href="<?= u('/contact/#map') ?>">See campus map</a></p>
</aside>
</div>
</div>
</section>

<section class="band">
<div class="wrap narrow">
<?= heading('Questions parents ask', 'Good to know') ?>
<div class="faq"><?php foreach ($faqs as [$q, $a]): ?><details><summary><h3><?= e($q) ?></h3></summary><p><?= e($a) ?></p></details><?php endforeach ?></div>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Still have a question before applying?</h2><p class="lead">Give us a quick call or WhatsApp message — we are happy to talk things through.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= tel($site['phones'][0]) ?>"><?= icon('phone') ?> Call the school</a> <a class="btn btn-line" href="<?= wa('Hello, I have a question about admissions at Hill Preparatory School.') ?>"><?= icon('chat') ?> WhatsApp us</a></p>
</div>
</section>
