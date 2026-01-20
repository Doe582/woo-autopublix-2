<?php
/**
 * Analytics Page Template
 */

$analytics_manager = new Woo_Autopublix_Analytics_Manager();
$summary = $analytics_manager->get_engagement_summary();
$top_posts = $analytics_manager->get_top_performing_posts();
?>

<div class="ap-analytics">
    <div class="ap-page-header">
        <div class="ap-title-stack">
            <h2 class="ap-page-title">Analytics</h2>
            <p class="ap-page-subtitle">Visualizing your social media growth and impact.</p>
        </div>
        <div class="ap-header-actions">
             <button class="ap-btn ap-btn-secondary">Last 30 Days</button>
             <button class="ap-btn ap-btn-primary" style="margin-left: 0.75rem;">Export Data</button>
        </div>
    </div>

    <!-- Stats Matrix -->
    <div class="ap-grid ap-grid-4">
        <?php foreach($summary['stats'] as $stat): 
            $is_up = strpos($stat['trend'], '+') !== false;
        ?>
            <div class="ap-stat-card" style="background: rgba(255,255,255,0.02);">
                <div class="ap-stat-info">
                    <h3 class="ap-stat-label" style="color: var(--ap-text-muted);"><?php echo esc_html($stat['label']); ?></h3>
                    <div class="ap-stat-value" style="font-size: 2rem;"><?php echo esc_html($stat['value']); ?></div>
                    <div class="ap-premium-trend <?php echo $is_up ? 'up' : 'down'; ?>" style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.4rem; font-weight: 700; font-size: 0.8125rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="<?php echo $is_up ? '' : 'transform: rotate(180deg)'; ?>"><path d="M7 17L17 7m0 0H8m9 0v9"/></svg>
                        <?php echo esc_html($stat['trend']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="ap-grid ap-grid-2" style="grid-template-columns: 1.5fr 1fr; margin-top: 2rem;">
        <!-- Distribution Chart (CSS Bars) -->
        <div class="ap-card">
            <div class="ap-card-header">
                <h3 class="ap-card-title">Platform Distribution</h3>
            </div>
            <div class="ap-card-content" style="padding: 2.5rem;">
                <?php foreach($summary['platforms'] as $platform): ?>
                    <div class="ap-dist-row" style="margin-bottom: 2rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                            <span style="font-weight: 600; color: var(--ap-text-main); display: flex; align-items: center; gap: 0.5rem;">
                                <?php echo Woo_Autopublix_Icons::get('ic-' . strtolower($platform['name']), 'ap-icon-sm'); ?>
                                <?php echo $platform['name']; ?>
                            </span>
                            <span style="color: var(--ap-text-muted); font-size: 0.875rem;"><?php echo $platform['percentage']; ?>%</span>
                        </div>
                        <div style="height: 8px; background: #f1f5f9; border-radius: 10px; overflow: hidden;">
                            <div style="width: <?php echo $platform['percentage']; ?>%; height: 100%; background: linear-gradient(to right, var(--ap-primary), var(--ap-accent)); border-radius: 10px;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Leaderboard -->
        <div class="ap-card">
            <div class="ap-card-header">
                <h3 class="ap-card-title">Top Posts</h3>
            </div>
            <div class="ap-table-wrapper">
                <table class="ap-table">
                    <tbody>
                        <?php foreach($top_posts as $post): ?>
                            <tr>
                                <td style="padding: 1.5rem 2rem;">
                                    <div style="color: var(--ap-text-main); font-weight: 500; font-size: 0.875rem;"><?php echo esc_html(wp_trim_words($post['content'], 8)); ?></div>
                                    <div style="margin-top: 0.5rem; display: flex; gap: 1rem;">
                                        <span style="color: #10b981; font-size: 0.75rem; font-weight: 600;">❤️ <?php echo $post['likes']; ?></span>
                                        <span style="color: #3b82f6; font-size: 0.75rem; font-weight: 600;">💬 <?php echo $post['comments']; ?></span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.ap-premium-trend.up { color: #10b981; }
.ap-premium-trend.down { color: #ef4444; }
</style>
