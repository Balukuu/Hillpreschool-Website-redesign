<section class="page-head about-hero support-hero">
<div class="wrap about-hero-grid">
<div class="page-head-text">
<h1>Help a child <em>learn</em> and belong</h1>
<p class="lead">We keep <?= e($site['name']) ?> affordable and open to children of all abilities. Friends, sponsors, partners and volunteers help make that possible every term.</p>
<p class="buttons"><a class="btn btn-primary" href="#pledge">Sponsor or partner</a> <a class="btn btn-line" href="#volunteer">Volunteer or train here</a></p>
</div>
<div class="about-hero-media">
<div class="about-hero-main"><?= img('pupils-singing-playground', '(min-width: 60rem) 460px, 92vw', ['eager' => true]) ?></div>
<div class="about-motto-card">
<span class="service-icon" aria-hidden="true"><?= icon('people') ?></span>
<div>
<p class="about-motto-label">Personal &amp; transparent</p>
<p class="about-motto-quote">Talk to our team — no online checkout</p>
</div>
</div>
</div>
</div>
</section>

<section class="band">
<div class="wrap">
<?= heading('Ways to help', 'Choose what suits you', 'Whether you give financially, donate learning materials or offer your time, we talk through every gift with you personally.') ?>
<ul class="help-ways">
<li>
<span class="service-icon" aria-hidden="true"><?= icon('heart') ?></span>
<div>
<span class="service-cat">Individual or family</span>
<h3>Sponsor a child’s education</h3>
<p>Help cover schooling or therapy support for a learner who needs a hand. Tell us what you have in mind and we will walk you through how sponsorship works.</p>
<p class="service-foot"><a class="more" href="#pledge" data-choose="Sponsor a child">Sponsor a child</a></p>
</div>
</li>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('people') ?></span>
<div>
<span class="service-cat">Companies, churches &amp; NGOs</span>
<h3>Partner on a school project</h3>
<p>Fund a tangible need on campus — such as therapy equipment, our swimming programme, classroom resources or the Special Needs Centre.</p>
<p class="service-foot"><a class="more" href="#pledge" data-choose="Fund a project">Fund a project</a></p>
</div>
</li>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('book') ?></span>
<div>
<span class="service-cat">Practical items</span>
<h3>Give in kind</h3>
<p>Storybooks, learning aids, musical instruments, sports kit and therapy tools are put straight to work by our pupils and teachers.</p>
<p class="service-foot"><a class="more" href="#pledge" data-choose="Give in kind">Offer something</a></p>
</div>
</li>
<li>
<span class="service-icon" aria-hidden="true"><?= icon('hand') ?></span>
<div>
<span class="service-cat">Time &amp; skills</span>
<h3>Volunteer or do school practice</h3>
<p>Share your skills in class, therapy, sport or music — or complete your college or university teaching practice alongside our experienced staff.</p>
<p class="service-foot"><a class="more" href="#volunteer">Apply to volunteer</a></p>
</div>
</li>
</ul>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('How giving works', 'You talk to a person, not a payment page', 'We never collect card or mobile-money payments through this website.') ?>
<ol class="steps">
<li><h3>Tell us your idea</h3><p>Fill in the short offer form below. No money is taken on this website.</p></li>
<li><h3>We contact you</h3><p>Our team agrees the details with you within 2 working days and shares how to complete your gift.</p></li>
<li><h3>You get a receipt</h3><p>The school issues an official receipt for your gift and keeps you connected to the impact.</p></li>
</ol>
</div>
</section>

<section class="band cream learn-section" id="pledge">
<div class="wrap">
<?= heading('Sponsor or partner', 'Tell us how you would like to help', 'Share a rough idea of what you have in mind and how you prefer us to reach you.') ?>
<div class="adm-form-grid">
<div class="adm-form-main"><?= form('pledge') ?></div>
<aside class="adm-side" aria-label="Giving reassurance">
<h3>Good to know</h3>
<ul class="adm-side-list">
<li><?= icon('clipboard') ?><span><strong>No online payment:</strong> this form simply introduces you to our team — no payment details are ever asked for here.</span></li>
<li><?= icon('people') ?><span><strong>All friends welcome:</strong> individuals, alumni, companies, churches and NGOs all partner with us.</span></li>
<li><?= icon('phone') ?><span><strong>Prefer a phone call first?</strong> Call us directly on <a href="<?= tel($site['phones'][0]) ?>"><?= e($site['phones'][0]) ?></a> or <a href="<?= wa('Hello, I would like to ask about supporting Hill Preparatory School.') ?>">message us on WhatsApp</a>.</span></li>
</ul>
</aside>
</div>
</div>
</section>

<section class="band learn-section" id="volunteer">
<div class="wrap">
<?= heading('Volunteer and school practice', 'Come and work with our pupils', 'Open to community volunteers and student teachers on school practice.') ?>
<div class="adm-form-grid">
<div class="adm-form-main"><?= form('volunteer') ?></div>
<aside class="adm-side" aria-label="Safeguarding and placement details">
<h3>Working safely with children</h3>
<ul class="adm-side-list">
<li><?= icon('heart') ?><span><strong>Safeguarding first:</strong> everyone who works with our pupils completes a safeguarding check before starting.</span></li>
<li><?= icon('book') ?><span><strong>Where you can help:</strong> mainstream classrooms, the Special Needs Centre, therapy support, sports or music and drama.</span></li>
<li><?= icon('clipboard') ?><span><strong>Documents:</strong> <?= FORMS_ENDPOINT !== '' ? 'student teachers can email a CV or college introduction letter to ' . e($site['email']) . '.' : 'student teachers can attach a CV or college introduction letter right in the form.' ?></span></li>
</ul>
<p class="buttons"><a class="btn btn-line" href="<?= u('/safeguarding/') ?>">Read safeguarding policy</a></p>
</aside>
</div>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('Thank you', 'The partners beside us', 'Grateful for the institutions, hospitals, universities, clubs, parishes and school networks walking with Hill Prep.') ?>
<?= partners() ?>
</div>
</section>

<section class="band red">
<div class="wrap split">
<div><h2>Want to visit before you partner?</h2><p class="lead">Come and see our classrooms, Special Needs Centre and campus in Naguru firsthand.</p></div>
<p class="buttons"><a class="btn btn-white" href="<?= u('/admissions/#visit') ?>">Book a campus visit</a> <a class="btn btn-line" href="<?= u('/contact/') ?>">Contact us</a></p>
</div>
</section>
