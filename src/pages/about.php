<?= page_head('One school for every child', 'Hill Preparatory School has taught children with and without special needs, side by side, since ' . $site['founded'] . '.', 'school-entrance') ?>

<section class="band">
<div class="wrap split top">
<div class="prose">
<h2>Our story</h2>
<p>Hill Preparatory School opened in <?= $site['founded'] ?> in Naguru, a suburb of Kampala. For <span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years we have held on to one idea: children with special needs belong in school with everybody else.</p>
<p>Our motto says it simply: <strong><?= e($site['motto']) ?></strong></p>
<h2>The school today</h2>
<p>Around 700 pupils learn here, and about <?= $site['specialNeedsShare'] ?> of them are children with special needs. We have a Nursery, a Primary Section and a Special Needs Centre. The campus has classroom blocks, a swimming pool, a basketball court, gardens and shady places to play.</p>
</div>
<?= img('campus-courtyard', '(min-width: 60rem) 460px, 92vw', ['class' => 'frame']) ?>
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
<div class="wrap split top">
<?= img('pupils-singing-playground', '(min-width: 60rem) 560px, 92vw', ['class' => 'frame']) ?>
<div class="prose">
<h2>Why inclusion?</h2>
<p>We use a dual model of inclusion and integration. In plain words, we fit the learning to the child.</p>
<p>We speak of learners with special needs as <strong>differently abled</strong>. A child may have autism, Down syndrome, dyslexia, global developmental delay, epilepsy or another challenge. We choose to focus on developing their abilities.</p>
<p>They may learn individually, in small classes in the Special Needs Centre, or in the mainstream alongside their regular counterparts. Both groups benefit.</p>
<p><a class="more" href="<?= u('/learning/') ?>">See how learning works</a></p>
</div>
</div>
</section>

<section class="band sky">
<div class="wrap narrow centre">
<h2>Building God-fearing citizens</h2>
<p class="big">We believe in building God-fearing citizens. Moral guidance is part of school life, along with lessons, sport and music.</p>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Our partners', 'Thank you for walking with us') ?>
<?= partners() ?>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>See it for yourself</h2><p class="lead">We encourage you to visit and feel the warmth of our community.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/admissions/#visit') ?>">Book a school visit</a></p>
</div>
</section>
