<?php

namespace Timber\Tests\Image;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DoesNotPerformAssertions;
use PHPUnit\Framework\Attributes\Group;
use RuntimeException;
use Timber\Image\Operation\ToJpg;
use Timber\ImageHelper;
use Timber\Tests\TimberAttachmentTestCase;
use Timber\Timber;
use Timber\URLHelper;
use WP_Error;

#[Group('called-post-constructor')]
#[Group('image')]
class ImageHelperTest extends TimberAttachmentTestCase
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

    public function testHTTPAnalyze()
    {
        $url = 'http://example.org/wp-content/uploads/2017/06/dog.jpg';
        $info = ImageHelper::analyze_url($url);
        $this->assertEquals(ImageHelper::BASE_UPLOADS, $info['base']);
        $this->assertEquals('/2017/06', $info['subdir']);
    }

    public function testHTTPSAnalyze()
    {
        $url = 'https://example.org/wp-content/uploads/2017/06/dog.jpg';
        $info = ImageHelper::analyze_url($url);
        $this->assertEquals(ImageHelper::BASE_UPLOADS, $info['base']);
        $this->assertEquals('/2017/06', $info['subdir']);
    }

    /**
     * Tests "pre_analyze_url" and "analyze_url" filters where
     * "pre_analyze_url" IS NOT short-circuited which triggers
     * the helper's default behaviour.
     */
    public function testAnalyzeFilters1()
    {
        $src = 'https://example.org/wp-content/uploads/2017/06/dog.jpg';

        $pre_filter = function (?array $info, string $url) use ($src) {
            $this->assertEquals($src, $url);
            $this->assertNull($info);
            return $info;
        };

        $this->add_filter_temporarily('timber/image_helper/pre_analyze_url', $pre_filter, 10, 2);

        $filter = function (array $info, string $url) use ($src) {
            $this->assertEquals($src, $url);
            $this->assertSame(ImageHelper::BASE_UPLOADS, $info['base']);
            $this->assertEquals('/2017/06', $info['subdir']);
            return $info;
        };

        $this->add_filter_temporarily('timber/image_helper/analyze_url', $filter, 10, 2);

        $info = ImageHelper::analyze_url($src);
    }

    /**
     * Tests "pre_analyze_url" and "analyze_url" filters where
     * "pre_analyze_url" IS short-circuited which ignores
     * the helper's default behaviour.
     */
    public function testAnalyzeFilters2()
    {
        $src = 'https://example.org/wp-content/uploads/2017/06/dog.jpg';

        $pre_filter = (fn (?array $info, string $url) => [
            'url' => $url,
            'absolute' => URLHelper::is_absolute($url),
            'base' => -1,
            'subdir' => '',
            'filename' => '',
            'extension' => '',
            'basename' => '',
        ]);

        $this->add_filter_temporarily('timber/image_helper/pre_analyze_url', $pre_filter, 10, 2);

        $filter = function (array $info, string $url) {
            $this->assertSame(-1, $info['base']);
            $this->assertEquals('', $info['subdir']);
            return $info;
        };

        $this->add_filter_temporarily('timber/image_helper/analyze_url', $filter, 10, 2);

        $info = ImageHelper::analyze_url($src);
    }

    /**
     * Tests "pre_theme_url_to_dir" and "theme_url_to_dir" filters where
     * "pre_theme_url_to_dir" IS NOT short-circuited which triggers
     * the helper's default behaviour.
     */
    public function testThemeUrlToDirFilters1()
    {
        $dest = ExternalImageTest::copy_image_to_stylesheet('assets/images');
        $this->addFile($dest);
        $this->assertFileExists($dest);

        $image = Timber::get_external_image($dest);
        $src = $image->src();

        $pre_filter = function (?string $path, string $url) use ($src) {
            $this->assertEquals($src, $url);
            $this->assertNull($path);
            return $path;
        };

        $this->add_filter_temporarily('timber/image_helper/pre_theme_url_to_dir', $pre_filter, 10, 2);

        $filter = function (string $path, string $url) use ($dest, $src) {
            $this->assertEquals($src, $url);
            $this->assertEquals($dest, $path);
            return $path;
        };

        $this->add_filter_temporarily('timber/image_helper/theme_url_to_dir', $filter, 10, 2);

        $path = ImageHelper::theme_url_to_dir($src);
        $this->assertEquals($dest, $path);
    }

    /**
     * Tests "pre_theme_url_to_dir" and "theme_url_to_dir" filters where
     * "pre_theme_url_to_dir" IS short-circuited which ignores
     * the helper's default behaviour.
     */
    public function testThemeUrlToDirFilters2()
    {
        $dest = ExternalImageTest::copy_image_to_stylesheet('assets/images');
        $this->addFile($dest);
        $this->assertFileExists($dest);

        $image = Timber::get_external_image($dest);
        $src = $image->src();

        $pre_filter = (fn (?string $path, string $url) => '/path/to/' . \basename($url));

        $this->add_filter_temporarily('timber/image_helper/pre_theme_url_to_dir', $pre_filter, 10, 2);

        $filter = function (string $path, string $url) {
            $this->assertEquals('/path/to/' . \basename($url), $path);
            return $path;
        };

        $this->add_filter_temporarily('timber/image_helper/theme_url_to_dir', $filter, 10, 2);

        $path = ImageHelper::theme_url_to_dir($src);
        $this->assertEquals('/path/to/' . \basename($src), $path);
    }

    public function testIsAnimatedGif()
    {
        $image = $this->copyImageToUploads('robocop.gif');
        $this->assertTrue(ImageHelper::is_animated_gif($image));
    }

    public function testIsRegularGif()
    {
        $image = $this->copyImageToUploads('boyer.gif');
        $this->assertFalse(ImageHelper::is_animated_gif($image));
    }

    public function testIsNotGif()
    {
        $arch = $this->copyImageToUploads('arch.jpg');
        $this->assertFalse(ImageHelper::is_animated_gif($arch));
    }

    public function testIsSVG()
    {
        $image = $this->copyImageToUploads('timber-logo.svg');
        $this->assertTrue(ImageHelper::is_svg($image));
    }

    public function testServerLocation()
    {
        $arch = $this->copyImageToUploads('arch.jpg');
        $this->assertEquals($arch, ImageHelper::get_server_location($arch));
    }

    #[DataProvider('customDirectoryData')]
    public function testCustomWordPressDirectoryStructure($template, $size)
    {
        $this->setupCustomWPDirectoryStructure();

        $upload_dir = \wp_upload_dir();
        $post_id = static::factory()->post->create();
        $filename = $this->copyImageToUploads('flag.png');
        $destination_url = \str_replace(ABSPATH, 'http://' . $_SERVER['HTTP_HOST'] . '/', $filename);
        $wp_filetype = \wp_check_filetype(\basename($filename), null);
        $attachment = [
            'post_mime_type' => $wp_filetype['type'],
            'post_title' => \preg_replace('/\.[^.]+$/', '', \basename($filename)),
            'post_content' => '',
            'post_status' => 'inherit',
        ];
        $attach_id = \wp_insert_attachment($attachment, $filename, $post_id);
        \add_post_meta($post_id, '_thumbnail_id', $attach_id, true);
        $data = [];
        $data['post'] = Timber::get_post($post_id);
        $data['size'] = $size;
        $data['crop'] = 'default';
        Timber::compile($template, $data);

        $this->tearDownCustomWPDirectoryStructure();

        $exists = \file_exists($filename);
        $this->assertTrue($exists);
        $resized_path = $upload_dir['path'] . '/flag-' . $data['size']['width'] . 'x' . $data['size']['height'] . '-c-' . $data['crop'] . '.png';
        $exists = \file_exists($resized_path);
        $this->assertTrue($exists);
    }

    public function testSideloadImageFolder()
    {
        $this->fake_external_files();

        $filename = 'acGwPDj4_400x400';
        $url = ImageHelper::sideload_image(
            'https://pbs.twimg.com/profile_images/768086933310476288/' . $filename . '.jpg'
        );

        $base_url = \str_replace(\basename($url), '', $url);

        $this->assertEquals('http://example.org/wp-content/uploads/external/', $base_url);
    }

    public function testSideloadImageFolderChanged()
    {
        $this->fake_external_files();

        $this->add_filter_temporarily('timber/sideload_image/subdir', fn ($subdir) => 'external');

        $filename = 'acGwPDj4_400x400';
        $url = ImageHelper::sideload_image(
            'https://pbs.twimg.com/profile_images/768086933310476288/' . $filename . '.jpg'
        );

        $base_url = \str_replace(\basename($url), '', $url);

        $this->assertEquals('http://example.org/wp-content/uploads/external/', $base_url);
    }

    public function testSideloadImageFolderEmpty()
    {
        $this->fake_external_files();

        $this->add_filter_temporarily('timber/sideload_image/subdir', fn ($subdir) => '');

        $filename = 'acGwPDj4_400x400';
        $url = ImageHelper::sideload_image(
            'https://pbs.twimg.com/profile_images/768086933310476288/' . $filename . '.jpg'
        );

        $base_url = \untrailingslashit(\str_replace(\basename($url), '', $url));
        $upload_dir = \wp_upload_dir();

        $this->assertEquals($upload_dir['url'], $base_url);
    }

    public function testSideloadImageFolderFalse()
    {
        $this->fake_external_files();

        $this->add_filter_temporarily('timber/sideload_image/subdir', '__return_false');

        $filename = 'acGwPDj4_400x400';
        $url = ImageHelper::sideload_image(
            'https://pbs.twimg.com/profile_images/768086933310476288/' . $filename . '.jpg'
        );

        $base_url = \untrailingslashit(\str_replace(\basename($url), '', $url));
        $upload_dir = \wp_upload_dir();

        $this->assertEquals($upload_dir['url'], $base_url);
    }

    public function testSideloadImageCacheUsesUploadsUrl()
    {
        $source = 'https://example.com/' . \wp_generate_uuid4() . '.jpg';
        $filename = \md5($source) . '.jpg';
        $path = \wp_get_upload_dir()['basedir'] . '/external/' . $filename;

        $this->add_filter_temporarily('home_url', static fn ($url) => 'https://example.org/en' . \wp_parse_url($url, PHP_URL_PATH));
        $this->add_filter_temporarily('upload_dir', static function ($uploads) {
            $uploads['baseurl'] = 'https://media.example.org/uploads';
            $uploads['url'] = $uploads['baseurl'] . $uploads['subdir'];
            return $uploads;
        });
        $downloads = 0;
        $fixture = $this->getFixtureAsset('arch.jpg');
        $this->add_filter_temporarily('pre_http_request', static function ($response, $args, $url) use ($source, $fixture, &$downloads) {
            if ($url !== $source) {
                return $response;
            }

            $downloads++;
            \copy($fixture, $args['filename']);
            return [
                'headers' => [],
                'response' => [
                    'code' => 200,
                ],
            ];
        }, 10, 3);

        try {
            $downloaded_url = ImageHelper::sideload_image($source);
            $this->assertSame('https://media.example.org/uploads/external/' . $filename, $downloaded_url);
            $this->assertSame($downloaded_url, ImageHelper::sideload_image($source));
            $this->assertSame(1, $downloads);
        } finally {
            \wp_delete_file($path);
        }
    }

    public function testDeleteSideloadedFile()
    {
        $this->fake_external_files();

        $filename = 'acGwPDj4_400x400';
        $img = ImageHelper::sideload_image('https://pbs.twimg.com/profile_images/768086933310476288/' . $filename . '.jpg');
        $files = \scandir(\get_temp_dir());
        $matches = false;
        foreach ($files as $file) {
            $substr = \substr($file, 0, \strlen($filename));
            if ($substr == $filename) {
                $matches = true;
            }
        }
        $this->assertFalse($matches);
    }

    #[DataProvider('nonImageExternalFileData')]
    public function testSideloadImageRejectsNonImageFiles($url, $content)
    {
        // Administrators may upload HTML and JavaScript files on a single site.
        \wp_set_current_user(static::factory()->user->create([
            'role' => 'administrator',
        ]));
        $this->fake_external_files($content);
        $loc = $this->delete_sideloaded_file($url);

        $this->assertSame('', ImageHelper::sideload_image($url));
        $this->assertFileDoesNotExist($loc);
    }

    public static function nonImageExternalFileData()
    {
        return [
            'html' => ['https://example.com/payload.html', '<!doctype html><script>alert(1)</script>'],
            'javascript' => ['https://example.com/payload.js', 'alert(1);'],
            'svg' => ['https://example.com/payload.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'],
            'text' => ['https://example.com/payload.txt', 'hello'],
            'html with an image extension' => ['https://example.com/payload.jpg', '<!doctype html><script>alert(1)</script>'],
            'html without an extension' => ['https://example.com/payload', '<!doctype html><script>alert(1)</script>'],
            // PHP detects these as XBM images.
            'html with xbm defines' => ['https://example.com/payload.jpg', "<!doctype html><script>alert(1)</script><!--\n#define a_width 1\n#define a_height 1\n-->"],
            'svg with xbm defines' => ['https://example.com/payload.svg', "<svg xmlns=\"http://www.w3.org/2000/svg\" onload=\"alert(1)\"><!--\n#define a_width 1\n#define a_height 1\n--></svg>"],
            'flash with an image extension' => ['https://example.com/payload.png', "FWS\x09\x00\x00\x00\x00\x78\x00\x05\x5f\x00\x00\x0f\xa0\x00\x00\x18\x01\x00"],
            'image with an html extension' => ['https://example.com/payload.html', \file_get_contents(__DIR__ . '/../Fixtures/assets/flag.png')],
            'image with a php extension' => ['https://example.com/payload.php', \file_get_contents(__DIR__ . '/../Fixtures/assets/flag.png')],
        ];
    }

    public function testSideloadImageDoesNotDownloadFilesWithNonImageExtension()
    {
        $requests = $this->fake_external_files('<!doctype html><script>alert(1)</script>');

        $this->assertSame('', ImageHelper::sideload_image('https://example.com/payload.html'));
        $this->assertSame(0, $requests->count);
    }

    public function testSideloadImageIgnoresStoredFileWithNonImageExtension()
    {
        // A file stored by an earlier version.
        $url = 'https://example.com/stored.html';
        $loc = $this->delete_sideloaded_file($url);
        \wp_mkdir_p(\dirname($loc));
        \file_put_contents($loc, '<!doctype html><script>alert(1)</script>');

        $this->assertSame('', ImageHelper::sideload_image($url));

        \unlink($loc);
    }

    public function testSideloadImageWithUppercaseExtensionAndQueryString()
    {
        $url = 'https://example.com/cardinals.JPG?w=100';
        $this->fake_external_files(\file_get_contents(__DIR__ . '/../Fixtures/assets/cardinals.jpg'));
        $loc = $this->delete_sideloaded_file($url);

        $sideloaded = ImageHelper::sideload_image($url);

        $this->assertSame(\basename($loc), \basename($sideloaded));
        $this->assertFileExists($loc);

        $this->delete_sideloaded_file($url);
    }

    public function testSideloadImageKeepsImageWithOtherImageExtension()
    {
        $url = 'https://example.com/mountains.jpg';
        $this->fake_external_files(\file_get_contents(__DIR__ . '/../Fixtures/assets/mountains.webp'));
        $loc = $this->delete_sideloaded_file($url);

        $sideloaded = ImageHelper::sideload_image($url);

        $this->assertSame(\basename($loc), \basename($sideloaded));
        $this->assertFileExists($loc);

        $this->delete_sideloaded_file($url);
    }

    public function testResizeExternalNonImageFile()
    {
        $url = 'https://example.com/payload.html';
        $this->fake_external_files('<!doctype html><script>alert(1)</script>');
        $this->delete_sideloaded_file($url);

        $this->assertSame('', ImageHelper::resize($url, 100, 100));
    }

    public function testSideloadImageDoesNotDownloadRejectedFileAgain()
    {
        $url = 'https://example.com/rejected.jpg';
        $requests = $this->fake_external_files('<!doctype html><script>alert(1)</script>');
        $this->delete_sideloaded_file($url);

        $this->assertSame('', ImageHelper::sideload_image($url));
        $this->assertSame('', ImageHelper::sideload_image($url));
        $this->assertSame(1, $requests->count);
    }

    public function testSideloadImageRetriesFailedDownload()
    {
        $url = 'https://example.com/unreachable.jpg';
        $requests = (object) [
            'count' => 0,
        ];
        $this->add_filter_temporarily('pre_http_request', function () use ($requests) {
            ++$requests->count;
            return new WP_Error('http_request_failed', 'Operation timed out');
        });
        $this->delete_sideloaded_file($url);

        $this->assertSame('', ImageHelper::sideload_image($url));
        $this->assertSame('', ImageHelper::sideload_image($url));
        $this->assertSame(2, $requests->count);
    }

    public function testSideloadImageCleansUpWhenStoringFails()
    {
        $url = 'https://example.com/exception.jpg';
        $this->fake_external_files();
        $this->delete_sideloaded_file($url);

        $tmp = null;
        $this->add_filter_temporarily('pre_http_request', function ($response, $args) use (&$tmp) {
            $tmp = $args['filename'];
            return $response;
        }, 20, 2);
        $this->add_filter_temporarily('wp_upload_bits', function () {
            throw new RuntimeException('Storing failed');
        });

        try {
            ImageHelper::sideload_image($url);
            $this->fail('The exception was not thrown.');
        } catch (RuntimeException $e) {
            $this->assertSame('Storing failed', $e->getMessage());
        }

        $this->assertFalse(\has_filter('upload_dir', [ImageHelper::class, 'set_sideload_image_upload_dir']));
        $this->assertIsString($tmp);
        $this->assertFileDoesNotExist($tmp);
    }

    public function testSideloadImageFindsStoredFileWithSanitizedName()
    {
        // Keep the original file name, which WordPress changes when it stores the file.
        $this->add_filter_temporarily('timber/sideload_image/basename', fn ($basename, $path_parts) => $path_parts['filename'], 10, 2);
        $url = 'https://example.com/photo.php.jpg';
        $requests = $this->fake_external_files();
        $loc = $this->delete_sideloaded_file($url);

        $first = ImageHelper::sideload_image($url);
        $second = ImageHelper::sideload_image($url);

        $this->assertSame('photo.php_.jpg', \basename($loc));
        $this->assertSame($first, $second);
        $this->assertSame(\basename($loc), \basename($second));
        $this->assertSame(1, $requests->count);

        $this->delete_sideloaded_file($url);
    }

    #[DoesNotPerformAssertions]
    public function testDeleteFalseFile()
    {
        ImageHelper::delete_generated_files('/etc/www/image.jpg');
    }

    public function testDeleteGeneratedFilesRemovesToJpgDerivative()
    {
        // With timber/image/collision_safe_filenames enabled, flag.png becomes
        // flag-png-<hash>.jpg. Deleting the source has to remove that file too, otherwise
        // nothing ever cleans it up.
        $this->add_filter_temporarily('timber/image/collision_safe_filenames', '__return_true');

        $pngFile = $this->copyImageToUploads('flag.png');
        Timber::compile_string('{{file|tojpg}}', [
            'file' => $pngFile,
        ]);
        $jpgDerivative = \str_replace('.png', ToJpg::collision_safe_suffix('flag', 'png') . '.jpg', $pngFile);
        $this->assertFileExists($jpgDerivative);

        ImageHelper::delete_generated_files($pngFile);

        $this->assertFileDoesNotExist($jpgDerivative);
    }

    public function testDeleteGeneratedFilesOnlyRemovesOwnToJpgDerivative()
    {
        // Deleting collision.png only removes its own JPG. The JPG of a GIF with the same
        // name and a real JPG with the same name are left alone.
        $this->add_filter_temporarily('timber/image/collision_safe_filenames', '__return_true');

        $pngFile = $this->copyImageToUploads('flag.png', 'collision.png');
        $gifFile = $this->copyImageToUploads('boyer.gif', 'collision.gif');
        $jpgFile = $this->copyImageToUploads('stl.jpg', 'collision.jpg');
        Timber::compile_string('{{png|tojpg}} {{gif|tojpg}}', [
            'png' => $pngFile,
            'gif' => $gifFile,
        ]);
        $pngDerivative = \str_replace('.png', ToJpg::collision_safe_suffix('collision', 'png') . '.jpg', $pngFile);
        $gifDerivative = \str_replace('.gif', ToJpg::collision_safe_suffix('collision', 'gif') . '.jpg', $gifFile);
        $this->assertFileExists($pngDerivative);
        $this->assertFileExists($gifDerivative);

        ImageHelper::delete_generated_files($pngFile);

        $this->assertFileDoesNotExist($pngDerivative);
        $this->assertFileExists($gifDerivative);
        $this->assertFileExists($jpgFile);
        \unlink($gifDerivative);
    }

    public function testDeleteGeneratedFilesRemovesToJpgDerivativeOfUppercaseSource()
    {
        // ToJpg lowercases the extension (uppercase.PNG becomes uppercase-png-<hash>.jpg), so
        // the cleanup has to look for the lowercased name too.
        $this->add_filter_temporarily('timber/image/collision_safe_filenames', '__return_true');

        $pngFile = $this->copyImageToUploads('flag.png', 'uppercase.PNG');
        Timber::compile_string('{{file|tojpg}}', [
            'file' => $pngFile,
        ]);
        $jpgDerivative = \str_replace('.PNG', ToJpg::collision_safe_suffix('uppercase', 'png') . '.jpg', $pngFile);
        $this->assertFileExists($jpgDerivative);

        ImageHelper::delete_generated_files($pngFile);

        $this->assertFileDoesNotExist($jpgDerivative);
    }

    public function testDeleteGeneratedFilesKeepsSuffixedFileOfJpgSource()
    {
        // ToJpg never adds a suffix to a JPG source, so deleting pic.jpg must not remove a
        // file named like a suffixed JPG: that can only be an unrelated upload.
        $jpgFile = $this->copyImageToUploads('stl.jpg', 'suffixed.jpg');
        $unrelated = $this->copyImageToUploads(
            'stl.jpg',
            'suffixed' . ToJpg::collision_safe_suffix('suffixed', 'jpg') . '.jpg'
        );

        ImageHelper::delete_generated_files($jpgFile);

        $this->assertFileExists($unrelated);
    }

    public function testDeleteGeneratedFilesKeepsLookalikeUpload()
    {
        // A real upload named lookalike-png.jpg next to lookalike.png is never touched: the
        // generated JPG gets a different name thanks to the hash, and deleting the source
        // only removes that generated JPG.
        $this->add_filter_temporarily('timber/image/collision_safe_filenames', '__return_true');

        $pngFile = $this->copyImageToUploads('flag.png', 'lookalike.png');
        $lookalike = $this->copyImageToUploads('stl.jpg', 'lookalike-png.jpg');
        $lookalikeSize = \filesize($lookalike);
        Timber::compile_string('{{file|tojpg}}', [
            'file' => $pngFile,
        ]);
        $jpgDerivative = \str_replace('.png', ToJpg::collision_safe_suffix('lookalike', 'png') . '.jpg', $pngFile);
        $this->assertFileExists($jpgDerivative);
        $this->assertEquals($lookalikeSize, \filesize($lookalike));

        ImageHelper::delete_generated_files($pngFile);

        $this->assertFileDoesNotExist($jpgDerivative);
        $this->assertFileExists($lookalike);
    }

    public function testDeleteGeneratedFilesKeepsDefaultToJpgFileWhenFilterDisabled()
    {
        // With the filter disabled (default), flag.png becomes flag.jpg. That name can't be
        // told apart from a real JPG upload with the same name, so it is not deleted. This
        // is the same behavior as before collision-safe filenames were introduced.
        $pngFile = $this->copyImageToUploads('flag.png', 'default.png');
        Timber::compile_string('{{file|tojpg}}', [
            'file' => $pngFile,
        ]);
        $jpgFile = \str_replace('.png', '.jpg', $pngFile);
        $this->assertFileExists($jpgFile);

        ImageHelper::delete_generated_files($pngFile);

        $this->assertFileExists($jpgFile);
        \unlink($jpgFile);
    }

    public function testLetterbox()
    {
        $file_loc = $this->copyImageToUploads('eastern.jpg');
        $upload_dir = \wp_upload_dir();
        $image = $upload_dir['url'] . '/eastern.jpg';
        $new_file = ImageHelper::letterbox($image, 500, 500, '#CCC', true);
        $location_of_image = ImageHelper::get_server_location($new_file);
        $this->addFile($location_of_image);
        $this->assertTrue(ImageTest::checkSize($location_of_image, 500, 500));
        //whats the bg/color of the image
        $this->assertTrue(ImageTest::checkPixel($location_of_image, 1, 1, "#CCC"));
    }

    public static function customDirectoryData()
    {
        return [
            [
                'assets/thumb-test.twig',
                [
                    'width' => 100,
                    'height' => 50,
                ],
            ], [
                'assets/thumb-test-relative.twig',
                [
                    'width' => 50,
                    'height' => 100,
                ],
            ],
        ];
    }
}
