<?php

namespace Timber\Image;

use GdImage;

/**
 * Each image filter is represented by a subclass of this class,m
 * and each filter call is a new instance, with call arguments as properties.
 *
 * Only 3 methods need to be implemented:
 * - constructor, storing all filter arguments
 * - filename
 * - run
 */
abstract class Operation
{
    /**
     *
     * Builds the result filename, based on source filename and extension
     *
     * @param  string $src_filename  source filename (excluding extension and path)
     * @param  string $src_extension source file extension
     * @return string                resulting filename (including extension but excluding path)
     *                               ex: my-awesome-file.jpg
     */
    abstract public function filename($src_filename, $src_extension);

    /**
     * Performs the actual image manipulation,
     * including saving the target file.
     *
     * @param  string $load_filename filepath (not URL) to source file
     * @param  string $save_filename filepath (not URL) where result file should be saved
     * @return bool                  true if everything went fine, false otherwise
     */
    abstract public function run($load_filename, $save_filename);

    /**
     * Helper method to convert hex string to rgb array
     *
     * @param  string $hexstr hex color string (like '#FF1455', 'FF1455', '#CCC', 'CCC')
     * @return array          array('red', 'green', 'blue') to int
     *                        ex: array('red' => 255, 'green' => 20, 'blue' => 85);
     */
    public static function hexrgb($hexstr)
    {
        $hexstr = \str_replace('#', '', $hexstr);
        if (\strlen($hexstr) == 3) {
            $hexstr = $hexstr[0] . $hexstr[0] . $hexstr[1] . $hexstr[1] . $hexstr[2] . $hexstr[2];
        }
        $int = \hexdec($hexstr);
        return [
            "red" => 0xFF & ($int >> 0x10),
            "green" => 0xFF & ($int >> 0x8),
            "blue" => 0xFF & $int,
        ];
    }

    /**
     * Applies the EXIF orientation of a JPEG file to an image that was loaded with GD.
     *
     * GD ignores the EXIF orientation when it loads an image and doesn’t write EXIF data when it
     * saves one. Without this, images that store their pixels unrotated, like most photos taken
     * with phones, would end up rotated. This applies the same rotations as
     * `WP_Image_Editor::maybe_exif_rotate()`, including the `wp_image_maybe_exif_rotate` filter.
     *
     * @param GdImage $image The image loaded from `$file`.
     * @param string  $file  Path to the file the image was loaded from.
     * @return GdImage The rotated image, or the image as is if no rotation is needed.
     */
    protected static function apply_exif_orientation(GdImage $image, string $file): GdImage
    {
        if (!\is_callable('exif_read_data') || 'image/jpeg' !== \wp_get_image_mime($file)) {
            return $image;
        }

        $orientation = null;
        $exif_data = @\exif_read_data($file);

        if (!empty($exif_data['Orientation'])) {
            $orientation = (int) $exif_data['Orientation'];
        }

        /** This filter is documented in wp-includes/class-wp-image-editor.php */
        $orientation = \apply_filters('wp_image_maybe_exif_rotate', $orientation, $file);

        if (!$orientation || 1 === $orientation) {
            return $image;
        }

        // imagerotate() rotates counterclockwise.
        $angle = match ($orientation) {
            5, 7, 8 => 90,
            6 => 270,
            default => 0,
        };

        $flip = match ($orientation) {
            2, 7 => IMG_FLIP_HORIZONTAL,
            3 => IMG_FLIP_BOTH,
            4, 5 => IMG_FLIP_VERTICAL,
            default => null,
        };

        if ($angle) {
            $rotated = \imagerotate($image, $angle, 0);

            if ($rotated === false) {
                return $image;
            }

            $image = $rotated;
        }

        if ($flip !== null) {
            \imageflip($image, $flip);
        }

        return $image;
    }

    public static function rgbhex($r, $g, $b)
    {
        return '#' . \sprintf('%02x', $r) . \sprintf('%02x', $g) . \sprintf('%02x', $b);
    }
}
