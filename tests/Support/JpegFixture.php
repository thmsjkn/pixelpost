<?php
declare(strict_types=1);

final class JpegFixture
{
    public static function create(string $path, int $width = 48, int $height = 32): void
    {
        $image = imagecreatetruecolor($width, $height);
        $background = imagecolorallocate($image, 24, 84, 140);
        imagefilledrectangle($image, 0, 0, $width - 1, $height - 1, $background);
        imagejpeg($image, $path, 90);
        imagedestroy($image);
    }
}
