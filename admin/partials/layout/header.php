<?php
/**
 * Header Component - Autopublix Web 1:1 Replica
 */
$current_user = wp_get_current_user();
?>
<header class="ap-header">
    <!-- Contextual Info -->
    <div style="display: flex; align-items: center; gap: 1rem;">
        <span class="ap-badge ap-badge-ghost" style="border-radius: 999px; padding: 0.25rem 0.75rem;">v1.0.0</span>
    </div>

    <div style="flex: 1;"></div>

    <!-- User Actions -->
    <div style="display: flex; align-items: center; gap: 1rem; padding: 0.5rem; border-radius: 12px; transition: all 0.2s; cursor: pointer;">
        <div style="text-align: right;">
            <p style="margin: 0; font-size: 0.875rem; font-weight: 600; color: var(--ap-text-main);"><?php echo esc_html($current_user->display_name); ?></p>
            <p style="margin: 0; font-size: 0.75rem; color: var(--ap-text-muted);"><?php echo esc_html($current_user->user_email); ?></p>
        </div>
        <div style="position: relative;">
            <img src="<?php echo esc_url( get_avatar_url( $current_user->ID ) ); ?>" alt="Avatar" 
                 style="width: 40px; height: 40px; border-radius: 10px; border: 1px solid var(--ap-border); object-fit: cover;">
            <div style="position: absolute; bottom: -2px; right: -2px; width: 12px; height: 12px; border-radius: 50%; background: #10b981; border: 2px solid #ffffff;"></div>
        </div>
    </div>
</header>
