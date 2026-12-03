<?php
$a = ['@type' => 'NewsArticle', 'headline' => $n['title'], 'description' => $n['summary'], 'datePublished' => $n['date'], 'articleSection' => $n['category'], 'mainEntityOfPage' => $site['url'] . $url,
    'author' => ['@id' => $site['url'] . '/#school'], 'publisher' => ['@id' => $site['url'] . '/#school'], 'image' => origin($site['url']) . share_image($n['image'] ?: 'pupils-singing-playground')];
$schema[] = $a;
$others = array_slice(array_values(array_filter($news, fn($o) => $o['slug'] !== $n['slug'])), 0, 3);
?>
<?= page_head($n['title'], e($n['category']) . ' <span aria-hidden="true">·</span> <time datetime="' . $n['date'] . '">' . nice_date($n['date']) . '</time>') ?>

<article class="band">
<div class="wrap narrow prose">
<?php if ($n['image']): ?><figure<?= photo($n['image'])['w'] < 480 ? ' class="small-photo"' : '' ?>><?= img($n['image'], '(min-width: 50rem) 720px, 92vw', ['class' => 'frame', 'alt' => alt($n['image'], $n['imageAlt'] ?? '')]) ?><?php if (!empty($n['caption'])): ?><figcaption><?= e($n['caption']) ?></figcaption><?php endif ?></figure><?php endif ?>
<p class="lead"><?= e($n['summary']) ?></p>
<?= markdown($n['body']) ?>
<p><a class="more" href="<?= u('/news/') ?>">All news and events</a></p>
</div>
</article>

<section class="band sky"><div class="wrap"><h2>More news</h2><div class="cards"><?php foreach ($others as $o) echo news_card($o) ?></div></div></section>
