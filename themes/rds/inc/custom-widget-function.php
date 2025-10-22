<?php

trait FileVariations {

    protected function getFileVariations($folderName) {
        $parent_theme_path = get_template_directory() . "/global-templates/" . $folderName . "/";
        $child_theme_path = get_stylesheet_directory() . "/global-templates/" . $folderName . "/";

        $parent_files = glob($parent_theme_path . "*.php");
        $child_files = glob($child_theme_path . "*.php");

        $all_files = array_merge($parent_files, $child_files);

        if ($all_files && count($all_files) > 0) {
            $fileVariation = [];
            foreach ($all_files as $file) {
                $fileName = explode(".", basename($file))[0];
                $cleanedString = preg_replace("/[^a-zA-Z\s]/", " ", $fileName);
                $fileVariation[$fileName] = strtoupper($cleanedString);
            }
            return $fileVariation;
        } else {
            return [];
        }
    }
}

trait AssetVariations {

    protected function getAssetVariations($subFolder) {
        $childThemePath = get_stylesheet_directory() . "/img/" . $subFolder . "/";
        $landingFolders = glob($childThemePath . "*", GLOB_ONLYDIR);
        $assetPath = $childThemePath;
        $customFolderPattern = "landing-*";
        $landingFolders = glob($assetPath . "*", GLOB_ONLYDIR);

        if ($landingFolders && count($landingFolders) > 0) {
            $assetVariation = [];
            foreach ($landingFolders as $folder) {
                $folderName = basename($folder);
                $cleanedString = preg_replace(
                        "/[^a-zA-Z\s]/",
                        " ",
                        $folderName
                );
                $assetVariation[$folderName] = strtoupper($cleanedString);
            }
            return $assetVariation;
        } else {
            return [];
        }
    }
}

trait FeatureJSONUpdate {

    protected function setFeatureJsonData($widgetSettings) {
        global $rdsTemplateDataGlobal;
        $updatedData = array();
        if (is_admin()) {
            $rdsFeatureData = $rdsTemplateDataGlobal;
            if ($rdsFeatureData !== null) {
                $this->replaceNestedProperties($rdsFeatureData, $widgetSettings);
                $rdsTemplateDataGlobal = $rdsFeatureData;
            }
        } else {
            return;
        }
    }

    public function replaceNestedProperties(&$arrayA, $arrayB) {
        foreach ($arrayB as $key => $value) {
            if (is_array($value) && isset($arrayA[$key]) && is_array($arrayA[$key])) {
                if ($key == 'items' || $key == 'data' || $key == 'category_filter') {
                    $arrayA[$key] = $value;
                } else {
                    $this->replaceNestedProperties($arrayA[$key], $value);
                }
            } elseif (array_key_exists($key, $arrayA)) {
                $arrayA[$key] = $value;
            }
        }
    }
}

function save_feature_data($post_id, $editor_data) {
    global $rdsTemplateDataGlobal;
    if (get_post_status($post_id) != 'publish') {
        return;
    }
    global $wpdb;

    $rdsTableOption = $wpdb->prefix . "options";
    $rdsTemplateDataGlobalJson = str_replace("\/", "/", json_encode($rdsTemplateDataGlobal, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    $wpdb->update($rdsTableOption, ["option_value" => $rdsTemplateDataGlobalJson], ["option_name" => "rds_template"]);
    // Check for errors and handle them if needed
    if ($wpdb->last_error) {
        // Handle the error, log it, or display a message
        error_log('Error updating rds_template option: ' . $wpdb->last_error);
    }
}

add_action('elementor/editor/after_save', 'save_feature_data', 50, 2);

trait ImageUpload {

    public function custom_image_upload_actions($attachment_id, $min_width, $min_height, $imgFolder = '', $imgName = '') {

        $upload_dir = wp_upload_dir();
        $basedir = $upload_dir['basedir'];
        $rds_image_dir = $basedir . '/rds_image';

        // Create the custom 'rds_image' folder if it doesn't exist
        if (!file_exists($rds_image_dir)) {
            wp_mkdir_p($rds_image_dir);
        }

        // Create the custom subfolder based on $imgFolder
        $target_dir = !empty($imgFolder) ? $rds_image_dir . '/' . sanitize_file_name($imgFolder) . '/' : $rds_image_dir;

        if (!file_exists($target_dir)) {
            wp_mkdir_p($target_dir);
        }

        // Fetch the attached file's base path (this includes the original uploaded image)
        $attached_file = get_post_meta($attachment_id, '_wp_attached_file', true);
        $default_sourcePath = $upload_dir['basedir'] . '/' . $attached_file;

        // Log the source path for debugging
        error_log("Default source path: $default_sourcePath");

        // Delete existing images before generating new ones
        if (!empty($imgName)) {
            $this->delete_existing_images($target_dir, $imgName);
        }

        // Check if the image exists in the default WordPress directory
        if (!file_exists($default_sourcePath)) {
            // Attempt to find the original image without the size suffixes (like -1024x586)
            $file_info = pathinfo($default_sourcePath);
            $original_image_path = $file_info['dirname'] . '/' . $file_info['filename'] . '.' . $file_info['extension'];

            if (file_exists($original_image_path)) {
                $default_sourcePath = $original_image_path;
            } else {
                error_log("Original image not found: $original_image_path");
                return []; // Handle error
            }
        }

        // Move or copy the image to your custom rds_img directory
        if (!empty($imgName)) {
            $file_info = pathinfo($default_sourcePath);
            $new_sourcePath = $target_dir . $imgName . '.' . $file_info['extension'];

            // Check if already in the custom directory, otherwise move it
            if (!file_exists($new_sourcePath)) {
                if (copy($default_sourcePath, $new_sourcePath)) {
                    $default_sourcePath = $new_sourcePath;
                } else {
                    error_log("Failed to copy image to custom directory: $new_sourcePath");
                    return []; // Handle error
                }
            }
        }

        $file_type = wp_check_filetype($default_sourcePath);

        // Generate images in the custom folder, including the base image without 'x'
        $generated_images = $this->generate_images($default_sourcePath, $target_dir, $file_type, $min_width, $min_height, 3, $imgName);

        // Update post meta to track image generation
        if (!empty($generated_images)) {
            update_post_meta($attachment_id, '_image_generated', 'yes');
        }


        return array(
            'sourcePath' => $default_sourcePath,
            'outputDir' => $target_dir,
            'file_type' => $file_type['ext'],
            'filenameWoExt' => $imgName,
            'basedir' => $basedir,
        );
    }

    // Function to delete existing images before uploading new ones
    private function delete_existing_images($target_dir, $imgName) {
        $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        foreach ($image_extensions as $ext) {
            $file_patterns = [
                $target_dir . $imgName . '.' . $ext,
                $target_dir . $imgName . '@1x.' . $ext,
                $target_dir . $imgName . '@2x.' . $ext,
                $target_dir . $imgName . '@3x.' . $ext,
            ];

            foreach ($file_patterns as $pattern) {
                if (file_exists($pattern)) {
                    unlink($pattern);
                }
            }
        }
    }

    public function generate_images($sourcePath, $outputDir, $file_type, $min_width, $min_height, $base_size = 3) {
        // Get image dimensions
        $sourceImage = $this->create_image_from_source($sourcePath, $file_type['ext']);
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Check if the uploaded image meets the minimum required dimensions
        if ($originalWidth < $this->min_width || $originalHeight < $this->min_height) {
            error_log("Image is smaller than the minimum required dimensions.");
            return [];
        }

        // Check if the image is a PNG file and skip JPG/WebP generation if it is
        // Check if the image is a PNG file
        if ($file_type['ext'] === 'png') {
            error_log("Generating PNG and WebP images for PNG source.");
            $sizes = [3, 2, 1];  // 3x, 2x, 1x
            $generated_images = [];

            foreach ($sizes as $size) {
                $scale = $size / 3;

                $scaledWidth = $originalWidth * $scale;
                $scaledHeight = $originalHeight * $scale;

                // Generate PNG image
                $png_path = $this->generate_png_images($sourcePath, $outputDir, $scale, $file_type);
                if ($png_path) {
                    $generated_images[] = $png_path;
                } else {
                    error_log("Failed to generate PNG for size {$size}x.");
                }

                // Generate WebP image
                $webp_path = $this->generate_webp_images($sourcePath, $outputDir, $scale, $file_type);
                if ($webp_path) {
                    $generated_images[] = $webp_path;
                } else {
                    error_log("Failed to generate WebP for size {$size}x.");
                }
            }

            return $generated_images;
        }


        // Continue with JPG and WebP generation for non-PNG images
        if ($originalWidth == $this->min_width && $originalHeight == $this->min_height) {
            // If the image matches the minimum dimensions, consider it as 3x, 2x, and 1x (same image)
            $webp_paths = [
                $this->copy_uploaded_image($sourcePath, $outputDir, $file_type, '1x'),
                $this->copy_uploaded_image($sourcePath, $outputDir, $file_type, '2x'),
                $this->copy_uploaded_image($sourcePath, $outputDir, $file_type, '3x'),
            ];

            // Generate WebP versions of the images
            foreach ($webp_paths as $path) {
                $webp_path = str_replace("." . $file_type['ext'], ".webp", $path);
                if (!file_exists($webp_path)) {
                    $this->generate_webp_from_jpg($path, $webp_path);
                }
            }

            return $webp_paths;
        } elseif ($originalWidth > $this->min_width && $originalHeight > $this->min_height) {
            // If the image is larger than the minimum dimensions, generate scaled images
            $sizes = [3, 2, 1];  // 3x, 2x, 1x
            $generated_images = [];

            foreach ($sizes as $size) {
                $scale = $size / 3;

                $scaledWidth = $originalWidth * $scale;
                $scaledHeight = $originalHeight * $scale;

                if ($scaledWidth < $this->min_width || $scaledHeight < $this->min_height) {
                    // If the scaled image is smaller than the minimum, copy the original image
                    $webp_path = $outputDir . pathinfo($sourcePath, PATHINFO_FILENAME) . "@" . round($size) . "x.webp";
                    $jpg_path = $outputDir . pathinfo($sourcePath, PATHINFO_FILENAME) . "@" . round($size) . "x.jpg";

                    if (!file_exists($webp_path)) {
                        copy($sourcePath, $webp_path);
                    }
                    if (!file_exists($jpg_path)) {
                        copy($sourcePath, $jpg_path);
                    }
                } else {
                    $webp_path = $this->generate_webp_images($sourcePath, $outputDir, $scale, $file_type);
                    $jpg_path = $this->generate_jpg_images($sourcePath, $outputDir, $scale, $file_type);

                    if ($webp_path) {
                        $generated_images[] = $webp_path;
                    } else {
                        error_log("Failed to generate WebP for size {$size}x.");
                    }

                    if ($jpg_path) {
                        $generated_images[] = $jpg_path;
                    } else {
                        error_log("Failed to generate JPG for size {$size}x.");
                    }
                }
            }

            return $generated_images;
        }
    }

    private function generate_webp_from_jpg($sourcePath, $webpPath) {
        $image = imagecreatefromjpeg($sourcePath);
        if ($image) {
            $result = imagewebp($image, $webpPath);
            imagedestroy($image);
            return $result;
        }
        return false;
    }

    // Function to copy the original image for specific sizes when resizing isn't possible
    private function copy_uploaded_image($sourcePath, $outputDir, $file_type, $size_label) {
        $filename = pathinfo($sourcePath, PATHINFO_FILENAME);
        $new_path = $outputDir . $filename . "@{$size_label}." . $file_type['ext'];

        if (copy($sourcePath, $new_path)) {
            return $new_path;
        }

        return null;
    }

    // WebP image generation function
    public function generate_webp_images($sourcePath, $outputDir, $scale, $file_type, $imgName = '') {

        // File type handling as before
        $sourceImage = $this->create_image_from_source($sourcePath, $file_type['ext']);
        if (!$sourceImage) {
            return;
        }

        // Calculate new dimensions based on size multiplier
        $newWidth = imagesx($sourceImage) * $scale;
        $newHeight = imagesy($sourceImage) * $scale;
        $resizedImage = imagecreatetruecolor((int) $newWidth, (int) $newHeight);
        if (!imagecopyresized($resizedImage, $sourceImage, 0, 0, 0, 0, (int) $newWidth, (int) $newHeight, imagesx($sourceImage), imagesy($sourceImage))) {
            imagedestroy($sourceImage);
            imagedestroy($resizedImage);
            return;
        }

        // Save image with size multiplier in the filename
        $filename = !empty($imgName) ? $imgName : pathinfo($sourcePath, PATHINFO_FILENAME);
        // $filename = pathinfo($sourcePath, PATHINFO_FILENAME);
        $webp_path = $outputDir . $filename . "@" . round($scale * 3) . "x.webp";

        if (!imagewebp($resizedImage, $webp_path)) {
            return;
        }

        imagedestroy($sourceImage);
        imagedestroy($resizedImage);

        return $webp_path;
    }

    // JPG image generation function
    public function generate_jpg_images($sourcePath, $outputDir, $scale, $file_type, $imgName = '') {

        // File type handling as before
        $sourceImage = $this->create_image_from_source($sourcePath, $file_type['ext']);
        if (!$sourceImage) {
            return;
        }

        // Calculate new dimensions based on size multiplier
        $newWidth = imagesx($sourceImage) * $scale;
        $newHeight = imagesy($sourceImage) * $scale;

        $resizedImage = imagecreatetruecolor((int) $newWidth, (int) $newHeight);
        if (!imagecopyresized($resizedImage, $sourceImage, 0, 0, 0, 0, (int) $newWidth, (int) $newHeight, imagesx($sourceImage), imagesy($sourceImage))) {
            imagedestroy($sourceImage);
            imagedestroy($resizedImage);
            return;
        }

        // Save image with size multiplier in the filename
        $filename = !empty($imgName) ? $imgName : pathinfo($sourcePath, PATHINFO_FILENAME);
        // $filename = pathinfo($sourcePath, PATHINFO_FILENAME);
        $jpg_path = $outputDir . $filename . "@" . round($scale * 3) . "x.jpg";

        if (!imagejpeg($resizedImage, $jpg_path)) {
            return;
        }

        imagedestroy($sourceImage);
        imagedestroy($resizedImage);

        return $jpg_path;
    }

    public function generate_png_images($sourcePath, $outputDir, $scale, $file_type, $imgName = '') {

        // File type handling as before
        $sourceImage = $this->create_image_from_source($sourcePath, $file_type['ext']);
        if (!$sourceImage) {
            return;
        }

        // Calculate new dimensions based on size multiplier
        $newWidth = imagesx($sourceImage) * $scale;
        $newHeight = imagesy($sourceImage) * $scale;

        $resizedImage = imagecreatetruecolor((int) $newWidth, (int) $newHeight);
        if (!imagecopyresized($resizedImage, $sourceImage, 0, 0, 0, 0, (int) $newWidth, (int) $newHeight, imagesx($sourceImage), imagesy($sourceImage))) {
            imagedestroy($sourceImage);
            imagedestroy($resizedImage);
            return;
        }

        // Save image with size multiplier in the filename
        $filename = !empty($imgName) ? $imgName : pathinfo($sourcePath, PATHINFO_FILENAME);
        // $filename = pathinfo($sourcePath, PATHINFO_FILENAME);
        $png_path = $outputDir . $filename . "@" . round($scale * 3) . "x.png";

        if (!imagepng($resizedImage, $png_path)) {
            return;
        }

        imagedestroy($sourceImage);
        imagedestroy($resizedImage);

        return $png_path;
    }

    // Utility function to create an image resource from the source file
    private function create_image_from_source($sourcePath, $file_type) {
        switch ($file_type) {
            case 'webp':
                $image = imagecreatefromwebp($sourcePath);
                break;
            case 'png':
                $image = imagecreatefrompng($sourcePath);
                break;
            case 'jpg':
            case 'jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            default:
                error_log("Unsupported file type: $file_type");
                return false;
        }

        // Check if the image creation was successful
        if (!$image) {
            error_log("Failed to create image from file: $sourcePath");
            return false;
        }

        return $image;
    }

    public function modify_ele_data_to_null($post_id, $widget_control_name) {
        $meta_key = '_elementor_data';
        $meta_value = get_post_meta($post_id, $meta_key, true);
        $data = json_decode($meta_value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            foreach ($data as &$element) {
                if (isset($element['settings'][$widget_control_name])) {
                    $element['settings'][$widget_control_name] = '';
                }
            }
            $updated_meta_value = json_encode($data);
            update_post_meta($post_id, $meta_key, $updated_meta_value);
        }
    }

    public function delete_images_if_no_id($settings, $imgFolder = 'testimonial', $imagesData = []) {
        $directory = WP_CONTENT_DIR . '/uploads/rds_image/' . $imgFolder . '/';

        if (!is_dir($directory)) {
            return;
        }

        foreach ($imagesData as $key => $imgName) {
            // Check if the ID is empty
            if (empty($settings[$key]['id'])) {
                // Attempt to delete images

                $images = glob($directory . $imgName . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
                foreach ($images as $image) {
                    unlink($image);
                }
                // Additionally check if we need to pick default assets here
                // If we reach this point, it means the image doesn't exist, handle defaults here
            }
        }
    }

}
