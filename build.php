<?php
/**
 * Builds the plain HTML, CSS and JS website into public_html/.
 *
 *   php build.php               build everything
 *   php build.php --if-changed  build only when something changed (use this in the hosting cron job)
 *   php build.php --out=/path   write somewhere else than ./public_html
 *   php build.php --base=/sub   prefix all site-relative URLs (for GitHub Pages subpaths)
 *   php build.php --url=https://... override the canonical site URL from data/site.json
 *   php build.php --forms=formsubmit  for hosting without PHP (GitHub Pages): forms go to the school's
 *                                     email in data/site.json through formsubmit.co instead of forms/submit.php
 *
 * If a data file has a mistake, the build stops and the live site stays as it was.
 */
declare(strict_types=1);
const ROOT = __DIR__;
date_default_timezone_set('Africa/Kampala');
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
set_exception_handler(function (Throwable $e) { stop($e->getMessage() . " ({$e->getFile()}:{$e->getLine()})"); });
set_error_handler(function ($no, $msg, $file, $line) { if (error_reporting() & $no) throw new ErrorException($msg, 0, $no, $file, $line); return true; });

$opt = getopt('', ['if-changed', 'out:', 'base:', 'url:', 'forms:']);
define('OUT', rtrim($opt['out'] ?? (is_dir(ROOT . '/public_html') ? ROOT . '/public_html' : dirname(ROOT) . '/public_html'), '/\\'));
$base = isset($opt['base']) ? trim($opt['base'], '/') : '';
define('BASE', $base === '' ? '' : "/$base");
define('SITE_URL_OVERRIDE', isset($opt['url']) ? rtrim($opt['url'], '/') : '');

function stop(string $msg): never
{
    $line = date('Y-m-d H:i') . "  NOT UPDATED: $msg\n";
    @file_put_contents(ROOT . '/storage/build-log.txt', $line);
    fwrite(STDERR, "\n$line"); exit(1);
}
if (!extension_loaded('gd') || !extension_loaded('mbstring')) stop('PHP needs the gd and mbstring extensions.');

/* ---------- Only when changed ---------- */
function newest(string $dir): int
{
    $t = 0;
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) $t = max($t, $f->getMTime());
    return $t;
}
$stamp = ROOT . '/storage/last-build';
$sources = array_map(fn($d) => newest(ROOT . "/$d"), ['data', 'photos', 'src', 'forms']);
$fingerprint = date('Y-m-d') . ' ' . max([...$sources, filemtime(__FILE__)]) . ' ' . count(glob(ROOT . '/photos/*')); // the date, so that past events drop off
if (isset($opt['if-changed']) && is_file($stamp) && file_get_contents($stamp) === $fingerprint) exit(0);

/* ---------- Data ---------- */
function data(string $name): array
{
    static $cache = [];
    if (isset($cache[$name])) return $cache[$name];
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string)file_get_contents(ROOT . "/data/$name.json"));
    $d = json_decode($raw, true);
    if (!is_array($d)) stop("data/$name.json has a typing mistake (" . json_last_error_msg() . '). Check for a missing comma or quotation mark.');
    if ($name === 'site' && SITE_URL_OVERRIDE !== '') $d['url'] = SITE_URL_OVERRIDE;
    return $cache[$name] = $d;
}
function u(string $path = '/'): string { return BASE . ($path === '' || $path[0] === '/' ? $path : "/$path"); }
function origin(string $url): string { $p = parse_url($url); return ($p['scheme'] ?? 'https') . '://' . ($p['host'] ?? '') . (isset($p['port']) ? ":{$p['port']}" : ''); }
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function is_tbc(?string $s): bool { return $s === null || trim($s) === '' || stripos($s, 'TO CONFIRM') !== false; }
function tbc(string $what): string { return '<span class="tbc">[TO CONFIRM: ' . e($what) . ']</span>'; }
function nice_date(string $d): string { return date('j F Y', strtotime($d)); }
function tel(string $p): string { return 'tel:' . preg_replace('/[^+\d]/', '', $p); }
function wa(string $text = ''): string { return 'https://wa.me/' . preg_replace('/\D/', '', data('site')['whatsapp']) . ($text ? '?text=' . rawurlencode($text) : ''); }

$site = data('site');
if (($opt['forms'] ?? '') !== '' && $opt['forms'] !== 'formsubmit') stop('--forms only accepts "formsubmit".');
define('FORMS_ENDPOINT', ($opt['forms'] ?? '') === 'formsubmit' ? 'https://formsubmit.co/ajax/' . $site['email'] : '');
$CATEGORIES = ['School life', 'Sports', 'Inclusion', 'Events', 'Notices'];
$news = data('news');
$seen = [];
foreach ($news as $i => &$n) {
    $where = 'data/news.json, item ' . ($i + 1) . ' "' . ($n['title'] ?? '') . '"';
    foreach (['title', 'date', 'category', 'summary', 'body'] as $k) if (empty($n[$k])) stop("$where: \"$k\" is missing.");
    $d = DateTime::createFromFormat('!Y-m-d', $n['date']);
    if (!$d || $d->format('Y-m-d') !== $n['date']) stop("$where: write the date like 2027-02-15.");
    if (!in_array($n['category'], $CATEGORIES, true)) stop("$where: the category must be one of: " . implode(', ', $CATEGORIES) . '.');
    $n['slug'] = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(($n['slug'] ?? '') ?: $n['title'])), '-');
    if ($n['slug'] === '' || isset($seen[$n['slug']])) stop("$where: two stories have the same web address. Change the title or \"slug\".");
    $seen[$n['slug']] = 1;
    $n['image'] = preg_replace('/\.(jpe?g|png|webp)$/i', '', $n['image'] ?? '');
    $n['body'] = is_array($n['body']) ? implode("\n\n", $n['body']) : $n['body'];
}
unset($n);
usort($news, fn($a, $b) => strcmp($b['date'], $a['date']));

$events = [];
foreach (data('events') as $i => $ev) {
    if (empty($ev['title'])) stop('data/events.json, item ' . ($i + 1) . ': "title" is missing.');
    $ev += ['date' => '', 'endDate' => '', 'time' => '', 'place' => '', 'type' => 'Event'];
    foreach (['date', 'endDate'] as $k) {
        if (is_tbc($ev[$k])) { $ev[$k] = ''; continue; }
        $d = DateTime::createFromFormat('!Y-m-d', $ev[$k]);
        if (!$d || $d->format('Y-m-d') !== $ev[$k]) stop("data/events.json, \"{$ev['title']}\": write the date like 2027-02-15.");
    }
    if ($ev['date'] && ($ev['endDate'] ?: $ev['date']) < date('Y-m-d')) continue;
    $events[] = $ev;
}
usort($events, fn($a, $b) => strcmp($a['date'] ?: '9999', $b['date'] ?: '9999'));

/* ---------- Files ---------- */
$written = [];
function put(string $path, string $content): void
{
    global $written;
    $written[] = $path;
    $full = OUT . "/$path";
    if (is_file($full) && file_get_contents($full) === $content) return;
    if (!is_dir(dirname($full))) mkdir(dirname($full), 0755, true);
    file_put_contents("$full.tmp", $content);
    rename("$full.tmp", $full);
}

/* ---------- Photos ---------- */
function photo(string $slug): array
{
    static $cache = [];
    if (isset($cache[$slug])) return $cache[$slug];
    $src = null;
    foreach (['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG'] as $x) if (is_file(ROOT . "/photos/$slug.$x")) { $src = ROOT . "/photos/$slug.$x"; break; }
    if (!$src) stop("The photo \"$slug\" is not in the photos folder.");
    $hash = substr(md5_file($src), 0, 6);
    [$w0, $h0] = getimagesize($src);
    $turn = 0;
    if (function_exists('exif_read_data') && preg_match('/jpe?g$/i', $src)) {
        $turn = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($src)['Orientation'] ?? 1] ?? 0;
    }
    if (abs($turn) === 90) [$w0, $h0] = [$h0, $w0];
    $max = min($w0, 1920);
    $widths = array_values(array_filter([480, 960, 1440, 1920], fn($w) => $w <= $max));
    if (!$widths || $max - end($widths) >= 100) $widths[] = $max; // never enlarge a small photo
    $dir = OUT . '/assets/img';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $im = null;
    $load = function () use (&$im, $src, $turn) {
        if ($im) return $im;
        $im = imagecreatefromstring(file_get_contents($src));
        imagepalettetotruecolor($im);
        return $im = $turn ? imagerotate($im, $turn, 0) : $im;
    };
    // Only pixels are saved, so location and camera details never reach the website.
    foreach ($widths as $w) {
        $f = "$dir/$slug-$hash-$w.webp";
        if (is_file($f)) continue;
        $s = imagescale($load(), $w, (int)round($w * $h0 / $w0), IMG_BICUBIC);
        for ($q = 76; $q >= 36; $q -= 8) { imagewebp($s, $f, $q); clearstatcache(true, $f); if (filesize($f) < ($w > 1440 ? 300000 : 190000)) break; }
    }
    $jw = max(array_filter($widths, fn($w) => $w <= 960) ?: [$widths[0]]);
    $jpg = "$slug-$hash-$jw.jpg";
    if (!is_file("$dir/$jpg")) {
        $s = imagescale($load(), $jw, (int)round($jw * $h0 / $w0), IMG_BICUBIC);
        imageinterlace($s, true);
        for ($q = 78; $q >= 46; $q -= 8) { imagejpeg($s, "$dir/$jpg", $q); clearstatcache(true, "$dir/$jpg"); if (filesize("$dir/$jpg") < 200000) break; }
    }
    return $cache[$slug] = [
        'w' => $w0, 'h' => $h0, 'jpg' => u("/assets/img/$jpg"), 'full' => u("/assets/img/$slug-$hash-" . end($widths) . '.webp'),
        'set' => implode(', ', array_map(fn($w) => u("/assets/img/$slug-$hash-$w.webp") . " {$w}w", $widths)), 'files' => array_merge([$jpg], array_map(fn($w) => "$slug-$hash-$w.webp", $widths)),
    ];
}
function alt(string $slug, string $fallback = ''): string
{
    $a = data('photos')[$slug]['alt'] ?? $fallback;
    if ($a === '') stop("The photo \"$slug\" needs a description. Add \"imageAlt\" to the news story.");
    return $a;
}
function img(string $slug, string $sizes = '100vw', array $o = []): string
{
    $p = photo($slug);
    $GLOBALS['USED'][$slug][$GLOBALS['CURRENT'] ?? ''] = 1;
    $load = !empty($o['eager']) ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"';
    return '<picture' . (empty($o['class']) ? '' : ' class="' . $o['class'] . '"') . '><source type="image/webp" srcset="' . $p['set'] . '" sizes="' . $sizes . '">'
        . '<img src="' . $p['jpg'] . '" alt="' . e($o['alt'] ?? alt($slug)) . '" width="' . $p['w'] . '" height="' . $p['h'] . '" ' . $load . '></picture>';
}
/** 1200x630 picture that WhatsApp, X, Facebook and LinkedIn show when a page link is shared. */
function share_fonts(): ?array
{
    static $pair = false;
    if ($pair !== false) return $pair;
    $find = function (array $paths): ?string {
        foreach ($paths as $p) if (is_file($p)) return $p;
        return null;
    };
    $bold = $find([
        ROOT . '/src/fonts/share-bold.ttf',
        'C:/Windows/Fonts/segoeuib.ttf',
        'C:/Windows/Fonts/arialbd.ttf',
        '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        '/usr/share/fonts/liberation-sans/LiberationSans-Bold.ttf',
        '/usr/share/fonts/dejavu-sans-fonts/DejaVuSans-Bold.ttf',
        '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf',
    ]);
    $reg = $find([
        ROOT . '/src/fonts/share-regular.ttf',
        'C:/Windows/Fonts/segoeui.ttf',
        'C:/Windows/Fonts/arial.ttf',
        '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
        '/usr/share/fonts/liberation-sans/LiberationSans-Regular.ttf',
        '/usr/share/fonts/dejavu-sans-fonts/DejaVuSans.ttf',
        '/usr/share/fonts/dejavu/DejaVuSans.ttf',
    ]) ?? $bold;
    return $pair = ($bold && function_exists('imagettftext')) ? [$bold, $reg] : null;
}
function ttf_advance(float $size, string $font, string $text): int
{
    if ($text === '') return 0;
    $b1 = imagettfbbox($size, 0, $font, $text . 'I');
    $b2 = imagettfbbox($size, 0, $font, 'I');
    return ($b1[2] - $b1[0]) - ($b2[2] - $b2[0]);
}
function fill_rrect($im, int $x, int $y, int $w, int $h, int $r, int $col): void
{
    imagefilledrectangle($im, $x + $r, $y, $x + $w - $r - 1, $y + $h - 1, $col);
    imagefilledrectangle($im, $x, $y + $r, $x + $w - 1, $y + $h - $r - 1, $col);
    $d = $r * 2;
    imagefilledellipse($im, $x + $r, $y + $r, $d, $d, $col);
    imagefilledellipse($im, $x + $w - $r - 1, $y + $r, $d, $d, $col);
    imagefilledellipse($im, $x + $r, $y + $h - $r - 1, $d, $d, $col);
    imagefilledellipse($im, $x + $w - $r - 1, $y + $h - $r - 1, $d, $d, $col);
}
function split_headline_card(string $title, string $sub): array
{
    $words = preg_split('/\s+/', trim($title));
    $n = count($words);
    if ($n <= 3) return ['', '', $title, $sub];
    $goldCount = $n >= 6 ? 3 : 2;
    $gold = implode(' ', array_slice($words, -$goldCount));
    $rest = array_slice($words, 0, -$goldCount);
    $cut = (int)ceil(count($rest) * .68);
    $line1 = implode(' ', array_slice($rest, 0, $cut));
    $prefix = array_slice($rest, $cut);
    return [$line1, $prefix ? implode(' ', $prefix) . ' ' : '', rtrim($gold, '.') . '.', $sub];
}
function share_image(string $slug, array $card = [], string $key = ''): string
{
    $defaultCard = ['Every Child Belongs Here,', 'Where ', 'Abilities Shine.', 'Nursery, Primary & Special Needs  ·  Naguru, Kampala'];
    [$line1, $line2Pre, $line2Gold, $sub] = $card ?: $defaultCard;
    $src = glob(ROOT . "/photos/$slug.*")[0] ?? glob(ROOT . '/photos/pupils-singing-playground.*')[0];
    [$sw0, $sh0] = getimagesize($src);
    if ($sw0 < 600) {
        $fallback = str_contains($slug, 'swim') ? 'pool-and-lawn' : 'pupils-singing-playground';
        $src = glob(ROOT . "/photos/$fallback.*")[0];
    }
    $fonts = share_fonts();
    $sig = md5_file($src) . md5_file(ROOT . '/src/img/icon-512.png') . json_encode([$line1, $line2Pre, $line2Gold, $sub, (bool)$fonts, 'v3']);
    $tag = $key ?: $slug;
    $name = "share-$tag-" . substr(md5($sig), 0, 6) . '.jpg';
    $f = OUT . "/assets/img/$name";
    if (!is_file($f)) {
        $im = imagecreatefromstring(file_get_contents($src));
        imagepalettetotruecolor($im);
        $k = max(1200 / imagesx($im), 630 / imagesy($im));
        $cw = (int)(1200 / $k); $ch = (int)(630 / $k);
        $o = imagecreatetruecolor(1200, 630);
        $focusY = $slug === 'pupils-garden-path' ? .58 : .22;
        imagecopyresampled($o, $im, 0, 0, intdiv(imagesx($im) - $cw, 2), (int)((imagesy($im) - $ch) * $focusY), 1200, 630, $cw, $ch);
        imagealphablending($o, true);

        // Smooth atmospheric top-right subtle vignette + deep midnight-navy bottom gradient
        for ($y = 0; $y < 180; $y++) {
            $t = 1 - ($y / 180);
            $a = 127 - (int)round(16 * $t * $t);
            if ($a < 127) imagefilledrectangle($o, 0, $y, 1199, $y, imagecolorallocatealpha($o, 10, 18, 52, $a));
        }
        $yStart = 205;
        for ($y = $yStart; $y < 630; $y++) {
            $t = ($y - $yStart) / (629 - $yStart);
            $ease = $t * $t * (3 - 2 * $t);
            $opacity = min(.94, $ease * .95);
            $a = 127 - (int)round($opacity * 127);
            imagefilledrectangle($o, 0, $y, 1199, $y, imagecolorallocatealpha($o, 11, 21, 62, $a));
        }

        if ($fonts) {
            [$bold, $reg] = $fonts;
            $s = data('site');
            $bTitle = strtoupper($s['name']);
            $bMotto = '“' . strtoupper($s['motto']) . '”';
            $tw1 = ttf_advance(11.5, $bold, $bTitle);
            $tw2 = ttf_advance(8.2, $reg, $bMotto);
            $pillW = max($tw1, $tw2) + 114;
            $pillH = 92;
            $pillX = 1200 - 46 - $pillW;
            $pillY = 40;

            // Supersampled 2x rounded white badge + clean non-overlapping soft shadow
            $pad = 16;
            $cw2 = ($pillW + $pad * 2) * 2;
            $ch2 = ($pillH + $pad * 2) * 2;
            $badge2x = imagecreatetruecolor($cw2, $ch2);
            imagealphablending($badge2x, false);
            imagesavealpha($badge2x, true);
            imagefill($badge2x, 0, 0, imagecolorallocatealpha($badge2x, 0, 0, 0, 127));
            for ($sh = 10; $sh >= 2; $sh -= 2) {
                $sa = 127 - (int)round((12 - $sh) * 2.2);
                fill_rrect($badge2x, $pad * 2 - $sh, $pad * 2 + 8 - $sh, $pillW * 2 + $sh * 2, $pillH * 2 + $sh * 2, 38 + $sh, imagecolorallocatealpha($badge2x, 8, 15, 46, $sa));
            }
            fill_rrect($badge2x, $pad * 2, $pad * 2, $pillW * 2, $pillH * 2, 38, imagecolorallocatealpha($badge2x, 255, 255, 255, 0));
            imagecopyresampled($o, $badge2x, $pillX - $pad, $pillY - $pad, 0, 0, $pillW + $pad * 2, $pillH + $pad * 2, $cw2, $ch2);

            // School crest inside white pill
            $crest = imagecreatefrompng(ROOT . '/src/img/icon-512.png');
            imagepalettetotruecolor($crest);
            imagecopyresampled($o, $crest, $pillX + 16, $pillY + 11, 34, 18, 66, 70, 444, 476);

            $navy = imagecolorallocate($o, 20, 33, 92);
            $muted = imagecolorallocate($o, 75, 80, 101);
            imagettftext($o, 11.5, 0, $pillX + 94, $pillY + 43, $navy, $bold, $bTitle);
            imagettftext($o, 8.2, 0, $pillX + 94, $pillY + 64, $muted, $reg, $bMotto);

            // Dynamic bottom-left two-tone headline + subtitle
            $white = imagecolorallocate($o, 255, 255, 255);
            $gold  = imagecolorallocate($o, 245, 197, 49);
            $subCol = imagecolorallocatealpha($o, 232, 240, 255, 10);
            $shad  = imagecolorallocatealpha($o, 5, 10, 32, 72);

            $pt = 40.0;
            while ($pt > 26.0 && max(ttf_advance($pt, $bold, $line1), ttf_advance($pt, $bold, $line2Pre . $line2Gold)) > 1076) {
                $pt -= 2.0;
            }
            $x0 = 60;
            $lineGap = (int)round($pt * 1.56);
            $y2 = 524;
            $y1 = $y2 - $lineGap;
            if ($line1 !== '') {
                imagettftext($o, $pt, 0, $x0, $y1 + 2, $shad, $bold, $line1);
                imagettftext($o, $pt, 0, $x0, $y1, $white, $bold, $line1);
            } else {
                $y2 = 508;
            }
            $preW = ttf_advance($pt, $bold, $line2Pre);
            if ($line2Pre !== '') {
                imagettftext($o, $pt, 0, $x0, $y2 + 2, $shad, $bold, $line2Pre);
                imagettftext($o, $pt, 0, $x0, $y2, $white, $bold, $line2Pre);
            }
            imagettftext($o, $pt, 0, $x0 + $preW, $y2 + 2, $shad, $bold, $line2Gold);
            imagettftext($o, $pt, 0, $x0 + $preW, $y2, $gold, $bold, $line2Gold);

            if ($sub !== '') {
                imagettftext($o, 16.5, 0, $x0, $y2 + 48, $shad, $reg, $sub);
                imagettftext($o, 16.5, 0, $x0, $y2 + 46, $subCol, $reg, $sub);
            }
        } else {
            $band = imagecreatefrompng(ROOT . '/src/img/share-band.png');
            imagecopy($o, $band, 0, 460, 0, 0, 1200, 170);
        }
        imageinterlace($o, true);
        imagejpeg($o, $f, 86);
    }
    $GLOBALS['KEEP'][] = $name;
    return u("/assets/img/$name");
}

/* ---------- Small pieces of page ---------- */
function icon(string $n): string
{
    static $i = [
        'speech' => '<path d="M4 5h13a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3h-6l-5 4v-4H4z"/><path d="M8 9h8M8 12h5"/>',
        'hand' => '<path d="M8 12V5.5a1.5 1.5 0 0 1 3 0V11V4a1.5 1.5 0 0 1 3 0v7V5.500a1.500 1.500 0 0 1 3 0V14c0 4-2 7-6 7-3 0-4.500-1.500-6-4l-2-3.500c-.8-1.500 1-2.500 2-1.500z"/>',
        'music' => '<path d="M9 18V6l11-2v12"/><circle cx="6.500" cy="18" r="2.500"/><circle cx="17.500" cy="16" r="2.500"/>',
        'wave' => '<path d="M2 13c2.500-2 4-2 6.500 0s4 2 6.500 0 4-2 7 0M2 18c2.500-2 4-2 6.500 0s4 2 6.500 0 4-2 7 0"/><circle cx="16" cy="6" r="2.200"/><path d="M5 10l5-4 3 4"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2.500h6V4M8.500 12l2 2 4.500-4.500M9 17.500h6"/>',
        'heart' => '<path d="M12 20S3.500 15 3.500 9A4.500 4.500 0 0 1 12 7a4.500 4.500 0 0 1 8.500 2c0 6-8.500 11-8.500 11z"/>',
        'pencil' => '<path d="M4 20l1-5L16 4l4 4L9 19zM14 6l4 4"/>',
        'home' => '<path d="M3 11l9-7 9 7M6 9v11h12V9M10 20v-6h4v6"/>',
        'people' => '<circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.500"/><path d="M2.500 20c0-4 2-6.500 5.500-6.500s5.500 2.500 5.500 6.500M15 14c4-.5 6.500 1.500 6.500 5.500"/>',
        'tools' => '<path d="M14 6.500a4 4 0 0 1 5.500-3.500L17 5.500 18.500 7 21 4.500A4 4 0 0 1 16 10L7 19.500a2 2 0 0 1-3-3L13.500 8M4 4l5 5M15 15l5 5"/>',
        'phone' => '<path d="M5 3h4l2 5-2.500 1.500a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'chat' => '<path d="M3 21l1.500-5A8.500 8.500 0 1 1 8 19.500z"/><path d="M8.500 9c0 4 2.500 6.500 6.500 6.500l.5-2-2-1-1 1c-1.500-.5-2-1-2.500-2.500l1-1-1-2z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M4 7l8 6 8-6"/>',
        'pin' => '<path d="M12 21s-7-6.500-7-11.500a7 7 0 0 1 14 0C19 14.500 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.500 2"/>',
        'calendar' => '<rect x="3.500" y="5" width="17" height="15.500" rx="2"/><path d="M3.500 10h17M8 2.500V7M16 2.500V7"/>',
        'trophy' => '<path d="M7 4h10v6a5 5 0 0 1-10 0zM7 6H3.500c0 3 1 5 4 5M17 6h3.500c0 3-1 5-4 5M12 15v3M8 21h8l-1-3H9z"/>',
        'book' => '<path d="M12 6C9.500 4 6 4 3 5v14c3-1 6.500-1 9 1 2.500-2 6-2 9-1V5c-3-1-6.500-1-9 1zM12 6v14"/>',
        'text' => '<path d="M3 19L8.500 5 14 19M5 14.500h7M15 19l3-8 3 8M16 16.500h4"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $i[$n] . '</svg>';
}
function social_logo(string $name): string
{
    static $ig = 0;
    return match ($name) {
        'Facebook' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="#1877F2" d="M24 12a12 12 0 1 0-13.88 11.85v-8.38H7.08V12h3.04V9.36c0-3 1.79-4.67 4.53-4.67 1.31 0 2.68.24 2.68.24v2.95h-1.51c-1.49 0-1.95.93-1.95 1.87V12h3.32l-.53 3.47h-2.79v8.38A12 12 0 0 0 24 12z"/></svg>',
        'Instagram' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><defs><radialGradient id="ig-' . (++$ig) . '" cx="30%" cy="107%" r="150%"><stop offset="0%" stop-color="#fdf497"/><stop offset="5%" stop-color="#fdf497"/><stop offset="45%" stop-color="#fd5949"/><stop offset="60%" stop-color="#d6249f"/><stop offset="90%" stop-color="#285AEB"/></radialGradient></defs><rect width="24" height="24" rx="6" fill="url(#ig-' . $ig . ')"/><rect x="3.7" y="3.7" width="16.6" height="16.6" rx="4.4" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="12" cy="12" r="3.9" fill="none" stroke="#fff" stroke-width="1.8"/><circle cx="17.1" cy="6.9" r="1.15" fill="#fff"/></svg>',
        'TikTok' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="6" fill="#0f1419"/><g transform="translate(3.1 2.6) scale(.76)"><path fill="#25F4EE" transform="translate(-.7 -.6)" d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3 0 .6.05.88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/><path fill="#FE2C55" transform="translate(.7 .6)" d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3 0 .6.05.88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/><path fill="#fff" d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.3 0 .6.05.88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></g></svg>',
        'YouTube' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="#FF0000" d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.55A3.02 3.02 0 0 0 .5 6.19 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.81 3.02 3.02 0 0 0 2.12 2.14c1.88.55 9.38.55 9.38.55s7.5 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.81z"/><path fill="#fff" d="M9.6 15.6V8.4l6.27 3.6-6.27 3.6z"/></svg>',
        'X' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="6" fill="#0f1419"/><path fill="#fff" d="M13.32 10.77 18.42 4.85h-1.21l-4.43 5.14-3.54-5.14H5.16l5.35 7.78-5.35 6.22h1.21l4.68-5.44 3.74 5.44h4.08l-5.55-8.08zm-1.66 1.92-.54-.77-4.32-6.18h1.86l3.48 4.98.54.77 4.53 6.48h-1.86l-3.69-5.28z"/></svg>',
        'LinkedIn' => '<svg class="social-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A66C2" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0z"/></svg>',
        default => icon('people'),
    };
}
function heading(string $eyebrow, string $title, string $intro = '', string $id = ''): string
{
    return '<div class="heading"><p class="eyebrow">' . e($eyebrow) . '</p><h2' . ($id ? " id=\"$id\"" : '') . '>' . $title . '</h2>' . ($intro ? "<p class=\"lead\">$intro</p>" : '') . '</div>';
}
function page_head(string $title, string $intro, ?string $photo = null, string $buttons = ''): string
{
    return '<section class="page-head' . ($photo ? ' has-photo' : '') . '"><div class="wrap"><div class="page-head-text"><h1>' . e($title) . '</h1><p class="lead">' . $intro . '</p>'
        . ($buttons ? "<p class=\"buttons\">$buttons</p>" : '') . '</div>' . ($photo ? img($photo, '(min-width: 60rem) 340px, 60vw', ['class' => 'ring', 'eager' => true]) : '') . '</div></section>';
}
function news_card(array $n, string $h = 'h3'): string
{
    $catIcon = ['Sports' => 'trophy', 'Inclusion' => 'heart', 'Events' => 'calendar', 'Notices' => 'clipboard'][$n['category']] ?? 'people';
    $pic = $n['image']
        ? img($n['image'], '(min-width: 60rem) 370px, (min-width: 40rem) 46vw, 92vw', ['alt' => alt($n['image'], $n['imageAlt'] ?? '')])
        : '<div class="pattern" aria-hidden="true"><span class="pattern-ring">' . icon($catIcon) . '</span></div>';
    return '<article class="card news-card" data-cat="' . e($n['category']) . '">'
        . '<div class="card-pic">' . $pic . '<span class="card-cat">' . e($n['category']) . '</span></div>'
        . '<div class="card-body">'
        . '<p class="card-date"><time datetime="' . $n['date'] . '">' . nice_date($n['date']) . '</time></p>'
        . '<' . $h . '><a href="' . u("/news/{$n['slug']}/") . '">' . e($n['title']) . '</a></' . $h . '>'
        . '<p class="card-sum">' . e($n['summary']) . '</p>'
        . '<span class="card-cta" aria-hidden="true">Read story <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>'
        . '</div></article>';
}
function event_list(array $events): string
{
    if (!$events) return '<p>New dates are coming soon. Sign up for parent updates and we will let you know.</p>';
    $o = '<ul class="events">';
    foreach ($events as $ev) {
        $ts = $ev['date'] ? strtotime($ev['date']) : false;
        $badge = $ts
            ? '<span class="event-cal" aria-hidden="true"><strong>' . date('d', $ts) . '</strong><small>' . date('M', $ts) . '</small></span>'
            : '<span class="event-cal is-tbc" aria-hidden="true">' . icon('calendar') . '</span>';
        $when = $ev['date']
            ? nice_date($ev['date']) . ($ev['endDate'] && $ev['endDate'] !== $ev['date'] ? ' to ' . nice_date($ev['endDate']) : '') . ($ev['time'] ? ', ' . e($ev['time']) : '')
            : '<span class="date-soon">Dates to be confirmed</span>';
        $o .= '<li class="event" data-ends="' . ($ev['endDate'] ?: $ev['date']) . '">' . $badge . '<div><h3>' . e($ev['title']) . "</h3><p class=\"event-when\">$when</p><p class=\"meta\">" . e($ev['type']) . ($ev['place'] ? ' <span aria-hidden="true">·</span> ' . e($ev['place']) : '') . '</p></div></li>';
    }
    return "$o</ul>";
}
function contact_list(): string
{
    $s = data('site');
    $o = '<ul class="contacts"><li>' . icon('pin') . '<span>' . e($s['address']) . '<br>' . e($s['poBox']) . '</span></li>';
    if (!empty($s['phoneContacts'])) {
        foreach ($s['phoneContacts'] as $c) {
            $links = implode(', ', array_map(fn($p) => '<a href="' . tel($p) . '">' . e($p) . '</a>', $c['numbers']));
            $o .= '<li>' . icon('phone') . '<span><strong>' . e($c['label']) . ':</strong> ' . $links . '</span></li>';
        }
    } else {
        foreach ($s['phones'] as $p) $o .= '<li>' . icon('phone') . '<a href="' . tel($p) . '">' . e($p) . '</a></li>';
    }
    $o .= '<li>' . icon('chat') . '<a href="' . wa() . '">WhatsApp us</a></li><li>' . icon('mail') . '<a href="mailto:' . e($s['email']) . '">' . e($s['email']) . '</a></li>';
    return $o . '<li>' . icon('clock') . '<span>' . (is_tbc($s['hours']) ? tbc('opening hours') : e($s['hours'])) . '</span></li></ul>';
}
function partners(): string
{
    global $PARTNER_LOGOS;
    $out = '<ul class="partners">';
    foreach (data('site')['partners'] as $p) {
        $name = is_array($p) ? $p['name'] : $p;
        $logo = is_array($p) ? ($p['logo'] ?? null) : null;
        if ($logo && isset($PARTNER_LOGOS[$logo])) {
            $mark = '<img src="' . $PARTNER_LOGOS[$logo] . '" alt="" loading="lazy" decoding="async">';
        } else {
            $words = preg_split('/[\s\/]+/', preg_replace('/[^A-Za-z0-9\s\/]/', '', $name));
            $mono = strtoupper(substr($words[0] ?? 'P', 0, 1) . substr($words[1] ?? '', 0, 1));
            $mark = '<span class="partner-mono" aria-hidden="true">' . e($mono) . '</span>';
        }
        $out .= '<li class="partner-card"><span class="partner-logo">' . $mark . '</span><span class="partner-name">' . e($name) . '</span></li>';
    }
    return $out . '</ul>';
}

/** Very small Markdown: ## headings, - lists, **bold**, *italic*, [links](https://...). */
function markdown(string $t): string
{
    $inline = function (string $s): string {
        $s = preg_replace(['/\*\*(.+?)\*\*/', '/(?<!\*)\*([^*]+)\*/'], ['<strong>$1</strong>', '<em>$1</em>'], e($s));
        return preg_replace_callback('/\[([^\]]+)\]\(((?:https?:\/\/|\/|mailto:|tel:)[^)\s]+)\)/', fn($m) => '<a href="' . ($m[2][0] === '/' ? u($m[2]) : $m[2]) . '">' . $m[1] . '</a>', $s);
    };
    $o = '';
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r", '', $t))) as $b) {
        if (preg_match('/^(#{2,3})\s+(.+)$/', $b, $m)) $o .= '<h' . strlen($m[1]) . '>' . $inline($m[2]) . '</h' . strlen($m[1]) . '>';
        elseif (preg_match('/^[-*] /', $b)) $o .= '<ul>' . implode('', array_map(fn($l) => '<li>' . $inline(preg_replace('/^[-*] /', '', $l)) . '</li>', explode("\n", $b))) . '</ul>';
        else $o .= '<p>' . str_replace("\n", '<br>', $inline($b)) . '</p>';
    }
    return $o;
}

/* ---------- Forms ---------- */
function form(string $id): string
{
    static $all = null;
    $all ??= require ROOT . '/forms/schema.php';
    $form = $all[$id];
    $s = data('site');
    $svc = FORMS_ENDPOINT !== ''; // no PHP on this host: the browser sends the answers to the form service
    $files = !$svc && array_filter($form['fields'], fn($f) => $f['type'] === 'file');
    $labels = [];
    foreach ($form['fields'] as $k => $f) if ($f['type'] !== 'file') $labels[$k] = $f['plain'] ?? $f['label'];
    $service = $svc ? ' data-service data-prefix="' . e($form['prefix']) . '" data-title="' . e($form['title']) . '" data-next="' . e(json_encode($form['next'], JSON_UNESCAPED_UNICODE)) . '" data-labels="' . e(json_encode($labels, JSON_UNESCAPED_UNICODE)) . '"' : '';
    $h = "<form class=\"form\" id=\"form-$id\" data-form$service action=\"" . ($svc ? e(FORMS_ENDPOINT) : u('/forms/submit.php')) . "\" method=\"post\"" . ($files ? ' enctype="multipart/form-data"' : '') . ' novalidate>'
        . "<input type=\"hidden\" name=\"_form\" value=\"$id\">" . ($svc ? '' : '<input type="hidden" name="_token" value="">')
        . "<div class=\"trap\" aria-hidden=\"true\"><label for=\"$id-website\">Leave this empty</label><input id=\"$id-website\" name=\"website\" tabindex=\"-1\" autocomplete=\"off\"></div>"
        . '<noscript><p class="notice">This form needs JavaScript. You can also call ' . e($s['phones'][0]) . ' or write to ' . e($s['email']) . '.</p></noscript>'
        . '<p class="form-note">Questions marked <span class="req">required</span> need an answer.</p>';
    $open = false;
    foreach ($form['fields'] as $k => $f) {
        if (isset($f['group'])) {
            $h .= ($open ? '</fieldset>' : '') . '<fieldset class="group"><legend>' . e($f['group']) . '</legend>' . (isset($f['intro']) ? '<p class="full">' . e($f['intro']) . '</p>' : '');
            $open = true;
        } elseif (!$open) { $h .= '<div class="group">'; $open = 'div'; }
        if ($svc && $f['type'] === 'file') { // the form service is not used for attachments (10 MB limit), so ask for an email instead
            $h .= '<p class="full help"><strong>' . e($f['label']) . ':</strong> please email them to <a href="mailto:' . e($s['email']) . '">' . e($s['email']) . '</a>, or bring them to the school.</p>';
            continue;
        }
        $h .= field("$id-$k", $k, $f);
    }
    $h .= $open === 'div' ? '</div>' : '</fieldset>';
    return $h . '<div class="form-status" role="alert" tabindex="-1" hidden data-phone="' . e($s['phones'][0]) . '" data-tel="' . tel($s['phones'][0]) . '" data-wa="' . wa() . '"></div><button class="btn btn-primary" type="submit">' . e($form['button']) . '</button></form>';
}
function field(string $id, string $k, array $f): string
{
    $req = !empty($f['required']);
    $tag = $req ? ' <span class="req">required</span>' : '';
    $desc = (isset($f['help']) ? "$id-help " : '') . "$id-error";
    $help = isset($f['help']) ? "<p class=\"help\" id=\"$id-help\">" . e($f['help']) . '</p>' : '';
    $err = "<p class=\"error\" id=\"$id-error\" hidden></p>";
    $a = "id=\"$id\" name=\"$k\" aria-describedby=\"$desc\"" . ($req ? ' required' : '') . (isset($f['max']) ? " maxlength=\"{$f['max']}\"" : '') . (isset($f['autocomplete']) ? " autocomplete=\"{$f['autocomplete']}\"" : '');
    $cls = 'field' . (empty($f['half']) ? ' full' : '');
    if ($f['type'] === 'radio') {
        $o = "<fieldset class=\"$cls choices\" id=\"$id\" aria-describedby=\"$desc\" data-field=\"$k\"" . ($req ? ' data-required' : '') . '><legend>' . e($f['label']) . "$tag</legend><div>";
        foreach ($f['options'] as $i => $v) $o .= "<label><input type=\"radio\" name=\"$k\" value=\"" . e($v) . '"' . ($req ? ' required' : '') . '> ' . e($v) . '</label>';
        return "$o</div>$help$err</fieldset>";
    }
    if ($f['type'] === 'consent') return "<div class=\"$cls consent\" data-field=\"$k\"><label><input type=\"checkbox\" value=\"Yes\" $a><span>{$f['label']}$tag</span></label>$err</div>";
    $input = match ($f['type']) {
        'select' => "<select $a><option value=\"\">Please choose</option>" . implode('', array_map(fn($v) => '<option>' . e($v) . '</option>', $f['options'])) . '</select>',
        'textarea' => "<textarea rows=\"5\" $a></textarea>",
        'file' => '<input type="file" accept=".pdf,.jpg,.jpeg,.png" multiple data-max="' . $f['multiple'] . '" ' . str_replace("name=\"$k\"", "name=\"{$k}[]\"", $a) . '>',
        default => "<input type=\"{$f['type']}\"" . (isset($f['rule']) ? " data-rule=\"{$f['rule']}\"" : '') . " $a>",
    };
    return "<div class=\"$cls\" data-field=\"$k\"><label for=\"$id\">" . e($f['label']) . "$tag</label>$help$input$err</div>";
}

/* ---------- Assets ---------- */
function min_css(string $c): string { return trim(preg_replace(['#/\*.*?\*/#s', '/\s+/', '/\s*([{};,>])\s*/', '/:\s+/', '/;}/'], ['', ' ', '$1', ':', '}'], $c)); }
function asset(string $path, string $content): string
{
    $p = pathinfo($path);
    $name = "{$p['dirname']}/{$p['filename']}." . substr(md5($content), 0, 8) . ".{$p['extension']}";
    put($name, $content);
    return u("/$name");
}
$FONT = [];
foreach (glob(ROOT . '/src/fonts/*.woff2') as $f) $FONT[basename($f, '.woff2')] = asset('assets/fonts/' . basename($f), file_get_contents($f));
$fonts = fn(string $c) => preg_replace_callback('/\{\{font:([\w-]+)\}\}/', fn($m) => $FONT[$m[1]], $c);
// Both files together are about 8 KB when compressed, so they travel inside the page: no extra request and no second layout.
$CORE = min_css($fonts(file_get_contents(ROOT . '/src/css/core.css') . file_get_contents(ROOT . '/src/css/rest.css')));
$JS   = asset('assets/js/site.js', file_get_contents(ROOT . '/src/js/site.js'));
$CREST = asset('assets/img/crest.svg', file_get_contents(ROOT . '/src/img/crest.svg'));
$PARTNER_LOGOS = [];
foreach (glob(ROOT . '/src/img/partners/*') as $f) $PARTNER_LOGOS[basename($f)] = asset('assets/img/partner-' . basename($f), file_get_contents($f));
$HEADJS = "document.documentElement.classList.add('js');";

$big = imagecreatefrompng(ROOT . '/src/img/icon-512.png');
foreach ([512, 192, 180, 32] as $px) {
    $f = "assets/img/icon-$px.png";
    if (!is_file(OUT . "/$f")) { ob_start(); imagepng(imagescale($big, $px, $px, IMG_BICUBIC), null, 9); put($f, ob_get_clean()); }
    $written[] = $f;
}
$png = file_get_contents(OUT . '/assets/img/icon-32.png');
put('favicon.ico', pack('vvvCCCCvvVV', 0, 1, 1, 32, 32, 0, 0, 1, 32, strlen($png), 22) . $png);
put('site.webmanifest', json_encode(['name' => $site['name'], 'short_name' => $site['shortName'], 'start_url' => u('/'), 'display' => 'browser', 'background_color' => '#ffffff', 'theme_color' => '#14215c',
    'icons' => [['src' => u('/assets/img/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png'], ['src' => u('/assets/img/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png']]], JSON_UNESCAPED_SLASHES));

/* ---------- Pages ---------- */
function school_schema(): array
{
    $s = data('site');
    $o = ['@type' => 'ElementarySchool', '@id' => $s['url'] . '/#school', 'name' => $s['name'], 'url' => $s['url'] . '/', 'logo' => $s['url'] . '/assets/img/icon-512.png', 'image' => origin($s['url']) . $GLOBALS['HOME_SHARE'],
        'description' => 'An inclusive primary school in Naguru, Kampala, where children with and without special needs learn side by side.', 'slogan' => $s['motto'], 'foundingDate' => (string)$s['founded'],
        'telephone' => $s['phones'][0], 'email' => $s['email'], 'address' => ['@type' => 'PostalAddress', 'streetAddress' => $s['streetAddress'], 'addressLocality' => 'Kampala', 'addressRegion' => 'Nakawa Division', 'postOfficeBoxNumber' => preg_replace('/\D/', '', $s['poBox']), 'addressCountry' => 'UG'],
        'sameAs' => array_values($s['social'])];
    if ($s['geo']) $o['geo'] = ['@type' => 'GeoCoordinates'] + $s['geo'];
    if ($s['openingHoursSchema']) $o['openingHours'] = $s['openingHoursSchema'];
    return $o;
}
$HOME_SHARE = share_image('pupils-singing-playground', ['Every Child Belongs Here,', 'Where ', 'Abilities Shine.', 'Nursery, Primary & Special Needs  ·  Naguru, Kampala'], 'home');
$sitemap = []; $USED = []; $warn = [];

function page(string $url, string $file, array $vars = []): void
{
    global $site, $news, $events, $CATEGORIES, $CORE, $JS, $CREST, $HEADJS, $FONT, $sitemap, $warn, $TRAIL, $CURRENT;
    $CURRENT = $url;
    extract($vars);
    $schema = [];
    $meta = [];
    require ROOT . '/src/meta.php';                 // titles, descriptions, share photos
    $meta = $vars['meta'] ?? $META[$url];
    $TRAIL = $url === '/' ? [] : [['Home', '/'], ...($meta['parent'] ?? []), [$meta['name'], $url]];
    ob_start();
    require ROOT . "/src/pages/$file.php";
    $body = ob_get_clean();
    if (mb_strlen($meta['title']) > 60) $warn[] = "$url title is " . mb_strlen($meta['title']) . ' characters';
    if (mb_strlen($meta['desc']) > 155) $warn[] = "$url description is " . mb_strlen($meta['desc']) . ' characters';
    if (substr_count($body, '<h1') !== 1) stop("$url must have exactly one main heading.");
    $graph = [school_schema(), ...$schema];
    if ($TRAIL) $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn($t, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $t[0], 'item' => $site['url'] . $t[1]], $TRAIL, array_keys($TRAIL))];
    $jsonld = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    $shareKey = trim($url, '/') ? str_replace('/', '-', trim($url, '/')) : 'home';
    $share = origin($site['url']) . share_image($meta['share'] ?? 'pupils-singing-playground', $meta['card'] ?? [], $shareKey);
    ob_start();
    require ROOT . '/src/layout.php';
    $html = preg_replace('/>\s+</', "> <", ob_get_clean());
    $html = preg_replace('/\n\s*/', "\n", $html);
    put($url === '/404' ? '404.html' : ltrim($url, '/') . 'index.html', $html);
    if (empty($meta['noindex'])) $sitemap[] = [$url, $meta['lastmod'] ?? date('Y-m-d')];
}

foreach (['/' => 'home', '/about/' => 'about', '/learning/' => 'learning', '/therapy-support/' => 'therapy', '/admissions/' => 'admissions', '/news/' => 'news', '/gallery/' => 'gallery',
    '/support-us/' => 'support', '/contact/' => 'contact', '/privacy/' => 'privacy', '/safeguarding/' => 'safeguarding', '/404' => '404'] as $url => $file) page($url, $file);

foreach ($news as $n) {
    $t = $n['title'];
    $title = mb_strlen("$t | Hill Prep") <= 60 ? "$t | Hill Prep" : (mb_strlen($t) <= 60 ? $t : mb_substr($t, 0, mb_strrpos(mb_substr($t, 0, 58), ' ')) . '…');
    $desc = mb_strlen($n['summary']) <= 155 ? $n['summary'] : mb_substr($n['summary'], 0, mb_strrpos(mb_substr($n['summary'], 0, 153), ' ')) . '…';
    $meta = [
        'name' => $t,
        'title' => $title,
        'desc' => $desc,
        'parent' => [['News & Events', '/news/']],
        'lastmod' => $n['date'],
        'type' => 'article',
        'card' => split_headline_card($t, $n['category'] . '  ·  ' . nice_date($n['date']) . '  ·  Naguru, Kampala'),
    ];
    if ($n['image']) $meta['share'] = $n['image'];
    page("/news/{$n['slug']}/", 'article', ['n' => $n, 'meta' => $meta]);
}

/* ---------- Site files ---------- */
put('sitemap.xml', '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n" . implode('', array_map(fn($u) => "<url><loc>{$site['url']}{$u[0]}</loc><lastmod>{$u[1]}</lastmod></url>\n", $sitemap)) . "</urlset>\n");
put('robots.txt', "User-agent: *\nDisallow: " . u('/forms/') . "\n\nSitemap: {$site['url']}/sitemap.xml\n");
$hash = fn($s) => "'sha256-" . base64_encode(hash('sha256', $s, true)) . "'";
put('.htaccess', strtr(file_get_contents(ROOT . '/src/htaccess.txt'), ['{{SCRIPT_HASH}}' => $hash($HEADJS), '{{STYLE_HASH}}' => $hash($CORE), '{{HOST}}' => parse_url($site['url'], PHP_URL_HOST), '{{FORMS_ORIGIN}}' => FORMS_ENDPOINT !== '' ? ' ' . origin(FORMS_ENDPOINT) : '']));

/* ---------- Tidy up old files ---------- */
$keep = array_flip(array_merge(array_map('basename', $written), $KEEP));
foreach (array_keys(data('photos')) as $slug) foreach (photo($slug)['files'] as $f) $keep[$f] = 1;
foreach ($news as $n) if ($n['image']) foreach (photo($n['image'])['files'] as $f) $keep[$f] = 1;
foreach (['img', 'css', 'js', 'fonts'] as $d) foreach (glob(OUT . "/assets/$d/*") as $f) if (is_file($f) && !isset($keep[basename($f)])) unlink($f);
foreach (glob(OUT . '/news/*', GLOB_ONLYDIR) as $d) if (!isset($seen[basename($d)])) { @unlink("$d/index.html"); @rmdir($d); }

if (!is_dir(ROOT . '/storage')) mkdir(ROOT . '/storage', 0700);
file_put_contents($stamp, $fingerprint);
file_put_contents(ROOT . '/storage/photo-use.json', json_encode(array_map('array_keys', $USED), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
$msg = date('Y-m-d H:i') . '  Website updated. ' . count($sitemap) . " pages.\n";
file_put_contents(ROOT . '/storage/build-log.txt', $msg . implode("\n", $warn));
echo $msg, $warn ? "Please check:\n  " . implode("\n  ", $warn) . "\n" : '';
