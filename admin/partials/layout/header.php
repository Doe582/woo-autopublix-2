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

    <!-- User Actions with Dropdown -->
    <div class="ap-profile-dropdown-container" style="position: relative;">
        <div id="ap-profile-trigger" class="ap-profile-trigger" style="display: flex; align-items: center; gap: 1rem; padding: 0.5rem; border-radius: 12px; transition: all 0.2s; cursor: pointer;">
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

        <!-- Dropdown Menu -->
        <div id="ap-profile-dropdown" class="ap-profile-dropdown" style="display: none; position: absolute; right: 0; top: calc(100% + 0.5rem); min-width: 200px; background: var(--ap-bg-card); border: 1px solid var(--ap-border); border-radius: 12px; box-shadow: var(--ap-shadow); z-index: 1000; padding: 0.5rem;">
            <a href="?page=woo-autopublix&subpage=settings" class="ap-dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Profile
            </a>
            <a href="?page=woo-autopublix&subpage=dashboard" class="ap-dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            <a href="?page=woo-autopublix&subpage=settings" class="ap-dropdown-item">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 1v6m0 6v6m5.196-15.804l-4.243 4.243m-2.828 2.828l-4.243 4.243m12.728 0l-4.243-4.243m-2.828-2.828L1.804 1.804"/></svg>
                Settings
            </a>
            
            <div class="ap-dropdown-divider" style="height: 1px; background: var(--ap-border); margin: 0.5rem 0;"></div>
            
            <!-- Theme Switcher -->
            <div class="ap-dropdown-label" style="padding: 0.5rem 0.75rem; font-size: 0.75rem; font-weight: 600; color: var(--ap-text-muted); text-transform: uppercase;">Theme</div>
            <button class="ap-dropdown-item ap-theme-option" data-theme="light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                Light
                <svg class="ap-theme-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: auto; display: none;"><polyline points="20 6 9 17 4 12"/></svg>
            </button>
            <button class="ap-dropdown-item ap-theme-option" data-theme="dark">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                Dark
                <svg class="ap-theme-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: auto; display: none;"><polyline points="20 6 9 17 4 12"/></svg>
            </button>
            <button class="ap-dropdown-item ap-theme-option" data-theme="system">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                System
                <svg class="ap-theme-check" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: auto; display: none;"><polyline points="20 6 9 17 4 12"/></svg>
            </button>
            
            <div class="ap-dropdown-divider" style="height: 1px; background: var(--ap-border); margin: 0.5rem 0;"></div>
            
            <a href="<?php echo wp_logout_url(admin_url()); ?>" class="ap-dropdown-item" style="color: #ef4444;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Log out
            </a>
        </div>
    </div>
</header>
