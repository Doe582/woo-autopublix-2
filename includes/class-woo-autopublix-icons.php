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
            'dashboard'         => 'dashboard.svg',
            'post'              => 'post.svg',
            'automation'        => 'dotIcon.svg', 
            'analytics'         => 'report.svg',
            'settings'          => 'setting.svg',
            'subscription'      => 'SortBy.svg', 
            'brand_logo'        => 'logo-white.svg',
            'ic-facebook'       => 'ic-facebbook.svg',
            'ic-instagram'      => 'ic-instagram.svg',
            'ic-linkedin'       => 'ic-linkedin.svg',
            'ic-twitter'        => 'ic-twitter.svg',
            'ic-google'         => 'GoogleLogo.svg',
            'scheduled'         => 'scheduled.svg',
            'engagement'        => 'engagement.svg',
            'platforms'         => 'active-platforms.svg',
            'dash-posts'        => 'dash-posts.svg',
            'pencil'            => 'pencil.svg',
            'eye'               => 'eye.svg',
            'trash'             => 'trash.svg',
            'ai-indicator'      => 'ai-indicator.svg',
            'dots'              => 'dots.svg',
            'no-post'           => 'no-post.svg',
            'active-automation' => 'dotIcon.svg',
            'total-triggers'    => 'dash-posts.svg',
            'dms-sent'          => 'engagement.svg',
            'conversions'       => 'report.svg'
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
