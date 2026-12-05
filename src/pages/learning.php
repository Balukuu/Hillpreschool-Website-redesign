<?= page_head('Learning that fits your child', 'We follow the Ugandan curriculum from Nursery through P.6, blending strong classroom academics, co-curricular life, and tailored support for every learner.', 'school-band-on-stage') ?>

<section class="band" id="nursery">
<div class="wrap split">
<div class="prose">
<p class="eyebrow">Pre-school</p><h2>Nursery</h2>
<p>The first years are about feeling safe, making friends and learning through play. Children sing, count, listen to stories, draw and practise speaking up.</p>
<p>Starting early also helps us notice a child who may need extra support, and to talk with you about it.</p>
<p><a class="btn btn-dark" href="<?= u('/admissions/#apply') ?>">Apply for Nursery</a></p>
</div>
<?= img('nursery-circle-time', '260px', ['class' => 'ring ring-mid']) ?>
</div>
</section>

<section class="band sky" id="primary">
<div class="wrap split">
<?= img('pupils-garden-path', '260px', ['class' => 'ring ring-mid']) ?>
<div class="prose">
<p class="eyebrow">Admissions open to P.6</p><h2>Primary Section</h2>
<p>Pupils follow the full Ugandan curriculum from P.1 to P.6, building strong foundations in literacy, numeracy, science, and social studies alongside practical skills like cooking and first aid.</p>
<p>Children of different abilities share the classroom, the playground and the stage.</p>
<p><a class="btn btn-dark" href="<?= u('/admissions/#apply') ?>">Apply for Primary</a></p>
</div>
</div>
</section>

<section class="band" id="special-needs-centre">
<div class="wrap">
<div class="prose"><p class="eyebrow">For differently abled learners</p><h2>Special Needs Centre</h2>
<p>The Centre supports learners who benefit from individualised pacing or specialised teaching alongside our mainstream classes, focusing on developing every child's abilities.</p></div>
<ol class="steps">
<li><h3>Assessment on entry</h3><p>We meet your child, talk with you and look at any reports.</p></li>
<li><h3>The right starting place</h3><p>One to one, a small class in the Centre, or the mainstream.</p></li>
<li><h3>Support alongside</h3><p>Therapy, counselling or transcribing, if your child needs it.</p></li>
<li><h3>Room to move</h3><p>As a child grows, the way they learn can change too.</p></li>
</ol>
<p class="buttons"><a class="btn btn-dark" href="<?= u('/admissions/?service=academic-assessment#visit') ?>">Book an assessment</a> <a class="btn btn-line" href="<?= u('/therapy-support/') ?>">See therapy and support</a></p>
</div>
</section>

<section class="band cream">
<div class="wrap">
<?= heading('Beyond the classroom', 'Co-curricular activities and moral guidance', 'We believe in building God-fearing citizens, and in giving every child something to be proud of.') ?>
<ul class="values"><?php foreach (['Basketball', 'Swimming', 'Football', 'Volleyball', 'Hockey', 'Gymnastics', 'Music', 'Dance', 'Drama', 'Educational trips'] as $c) echo "<li>$c</li>" ?></ul>
<div class="mosaic three">
<?= img('basketball-match', '(min-width: 60rem) 380px, 92vw') ?>
<?= img('cultural-dance', '(min-width: 60rem) 380px, 46vw') ?>
<?= img('bass-guitar-practice', '(min-width: 60rem) 380px, 46vw') ?>
</div>
</div>
</section>

<section class="band">
<div class="wrap split">
<div class="prose"><h2>Getting to school</h2><p>School shuttle vans bring pupils to and from school. Ask us about routes in your area.</p><p><a class="more" href="<?= u('/contact/') ?>">Ask about transport</a></p></div>
<?= img('school-vans', '(min-width: 60rem) 560px, 92vw', ['class' => 'frame']) ?>
</div>
</section>
