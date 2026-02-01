<?php
// scripts/process_image.php
// Upload an image, resize/round it and composite onto base template (1005.png)
// Saves result to uploads/result_1005.png

$base = __DIR__ . '/../img/shop/catalog/1005.png'; // change if your sphere image is elsewhere
$uploadDir = __DIR__ . '/../uploads/';
@mkdir($uploadDir, 0755, true);

if(empty($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK){
    die('No file uploaded');
}

$srcTmp = $_FILES['photo']['tmp_name'];
$srcInfo = getimagesize($srcTmp);
if(!$srcInfo) die('Invalid image');

switch($srcInfo[2]){
    case IMAGETYPE_JPEG: $srcImg = imagecreatefromjpeg($srcTmp); break;
    case IMAGETYPE_PNG:  $srcImg = imagecreatefrompng($srcTmp); break;
    case IMAGETYPE_GIF:  $srcImg = imagecreatefromgif($srcTmp); break;
    default: die('Unsupported image type');
}

if(!file_exists($base)) die('Base template not found: '.$base);
$baseImg = imagecreatefrompng($base);
imagesavealpha($baseImg, true);

// base dimensions
$baseW = imagesx($baseImg);
$baseH = imagesy($baseImg);

// target box on base - adjust these percentages to change placement/size
$boxW = (int)($baseW * 0.6);
$boxH = (int)($baseH * 0.6);
$dstX = (int)(($baseW - $boxW) / 2);
$dstY = (int)(($baseH - $boxH) / 2);

// resize uploaded into box preserving aspect ratio
$srcW = imagesx($srcImg);
$srcH = imagesy($srcImg);
$scale = min($boxW / $srcW, $boxH / $srcH);
$newW = max(1, (int)($srcW * $scale));
$newH = max(1, (int)($srcH * $scale));
$resized = imagecreatetruecolor($newW, $newH);
imagealphablending($resized, false);
imagesavealpha($resized, true);
$transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
imagefill($resized, 0, 0, $transparent);
imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

// optional: rounded corners
function apply_round_corners($img, $radius){
    $w = imagesx($img); $h = imagesy($img);
    $mask = imagecreatetruecolor($w, $h);
    imagesavealpha($mask, true);
    $trans = imagecolorallocatealpha($mask, 0, 0, 0, 127);
    imagefill($mask, 0, 0, $trans);
    $solid = imagecolorallocate($mask, 255,255,255);
    imagefilledrectangle($mask, 0, 0, $w, $h, $solid);
    $r = $radius;
    imagefilledellipse($mask, $r, $r, $r*2, $r*2, $trans);
    imagefilledellipse($mask, $w-$r, $r, $r*2, $r*2, $trans);
    imagefilledellipse($mask, $r, $h-$r, $r*2, $r*2, $trans);
    imagefilledellipse($mask, $w-$r, $h-$r, $r*2, $r*2, $trans);

    $out = imagecreatetruecolor($w, $h);
    imagesavealpha($out, true);
    $trans = imagecolorallocatealpha($out, 0,0,0,127);
    imagefill($out, 0,0, $trans);
    imagecopy($out, $img, 0,0,0,0,$w,$h);

    for($x=0;$x<$w;$x++){
        for($y=0;$y<$h;$y++){
            $c = imagecolorat($mask, $x, $y);
            $alpha = ($c >> 24) & 0x7F;
            if($alpha === 127){ // fully transparent in mask => keep transparent in out
                imagesetpixel($out, $x, $y, $trans);
            }
        }
    }
    return $out;
}

$resized = apply_round_corners($resized, 20);

// subtle border on resized
$borderColor = imagecolorallocatealpha($resized, 255,255,255,40);
imagesetthickness($resized, 2);
imagerectangle($resized, 1,1, $newW-2, $newH-2, $borderColor);

// composite onto base
$placeX = $dstX + (int)(($boxW - $newW)/2);
$placeY = $dstY + (int)(($boxH - $newH)/2);
imagecopy($baseImg, $resized, $placeX, $placeY, 0,0, $newW, $newH);

$outPath = $uploadDir . 'result_1005.png';
imagepng($baseImg, $outPath);
imagedestroy($srcImg);
imagedestroy($resized);
imagedestroy($baseImg);

echo "Done. Saved to: " . $outPath;
echo "<br><a href=\"../uploads/result_1005.png\" target=\"_blank\">Xem kết quả</a>";
?>