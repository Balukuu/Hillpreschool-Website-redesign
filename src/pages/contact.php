<?= page_head('Talk to us', 'Call, send a WhatsApp message, write or walk in. We are happy to hear from you.', 'school-entrance', '<a class="btn btn-dark" href="' . tel($site['phones'][0]) . '">' . icon('phone') . ' Call the school</a> <a class="btn btn-line" href="' . wa() . '">' . icon('chat') . ' WhatsApp</a>') ?>

<section class="band">
<div class="wrap split top">
<div><h2>Send a message</h2><?= form('contact') ?></div>
<div><h2>Contact details</h2><?= contact_list() ?>
<h2>Getting here</h2><p>We are on Lower Naguru East Road in Naguru, Nakawa Division. Look for the four-storey cream and grey building.</p></div>
</div>
</section>

<section class="band sky" id="map">
<div class="wrap">
<h2>Find us on the map</h2>
<div class="map" data-map="https://www.google.com/maps?q=<?= rawurlencode($site['mapQuery']) ?>&amp;output=embed">
<?= img('school-from-the-road', '(min-width: 72rem) 1120px, 92vw') ?>
<div class="map-cover"><?= icon('pin') ?><p><strong><?= e($site['streetAddress']) ?></strong><br>Naguru, Kampala</p><button class="btn btn-dark" type="button">Show the map</button><p class="small">The map comes from Google, which may then collect data about your visit.</p></div>
</div>
<p><a class="more" href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($site['mapQuery']) ?>" rel="noopener">Open in Google Maps for directions</a></p>
</div>
</section>

<section class="band cream" id="updates">
<div class="wrap narrow">
<?= heading('Parent updates', 'Term dates and reminders, sent to you', 'Sign up for school news by WhatsApp or email.') ?>
<?= form('updates') ?>
</div>
</section>
