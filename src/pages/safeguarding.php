<?= page_head('Safeguarding and photos', 'Children come first, in school and online.') ?>
<section class="band"><div class="wrap narrow prose">
<p class="notice"><strong><?= tbc('the school should review and approve this page') ?></strong></p>
<h2>Photos on this website</h2>
<ul>
<li>We use our own photos of school life, not bought pictures of children.</li>
<li>We never put a child's name next to their photo. Names that showed on uniforms have been covered.</li>
<li>We do not show close-up photos of children in therapy sessions without consent.</li>
<li>Location and camera details are removed from every photo.</li>
<li><?= tbc('parents have given consent for the photos used here') ?></li>
</ul>
<h2>Would you like a photo removed?</h2>
<p>Tell us which photo and we will take it down. Write to <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a> or call <a href="<?= tel($site['phones'][0]) ?>"><?= e($site['phones'][0]) ?></a>. You do not need to give a reason.</p>
<h2>Visitors, volunteers and student teachers</h2>
<p>Everyone who applies to volunteer or train with us agrees to a safeguarding check.</p>
<h2>Worried about a child?</h2>
<p>Please call the school at once on <a href="<?= tel($site['phones'][0]) ?>"><?= e($site['phones'][0]) ?></a>. <?= tbc('name or role of the safeguarding lead') ?> If a child is in immediate danger, call the police on <a href="tel:999">999</a>. The Uganda Child Helpline is free on <a href="tel:116">116</a>.</p>
</div></section>
