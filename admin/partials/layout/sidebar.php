<?php
/**
 * Sidebar Component - Autopublix Web 1:1 Replica
 */
$current_page = isset($_GET['subpage']) ? sanitize_text_field($_GET['subpage']) : 'dashboard';
?>

<aside class="ap-sidebar">
    <!-- Logo Section -->
    <div class="ap-sidebar-logo">
        <a href="<?php echo admin_url('admin.php?page=woo-autopublix'); ?>" class="ap-logo-container" style="display: flex; align-items: center; width: 140px; height: 33px; overflow: hidden;">
            <?php echo Woo_Autopublix_Icons::get('brand_logo', 'ap-logo-svg'); ?>
        </a>
    </div>

    <!-- Navigation -->
    <div class="ap-sidebar-menu">
        <nav>
            <ul style="list-style: none; margin: 0; padding: 0;">
                <!-- Dashboard -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=dashboard'); ?>" 
                       class="ap-menu-item <?php echo $current_page === 'dashboard' ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('dashboard'); ?>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- Posts & Tags -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=posts'); ?>" 
                       class="ap-menu-item <?php echo ($current_page === 'posts' || $current_page === 'create-post' || $current_page === 'tags') ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('post'); ?>
                        <span>Post</span>
                    </a>
                    <!-- Sub-menu restoration -->
                    <?php if ($current_page === 'posts' || $current_page === 'create-post' || $current_page === 'tags'): ?>
                    <ul class="ap-sidebar-sub-menu">
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=posts'); ?>" 
                               class="ap-sub-menu-item <?php echo $current_page === 'posts' ? 'active' : ''; ?>">
                                All Post
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=tags'); ?>" 
                               class="ap-sub-menu-item <?php echo $current_page === 'tags' ? 'active' : ''; ?>">
                                Tag
                            </a>
                        </li>
                    </ul>
                    <?php endif; ?>
                </li>

                <!-- Automation -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=automation'); ?>" 
                       class="ap-menu-item <?php echo $current_page === 'automation' ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('automation'); ?>
                        <span>Automation</span>
                    </a>
                </li>

                <!-- Analytics -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=analytics'); ?>" 
                       class="ap-menu-item <?php echo $current_page === 'analytics' ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('analytics'); ?>
                        <span>Analytics</span>
                    </a>
                </li>

                <!-- Subscription -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=subscription'); ?>" 
                       class="ap-menu-item <?php echo $current_page === 'subscription' ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('subscription'); ?>
                        <span>Subscription</span>
                    </a>
                </li>

                <!-- Settings -->
                <li>
                    <a href="<?php echo admin_url('admin.php?page=woo-autopublix&subpage=settings'); ?>" 
                       class="ap-menu-item <?php echo $current_page === 'settings' ? 'active' : ''; ?>">
                        <?php echo Woo_Autopublix_Icons::get('settings'); ?>
                        <span>Setting</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Footer / Upgrade Card Restoration -->
    <div style="padding: 1rem;">
        <div style="background: #f8fafc; border: 1px solid var(--ap-border); border-radius: var(--ap-radius); padding: 1.25rem;">
            <p style="font-size: 0.875rem; font-weight: 600; color: var(--ap-text-main); margin-bottom: 0.25rem;">Upgrade to Pro</p>
            <p style="font-size: 0.75rem; color: var(--ap-text-muted); margin-bottom: 1rem;">Unlock advanced AI and team features.</p>
            <a href="#" class="ap-btn ap-btn-primary" style="width: 82%;">Upgrade Now</a>
        </div>
    </div>
</aside>
