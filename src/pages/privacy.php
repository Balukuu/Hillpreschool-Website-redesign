<?= page_head('Privacy notice', 'What we ask for on this website, why we ask, and the choices you have.') ?>
<section class="band"><div class="wrap narrow prose">
<p class="notice"><strong><?= tbc('the school should review and approve this notice') ?></strong></p>
<p>We follow Uganda's Data Protection and Privacy Act, 2019. This page explains how in plain words.</p>
<h2>What we collect</h2>
<ul>
<li><strong>Application form:</strong> your child's name, date of birth, gender, class and school, your contact details, and any learning or health needs you choose to share.</li>
<li><strong>Visit, sponsorship, volunteer and contact forms:</strong> your name, contact details and what you write to us. Volunteers may also send a CV or letter.</li>
<li><strong>Parent updates:</strong> your name, your WhatsApp number or email, and your child's class if you give it.</li>
</ul>
<h2>Why we need it</h2>
<p>We use your details only to answer you, handle an application, arrange a visit, or send updates you asked for. We do not sell them, and we do not use them for advertising.</p>
<h2>Health and learning needs</h2>
<p>This is sensitive information. Sharing it on the form is your choice. Only the people who handle admissions and support should read it. You can always tell us in person instead.</p>
<h2>Where it goes</h2>
<?php if (FORMS_ENDPOINT !== ''): ?>
<p>Your message is sent by secure connection to the school's email, through a form service called FormSubmit (formsubmit.co). The service passes it on and keeps a copy for 30 days. The school keeps its own copy in its email inbox. Health or learning details travel the same way, so you can always tell us in person instead. Documents are not sent through the form: please email them to <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a> or bring them to the school.</p>
<?php else: ?>
<p>Your message is sent by secure connection to the school's email. A copy, with any documents, is kept in a private folder on our web server that visitors cannot open.</p>
<?php endif ?>
<h2>How long we keep it</h2>
<ul>
<li>Applications: <?= tbc('for example 12 months if the child does not join') ?></li>
<li>Other messages: <?= tbc('for example 12 months') ?></li>
<li>Parent updates: until you ask us to stop.</li>
</ul>
<h2>Cookies and tracking</h2>
<p>This website has no advertising or tracking. <?= FORMS_ENDPOINT !== '' ? '' : 'Pages with a form use one small cookie to keep the form safe. It is deleted when you close your browser. ' ?>If you turn on Easy read, your own device remembers that choice. Google may collect data if you choose to open the map.</p>
<h2>Your rights</h2>
<p>You can ask to see your information, correct it, or have it deleted. You can also withdraw your consent. Write to <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a> or call <a href="<?= tel($site['phones'][0]) ?>"><?= e($site['phones'][0]) ?></a>. <?= tbc('name or role of the person responsible for data protection') ?></p>
<p>If you are not happy with our answer, you can complain to the Personal Data Protection Office of Uganda.</p>
</div></section>
