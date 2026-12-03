<?= page_head('Therapy and support', 'If you are worried about your child, you are not alone, and you do not need a diagnosis to talk to us. We focus on developing their abilities.', 'pool-and-lawn', '<a class="btn btn-dark" href="' . u('/admissions/?service=academic-assessment#visit') . '">Book an assessment</a> <a class="btn btn-line" href="' . wa('Hello, I would like to ask about support for my child.') . '">Ask on WhatsApp</a>') ?>

<section class="band">
<div class="wrap">
<?= heading('Our services', 'How we can help') ?>
<ul class="services">
<?php foreach (data('services') as $s): ?>
<li class="service" id="<?= $s['id'] ?>">
<span class="service-icon"><?= icon($s['icon']) ?></span>
<div>
<h3><?= e($s['name']) ?></h3>
<p><?= e($s['what']) ?></p>
<dl><dt>Who it helps</dt><dd><?= e($s['who']) ?></dd><dt>How often</dt><dd><?= e($s['often']) ?></dd></dl>
<p><a class="more" href="<?= u('/admissions/?service=' . $s['id'] . '#visit') ?>">Ask about this<span class="sr"> (<?= e($s['name']) ?>)</span></a></p>
</div>
</li>
<?php endforeach ?>
</ul>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('How to book', 'What happens when you ask') ?>
<ol class="steps three">
<li><h3>Tell us a little</h3><p>Send the short form or call. Share only what you are comfortable with.</p></li>
<li><h3>We call you</h3><p>We agree a day and time that works for your family.</p></li>
<li><h3>We meet your child</h3><p>Together we talk about what would help, and what to do next.</p></li>
</ol>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Want to work with our pupils?</h2><p class="lead">We welcome volunteers and student teachers on school practice.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/support-us/#volunteer') ?>">Volunteer or train with us</a></p>
</div>
</section>
