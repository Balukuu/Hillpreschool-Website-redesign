<?php
$faqs = [
    ['Do you accept children with autism?', 'Yes. About ' . $site['specialNeedsShare'] . ' of our pupils are children with special needs, including children with autism, Down syndrome, dyslexia, global developmental delay and epilepsy. We meet your child first, so that we can plan the right support together.'],
    ['Can I visit before I apply?', 'Yes, please do. Use the visit form on this page, or call us. You are welcome to bring your child.'],
    ['Will my child learn in a regular class?', 'Many children do. Others learn one to one, or in a small class in our Special Needs Centre. Some do a mix. We talk it through with you after the assessment.'],
    ['How big are the classes?', 'Classes in the Special Needs Centre are small. Please ask us about the class your child would join.'],
    ['Is there transport?', 'Yes, the school has shuttle vans. Please ask us about routes, times and cost for your area.'],
    ['How much are the fees?', 'Please call or send us a WhatsApp message for the current fee structure. This website does not take payments.'],
];
$schema[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
?>
<?= page_head('Join Hill Prep', 'We are delighted that you are considering us for your child. Admissions are open from Nursery to P.6.', 'pupils-garden-path', '<a class="btn btn-dark" href="#apply">Apply online</a> <a class="btn btn-line" href="#visit">Book a visit</a>') ?>

<section class="band">
<div class="wrap">
<p class="badge">Admissions open</p>
<h2>Classes open now</h2>
<ul class="values"><?php foreach (['Nursery', 'P.1', 'P.2', 'P.3', 'P.4', 'P.5', 'P.6'] as $c) echo "<li>$c</li>" ?></ul>
<p>We welcome children with and without special needs in every section.</p>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('How to apply', 'Four simple steps') ?>
<ol class="steps">
<li><h3>Visit or call</h3><p>See the school, meet us and ask your questions.</p></li>
<li><h3>Apply</h3><p>Fill in the form on this page, or apply in person at the school.</p></li>
<li><h3>Assessment</h3><p>Every child has an assessment, so that we know where to begin. If your child has special needs, we also talk with you about strengths, routines, health and what helps. Bring any reports you have.</p></li>
<li><h3>Offer and joining</h3><p>We tell you about the place and the class, and agree a start date.</p></li>
</ol>
</div>
</section>

<section class="band">
<div class="wrap thirds">
<div><h2>What to bring</h2>
<ul class="ticks">
<li><?= tbc('copy of birth certificate') ?></li>
<li><?= tbc('recent passport photos') ?></li>
<li><?= tbc('last school report') ?></li>
<li><?= tbc('immunisation card') ?></li>
<li><?= tbc('medical or therapy reports, if your child has them') ?></li>
</ul></div>
<div><h2>Fees</h2><p>Contact the school for the current fee structure. We aim to keep quality education affordable.</p>
<p class="buttons"><a class="btn btn-dark" href="<?= tel($site['phones'][0]) ?>"><?= icon('phone') ?> Call us</a> <a class="btn btn-line" href="<?= wa('Hello, please send me the current fee structure.') ?>"><?= icon('chat') ?> WhatsApp</a></p></div>
<div><h2>Term dates</h2><?= event_list(array_values(array_filter($events, fn($ev) => $ev['type'] === 'Term dates'))) ?></div>
</div>
</section>

<section class="band cream" id="apply">
<div class="wrap narrow">
<?= heading('Apply online', 'Application form', 'It takes about 5 minutes. You will get a reference number when we receive it.') ?>
<?= form('apply') ?>
</div>
</section>

<section class="band sky" id="visit">
<div class="wrap narrow">
<?= heading('Visits and assessments', 'Book a school visit or assessment', 'Tell us when you would like to come. This is a request. We will confirm the time by phone or WhatsApp.') ?>
<?= form('visit') ?>
</div>
</section>

<section class="band">
<div class="wrap narrow">
<?= heading('Questions parents ask', 'Good to know') ?>
<div class="faq"><?php foreach ($faqs as [$q, $a]): ?><details><summary><h3><?= e($q) ?></h3></summary><p><?= e($a) ?></p></details><?php endforeach ?></div>
</div>
</section>
