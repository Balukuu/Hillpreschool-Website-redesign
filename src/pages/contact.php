<?= page_head('Talk to us', 'Call, send a WhatsApp message, write or walk in. We are happy to hear from you.', 'school-entrance', '<a class="btn btn-dark" href="' . tel($site['phones'][0]) . '">' . icon('phone') . ' Call the school</a> <a class="btn btn-line" href="' . wa() . '">' . icon('chat') . ' WhatsApp</a>') ?>

<section class="band">
<div class="wrap">
<?= heading('Reach the right person', 'Direct school contacts', 'Call or message us directly, or send a note using the form below.') ?>
<ul class="contact-cards">
<?php if (!empty($site['phoneContacts'])): foreach ($site['phoneContacts'] as $c): ?>
<li><span class="service-icon"><?= icon('phone') ?></span><div><h3><?= e($c['label']) ?></h3><p class="contact-links"><?php foreach ($c['numbers'] as $p): ?><a href="<?= tel($p) ?>"><?= e($p) ?></a><?php endforeach ?></p></div></li>
<?php endforeach; endif ?>
<li><span class="service-icon"><?= icon('chat') ?></span><div><h3>WhatsApp &amp; Email</h3><p class="contact-links"><a href="<?= wa() ?>">Message on WhatsApp</a><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p></div></li>
<li><span class="service-icon"><?= icon('pin') ?></span><div><h3>Visit our campus</h3><p><?= e($site['streetAddress']) ?>, Naguru, Kampala<br><span class="small"><?= e($site['poBox']) ?></span></p></div></li>
</ul>

<div class="split top contact-grid">
<div><h2>Send a message</h2><?= form('contact') ?></div>
<aside class="contact-panel">
<h2>Getting here</h2>
<p>We are on Lower Naguru East Road in Naguru, Nakawa Division. Look for the four-storey cream and grey building.</p>
<h3>School details</h3>
<?= contact_list() ?>
<p class="buttons"><a class="btn btn-line" href="#map">See campus map</a></p>
</aside>
</div>
</div>
</section>

<section class="band sky" id="map">
<div class="wrap">
<?= heading('Location', 'Find us on the map', 'Plot 10–12 Lower Naguru East Road, Naguru, Kampala.') ?>
<div class="map" data-map="https://www.google.com/maps?q=<?= rawurlencode($site['mapQuery']) ?>&amp;output=embed">
<div class="map-inner">
<?= img('school-from-the-road', '(min-width: 72rem) 1120px, 92vw') ?>
<div class="map-cover"><?= icon('pin') ?><p><strong><?= e($site['streetAddress']) ?></strong><br>Naguru, Kampala</p><button class="btn btn-dark" type="button">Show the map</button><p class="small">The map comes from Google, which may then collect data about your visit.</p></div>
</div>
</div>
<p class="buttons"><a class="btn btn-line" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($site['mapQuery']) ?>" rel="noopener">Open in Google Maps</a></p>
</div>
</section>

<section class="band cream" id="updates">
<div class="wrap narrow">
<?= heading('Parent updates', 'Term dates and reminders, sent to you', 'Sign up for school news by WhatsApp or email.') ?>
<?= form('updates') ?>
</div>
</section>
