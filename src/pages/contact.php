<section class="page-head about-hero contact-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>We are always <em>happy</em> to talk</h1>
<p class="lead">Call, send a WhatsApp message, write an email or walk into our Naguru campus. Whether you are a parent, partner or neighbour, we would love to hear from you.</p>
<p class="buttons"><a class="btn btn-primary" href="<?= tel($site['phones'][0]) ?>"><?= icon('phone') ?> Call the school</a> <a class="btn btn-line" href="<?= wa() ?>"><?= icon('chat') ?> WhatsApp us</a> <a class="btn btn-line" href="#map">Campus map</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('school-entrance', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('clock') ?></span>
<div>
<p class="about-motto-label">School office hours</p>
<p class="about-motto-quote"><?= is_tbc($site['hours']) ? 'Open weekdays' : e($site['hours']) ?></p>
</div>
</div>
</div>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Reach the right person', 'Direct school contacts', 'Speak directly with our leadership team, message us on WhatsApp or send a note using the form below.') ?>
<ul class="contact-cards">
<?php if (!empty($site['phoneContacts'])): foreach ($site['phoneContacts'] as $c): ?>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('phone') ?></span>
<div>
<span class="service-cat">Direct line</span>
<h3><?= e($c['label']) ?></h3>
<p class="contact-links"><?php foreach ($c['numbers'] as $p): ?><a href="<?= tel($p) ?>"><?= e($p) ?></a><?php endforeach ?></p>
</div>
</li>
<?php endforeach; endif ?>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('chat') ?></span>
<div>
<span class="service-cat">Quick messages</span>
<h3>WhatsApp &amp; Email</h3>
<p class="contact-links"><a href="<?= wa() ?>">Message on WhatsApp</a><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p>
</div>
</li>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('pin') ?></span>
<div>
<span class="service-cat">Walk-ins welcome</span>
<h3>Visit our campus</h3>
<p><?= e($site['streetAddress']) ?>, Naguru, Kampala<br><span class="small"><?= e($site['poBox']) ?></span></p>
</div>
</li>
</ul>

<div class="adm-form-grid contact-grid">
<div class="adm-form-main">
<h2>Send us a message</h2>
<p class="lead contact-form-lead">Choose a topic so your message goes straight to the right person at the school.</p>
<?= form('contact') ?>
</div>
<aside class="adm-side contact-panel" aria-label="Getting here">
<h3>Getting to our campus</h3>
<p>We are on Lower Naguru East Road in Naguru, Nakawa Division. Look for the four-storey cream and grey school building.</p>
<h4>All school details</h4>
<?= contact_list() ?>
<p class="buttons"><a class="btn btn-line" href="#map">See campus map</a></p>
</aside>
</div>
</div>
</section>

<section class="band sky learn-section" id="map">
<div class="wrap">
<div class="about-campus-head">
<?= heading('Location', 'Find us on the map', e($site['address'])) ?>
<p class="buttons"><a class="btn btn-line" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($site['mapQuery']) ?>" rel="noopener">Open in Google Maps</a></p>
</div>
<div class="map" data-map="https://www.google.com/maps?q=<?= rawurlencode($site['mapQuery']) ?>&amp;output=embed">
<div class="map-inner">
<?= img('school-from-the-road', '(min-width: 72rem) 1120px, 92vw') ?>
<div class="map-cover"><?= icon('pin') ?><p><strong><?= e($site['streetAddress']) ?></strong><br>Naguru, Kampala</p><button class="btn btn-primary" type="button">Show interactive map</button><p class="small">The map loads from Google only after you click, so your visit stays private until you choose.</p></div>
</div>
</div>
</div>
</section>

<section class="band cream learn-section" id="updates">
<div class="wrap">
<?= heading('Parent updates', 'Term dates and reminders, sent to you', 'Stay in the loop by WhatsApp or email — choose whichever works best for your family.') ?>
<div class="adm-form-grid">
<div class="adm-form-main"><?= form('updates') ?></div>
<aside class="adm-side" aria-label="About parent updates">
<h3>What we send</h3>
<ul class="adm-side-list">
<li><?= icon('calendar') ?><span><strong>Term dates:</strong> opening days, half-term breaks and closing reminders.</span></li>
<li><?= icon('trophy') ?><span><strong>School events:</strong> sports galas, cultural days, health camps and parent meetings.</span></li>
<li><?= icon('heart') ?><span><strong>Easy to stop anytime:</strong> no spam — simply tell the school whenever you wish to stop receiving messages.</span></li>
</ul>
</aside>
</div>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Looking to apply or book a school tour?</h2><p class="lead">Head to our Admissions page to apply online or request a weekday visit.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/admissions/#visit') ?>">Book a visit</a> <a class="btn btn-line" href="<?= u('/admissions/#apply') ?>">Apply online</a></p>
</div>
</section>
