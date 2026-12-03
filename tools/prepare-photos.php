<?php
/**
 * One-off step: turns the school's original photos (Images/) into clean master
 * copies in photos/. Originals are only ever read, never changed.
 *
 *  - gives each photo a descriptive, child-name-free file name
 *  - crops where needed
 *  - covers children's names that are readable on clothing
 *  - re-encodes the pixels only, so GPS and camera data are dropped
 *
 * Run:  powershell -File tools/convert-heic.ps1 (Windows, HEIC photos only), then  php tools/prepare-photos.php
 */
$root = dirname(__DIR__);
$w = 'Images/WhatsApp Image 2026-';
$jobs = [
  // slug => [source, crop [x,y,w,h]|null, names to cover [[x,y,w,h],...]]
  'pupils-singing-playground' => ['Images/IMG_0314.JPG.jpeg', null, [[480,446,74,26],[1142,308,72,26],[118,361,38,18]]],
  'pupils-singing-square'     => ['Images/IMG_0314.JPG.jpeg', [185,0,720,720], [[480,446,74,26],[1142,308,72,26],[118,361,38,18]]],
  'basketball-league-trophy'  => ['Images/IMG_0025.JPG.jpeg', null, []],
  'first-aid-lesson'          => ['Images/IMG_0027.JPG.jpeg', [0,60,540,560], []],
  'basketball-match'          => ['Images/IMG_0028.JPG.jpeg', null, []],
  'basketball-school-court'   => ['Images/IMG_0029.JPG.jpeg', null, [[362,1052,92,40],[660,1186,94,48]]],
  'school-band-on-stage'      => ['Images/IMG_0417.JPG.jpeg', null, []],
  'cultural-dance'            => ['Images/IMG_0418.JPG.jpeg', null, []],
  'bass-guitar-practice'      => ['tools/heic-converted/IMG_0329.jpg', null, []],
  'drum-practice'             => ['tools/heic-converted/IMG_0339.jpg', [0,800,3024,3232], []],
  'school-entrance'           => [$w.'12-01 at 11.44.29 PM.jpeg', [0,120,810,800], []],
  'campus-courtyard'          => [$w.'11-30 at 1.05.31 PM (1).jpeg', null, []],
  'school-from-the-road'      => [$w.'11-30 at 1.05.31 PM (2).jpeg', null, []],
  'pool-and-classrooms'       => [$w.'11-30 at 1.05.31 PM.jpeg', null, []],
  'pool-and-lawn'             => [$w.'11-30 at 1.05.32 PM.jpeg', null, []],
  'pupils-garden-path'        => [$w.'11-30 at 1.05.33 PM (1).jpeg', null, []],
  'campus-ramp'               => [$w.'11-30 at 1.05.33 PM (2).jpeg', null, []],
  'covered-walkway'           => [$w.'11-30 at 1.05.33 PM.jpeg', null, []],
  'school-vans'               => [$w.'11-30 at 1.05.34 PM (2).jpeg', null, []],
  'campus-trees'              => [$w.'11-30 at 1.05.34 PM.jpeg', null, []],
  'campus-flower-garden'      => [$w.'11-30 at 1.05.35 PM.jpeg', null, []],
  // Small copies taken from the brochure PDF, used only at small sizes until the school sends originals.
  'classroom-lesson'          => ['tools/brochure-images/classroom.jpg', null, []],
  'nursery-circle-time'       => ['tools/brochure-images/nursery-circle.jpg', null, []],
  'swimming-gala-trophies'    => ['tools/brochure-images/gala-trophies.jpg', null, []],
  'basketball-champions'      => ['tools/brochure-images/champions.jpg', null, []],
  'cooking-together'          => ['tools/brochure-images/cooking.jpg', null, []],
];

/** Average colour of a small horizontal strip. */
function strip($im, int $x, int $y): array {
    $s = [0,0,0]; $n = 0;
    for ($i = -2; $i <= 2; $i++) for ($j = 0; $j < 3; $j++) {
        $px = max(0, min(imagesx($im)-1, $x+$i)); $py = max(0, min(imagesy($im)-1, $y+$j));
        $c = imagecolorat($im, $px, $py);
        $s[0] += $c>>16&255; $s[1] += $c>>8&255; $s[2] += $c&255; $n++;
    }
    return [$s[0]/$n, $s[1]/$n, $s[2]/$n];
}
/** Paints fabric colour over a name, blending from the cloth above to the cloth below. */
function cover($im, array $b): void {
    [$x,$y,$w,$h] = $b; mt_srand(1);
    for ($i = 0; $i < $w; $i++) {
        $a = strip($im, $x+$i, $y-3); $z = strip($im, $x+$i, $y+$h);
        for ($j = 0; $j < $h; $j++) {
            $t = $j/$h; $n = mt_rand(-4,4); $c = 0;
            foreach ([0,1,2] as $k) $c = ($c<<8) | (int)max(0, min(255, $a[$k]*(1-$t)+$z[$k]*$t+$n));
            imagesetpixel($im, $x+$i, $y+$j, $c);
        }
    }
}
@mkdir("$root/photos");
foreach ($jobs as $slug => [$src, $crop, $names]) {
    $im = imagecreatefromstring(file_get_contents("$root/$src"));
    imagepalettetotruecolor($im);
    foreach ($names as $b) cover($im, $b);
    if ($crop) $im = imagecrop($im, ['x'=>$crop[0],'y'=>$crop[1],'width'=>$crop[2],'height'=>$crop[3]]);
    if (imagesx($im) > 2400) $im = imagescale($im, 2400, -1, IMG_BICUBIC);
    imagejpeg($im, "$root/photos/$slug.jpg", 92);
    printf("%-28s %dx%d\n", $slug, imagesx($im), imagesy($im));
}
