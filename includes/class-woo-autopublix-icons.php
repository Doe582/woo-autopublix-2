<?php
class Woo_Autopublix_Icons {
    /**
     * Get SVG icon content from the icons folder.
     * 
     * @param string $name Name of the icon (without .svg).
     * @param string $class Additional CSS classes.
     * @return string SVG content or empty string.
     */
    public static function get($name, $class = '') {
        // Map logical names to filenames in admin/icons/
        $map = [
            'dashboard'    => 'dashboard.svg',
            'post'         => 'post.svg',
            'automation'   => 'dotIcon.svg', 
            'analytics'    => 'report.svg',
            'settings'     => 'setting.svg',
            'subscription' => 'SortBy.svg', 
            'brand_logo'   => 'logo-dark.svg'
        ];

        $filename = isset($map[$name]) ? $map[$name] : $name . '.svg';
        $path = plugin_dir_path(dirname(__FILE__)) . 'admin/icons/' . $filename;

        if (file_exists($path)) {
            $svg = file_get_contents($path);
            if ($class) {
                $svg = str_replace('<svg ', '<svg class="' . esc_attr($class) . '" ', $svg);
            }
            return $svg;
        }

        return '';
    }
}
