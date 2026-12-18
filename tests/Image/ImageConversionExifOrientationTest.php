<?php

namespace Timber\Tests\Image;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Timber\ImageHelper;
use Timber\Tests\TimberAttachmentTestCase;

/**
 * Tests that the conversion operations apply the EXIF orientation of JPEG images.
 *
 * The test images have 400×300 pixels with four colored quadrants: red top left, green top
 * right, blue bottom left and yellow bottom right. Each test image gets a different EXIF
 * orientation.
 */
#[Group('image')]
class ImageConversionExifOrientationTest extends TimberAttachmentTestCase
{
    private const array COLORS = [
        'red' => [255, 0, 0],
        'green' => [0, 255, 0],
        'blue' => [0, 0, 255],
        'yellow' => [255, 255, 0],
    ];

    public function set_up()
    {
        parent::set_up();

        if (!\function_exists('exif_read_data')) {
            $this->markTestSkipped('The exif extension is not available.');
        }
    }

    /**
     * The expected size and the expected colors of the top left, top right, bottom left and
     * bottom right quadrants after applying each EXIF orientation.
     */
    public static function orientationProvider(): array
    {
        return [
            'no orientation' => [null, [400, 300], ['red', 'green', 'blue', 'yellow']],
            '1 (normal)' => [1, [400, 300], ['red', 'green', 'blue', 'yellow']],
            '2 (flipped horizontally)' => [2, [400, 300], ['green', 'red', 'yellow', 'blue']],
            '3 (rotated 180°)' => [3, [400, 300], ['yellow', 'blue', 'green', 'red']],
            '4 (flipped vertically)' => [4, [400, 300], ['blue', 'yellow', 'red', 'green']],
            '5 (transposed)' => [5, [300, 400], ['red', 'blue', 'green', 'yellow']],
            '6 (rotated 90° clockwise)' => [6, [300, 400], ['blue', 'red', 'yellow', 'green']],
            '7 (transversed)' => [7, [300, 400], ['yellow', 'green', 'blue', 'red']],
            '8 (rotated 90° counterclockwise)' => [8, [300, 400], ['green', 'yellow', 'red', 'blue']],
        ];
    }

    #[DataProvider('orientationProvider')]
    public function testToWebpAppliesExifOrientation(?int $orientation, array $size, array $quadrants)
    {
        $this->requireWebp();

        $url = $this->createTestImage('exif-orientation.jpg', $orientation);
        $file = $this->convertedFile(ImageHelper::img_to_webp($url), '.webp');

        $this->assertImage($file, $size, $quadrants);
    }

    #[DataProvider('orientationProvider')]
    public function testToJpgAppliesExifOrientation(?int $orientation, array $size, array $quadrants)
    {
        // A .jpg source is returned as is, so use .jpeg to get a converted file.
        $url = $this->createTestImage('exif-orientation.jpeg', $orientation);
        $file = $this->convertedFile(ImageHelper::img_to_jpg($url), '.jpg');

        $this->assertImage($file, $size, $quadrants);
    }

    public function testExifRotationCanBeDisabled()
    {
        $this->requireWebp();

        $url = $this->createTestImage('exif-orientation.jpg', 6);

        \add_filter('wp_image_maybe_exif_rotate', '__return_false');
        $webp = ImageHelper::img_to_webp($url);
        \remove_filter('wp_image_maybe_exif_rotate', '__return_false');

        $this->assertImage(
            $this->convertedFile($webp, '.webp'),
            [400, 300],
            ['red', 'green', 'blue', 'yellow']
        );
    }

    private function requireWebp(): void
    {
        if (!\function_exists('imagewebp') || !\function_exists('imagecreatefromwebp')) {
            $this->markTestSkipped('GD has no WebP support.');
        }
    }

    /**
     * Creates the test image in the uploads folder and returns its URL.
     */
    private function createTestImage(string $name, ?int $orientation): string
    {
        $image = \imagecreatetruecolor(400, 300);

        foreach ([
            [0, 0, 'red'],
            [200, 0, 'green'],
            [0, 150, 'blue'],
            [200, 150, 'yellow'],
        ] as [$x, $y, $color]) {
            [$red, $green, $blue] = self::COLORS[$color];
            \imagefilledrectangle($image, $x, $y, $x + 199, $y + 149, \imagecolorallocate($image, $red, $green, $blue));
        }

        \ob_start();
        \imagejpeg($image, null, 95);
        $jpeg = \ob_get_clean();

        if ($orientation !== null) {
            $jpeg = $this->addExifOrientation($jpeg, $orientation);
        }

        $upload_dir = \wp_upload_dir();
        \file_put_contents($upload_dir['path'] . '/' . $name, $jpeg);

        return $upload_dir['url'] . '/' . $name;
    }

    /**
     * Adds an EXIF segment with only an orientation tag right after the start of the image.
     */
    private function addExifOrientation(string $jpeg, int $orientation): string
    {
        $tiff = 'MM' . \pack('nN', 0x2A, 8) // Big endian TIFF header, first IFD at offset 8.
            . \pack('n', 1) // 1 IFD entry.
            . \pack('nnNnn', 0x0112, 3, 1, $orientation, 0) // Orientation, SHORT, 1 value.
            . \pack('N', 0); // No next IFD.

        $payload = "Exif\0\0" . $tiff;
        $segment = "\xFF\xE1" . \pack('n', \strlen($payload) + 2) . $payload;

        return \substr($jpeg, 0, 2) . $segment . \substr($jpeg, 2);
    }

    private function convertedFile(string $url, string $extension): string
    {
        $this->assertStringEndsWith($extension, $url);

        $file = ImageHelper::get_server_location($url);
        $this->assertFileExists($file);

        return $file;
    }

    /**
     * Asserts the size of an image and the colors at the center of its quadrants, with a
     * tolerance for lossy compression.
     */
    private function assertImage(string $file, array $size, array $quadrants): void
    {
        $image = \imagecreatefromstring(\file_get_contents($file));
        [$width, $height] = $size;

        $this->assertSame($size, [\imagesx($image), \imagesy($image)], 'Unexpected image size.');

        $points = [
            [$width / 4, $height / 4],
            [$width * 3 / 4, $height / 4],
            [$width / 4, $height * 3 / 4],
            [$width * 3 / 4, $height * 3 / 4],
        ];

        foreach ($points as $index => [$x, $y]) {
            $rgb = \imagecolorsforindex($image, \imagecolorat($image, (int) $x, (int) $y));

            $this->assertEqualsWithDelta(
                self::COLORS[$quadrants[$index]],
                [$rgb['red'], $rgb['green'], $rgb['blue']],
                40,
                \sprintf('Expected %s at %d,%d in %s.', $quadrants[$index], $x, $y, \basename($file))
            );
        }
    }
}
