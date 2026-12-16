<?php

namespace Timber\Tests\Image;

use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use RuntimeException;
use Timber\Image\Operation;
use Timber\ImageHelper;
use Timber\Tests\TimberAttachmentTestCase;
use Timber\Timber;

class ImageHelperInternalsTest extends TimberAttachmentTestCase
{
    public function set_up()
    {
        \switch_theme('timber-test-theme');

        parent::set_up();
    }

    public function tear_down()
    {
        $img_dir = \get_stylesheet_directory_uri() . '/images';

        if (\file_exists($img_dir)) {
            \exec(\sprintf("rm -rf %s", \escapeshellarg($img_dir)));
        }

        \switch_theme('default');

        parent::tear_down();
    }

    public function testOperationDoesNotExposeIncompleteDestination()
    {
        $image = $this->createTimberImage();
        $source = \get_attached_file($image->ID);
        $destination = \dirname($source) . '/arch-atomic.jpg';

        $operation = new class($destination) extends Operation {
            public $destination_exists_during_write = false;

            public function __construct(
                private $destination
            ) {
            }

            public function filename($src_filename, $src_extension)
            {
                return $src_filename . '-atomic.' . $src_extension;
            }

            public function run($load_filename, $save_filename)
            {
                \file_put_contents($save_filename, 'incomplete');
                \clearstatcache(true, $this->destination);
                $this->destination_exists_during_write = \file_exists($this->destination);
                \file_put_contents($save_filename, 'complete');
                return true;
            }
        };

        $operate = new ReflectionMethod(ImageHelper::class, '_operate');
        $result = $operate->invoke(null, $image->src(), $operation);

        $this->assertFalse($operation->destination_exists_during_write);
        $this->assertStringEndsWith('/arch-atomic.jpg', $result);
        $this->assertSame('complete', \file_get_contents($destination));
    }

    #[DataProvider('failedOperationProvider')]
    public function testFailedOperationCleansUpAndPreservesExistingDestination(bool $throws)
    {
        $image = $this->createTimberImage();
        $source = \get_attached_file($image->ID);
        $destination = \dirname($source) . '/arch-failed.jpg';
        \file_put_contents($destination, 'previous');

        $operation = new class($throws) extends Operation {
            public $temporary_path;

            public function __construct(
                private $throws
            ) {
            }

            public function filename($src_filename, $src_extension)
            {
                return $src_filename . '-failed.' . $src_extension;
            }

            public function run($load_filename, $save_filename)
            {
                $this->temporary_path = $save_filename;
                \file_put_contents($save_filename, 'incomplete');
                if ($this->throws) {
                    throw new RuntimeException('Image operation failed');
                }
                return false;
            }
        };

        $operate = new ReflectionMethod(ImageHelper::class, '_operate');
        try {
            $this->assertSame($image->src(), $operate->invoke(null, $image->src(), $operation, true));
        } catch (RuntimeException) {
            $this->assertTrue($throws && \defined('WP_DEBUG') && WP_DEBUG);
        }

        $this->assertStringEndsWith('.jpg', $operation->temporary_path);
        $this->assertSame(\dirname($destination), \dirname($operation->temporary_path));
        $this->assertFileDoesNotExist($operation->temporary_path);
        $this->assertSame('previous', \file_get_contents($destination));
    }

    public static function failedOperationProvider(): array
    {
        return [
            'returns false' => [false],
            'throws' => [true],
        ];
    }

    public function testLetterboxToWebpProducesRequestedDimensions()
    {
        if (!\function_exists('imagewebp') || !\function_exists('imagecreatefromwebp')) {
            $this->markTestSkipped('WebP support is required.');
        }

        $image = $this->createTimberImage();
        $letterbox = ImageHelper::letterbox($image->src(), 410, 273, '#ffffff');
        $webp = ImageHelper::img_to_webp($letterbox);
        $path = ImageHelper::get_server_location($webp);

        $this->assertStringEndsWith('.webp', $webp);
        $this->assertSame([410, 273], \array_slice(\getimagesize($path), 0, 2));
    }

    public function testAnalyzeURLUploads()
    {
        $src = 'http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/myimage.jpg';

        $parts = ImageHelper::analyze_url($src);

        $this->assertEquals('http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/myimage.jpg', $parts['url']);
        $this->assertSame(true, $parts['absolute']);
        $this->assertSame(1, $parts['base']);
        $this->assertSame('', $parts['subdir']);
        $this->assertEquals('myimage', $parts['filename']);
        $this->assertEquals('jpg', $parts['extension']);
        $this->assertEquals('myimage.jpg', $parts['basename']);
    }

    public function testAnalyzeURLUploadsWithDate()
    {
        $src = 'http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg';

        $parts = ImageHelper::analyze_url($src);

        $this->assertEquals('http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg', $parts['url']);
        $this->assertSame(true, $parts['absolute']);
        $this->assertSame(1, $parts['base']);
        $this->assertEquals('/2017/02', $parts['subdir']);
        $this->assertEquals('myimage', $parts['filename']);
        $this->assertEquals('jpg', $parts['extension']);
        $this->assertEquals('myimage.jpg', $parts['basename']);
    }

    public function testAnalyzeURLUploadsWithQuery()
    {
        $src = 'http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg?foo=A&baz=B';

        $parts = ImageHelper::analyze_url($src);

        $this->assertEquals('http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg?foo=A&baz=B', $parts['url']);
        $this->assertSame(true, $parts['absolute']);
        $this->assertSame(1, $parts['base']);
        $this->assertEquals('/2017/02', $parts['subdir']);
        $this->assertEquals('myimage', $parts['filename']);
        $this->assertEquals('jpg', $parts['extension']);
        $this->assertEquals('myimage.jpg', $parts['basename']);
    }

    public function testAnalyzeURLUploadsWithFragment()
    {
        $src = 'http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg#foo';

        $parts = ImageHelper::analyze_url($src);

        $this->assertEquals('http://' . $_SERVER['HTTP_HOST'] . '/wp-content/uploads/2017/02/myimage.jpg#foo', $parts['url']);
        $this->assertSame(true, $parts['absolute']);
        $this->assertSame(1, $parts['base']);
        $this->assertEquals('/2017/02', $parts['subdir']);
        $this->assertEquals('myimage', $parts['filename']);
        $this->assertEquals('jpg', $parts['extension']);
        $this->assertEquals('myimage.jpg', $parts['basename']);
    }

    public function testAnalyzeURLTheme()
    {
        $dest = ExternalImageTest::copy_image_to_stylesheet('assets/images');
        $this->addFile($dest);
        $this->assertFileExists($dest);

        $image = Timber::get_external_image($dest);
        $src = $image->src();

        $parts = ImageHelper::analyze_url($src);

        $this->assertEquals('http://example.org/wp-content/themes/timber-test-theme/assets/images/cardinals.jpg', $parts['url']);
        $this->assertTrue($parts['absolute']);
        $this->assertSame(2, $parts['base']);
        $this->assertEquals('/themes/timber-test-theme/assets/images', $parts['subdir']);
        $this->assertEquals('cardinals', $parts['filename']);
        $this->assertEquals('jpg', $parts['extension']);
        $this->assertEquals('cardinals.jpg', $parts['basename']);
    }
}
