<?php
declare(strict_types=1);

final class CaptchaReader
{
    public static function read(string $png): string
    {
        $image = @imagecreatefromstring($png);
        if ($image === false) {
            throw new RuntimeException('Captcha image could not be read.');
        }
        $code = '';
        for ($i = 0; $i < PP_CAPTCHA_LENGTH; $i++) {
            $code .= self::readDigit($image, PP_CAPTCHA_START_X + ($i * PP_CAPTCHA_STEP_X), PP_CAPTCHA_START_Y);
        }
        imagedestroy($image);
        return $code;
    }

    /**
     * @param \GdImage $image
     */
    private static function readDigit($image, int $x, int $y): string
    {
        $bestDigit = '';
        $bestScore = PHP_INT_MAX;
        foreach (str_split('23456789') as $digit) {
            $score = self::digitScore($image, $x, $y, $digit);
            if ($score < $bestScore) {
                $bestScore = $score;
                $bestDigit = $digit;
            }
        }
        if ($bestDigit === '' || $bestScore > 20) {
            throw new RuntimeException('Captcha digit could not be decoded.');
        }
        return $bestDigit;
    }

    /**
     * @param \GdImage $image
     */
    private static function digitScore($image, int $x, int $y, string $digit): int
    {
        $width = imagefontwidth(PP_CAPTCHA_FONT);
        $height = imagefontheight(PP_CAPTCHA_FONT);
        $reference = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($reference, 255, 255, 255);
        $ink = imagecolorallocate($reference, 20, 20, 20);
        imagefilledrectangle($reference, 0, 0, $width - 1, $height - 1, $white);
        imagestring($reference, PP_CAPTCHA_FONT, 0, 0, $digit, $ink);

        $score = 0;
        for ($dx = 0; $dx < $width; $dx++) {
            for ($dy = 0; $dy < $height; $dy++) {
                $actual = self::isInk($image, $x + $dx, $y + $dy);
                $expected = self::isInk($reference, $dx, $dy);
                if ($actual !== $expected) {
                    $score++;
                }
            }
        }
        imagedestroy($reference);
        return $score;
    }

    /**
     * @param \GdImage $image
     */
    private static function isInk($image, int $x, int $y): bool
    {
        $rgb = imagecolorat($image, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        return (($r + $g + $b) / 3) < 128;
    }
}
