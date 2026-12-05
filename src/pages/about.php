<?= page_head('One school for every child', 'Hill Preparatory School has taught children with and without special needs, side by side, since ' . $site['founded'] . '.', 'school-entrance') ?>

<section class="band">
<div class="wrap split top">
<div class="prose">
<h2>Our story</h2>
<p>Hill Preparatory School opened in <?= $site['founded'] ?> in Naguru, a suburb of Kampala. For <span data-years-since="<?= $site['founded'] ?>"><?= date('Y') - $site['founded'] ?></span> years we have delivered quality Nursery and Primary education built on one simple belief: every child belongs in school together.</p>
<p>Our motto says it simply: <strong><?= e($site['motto']) ?></strong></p>
<h2>The school today</h2>
<p><?= tbc('exact number of pupils') ?> pupils learn here across our Nursery, Primary Section (P.1 to P.6), and Special Needs Centre. Pupils follow the Ugandan curriculum while enjoying vibrant sports, music, and a green campus in Naguru with a swimming pool, basketball court, and gardens.</p>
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
<p>Every child learns in their own way. Whether a pupil thrives in a regular mainstream class or benefits from extra individual or small-group support, we focus on developing their strengths, confidence, and academic potential.</p>
<p>Our classrooms bring together learners of all abilities in a warm, structured environment where every child is known by name and encouraged to excel.</p>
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
