<?php

namespace Timber;

use Throwable;
use Timber\Image\Operation;

/**
 * Class ImageHelper
 *
 * Implements the Twig image filters:
 * https://timber.github.io/docs/v2/guides/cookbook-images/#arbitrary-resizing-of-images
 * - resize
 * - retina
 * - letterbox
 * - tojpg
 *
 * Implementation:
 * - public static functions provide the methods that are called by the filter
 * - most of the work is common to all filters (URL analysis, directory gymnastics, file caching, error management) and done by private static functions
 * - the specific part (actual image processing) is delegated to dedicated subclasses of TimberImageOperation
 *
 * @api
 */
class ImageHelper
{
    public const BASE_UPLOADS = 1;

    public const BASE_CONTENT = 2;

    /**
     * File extensions that sideloaded images can be stored with.
     */
    private const array SIDELOAD_EXTENSIONS = [
        'jpg',
        'jpeg',
        'jpe',
        'gif',
        'png',
        'bmp',
        'tif',
        'tiff',
        'webp',
        'avif',
        'ico',
        'heic',
        'heif',
        'heics',
        'heifs',
    ];

    /**
     * Image types that sideloaded files can contain, as detected by `wp_get_image_mime()`.
     */
    private const array SIDELOAD_MIME_TYPES = [
        'image/jpeg',
        'image/gif',
        'image/png',
        'image/bmp',
        'image/tiff',
        'image/webp',
        'image/avif',
        'image/vnd.microsoft.icon',
        'image/x-icon',
        'image/heic',
        'image/heif',
        'image/heic-sequence',
        'image/heif-sequence',
    ];

    public static $home_url;

    /**
     * Inits the object.
     */
    public static function init()
    {
        self::$home_url = \get_home_url();
        \add_action('delete_attachment', [self::class, 'delete_attachment']);
        \add_filter('wp_generate_attachment_metadata', [self::class, 'generate_attachment_metadata'], 10, 2);
        \add_filter('upload_dir', [self::class, 'add_relative_upload_dir_key']);
        return true;
    }

    /**
     * Generates a new image with the specified dimensions.
     *
     * New dimensions are achieved by cropping to maintain ratio.
     *
     * @api
     * @example
     * ```twig
     * <img src="{{ image.src | resize(300, 200, 'top') }}" />
     * ```
     * ```html
     * <img src="https://example.org/wp-content/uploads/pic-300x200-c-top.jpg" />
     * ```
     *
     * @param string     $src   A URL (absolute or relative) to the original image.
     * @param int|string $w     Target width (int) or WordPress image size (WP-set or
     *                          user-defined).
     * @param int        $h     Optional. Target height (ignored if `$w` is WP image size). If not
     *                          set, will ignore and resize based on `$w` only. Default `0`.
     * @param string     $crop  Optional. Your choices are `default`, `center`, `top`, `bottom`,
     *                          `left`, `right`. Default `default`.
     * @param bool       $force Optional. Whether to remove any already existing result file and
     *                          force file generation. Default `false`.
     * @return string The URL of the resized image.
     */
    public static function resize($src, $w, $h = 0, $crop = 'default', $force = false)
    {
        if (!\is_numeric($w) && \is_string($w)) {
            if ($sizes = self::find_wp_dimensions($w)) {
                $w = $sizes['w'];
                $h = $sizes['h'];
            } else {
                return $src;
            }
        }
        $op = new Operation\Resize($w, $h, $crop);
        return self::_operate($src, $op, $force);
    }

    /**
     * Finds the sizes of an image based on a defined image size.
     *
     * @internal
     * @param  string $size The image size to search for can be WordPress-defined ('medium') or
     *                      user-defined ('my-awesome-size').
     * @return false|array An array with `w` and `h` height key, corresponding to the width and the
     *                     height of the image.
     */
    private static function find_wp_dimensions($size)
    {
        global $_wp_additional_image_sizes;
        if (isset($_wp_additional_image_sizes[$size])) {
            $w = $_wp_additional_image_sizes[$size]['width'];
            $h = $_wp_additional_image_sizes[$size]['height'];
        } elseif (\in_array($size, ['thumbnail', 'medium', 'large'])) {
            $w = \get_option($size . '_size_w');
            $h = \get_option($size . '_size_h');
        }
        if (isset($w) && isset($h) && ($w || $h)) {
            return [
                'w' => $w,
                'h' => $h,
            ];
        }
        return false;
    }

    /**
     * Generates a new image with increased size, for display on Retina screens.
     *
     * @api
     *
     * @param string  $src        URL of the file to read from.
     * @param float   $multiplier Optional. Factor the original dimensions should be multiplied
     *                            with. Default `2`.
     * @param boolean $force      Optional. Whether to remove any already existing result file and
     *                            force file generation. Default `false`.
     * @return string URL to the new image.
     */
    public static function retina_resize($src, $multiplier = 2, $force = false)
    {
        $op = new Operation\Retina($multiplier);
        return self::_operate($src, $op, $force);
    }

    /**
     * Checks to see if the given file is an animated GIF.
     *
     * @api
     *
     * @param string $file Local filepath to a file, not a URL.
     * @return boolean True if it’s an animated GIF, false if not.
     */
    public static function is_animated_gif($file)
    {
        if (!\str_contains(\strtolower($file), '.gif')) {
            //doesn't have .gif, bail
            return false;
        }
        // Its a gif so test
        if (!\file_exists($file) || !($fh = \fopen($file, 'rb'))) {
            return false;
        }
        $count = 0;
        // An animated gif contains multiple "frames", with each frame having a
        // header made up of:
        // * a static 4-byte sequence (\x00\x21\xF9\x04).
        // * 4 variable bytes.
        // * a static 2-byte sequence (\x00\x2C).
        // We read through the file til we reach the end of the file, or we've found.
        // at least 2 frame headers.
        while (!\feof($fh) && $count < 2) {
            $chunk = \fread($fh, 1024 * 100); //read 100kb at a time
            $count += \preg_match_all('#\x00\x21\xF9\x04.{4}\x00[\x2C\x21]#s', $chunk, $matches);
        }

        \fclose($fh);
        return $count > 1;
    }

    /**
     * Checks if file is an SVG.
     *
     * @param string $file_path File path to check.
     * @return bool True if SVG, false if not SVG or file doesn't exist.
     */
    public static function is_svg($file_path)
    {
        if ('' === $file_path || !\file_exists($file_path)) {
            return false;
        }

        if (\str_ends_with(\strtolower($file_path), '.svg')) {
            return true;
        }

        /**
         * Try reading mime type.
         *
         * SVG images are not allowed by default in WordPress, so we have to pass a default mime
         * type for SVG images.
         */
        $mime = \wp_check_filetype_and_ext($file_path, PathHelper::basename($file_path), [
            'svg' => 'image/svg+xml',
        ]);

        return \in_array($mime['type'], [
            'image/svg+xml',
            'text/html',
            'text/plain',
            'image/svg',
        ]);
    }

    /**
     * Generate a new image with the specified dimensions.
     *
     * New dimensions are achieved by adding colored bands to maintain ratio.
     *
     * @api
     *
     * @param string      $src
     * @param int         $w
     * @param int         $h
     * @param string|bool $color
     * @param bool        $force
     * @return string
     */
    public static function letterbox($src, $w, $h, $color = false, $force = false)
    {
        $op = new Operation\Letterbox($w, $h, $color);
        return self::_operate($src, $op, $force);
    }

    /**
     * Generates a new image by converting the source GIF or PNG into JPG.
     *
     * @api
     *
     * @param string $src   A URL or path to the image
     *                      (https://example.org/wp-content/uploads/2014/image.jpg) or
     *                      (/wp-content/uploads/2014/image.jpg).
     * @param string $bghex The hex color to use for transparent zones.
     * @param bool   $force Optional. Whether to remove any already existing result file and
     *                      force file generation. A JPG source is returned as is. Default `false`.
     * @return string The URL of the processed image.
     */
    public static function img_to_jpg($src, $bghex = '#FFFFFF', $force = false)
    {
        $op = new Operation\ToJpg($bghex);
        return self::_operate($src, $op, $force);
    }

    /**
     * Generates a new image by converting the source into WEBP if supported by the server.
     *
     * @param string $src     A URL or path to the image
     *                        (https://example.org/wp-content/uploads/2014/image.webp) or
     *                        (/wp-content/uploads/2014/image.webp).
     * @param int    $quality Range from `0` (worst quality, smaller file) to `100` (best quality,
     *                        biggest file).
     * @param bool   $force   Optional. Whether to remove any already existing result file and
     *                        force file generation. A WEBP source is returned as is, so
     *                        `$quality` doesn't apply to it. Default `false`.
     * @return string The URL of the processed image. If webp is not supported, a jpeg image will be
     *                        generated.
     */
    public static function img_to_webp($src, $quality = 80, $force = false)
    {
        $op = new Operation\ToWebp($quality);
        return self::_operate($src, $op, $force);
    }

    //-- end of public methods --//

    /**
     * Deletes all resized versions of an image when the source is deleted.
     *
     * @since 1.5.0
     * @param int   $post_id An attachment ID.
     */
    public static function delete_attachment($post_id)
    {
        self::_delete_generated_if_image($post_id);
    }

    /**
     * Delete all resized version of an image when its meta data is regenerated.
     *
     * @since 1.5.0
     * @param array $metadata Existing metadata.
     * @param int   $post_id  An attachment ID.
     * @return array
     */
    public static function generate_attachment_metadata($metadata, $post_id)
    {
        self::_delete_generated_if_image($post_id);
        return $metadata;
    }

    /**
     * Adds a 'relative' key to wp_upload_dir() result.
     *
     * It will contain the relative url to upload dir.
     *
     * @since 1.5.0
     * @param array $arr
     * @return array
     */
    public static function add_relative_upload_dir_key($arr)
    {
        $arr['relative'] = \str_replace(self::$home_url, '', (string) $arr['baseurl']);
        return $arr;
    }

    /**
     * Checks if attachment is an image before deleting generated files.
     *
     * @param int $post_id An attachment ID.
     */
    public static function _delete_generated_if_image($post_id)
    {
        if (\wp_attachment_is_image($post_id)) {
            $attachment = Timber::get_attachment($post_id);
            if ($file_loc = $attachment->file_loc()) {
                ImageHelper::delete_generated_files($file_loc);
            }
        }
    }

    /**
     * Deletes the auto-generated files for resize and letterboxing created by Timber.
     *
     * @param string $local_file ex: /var/www/wp-content/uploads/2015/my-pic.jpg
     *                           or: https://example.org/wp-content/uploads/2015/my-pic.jpg
     */
    public static function delete_generated_files($local_file)
    {
        if (URLHelper::is_absolute($local_file)) {
            $local_file = URLHelper::url_to_file_system($local_file);
        }

        $info = PathHelper::pathinfo($local_file);
        $dir = $info['dirname'];
        $ext = $info['extension'];
        $filename = $info['filename'];
        self::process_delete_generated_files($filename, $ext, $dir, '-[0-9999999]*', '-[0-9]*x[0-9]*-c-(?:[a-z]*|top-center|bottom-center)\.');
        self::process_delete_generated_files($filename, $ext, $dir, '-lbox-[0-9999999]*', '-lbox-[0-9]*x[0-9]*-[a-zA-Z0-9]*\.');
        self::process_delete_generated_files($filename, 'jpg', $dir, '-tojpg.*', '-tojpg\.');
        self::process_delete_generated_files($filename, 'jpg', $dir, '-tojpg-[0-9999999]*', '-tojpg-[0-9]*x[0-9]*-c-(?:[a-z]*|top-center|bottom-center)\.');

        // Delete the JPG created with collision-safe filenames enabled (pic.png becomes
        // pic-png-13cdb71f.jpg, see ToJpg::filename()).
        //
        // - This runs whether or not the filter is currently enabled. That way, turning the
        //   filter off later doesn’t leave behind JPGs that were generated while it was on.
        // - We delete exactly the name ToJpg generates for this source instead of using a
        //   wildcard, so deleting pic.png never touches the JPG of pic.gif or pic.jpg.
        // - The hash makes it practically impossible for a real upload to have that name.
        // - The extension is lowercased, because ToJpg::filename() gets it lowercased too
        //   (pic.PNG becomes pic-png-13cdb71f.jpg).
        // - JPG sources and sources without an extension are skipped, because ToJpg never
        //   adds a suffix for them.
        $ext_lower = \strtolower((string) $ext);
        if ('jpg' !== $ext_lower && '' !== $ext_lower) {
            self::process_delete_generated_files(
                $filename,
                'jpg',
                $dir,
                Operation\ToJpg::collision_safe_suffix($filename, $ext_lower) . '.jpg'
            );
        }
    }

    /**
     * Deletes resized versions of the supplied file name.
     *
     * If passed a value like my-pic.jpg, this function will delete my-pic-500x200-c-left.jpg, my-pic-400x400-c-default.jpg, etc.
     *
     * Keeping these here so I know what the hell we’re matching
     * $match = preg_match("/\/srv\/www\/wordpress-develop\/src\/wp-content\/uploads\/2014\/05\/$filename-[0-9]*x[0-9]*-c-[a-z]*.jpg/", $found_file);
     * $match = preg_match("/\/srv\/www\/wordpress-develop\/src\/wp-content\/uploads\/2014\/05\/arch-[0-9]*x[0-9]*-c-[a-z]*.jpg/", $filename);
     *
     * @param string  $filename       ex: my-pic.
     * @param string  $ext            ex: jpg.
     * @param string  $dir            var/www/wp-content/uploads/2015/.
     * @param string  $search_pattern Pattern of files to pluck from.
     * @param string  $match_pattern  Pattern of files to go forth and delete.
     */
    protected static function process_delete_generated_files($filename, $ext, $dir, $search_pattern, $match_pattern = null)
    {
        $searcher = '/' . $filename . $search_pattern;
        $files = \glob($dir . $searcher);
        if ($files === false || empty($files)) {
            return;
        }
        $pattern = $match_pattern
            ? '/^' . \preg_quote($dir, '/') . '\/' . \preg_quote($filename, '/') . $match_pattern . \preg_quote($ext, '/') . '\z/'
            : null;
        foreach ($files as $found_file) {
            if ($pattern === null || \preg_match($pattern, $found_file)) {
                \unlink($found_file);
            }
        }
    }

    /**
     * Determines the filepath corresponding to a given URL.
     *
     * @param string $url
     * @return string
     */
    public static function get_server_location($url)
    {
        // if we're already an absolute dir, just return.
        if (\str_starts_with($url, (string) ABSPATH)) {
            return $url;
        }
        // otherwise, analyze URL then build mapping path
        $au = self::analyze_url($url);
        $result = self::_get_file_path($au['base'], $au['subdir'], $au['basename']);
        return $result;
    }

    /**
     * Determines the filepath where a given external file will be stored.
     *
     * The file name is sanitized with `sanitize_file_name()`, like WordPress does when it stores
     * the file.
     *
     * @param string  $file
     * @return string
     */
    public static function get_sideloaded_file_loc($file)
    {
        $upload = \wp_upload_dir();
        $dir = $upload['path'];
        $filename = $file;
        $file = \parse_url($file);
        $path_parts = PathHelper::pathinfo($file['path']);
        $basename = \md5($filename);

        /**
         * Filters basename for sideloaded files.
         * @since 2.1.0
         * @example
         * ```php
         * // Change the basename used for sideloaded images.
         * add_filter( 'timber/sideload_image/basename', function ($basename, $path_parts) {
         *     return $path_parts['filename'] . '-' . substr($basename, 0, 6);
         * }, 10, 2)
         * ```
         *
         * @param string $basename Current basename for the sideloaded file.
         * @param array $path_parts Array with path info for the sideloaded file.
         */
        $basename = \apply_filters('timber/sideload_image/basename', $basename, $path_parts);

        $ext = 'jpg';
        if (isset($path_parts['extension'])) {
            $ext = \strtolower($path_parts['extension']);
        }

        /*
         * WordPress sanitizes the file name when it stores the file. The location needs the same
         * name, or the stored file is never found and the image is downloaded again every time.
         */
        return $dir . '/' . \sanitize_file_name($basename . '.' . $ext);
    }

    /**
     * Downloads an external image to the server and stores it on the server.
     *
     * External/sideloaded images are saved in a folder named **external** in the uploads folder. If you want to change
     * the folder that is used for your sideloaded images, you can use the
     * [`timber/sideload_image/subdir`](https://timber.github.io/docs/v2/hooks/filters/#timber/sideload_image/subdir)
     * filter. You can disable this behavior using the same filter.
     *
     * Only raster images are stored. When a downloaded file is not an image, an empty string is
     * returned, and the URL is not downloaded again for an hour.
     *
     * @param string $file The URL to the original file.
     *
     * @return string The URL to the downloaded file.
     */
    public static function sideload_image($file)
    {
        /**
         * Adds a filter to change the upload folder temporarily.
         *
         * This is necessary so that external images are not downloaded every month in case
         * year-month-based folders are used. We need to use the `upload_dir` filter, because we use
         * functions like `wp_upload_bits()` which uses `wp_upload_dir()` under the hood.
         *
         * @ticket 1098
         * @link https://github.com/timber/timber/issues/1098
         */
        \add_filter('upload_dir', [self::class, 'set_sideload_image_upload_dir']);

        try {
            return self::store_sideloaded_image((string) $file);
        } finally {
            \remove_filter('upload_dir', [self::class, 'set_sideload_image_upload_dir']);
        }
    }

    /**
     * Downloads an external image and stores it, while the upload folder is changed.
     *
     * @see ImageHelper::sideload_image()
     *
     * @param string $file The URL to the original file.
     * @return string The URL to the downloaded file, or an empty string.
     */
    private static function store_sideloaded_image(string $file): string
    {
        $loc = self::get_sideloaded_file_loc($file);
        $locinfo = PathHelper::pathinfo($loc);

        /*
         * Only images are sideloaded. Checking the extension first also skips files of other
         * types that older versions stored, and avoids downloading a file that will be rejected.
         */
        if (!self::has_sideloadable_extension($locinfo['extension'] ?? '')) {
            return '';
        }

        if (\file_exists($loc)) {
            // Use the same upload directory URL as wp_upload_bits() does on a fresh download.
            $upload = \wp_get_upload_dir();

            return \trailingslashit($upload['url']) . \wp_basename($loc);
        }

        // Don't download a file again if it was not an image.
        $rejected_key = 'timber_sideload_rejected_' . \md5($file);
        if (false !== \get_transient($rejected_key)) {
            return '';
        }

        // Download file to temp location
        if (!\function_exists('download_url')) {
            require_once ABSPATH . '/wp-admin/includes/file.php';
        }
        $tmp = \download_url($file);

        // If error storing temporarily, return empty string
        if (\is_wp_error($tmp)) {
            return '';
        }

        try {
            // Only store images, whatever file types the current user is allowed to upload.
            if (!self::is_sideloadable_image($tmp)) {
                \set_transient($rejected_key, 1, HOUR_IN_SECONDS);

                return '';
            }

            $upload = \wp_upload_bits($locinfo['basename'], null, \file_get_contents($tmp));
        } finally {
            @\unlink($tmp);
        }

        if (!empty($upload['error']) || empty($upload['url'])) {
            return '';
        }

        return $upload['url'];
    }

    /**
     * Checks whether a sideloaded file can be stored with the given extension.
     *
     * Only the extensions of raster images are accepted. SVG files are not, because they can
     * contain scripts.
     *
     * @internal
     *
     * @param string $extension File extension, without the dot.
     * @return bool
     */
    private static function has_sideloadable_extension(string $extension): bool
    {
        return \in_array(\strtolower($extension), self::SIDELOAD_EXTENSIONS, true);
    }

    /**
     * Checks whether a downloaded file contains an image that can be sideloaded.
     *
     * The image type doesn't need to match the file extension. `wp_get_image_mime()` also detects
     * formats that are not binary images, like XBM, which is plain text and can hide in an HTML or
     * SVG document. Only binary image formats are accepted.
     *
     * @internal
     *
     * @param string $file Path to the downloaded file.
     * @return bool
     */
    private static function is_sideloadable_image(string $file): bool
    {
        return \in_array(\wp_get_image_mime($file), self::SIDELOAD_MIME_TYPES, true);
    }

    /**
     * Gets upload folder definition for sideloaded images.
     *
     * Used by ImageHelper::sideload_image().
     *
     * @internal
     * @since 2.0.0
     * @see   ImageHelper::sideload_image()
     *
     * @param array $upload Array of information about the upload directory.
     *
     * @return array         Array of information about the upload directory, modified by this
     *                        function.
     */
    public static function set_sideload_image_upload_dir(array $upload)
    {
        $subdir = 'external';

        /**
         * Filters to directory that should be used for sideloaded images.
         *
         * @since 2.0.0
         * @example
         * ```php
         * // Change the subdirectory used for sideloaded images.
         * add_filter( 'timber/sideload_image/subdir', function( $subdir ) {
         *     return 'sideloaded';
         * } );
         *
         * // Disable subdirectory used for sideloaded images.
         * add_filter( 'timber/sideload_image/subdir', '__return_false' );
         * ```
         *
         * @param string $subdir The subdir name to use for sideloaded images. Return an empty
         *                       string or a falsey value in order to not use a subfolder. Default
         *                       `external`.
         */
        $subdir = \apply_filters('timber/sideload_image/subdir', $subdir);

        if (!empty($subdir)) {
            // Remove slashes before or after.
            $subdir = \trim((string) $subdir, '/');

            $upload['subdir'] = '/' . $subdir;
            $upload['path'] = $upload['basedir'] . $upload['subdir'];
            $upload['url'] = $upload['baseurl'] . $upload['subdir'];
        }

        return $upload;
    }

    /**
     * Takes a URL and breaks it into components.
     *
     * The components can then be used in the different steps of image processing.
     * The image is expected to be either part of a theme, plugin, or an upload.
     *
     * @param  string $url A URL (absolute or relative) pointing to an image.
     * @return array<string, mixed> An array (see keys in code below).
     */
    public static function analyze_url(string $url): array
    {
        /**
         * Filters whether to short-circuit the ImageHelper::analyze_url()
         * file path of a URL located in a theme directory.
         *
         * Returning a non-null value from the filter will short-circuit
         * ImageHelper::analyze_url(), returning that value.
         *
         * @since 2.0.0
         *
         * @param array<string, mixed>|null $info The URL components array to short-circuit with. Default null.
         * @param string                    $url  The URL pointing to an image.
         */
        $result = \apply_filters('timber/image_helper/pre_analyze_url', null, $url);
        $result ??= self::get_url_components($url);

        /**
         * Filters the array of analyzed URL components.
         *
         * @since 2.0.0
         *
         * @param array<string, mixed> $info The URL components.
         * @param string               $url  The URL pointing to an image.
         */
        return \apply_filters('timber/image_helper/analyze_url', $result, $url);
    }

    /**
     * Returns information about a URL.
     *
     * @param  string $url A URL (absolute or relative) pointing to an image.
     * @return array<string, mixed> An array (see keys in code below).
     */
    private static function get_url_components(string $url): array
    {
        $result = [
            // the initial url
            'url' => $url,
            // is the url absolute or relative (to home_url)
            'absolute' => URLHelper::is_absolute($url),
            // is the image in uploads dir, or in content dir (theme or plugin)
            'base' => 0,
            // the path between base (uploads or content) and file
            'subdir' => '',
            // the filename, without extension
            'filename' => '',
            // the file extension
            'extension' => '',
            // full file name
            'basename' => '',
        ];

        $upload_dir = \wp_upload_dir();
        $tmp = $url;
        if (\str_starts_with($tmp, (string) ABSPATH) || \str_starts_with($tmp, '/srv/www/')) {
            // we've been given a dir, not an url
            $result['absolute'] = true;
            if (\str_starts_with($tmp, (string) $upload_dir['basedir'])) {
                $result['base'] = self::BASE_UPLOADS; // upload based
                $tmp = URLHelper::remove_url_component($tmp, $upload_dir['basedir']);
            }
            if (\str_starts_with($tmp, (string) WP_CONTENT_DIR)) {
                $result['base'] = self::BASE_CONTENT; // content based
                $tmp = URLHelper::remove_url_component($tmp, WP_CONTENT_DIR);
            }
        } else {
            if (!$result['absolute']) {
                $tmp = \untrailingslashit(\network_home_url()) . $tmp;
            }
            if (URLHelper::starts_with($tmp, $upload_dir['baseurl'])) {
                $result['base'] = self::BASE_UPLOADS; // upload based
                $tmp = URLHelper::remove_url_component($tmp, $upload_dir['baseurl']);
            } elseif (URLHelper::starts_with($tmp, \content_url())) {
                $result['base'] = self::BASE_CONTENT; // content-based
                $tmp = self::theme_url_to_dir($tmp);
                $tmp = URLHelper::remove_url_component($tmp, WP_CONTENT_DIR);
            }
        }

        // Remove query and fragment from URL.
        if (($i = \strpos($tmp, '?')) !== false) {
            $tmp = \substr($tmp, 0, $i);
        } elseif (($i = \strpos($tmp, '#')) !== false) {
            $tmp = \substr($tmp, 0, $i);
        }

        $parts = PathHelper::pathinfo($tmp);
        $result['subdir'] = ($parts['dirname'] === '/') ? '' : $parts['dirname'];
        $result['filename'] = $parts['filename'];
        $result['extension'] = (isset($parts['extension']) ? \strtolower((string) $parts['extension']) : '');
        $result['basename'] = $parts['basename'];

        return $result;
    }

    /**
     * Converts a URL located in a theme directory into the raw file path.
     *
     * @param string  $src A URL (https://example.org/wp-content/themes/twentysixteen/images/home.jpg).
     * @return string Full path to the file in question.
     */
    public static function theme_url_to_dir(string $src): string
    {
        /**
         * Filters whether to short-circuit the ImageHelper::theme_url_to_dir()
         * file path of a URL located in a theme directory.
         *
         * Returning a non-null value from the filter will short-circuit
         * ImageHelper::theme_url_to_dir(), returning that value.
         *
         * @since 2.0.0
         *
         * @param string|null $path Full path to short-circuit with. Default null.
         * @param string      $src  The URL to be converted.
         */
        $path = \apply_filters('timber/image_helper/pre_theme_url_to_dir', null, $src);
        $path ??= self::get_dir_from_theme_url($src);

        /**
         * Filters the raw file path of a URL located in a theme directory.
         *
         * @since 2.0.0
         *
         * @param string $path The resolved full path to $src.
         * @param string $src  The URL that was converted.
         */
        return \apply_filters('timber/image_helper/theme_url_to_dir', $path, $src);
    }

    /**
     * Converts a URL located in a theme directory into the raw file path.
     *
     * @param string  $src A URL (https://example.org/wp-content/themes/twentysixteen/images/home.jpg).
     * @return string Full path to the file in question.
     */
    private static function get_dir_from_theme_url(string $src): string
    {
        $site_root = \trailingslashit(\get_theme_root_uri()) . \get_stylesheet();
        $path = \str_replace($site_root, '', $src);
        //$path = \trailingslashit(\get_theme_root()).\get_stylesheet().$path;
        $path = \get_stylesheet_directory() . $path;
        if ($_path = \realpath($path)) {
            return $_path;
        }
        return $path;
    }

    /**
     * Checks if uploaded image is located in theme.
     *
     * @param string $path image path.
     * @return bool     If the image is located in the theme directory it returns true.
     *                  If not or $path doesn't exits it returns false.
     */
    protected static function is_in_theme_dir($path)
    {
        $root = \realpath(\get_stylesheet_directory());

        if (false === $root) {
            return false;
        }

        if (\str_starts_with($path, (string) $root)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Builds the public URL of a file based on its different components.
     *
     * @param  int    $base     One of `self::BASE_UPLOADS`, `self::BASE_CONTENT` to indicate if
     *                          file is an upload or a content (theme or plugin).
     * @param  string $subdir   Subdirectory in which file is stored, relative to $base root
     *                          folder.
     * @param  string $filename File name, including extension (but no path).
     * @param  bool   $absolute Should the returned URL be absolute (include protocol+host), or
     *                          relative.
     * @return string           The URL.
     */
    private static function _get_file_url($base, $subdir, $filename, $absolute)
    {
        $url = '';
        if (self::BASE_UPLOADS == $base) {
            $upload_dir = \wp_upload_dir();
            $url = $upload_dir['baseurl'];
        }
        if (self::BASE_CONTENT == $base) {
            $url = \content_url();
        }
        if (!empty($subdir)) {
            $url .= $subdir;
        }
        $url = \untrailingslashit($url) . '/' . $filename;
        if (!$absolute) {
            $home = \home_url();
            $home = \apply_filters('timber/image_helper/_get_file_url/home_url', $home);
            $url = \str_replace($home, '', $url);
        }
        return $url;
    }

    /**
     * Runs realpath to resolve symbolic links (../, etc). But only if it’s a path and not a URL.
     *
     * @param  string $path
     * @return string The resolved path.
     */
    protected static function maybe_realpath($path)
    {
        if (\str_contains($path, '../')) {
            return \realpath($path);
        }
        return $path;
    }

    /**
     * Builds the absolute file system location of a file based on its different components.
     *
     * @param  int    $base     One of `self::BASE_UPLOADS`, `self::BASE_CONTENT` to indicate if
     *                          file is an upload or a content (theme or plugin).
     * @param  string $subdir   Subdirectory in which file is stored, relative to $base root
     *                          folder.
     * @param  string $filename File name, including extension (but no path).
     * @return string           The file location.
     */
    private static function _get_file_path($base, $subdir, $filename)
    {
        if (URLHelper::is_url($subdir)) {
            $subdir = URLHelper::url_to_file_system($subdir);
        }
        $subdir = self::maybe_realpath($subdir);

        $path = '';
        if (self::BASE_UPLOADS == $base) {
            //it is in the Uploads directory
            $upload_dir = \wp_upload_dir();
            $path = $upload_dir['basedir'];
        } elseif (self::BASE_CONTENT == $base) {
            //it is in the content directory, somewhere else ...
            $path = WP_CONTENT_DIR;
        }
        if (self::is_in_theme_dir(\trailingslashit($subdir) . $filename)) {
            //this is for weird installs when the theme folder is outside of /wp-content
            return \trailingslashit($subdir) . $filename;
        }
        if (!empty($subdir)) {
            $path = \trailingslashit($path) . $subdir;
        }
        $path = \trailingslashit($path) . $filename;

        return URLHelper::remove_double_slashes($path);
    }

    /**
     * Main method that applies operation to src image:
     * 1. break down supplied URL into components
     * 2. use components to determine result file and URL
     * 3. check if a result file already exists
     * 4. otherwise, delegate to supplied TimberImageOperation
     *
     * @param  string  $src   A URL (absolute or relative) to an image.
     * @param  object  $op    Object of class TimberImageOperation.
     * @param  boolean $force Optional. Whether to remove any already existing result file and
     *                        force file generation. Default `false`.
     * @return string URL to the new image - or the source one if error.
     */
    private static function _operate($src, $op, $force = false)
    {
        if (empty($src)) {
            return '';
        }

        $allow_fs_write = \apply_filters('timber/allow_fs_write', true);

        if ($allow_fs_write === false) {
            return $src;
        }

        $external = false;
        // if external image, load it first
        if (URLHelper::is_external_content($src)) {
            $src = self::sideload_image($src);
            $external = true;

            // The external file could not be downloaded or is not an image.
            if ('' === $src) {
                return '';
            }
        }

        // break down URL into components
        $au = self::analyze_url($src);

        // build URL and filenames
        $new_url = self::_get_file_url(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension']),
            $au['absolute']
        );
        $destination_path = self::_get_file_path(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension'])
        );
        $source_path = self::_get_file_path(
            $au['base'],
            $au['subdir'],
            $au['basename']
        );

        /**
         * Filters the URL for the resized version of a `Timber\Image`.
         *
         * You’ll probably need to use this in combination with `timber/image/new_path`.
         *
         * @since 1.0.0
         *
         * @param string $new_url The URL to the resized version of an image.
         */
        $new_url = \apply_filters('timber/image/new_url', $new_url);

        /**
         * Filters the destination path for the resized version of a `Timber\Image`.
         *
         * A possible use case for this would be to store all images generated by Timber in a
         * separate directory. You’ll probably need to use this in combination with
         * `timber/image/new_url`.
         *
         * @since 1.0.0
         *
         * @param string $destination_path Full path to the destination of a resized image.
         */
        $destination_path = \apply_filters('timber/image/new_path', $destination_path);

        if (!\file_exists($source_path)) {
            Helper::error_log('Image operation: source file does not exist: ' . $source_path);
            return $src;
        }

        // if already exists...
        if (\file_exists($destination_path)) {
            if ($force || \filemtime($source_path) > \filemtime($destination_path)) {
                // Never unlink the source image when an operation resolves back to itself (for example towebp on a .webp with $force = true).
                if (self::is_same_file($source_path, $destination_path)) {
                    return $new_url;
                }
                // Force operation - warning: will regenerate the image on every pageload, use for testing purposes only!
                \unlink($destination_path);
            } else {
                // return existing file (caching)
                return $new_url;
            }
        }
        // otherwise generate result file
        try {
            if ($op->run($source_path, $destination_path)) {
                if ($op::class === Operation\Resize::class && $external) {
                    $new_url = \strtolower((string) $new_url);
                }
                return $new_url;
            }
        } catch (Throwable $e) {
            if (\defined('WP_DEBUG') && WP_DEBUG) {
                throw $e;
            }
            Helper::error_log(\sprintf(
                'Image operation %s failed for %s: %s',
                $op::class,
                $source_path,
                $e->getMessage()
            ));
        }
        // in case of error, we return source file itself
        return $src;
    }

    /**
     * Checks whether two existing paths point to the same underlying file, including across casing differences.
     *
     * @param string $source_path      Path of the source image.
     * @param string $destination_path Path of the generated image.
     * @return bool Whether both paths point to the same file.
     */
    private static function is_same_file(string $source_path, string $destination_path): bool
    {
        if ($source_path === $destination_path) {
            return true;
        }
        $source_stat = @\stat($source_path);
        $destination_stat = @\stat($destination_path);
        if (
            $source_stat !== false
            && $destination_stat !== false
            && $source_stat['ino'] !== 0
            && $destination_stat['ino'] !== 0
        ) {
            return $source_stat['ino'] === $destination_stat['ino']
                && $source_stat['dev'] === $destination_stat['dev'];
        }
        $real_source = \realpath($source_path);
        $real_destination = \realpath($destination_path);
        if ($real_source === false || $real_destination === false) {
            return false;
        }
        return \PHP_OS_FAMILY === 'Windows'
            ? \strcasecmp($real_source, $real_destination) === 0
            : $real_source === $real_destination;
    }

    //-- the below methods are just used for
    // unit testing the URL generation code --//
    /**
     * @internal
     */
    public static function get_letterbox_file_url($url, $w, $h, $color)
    {
        $au = self::analyze_url($url);
        $op = new Operation\Letterbox($w, $h, $color);
        $new_url = self::_get_file_url(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension']),
            $au['absolute']
        );
        return $new_url;
    }

    /**
     * @internal
     */
    public static function get_letterbox_file_path($url, $w, $h, $color)
    {
        $au = self::analyze_url($url);
        $op = new Operation\Letterbox($w, $h, $color);
        $new_path = self::_get_file_path(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension'])
        );
        return $new_path;
    }

    /**
     * @internal
     */
    public static function get_resize_file_url($url, $w, $h, $crop)
    {
        $au = self::analyze_url($url);
        $op = new Operation\Resize($w, $h, $crop);
        $new_url = self::_get_file_url(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension']),
            $au['absolute']
        );
        return $new_url;
    }

    /**
     * @internal
     */
    public static function get_resize_file_path($url, $w, $h, $crop)
    {
        $au = self::analyze_url($url);
        $op = new Operation\Resize($w, $h, $crop);
        $new_path = self::_get_file_path(
            $au['base'],
            $au['subdir'],
            $op->filename($au['filename'], $au['extension'])
        );
        return $new_path;
    }
}
