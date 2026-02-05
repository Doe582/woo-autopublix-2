<?php
/**
 * Dashboard Page Template - Autopublix Web 1:1 Replica (Full Data Restoration)
 */

$post_manager = new Woo_Autopublix_Post_Manager();
$analytics_manager = new Woo_Autopublix_Analytics_Manager();

$published_count = $post_manager->get_count('published');
$scheduled_count = $post_manager->get_count('scheduled');
$engagement_rate = $analytics_manager->get_overall_engagement_rate();
$active_platforms = $analytics_manager->get_active_platforms_count();

// Fetch Data for Lists
$recent_posts_raw = $post_manager->get_posts(['status' => 'published', 'limit' => 5]);
$scheduled_posts_raw = $post_manager->get_posts(['status' => 'scheduled', 'limit' => 5]);

// Combine for Activity
$recent_activity = array_merge(
    array_map(function($p) { $p['type'] = 'published'; $p['activity_date'] = $p['published_at'] ?: $p['created_at']; return $p; }, $recent_posts_raw),
    array_map(function($p) { $p['type'] = 'scheduled'; $p['activity_date'] = $p['created_at']; return $p; }, $scheduled_posts_raw)
);
usort($recent_activity, function($a, $b) { return strtotime($b['activity_date']) - strtotime($a['activity_date']); });
$recent_activity = array_slice($recent_activity, 0, 5);

// Chart Data
$monthly_trends = $analytics_manager->get_monthly_trends();

// Greeting
$hour = current_time('G');
if ($hour >= 5 && $hour < 12) $greeting_base = "Good Morning";
elseif ($hour >= 12 && $hour < 17) $greeting_base = "Good Afternoon";
elseif ($hour >= 17 && $hour < 22) $greeting_base = "Good Evening";
else $greeting_base = "Good Night";

$user = wp_get_current_user();
$name = $user->first_name ?: $user->display_name;
$full_greeting = $greeting_base . ($name ? ", " . $name : "") . " 👋";

/**
 * Helper: Format Relative Time (1:1 with React logic)
 */
function ap_format_relative_time($date) {
    if (!$date) return 'Unknown time';
    $timestamp = strtotime($date);
    $diff = current_time('timestamp') - $timestamp;
    
    if ($diff < 60) return "Just now";
    if ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . "m ago";
    }
    if ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . "h ago";
    }
    if ($diff < (86400 * 7)) {
        $days = floor($diff / 86400);
        return $days . "d ago";
    }
    return date_i18n('M d, Y', $timestamp);
}
?>

<div class="ap-page-container" style="min-height: calc(100vh - 64px);">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 700; color: var(--ap-foreground); margin: 0; font-family: 'Public Sans', sans-serif;">
                <?php echo esc_html($full_greeting); ?>
            </h2>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="?page=woo-autopublix&subpage=create-post" class="ap-btn ap-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Create New Post
            </a>
            <button class="ap-btn ap-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4M3 5h4M21 17v4M19 19h4"/></svg>
                AI Generate Post
            </button>
        </div>
    </div>

    <div class="ap-grid ap-grid-4">
        <div class="ap-stat-card ap-stat-bg-purple">
            <div class="ap-dots-bg" style="color: #4c1d95;"></div>
            <div class="ap-stat-content" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div>
                    <h3 class="ap-stat-label" style="font-size: 0.875rem; color: #4c1d95; opacity: 0.8; margin-bottom: 0.25rem;">Total Published Posts</h3>
                    <div class="ap-stat-value" style="font-size: 1.5rem; color: #4c1d95; font-weight: 700; line-height: 1;"><?php echo esc_html($published_count); ?></div>
                </div>
                <div class="ap-stat-icon" style="color: #4c1d95;">
                    <?php echo Woo_Autopublix_Icons::get('dash-posts', 'ap-stat-icon-svg'); ?>
                </div>
            </div>
        </div>

        <div class="ap-stat-card ap-stat-bg-amber">
            <div class="ap-dots-bg" style="color: #78350f;"></div>
            <div class="ap-stat-content" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div>
                    <h3 class="ap-stat-label" style="font-size: 0.875rem; color: #78350f; opacity: 0.8; margin-bottom: 0.25rem;">Scheduled</h3>
                    <div class="ap-stat-value" style="font-size: 1.5rem; color: #78350f; font-weight: 700; line-height: 1;"><?php echo esc_html($scheduled_count); ?></div>
                </div>
                <div class="ap-stat-icon" style="color: #78350f;">
                    <?php echo Woo_Autopublix_Icons::get('scheduled', 'ap-stat-icon-svg'); ?>
                </div>
            </div>
        </div>

        <div class="ap-stat-card ap-stat-bg-emerald">
            <div class="ap-dots-bg" style="color: #064e3b;"></div>
            <div class="ap-stat-content" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div>
                    <h3 class="ap-stat-label" style="font-size: 0.875rem; color: #064e3b; opacity: 0.8; margin-bottom: 0.25rem;">Engagement Rate</h3>
                    <div class="ap-stat-value" style="font-size: 1.5rem; color: #064e3b; font-weight: 700; line-height: 1;"><?php echo esc_html($engagement_rate); ?>%</div>
                </div>
                <div class="ap-stat-icon" style="color: #064e3b;">
                    <?php echo Woo_Autopublix_Icons::get('engagement', 'ap-stat-icon-svg'); ?>
                </div>
            </div>
        </div>

        <div class="ap-stat-card ap-stat-bg-red">
            <div class="ap-dots-bg" style="color: #7f1d1d;"></div>
            <div class="ap-stat-content" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div>
                    <h3 class="ap-stat-label" style="font-size: 0.875rem; color: #7f1d1d; opacity: 0.8; margin-bottom: 0.25rem;">Active Platforms</h3>
                    <div class="ap-stat-value" style="font-size: 1.5rem; color: #7f1d1d; font-weight: 700; line-height: 1;"><?php echo esc_html($active_platforms); ?></div>
                </div>
                <div class="ap-stat-icon" style="color: #7f1d1d;">
                    <?php echo Woo_Autopublix_Icons::get('platforms', 'ap-stat-icon-svg'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="ap-grid ap-grid-2" style="margin-top: 2rem;">
        <!-- Post Trends -->
        <div class="ap-card" style="border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 12px;">
            <div class="ap-card-header" style="margin-bottom: 1.5rem;">
                <h3 class="ap-card-title" style="font-size: 1.125rem; font-weight: 600;">Post Publishing Trends</h3>
                <p style="font-size: 0.8125rem; color: #64748b; margin: 0.25rem 0 0 0;">Visualizes monthly post activity across all social platforms for the year.</p>
            </div>
            <div style="height: 300px;">
                <canvas id="postTrendsChart"></canvas>
            </div>
        </div>

        <!-- Automation Trends -->
        <div class="ap-card" style="border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 12px;">
            <div class="ap-card-header" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h3 class="ap-card-title" style="font-size: 1.125rem; font-weight: 600;">Automation Activity Trends</h3>
                    <p style="font-size: 0.8125rem; color: #64748b; margin: 0.25rem 0 0 0;">Shows month-wise performance of all automations for the current year</p>
                </div>
                <select class="ap-sub-menu-item" style="padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.75rem; border: 1px solid #e2e8f0; background: #fff;">
                    <option>Bar Chart</option>
                    <option>Line Chart</option>
                </select>
            </div>
            <div style="height: 300px;">
                <canvas id="automationTrendsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Triple Activity Grid -->
    <div class="ap-grid" style="grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2rem;">
        <!-- Recent Posts -->
        <div class="ap-card" style="border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 12px; padding: 1.5rem;">
            <h3 class="ap-card-title" style="margin-bottom: 0.5rem; font-size: 1.125rem; font-weight: 600;">Recent Posts</h3>
            <p style="font-size: 0.8125rem; color: #64748b; margin: 0 0 1.25rem 0;">Your Recent Post activity across platforms</p>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <?php if(empty($recent_posts_raw)): ?>
                    <p style="text-align: center; color: var(--ap-text-muted); padding: 2rem 0;">No recent posts</p>
                <?php else: foreach($recent_posts_raw as $post): ?>
                    <div class="ap-hover-bg" style="padding: 0.75rem; border-radius: 8px; transition: 0.2s; border: none; cursor: pointer;">
                        <p style="font-weight: 600; color: #0f172a; margin: 0 0 0.5rem 0; font-size: 0.875rem;" class="ap-text-truncate"><?php echo esc_html($post['content'] ?: 'Published Post'); ?></p>
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.75rem; color: #64748b;">
                                <span style="display: flex; align-items: center; gap: 0.35rem;">❤️ 0 Like</span>
                                <div style="width: 3px; height: 3px; border-radius: 50%; background: #cbd5e1;"></div>
                                <span style="display: flex; align-items: center; gap: 0.35rem;">💬 0 Comment</span>
                            </div>
                            <span style="color: #f97316; font-weight: 500; font-size: 0.75rem;"><?php echo ap_format_relative_time($post['published_at'] ?: $post['created_at']); ?></span>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Scheduled Posts -->
        <div class="ap-card" style="border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 12px; padding: 1.5rem;">
            <h3 class="ap-card-title" style="margin-bottom: 0.5rem; font-size: 1.125rem; font-weight: 600;">Scheduled Posts</h3>
            <p style="font-size: 0.8125rem; color: #64748b; margin: 0 0 1.25rem 0;">Your scheduled posts across platforms</p>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if(empty($scheduled_posts_raw)): ?>
                    <p style="text-align: center; color: var(--ap-text-muted); padding: 2rem 0;">No scheduled posts</p>
                <?php else: foreach($scheduled_posts_raw as $post): ?>
                    <div style="display: flex; gap: 1rem; padding: 0.5rem; border-radius: 8px; transition: 0.2s;">
                        <div class="ap-platform-icon-box" style="width: 40px; height: 40px; border-radius: 50%; background: transparent; flex-shrink: 0;">
                            <?php 
                            $plats = json_decode($post['platforms'] ?: '[]', true);
                            $first = !empty($plats) ? array_keys($plats)[0] : 'post';
                            echo Woo_Autopublix_Icons::get('ic-'.$first, 'width:40px;height:40px;'); 
                            ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-weight: 600; color: #0f172a; margin: 0 0 0.25rem 0; font-size: 0.875rem;" class="ap-text-truncate"><?php echo esc_html($post['content'] ?: 'Scheduled Post'); ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem;">
                                <span style="color: #64748b; font-weight: 300;">Publish: <?php echo $post['scheduled_at'] ? date_i18n('M d, g:i A', strtotime($post['scheduled_at'])) : 'Date not set'; ?></span>
                                <span style="font-weight: 600; color: #2563eb; text-transform: capitalize;"><?php echo esc_html($post['post_status']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="ap-card" style="border: 1px solid #f1f5f9; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); border-radius: 12px; padding: 1.5rem;">
            <h3 class="ap-card-title" style="margin-bottom: 0.5rem; font-size: 1.125rem; font-weight: 600;">Recent Activity</h3>
            <p style="font-size: 0.8125rem; color: #64748b; margin: 0 0 1.25rem 0;">Your recent activity across platforms</p>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if(empty($recent_activity)): ?>
                    <p style="text-align: center; color: var(--ap-text-muted); padding: 2rem 0;">No recent activity</p>
                <?php else: foreach($recent_activity as $item): ?>
                    <div style="display: flex; gap: 1rem; padding: 0.5rem; border-radius: 8px;">
                        <div class="ap-platform-icon-box" style="width: 40px; height: 40px; border-radius: 50%; background: transparent; flex-shrink: 0;">
                            <?php 
                            $plats = json_decode($item['platforms'] ?: '[]', true);
                            $first = !empty($plats) ? array_keys($plats)[0] : 'post';
                            echo Woo_Autopublix_Icons::get('ic-'.$first, 'width:40px;height:40px;'); 
                            ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-weight: 600; color: #0f172a; margin: 0 0 0.15rem 0; font-size: 0.875rem;" class="ap-text-truncate">
                                <?php echo esc_html($item['content'] ?: ($item['type'] === 'published' ? 'Content published' : 'Post scheduled')); ?>
                            </p>
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #64748b;">
                                <span style="color: #6366f1; background: #eef2ff; padding: 0 4px; border-radius: 4px; font-weight: 600; font-size: 11px;">Status</span>
                                <div style="width: 3px; height: 3px; border-radius: 50%; background: #cbd5e1;"></div>
                                <span style="color: #f97316; font-weight: 500;"><?php echo ap_format_relative_time($item['activity_date']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js and Initialization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
jQuery(document).ready(function($) {
    const chartData = <?php echo json_encode($monthly_trends); ?>;
    const labels = chartData.map(d => d.month);

    // Chart.js Default Font
    Chart.defaults.font.family = "'Public Sans', -apple-system, sans-serif";
    Chart.defaults.color = "#64748b";

    // Post Trends Chart
    new Chart(document.getElementById('postTrendsChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Facebook', data: chartData.map(d => d.facebook), borderColor: '#C6B8FD', backgroundColor: 'rgba(198, 184, 253, 0.4)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 },
                { label: 'Instagram', data: chartData.map(d => d.instagram), borderColor: '#FCD557', backgroundColor: 'rgba(252, 213, 87, 0.4)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 },
                { label: 'LinkedIn', data: chartData.map(d => d.linkedin), borderColor: '#75E8BA', backgroundColor: 'rgba(117, 232, 186, 0.4)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 },
                { label: 'Twitter', data: chartData.map(d => d.twitter), borderColor: '#FF5B37', backgroundColor: 'rgba(255, 91, 55, 0.4)', fill: true, tension: 0.4, borderWidth: 2, pointRadius: 0 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    position: 'bottom', 
                    labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } 
                },
                tooltip: { backgroundColor: '#0f172a', padding: 12, titleFont: { size: 14 } }
            },
            scales: { 
                y: { beginAtZero: true, grid: { color: 'rgba(241, 245, 249, 1)', drawBorder: false }, ticks: { font: { size: 11 } } }, 
                x: { grid: { display: false }, ticks: { font: { size: 11 } } } 
            }
        }
    });

    // Automation Trends Chart
    new Chart(document.getElementById('automationTrendsChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Total Triggers', data: chartData.map(d => d.totalTriggers), backgroundColor: '#8E33FF', borderRadius: 4, barThickness: 6 },
                { label: 'Conversions', data: chartData.map(d => d.conversions), backgroundColor: '#F3AF23', borderRadius: 4, barThickness: 6 },
                { label: 'DMs Sent', data: chartData.map(d => d.dmsSent), backgroundColor: '#00A76F', borderRadius: 4, barThickness: 6 },
                { label: 'Comments Sent', data: chartData.map(d => d.commentsSent), backgroundColor: '#F36A48', borderRadius: 4, barThickness: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { 
                    display: false // We use custom labels in React, mimicking with background circles
                },
                tooltip: { backgroundColor: '#0f172a', padding: 12 }
            },
            scales: { 
                y: { beginAtZero: true, grid: { color: 'rgba(241, 245, 249, 1)', drawBorder: false }, ticks: { font: { size: 11 } } }, 
                x: { grid: { display: false }, ticks: { font: { size: 11 } } } 
            }
        }
    });
});
</script>

<style>
.ap-text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ap-hover-bg:hover {
    background: #f1f5f9;
}
</style>
