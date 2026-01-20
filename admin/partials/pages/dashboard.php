<?php
/**
 * Dashboard Page Template - Autopublix Web 1:1 Replica
 */

$post_manager = new Woo_Autopublix_Post_Manager();
$analytics_manager = new Woo_Autopublix_Analytics_Manager();

$published_count = $post_manager->get_count('published');
$scheduled_count = $post_manager->get_count('scheduled');
$engagement_rate = $analytics_manager->get_overall_engagement_rate();
$recent_posts = $post_manager->get_posts(['limit' => 5]);
$platforms = $analytics_manager->get_active_platforms_count();

// Time-based greeting logic to match React
$hour = current_time('G');
if ($hour >= 5 && $hour < 12) $greeting = "Good Morning";
elseif ($hour >= 12 && $hour < 17) $greeting = "Good Afternoon";
elseif ($hour >= 17 && $hour < 22) $greeting = "Good Evening";
else $greeting = "Good Night";

$user = wp_get_current_user();
$full_greeting = $greeting . ($user->first_name ? ", " . $user->first_name : "") . " 👋";
?>

<div class="ap-page-container">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--ap-text-main);"><?php echo esc_html($full_greeting); ?></h2>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="?page=woo-autopublix&subpage=create-post" class="ap-btn ap-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Create New Post
            </a>
            <button class="ap-btn ap-btn-outline">
                <span>✨ AI Generate Post</span>
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="ap-grid ap-grid-4">
        <!-- Published -->
        <div class="ap-stat-card ap-stat-bg-purple">
            <h3 class="ap-stat-label">Total Published Posts</h3>
            <div class="ap-stat-value"><?php echo esc_html($published_count); ?></div>
            <div style="position: absolute; right: 1.25rem; bottom: 1.25rem; opacity: 0.2;">
                <?php echo Woo_Autopublix_Icons::get('post'); ?>
            </div>
        </div>

        <!-- Scheduled -->
        <div class="ap-stat-card ap-stat-bg-amber">
            <h3 class="ap-stat-label">Scheduled</h3>
            <div class="ap-stat-value"><?php echo esc_html($scheduled_count); ?></div>
            <div style="position: absolute; right: 1.25rem; bottom: 1.25rem; opacity: 0.2;">
                <?php echo Woo_Autopublix_Icons::get('dashboard'); ?>
            </div>
        </div>

        <!-- Engagement -->
        <div class="ap-stat-card ap-stat-bg-emerald">
            <h3 class="ap-stat-label">Engagement Rate</h3>
            <div class="ap-stat-value"><?php echo esc_html($engagement_rate); ?>%</div>
            <div style="position: absolute; right: 1.25rem; bottom: 1.25rem; opacity: 0.2;">
                <?php echo Woo_Autopublix_Icons::get('analytics'); ?>
            </div>
        </div>

        <!-- Platforms -->
        <div class="ap-stat-card ap-stat-bg-red">
            <h3 class="ap-stat-label">Active Platforms</h3>
            <div class="ap-stat-value"><?php echo esc_html($platforms); ?></div>
            <div style="position: absolute; right: 1.25rem; bottom: 1.25rem; opacity: 0.2;">
                <?php echo Woo_Autopublix_Icons::get('settings'); ?>
            </div>
        </div>
    </div>

    <!-- Activity & Cards Grid -->
    <div class="ap-grid ap-grid-2" style="margin-top: 1.5rem;">
        <!-- Recent Posts Card -->
        <div class="ap-card ap-card-no-padding">
            <div class="ap-card-header" style="padding: 1.25rem !important;">
                <h3 class="ap-card-title">Recent Posts</h3>
                <a href="?page=woo-autopublix&subpage=posts" style="font-size: 0.8125rem; font-weight: 600; color: var(--ap-primary); text-decoration: none;">View All</a>
            </div>
            <div class="ap-table-wrapper">
                <table class="ap-table">
                    <thead>
                        <tr>
                            <th>Content</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_posts)): ?>
                            <tr><td colspan="3" style="text-align: center; padding: 2rem; color: var(--ap-text-muted);">No recent activity.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recent_posts as $post): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 500;"><?php echo esc_html(wp_trim_words($post['content'], 8)); ?></div>
                                </td>
                                <td>
                                    <span class="ap-badge <?php echo $post['post_status'] === 'published' ? 'ap-badge-success' : 'ap-badge-warning'; ?>">
                                        <?php echo ucfirst($post['post_status']); ?>
                                    </span>
                                </td>
                                <td style="color: var(--ap-text-muted);">
                                    <?php echo date_i18n(get_option('date_format'), strtotime($post['created_at'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Support Info Card -->
        <div class="ap-card">
            <div class="ap-card-header">
                <h3 class="ap-card-title">Quick Tips</h3>
            </div>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <p style="font-weight: 600; font-size: 0.875rem; color: var(--ap-text-main); margin-bottom: 0.25rem;">Connect Socials</p>
                    <p style="font-size: 0.8125rem; color: var(--ap-text-secondary);">Link your platform accounts under Settings to start auto-publishing.</p>
                </div>
                <div style="padding-top: 1rem; border-top: 1px solid var(--ap-border);">
                    <p style="font-weight: 600; font-size: 0.875rem; color: var(--ap-text-main); margin-bottom: 0.25rem;">AI Rewrite</p>
                    <p style="font-size: 0.8125rem; color: var(--ap-text-secondary);">Use AI to optimize your post content for different social networks.</p>
                </div>
                <div style="margin-top: 1rem; padding: 1rem; background: #f5f3ff; border-radius: 8px; border: 1px solid #ddd6fe;">
                    <p style="font-size: 0.8125rem; color: #7c3aed; font-weight: 600; margin: 0;">Need help? Check docs or contact support.</p>
                </div>
            </div>
        </div>
    </div>
</div>
