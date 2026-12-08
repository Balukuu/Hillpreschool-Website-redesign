<?php
$a = ['@type' => 'NewsArticle', 'headline' => $n['title'], 'description' => $n['summary'], 'datePublished' => $n['date'], 'articleSection' => $n['category'], 'mainEntityOfPage' => $site['url'] . $url,
    'author' => ['@id' => $site['url'] . '/#school'], 'publisher' => ['@id' => $site['url'] . '/#school'], 'image' => origin($site['url']) . share_image($n['image'] ?: 'pupils-singing-playground', $meta['card'] ?? [], str_replace('/', '-', trim($url, '/')))];
$schema[] = $a;
$others = array_slice(array_values(array_filter($news, fn($o) => $o['slug'] !== $n['slug'])), 0, 3);
?>
<section class="page-head article-hero">
<div class="wrap narrow">
<p class="eyebrow"><?= e($n['category']) ?> <span aria-hidden="true">·</span> <time datetime="<?= $n['date'] ?>"><?= nice_date($n['date']) ?></time></p>
<h1><?= e($n['title']) ?></h1>
<p class="lead"><?= e($n['summary']) ?></p>
</div>
</section>

<article class="band article-body">
<div class="wrap narrow prose article-card">
<?php if ($n['image']): ?><figure<?= photo($n['image'])['w'] < 480 ? ' class="small-photo"' : '' ?>><?= img($n['image'], '(min-width: 50rem) 720px, 92vw', ['class' => 'frame', 'alt' => alt($n['image'], $n['imageAlt'] ?? ''), 'eager' => true]) ?><?php if (!empty($n['caption'])): ?><figcaption><?= e($n['caption']) ?></figcaption><?php endif ?></figure><?php endif ?>
<?= markdown($n['body']) ?>
<div class="article-foot">
<a class="btn btn-line" href="<?= u('/news/') ?>">← All news and events</a>
<a class="btn btn-primary" href="<?= u('/admissions/#visit') ?>">Visit <?= e($site['shortName']) ?></a>
</div>
</div>
</article>

<section class="band sky">
<div class="wrap">
<?= heading('Keep reading', 'More stories from school life') ?>
<div class="cards"><?php foreach ($others as $o) echo news_card($o) ?></div>
</div>
</section>
