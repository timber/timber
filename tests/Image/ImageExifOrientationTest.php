<?php

namespace Timber\Tests\Image;

use PHPUnit\Framework\Attributes\Group;
use Timber\ImageHelper;
use Timber\Tests\TimberAttachmentTestCase;

/**
 * Tests that image operations apply the EXIF orientation of the source image.
 *
 * The test image has 400×300 pixels with a red top half and a blue bottom half. Its EXIF
 * orientation of 6 means that it has to be rotated 90° clockwise to display correctly, which
 * results in a 300×400 image with a blue left half and a red right half.
 */
#[Group('image')]
class ImageExifOrientationTest extends TimberAttachmentTestCase
{
    public function set_up()
    {
        parent::set_up();

        if (!\function_exists('exif_read_data')) {
            $this->markTestSkipped('The exif extension is not available.');
        }
    }

    public function testResizeAppliesExifOrientation()
    {
        $file = $this->resizedFile(ImageHelper::resize($this->getTestImageUrl(), 150));

        $this->assertSame([150, 200], $this->getSize($file));
        $this->assertColorAt($file, 20, 100, 'blue');
        $this->assertColorAt($file, 130, 100, 'red');
    }

    public function testResizeWithCropAppliesExifOrientation()
    {
        $file = $this->resizedFile(ImageHelper::resize($this->getTestImageUrl(), 100, 100, 'center'));

        $this->assertSame([100, 100], $this->getSize($file));
        $this->assertColorAt($file, 10, 50, 'blue');
        $this->assertColorAt($file, 90, 50, 'red');
    }

    public function testRetinaResizeAppliesExifOrientation()
    {
        $file = $this->resizedFile(ImageHelper::retina_resize($this->getTestImageUrl(), 0.5));

        $this->assertSame([150, 200], $this->getSize($file));
        $this->assertColorAt($file, 20, 100, 'blue');
        $this->assertColorAt($file, 130, 100, 'red');
    }

    public function testLetterboxAppliesExifOrientation()
    {
        $file = $this->resizedFile(ImageHelper::letterbox($this->getTestImageUrl(), 300, 300, '#ffffff'));

        // The rotated image is scaled to 225×300 and centered horizontally.
        $this->assertSame([300, 300], $this->getSize($file));
        $this->assertColorAt($file, 10, 150, 'white');
        $this->assertColorAt($file, 80, 150, 'blue');
        $this->assertColorAt($file, 220, 150, 'red');
        $this->assertColorAt($file, 290, 150, 'white');
    }

    public function testExifRotationCanBeDisabled()
    {
        \add_filter('wp_image_maybe_exif_rotate', '__return_false');

        $file = $this->resizedFile(ImageHelper::resize($this->getTestImageUrl(), 200));

        \remove_filter('wp_image_maybe_exif_rotate', '__return_false');

        $this->assertSame([200, 150], $this->getSize($file));
        $this->assertColorAt($file, 100, 20, 'red');
        $this->assertColorAt($file, 100, 130, 'blue');
    }

    private function getTestImageUrl(): string
    {
        $this->copyImageToUploads('exif-orientation-6.jpg');

        return \wp_upload_dir()['url'] . '/exif-orientation-6.jpg';
    }

    private function resizedFile(string $url): string
    {
        $this->assertNotSame('', $url);

        return ImageHelper::get_server_location($url);
    }

    /**
     * @return array{int, int}
     */
    private function getSize(string $file): array
    {
        $size = \getimagesize($file);

        return [$size[0], $size[1]];
    }

    /**
     * Asserts the color of a pixel, with a tolerance for JPEG compression.
     */
    private function assertColorAt(string $file, int $x, int $y, string $expected): void
    {
        $image = \imagecreatefromjpeg($file);
        $rgb = \imagecolorsforindex($image, \imagecolorat($image, $x, $y));

        $colors = [
            'red' => [255, 0, 0],
            'blue' => [0, 0, 255],
            'white' => [255, 255, 255],
        ];

        [$red, $green, $blue] = $colors[$expected];

        $this->assertEqualsWithDelta(
            [$red, $green, $blue],
            [$rgb['red'], $rgb['green'], $rgb['blue']],
            40,
            \sprintf('Expected %s at %d,%d in %s.', $expected, $x, $y, \basename($file))
        );
    }
}
