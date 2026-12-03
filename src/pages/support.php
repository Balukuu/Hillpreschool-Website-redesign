<?= page_head('Help a child learn', 'We keep our school affordable and open to children of all abilities. Support from friends and partners helps us do that.', 'pupils-singing-square', '<a class="btn btn-dark" href="#pledge">Tell us how you would like to help</a>') ?>

<section class="band">
<div class="wrap">
<?= heading('Ways to help', 'Choose what suits you') ?>
<ul class="help-ways">
<li><?= icon('heart') ?><div><h3>Sponsor a child's education</h3><p>Help with a child's schooling. Tell us what you would like to give and we will talk you through it.</p><p><a class="more" href="#pledge" data-choose="Sponsor a child">Sponsor a child</a></p></div></li>
<li><?= icon('people') ?><div><h3>Partner with us</h3><p>Companies, churches and NGOs can fund a project, such as therapy equipment, the swimming programme or the Special Needs Centre.</p><p><a class="more" href="#pledge" data-choose="Fund a project">Fund a project</a></p></div></li>
<li><?= icon('book') ?><div><h3>Give in kind</h3><p>Books, learning aids, sports kit and therapy equipment are all useful.</p><p><a class="more" href="#pledge" data-choose="Give in kind">Offer something</a></p></div></li>
<li><?= icon('hand') ?><div><h3>Volunteer or train here</h3><p>Give your time, or do your school practice with us as a student teacher.</p><p><a class="more" href="#volunteer">Apply to volunteer</a></p></div></li>
</ul>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('How giving works', 'You talk to a person, not a payment page') ?>
<ol class="steps three">
<li><h3>Tell us your idea</h3><p>Fill in the form below. No money is taken on this website.</p></li>
<li><h3>We contact you</h3><p>Our team agrees the details with you within 2 working days. <?= tbc('show bank details here, or "we will send details"') ?></p></li>
<li><h3>You get a receipt</h3><p>The school gives you a receipt for your gift.</p></li>
</ol>
</div>
</section>

<section class="band cream" id="pledge">
<div class="wrap narrow">
<?= heading('Sponsor or partner', 'Tell us how you would like to help') ?>
<?= form('pledge') ?>
</div>
</section>

<section class="band" id="volunteer">
<div class="wrap narrow">
<?= heading('Volunteer and school practice', 'Come and work with us', 'For volunteers and for student teachers on school practice. Everyone agrees to a safeguarding check.') ?>
<?= form('volunteer') ?>
</div>
</section>

<section class="band sky">
<div class="wrap">
<?= heading('Thank you', 'The partners beside us') ?>
<?= partners() ?>
</div>
</section>
