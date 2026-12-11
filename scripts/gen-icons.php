<?php
// Generator ikon PWA — dijalankan sekali, output ke resources/icons/.
// Sumber: public/images/{fad,genre}.png (256x256, opak). Netral: monogram "L".

$out = __DIR__.'/../public/icons';
@mkdir($out, 0775, true);

function load_src(?string $path)
{
    if ($path === null) return null;
    return imagecreatefrompng($path);
}

function hex($img, $hex)
{
    $hex = ltrim($hex, '#');
    return imagecolorallocate($img, hexdec(substr($hex,0,2)), hexdec(substr($hex,2,2)), hexdec(substr($hex,4,2)));
}

// Buang sudut agar membulat (mask transparan) — hanya untuk varian "any".
function round_corners($img, int $size, float $pct = 0.20): void
{
    $r = (int) round($size * $pct);
    if ($r < 1) return;
    imagealphablending($img, false);
    imagesavealpha($img, true);
    $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
    $corners = [
        [0, 0, 1, 1],               // top-left
        [$size - $r, 0, -1, 1],     // top-right
        [0, $size - $r, 1, -1],     // bottom-left
        [$size - $r, $size - $r, -1, -1],
    ];
    foreach ($corners as [$cx, $cy, $sx, $sy]) {
        // pusat lingkaran sudut
        $ox = $sx > 0 ? $cx + $r : $cx;
        $oy = $sy > 0 ? $cy + $r : $cy;
        for ($i = 0; $i < $r; $i++) {
            for ($j = 0; $j < $r; $j++) {
                $px = $sx > 0 ? $cx + $i : $cx + $i; // kolom
                $py = $sy > 0 ? $cy + $j : $cy + $j;
                $dx = ($sx > 0 ? $cx + $i : $cx + $i) - $ox;
                $dy = ($sy > 0 ? $cy + $j : $cy + $j) - $oy;
                if ($dx*$dx + $dy*$dy > $r*$r) {
                    imagesetpixel($img, $cx + $i, $cy + $j, $transparent);
                }
            }
        }
    }
}

function draw_monogram($img, int $size): void
{
    $bg = hex($img, '#241F3A');
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);
    $fg = hex($img, '#FFC93C');
    $font = 'C:/Windows/Fonts/arialbd.ttf';
    $text = 'L';
    $fs = (int) round($size * 0.66);
    $bbox = imagettfbbox($fs, 0, $font, $text);
    $tw = $bbox[2] - $bbox[0];
    $th = $bbox[1] - $bbox[7];
    $x = ($size - $tw) / 2 - $bbox[0];
    $y = ($size - $th) / 2 - $bbox[7];
    imagettftext($img, $fs, 0, (int)$x, (int)$y, $fg, $font, $text);
}

// $srcPath null => monogram netral. Menghasilkan file, mengembalikan nama.
function make_icon(?string $srcPath, int $size, bool $maskable, string $outPath): void
{
    $canvas = imagecreatetruecolor($size, $size);
    imagesavealpha($canvas, true);
    imagealphablending($canvas, false);
    $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
    imagefilledrectangle($canvas, 0, 0, $size, $size, $transparent);
    imagealphablending($canvas, true);

    if ($srcPath === null) {
        draw_monogram($canvas, $size);
    } else {
        $src = imagecreatefrompng($srcPath);
        $sw = imagesx($src); $sh = imagesy($src);
        if ($maskable) {
            // Latar penuh dari warna sudut sumber + logo 76% di tengah (safe zone).
            $corner = imagecolorat($src, 2, 2);
            $cr = ($corner >> 16) & 0xFF; $cg = ($corner >> 8) & 0xFF; $cb = $corner & 0xFF;
            imagefilledrectangle($canvas, 0, 0, $size, $size, imagecolorallocate($canvas, $cr, $cg, $cb));
            $inner = (int) round($size * 0.76);
            $off = (int) round(($size - $inner) / 2);
            imagecopyresampled($canvas, $src, $off, $off, 0, 0, $inner, $inner, $sw, $sh);
        } else {
            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $size, $size, $sw, $sh);
            round_corners($canvas, $size);
        }
        imagedestroy($src);
    }
    imagepng($canvas, $outPath);
    imagedestroy($canvas);
    echo "wrote ".basename($outPath)."\n";
}

$srcs = [
    'fad'   => __DIR__.'/../public/images/fad.png',
    'genre' => __DIR__.'/../public/images/genre.png',
    'public'=> null,
];

foreach ($srcs as $key => $path) {
    foreach ([192, 512] as $size) {
        make_icon($path, $size, false, "$out/icon-$key-$size.png");
        make_icon($path, $size, true,  "$out/icon-$key-$size-maskable.png");
    }
}

// Apple touch icon (180, netral, latar penuh) & favicon turunan (netral).
make_icon(null, 180, true, "$out/apple-touch-icon.png");
make_icon(null, 32, false, "$out/favicon-32.png");
make_icon(null, 16, false, "$out/favicon-16.png");

echo "DONE\n";
