<?php
/**
 * Post List Page Template - Autopublix Web 1:1 Replica
 */

$post_manager = new Woo_Autopublix_Post_Manager();

$current_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'all';
$search_query = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
$current_page = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$limit = 10;
$offset = ($current_page - 1) * $limit;

// Get counts for tabs
$counts = [
    'all'       => $post_manager->get_count('all'),
    'published' => $post_manager->get_count('published'),
    'scheduled' => $post_manager->get_count('scheduled'),
    'draft'     => $post_manager->get_count('draft'),
];

$total_posts = $counts[$current_status];

// Fetch filtered posts
$posts = $post_manager->get_posts([
    'status' => ($current_status === 'all') ? 'all' : $current_status,
    'limit'  => $limit,
    'offset' => $offset,
    'search' => $search_query
]);

/**
 * Helper: Format Relative Time
 */
if (!function_exists('ap_format_relative_time')) {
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
}
?>

<div class="ap-page-container" style="background: rgba(238, 244, 252, 0.5); min-height: calc(100vh - 64px); padding: 1.5rem 2.5rem;">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0; font-family: 'Public Sans', sans-serif;">All Posts</h2>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <div style="position: relative;">
                <input type="text" id="ap-post-search" value="<?php echo esc_attr($search_query); ?>" 
                       placeholder="Search posts..." 
                       style="width: 240px; padding: 0.5rem 1rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem; background: #fff;">
                <svg style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: var(--ap-text-muted);" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </div>
            <a href="?page=woo-autopublix&subpage=create-post" class="ap-btn ap-btn-primary btn-gradient" style="background: #8E33FF; border: none; border-radius: 8px; font-weight: 500; font-family: 'Public Sans', sans-serif;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Create New Post
            </a>
        </div>
    </div>

    <!-- Tabs Navigation (1:1 with React Tabs) -->
    <div style="position: sticky; top: 0; z-index: 30; background: #ffffff; border-radius: 12px; padding: 0.5rem; display: flex; gap: 0.25rem; margin-bottom: 1rem; border: none; box-shadow: none;">
        <?php 
        $tab_items = [
            ['value' => 'all', 'label' => 'All'],
            ['value' => 'draft', 'label' => 'Draft'],
            ['value' => 'published', 'label' => 'Published'],
            ['value' => 'scheduled', 'label' => 'Upcoming'],
        ];

        foreach ($tab_items as $tab): 
            $val = $tab['value'];
            $label = $tab['label'];
            $is_active = $current_status === $val;
            $url = admin_url('admin.php?page=woo-autopublix&subpage=post-list' . ($val !== 'all' ? '&status='.$val : ''));
            
            // Tab badge styles matching React
            $badge_bg = '#f1f5f9'; $badge_color = '#475569';
            if ($val === 'all') { $badge_bg = $is_active ? '#0f172a' : '#f1f5f9'; $badge_color = $is_active ? '#fff' : '#475569'; }
            if ($val === 'draft') { $badge_bg = '#fef3c7'; $badge_color = '#b45309'; }
            if ($val === 'published') { $badge_bg = $is_active ? '#16a34a' : '#dcfce7'; $badge_color = $is_active ? '#fff' : '#166534'; }
            if ($val === 'scheduled') { $badge_bg = $is_active ? '#94a3b8' : '#e2e8f0'; $badge_color = $is_active ? '#fff' : '#64748b'; }
        ?>
            <a href="<?php echo esc_url($url); ?>" 
               style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 10px; text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s;
                      <?php echo $is_active ? 'background: #f5f3ff; color: #0f172a;' : 'color: #64748b;'; ?>"
               class="ap-tab-item">
                <span><?php echo esc_html($label); ?></span>
                <span style="display: flex; align-items: center; justify-content: center; min-width: 24px; height: 20px; padding: 0 4px; border-radius: 4px; font-size: 0.75rem; font-weight: 700;
                             background: <?php echo $badge_bg; ?>; color: <?php echo $badge_color; ?>;">
                    <?php echo esc_html($counts[$val]); ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Data Table -->
    <div style="background: #fff; border-radius: 12px; overflow: hidden; border: none; box-shadow: none;">
        <table class="ap-table" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
            <thead>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <th style="width: 64px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">No</th>
                    <th style="width: 320px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">Content</th>
                    <th style="width: 120px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">Platform</th>
                    <th style="width: 120px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">Status</th>
                    <th style="width: 200px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">Date</th>
                    <th style="width: 100px; text-align: left; padding: 1rem; color: #0f172a; font-weight: 600; font-size: 0.875rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($posts)) : ?>
                    <tr>
                        <td colspan="6" style="padding: 4rem 2rem; text-align: center; color: #64748b;">
                            <div style="margin-bottom: 1.5rem; display: flex; justify-content: center;">
                                <?php echo Woo_Autopublix_Icons::get('no-post'); ?>
                            </div>
                            <p style="font-size: 1.125rem; font-weight: 600; margin: 0; color: #0f172a;">No posts Found.</p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($posts as $i => $post) : 
                        $post_id = $post['id'];
                        $platforms = json_decode($post['platforms'] ?: '[]', true);
                    ?>
                        <tr style="border-bottom: 1px dashed #e2e8f0; transition: background 0.2s;" class="ap-table-row-hover">
                            <td style="padding: 1rem; font-size: 0.875rem; color: #0f172a; font-weight: 500;"><?php echo $offset + $i + 1; ?></td>
                            <td style="padding: 1rem; font-size: 0.875rem; color: #0f172a;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                                    <span class="ap-text-truncate" style="max-width: 280px;">
                                        <?php echo esc_html(mb_strimwidth($post['content'] ?: 'Published Post', 0, 30, "...")); ?>
                                    </span>
                                    <?php if ($post['is_ai_generated']) : ?>
                                        <?php echo Woo_Autopublix_Icons::get('ai-indicator', 'width:20px;height:20px;'); ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="display: flex; align-items: center;">
                                    <?php 
                                    $p_index = 0;
                                    foreach($platforms as $p_name => $p_data): 
                                        $margin = $p_index > 0 ? 'margin-left: -12px;' : '';
                                    ?>
                                        <div style="<?php echo $margin; ?> position: relative; z-index: <?php echo 10 - $p_index; ?>; transition: transform 0.2s;" class="ap-platform-icon-overlap">
                                            <?php echo Woo_Autopublix_Icons::get('ic-'.$p_name, 'width:32px;height:32px;'); ?>
                                        </div>
                                    <?php $p_index++; endforeach; ?>
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <?php
                                $status_label = ucfirst($post['post_status']);
                                $s_badge = 'border: 1px solid #16a34a; color: #16a34a;';
                                if ($post['post_status'] === 'draft') $s_badge = 'border: 1px solid #f59e0b; color: #f59e0b;';
                                if ($post['post_status'] === 'scheduled') {
                                    $s_badge = 'border: 1px solid #9ca3af; color: #9ca3af;';
                                    $status_label = 'Upcoming';
                                }
                                if ($post['post_status'] === 'failed') $s_badge = 'border: 1px solid #dc2626; color: #dc2626;';
                                ?>
                                <span style="padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; <?php echo $s_badge; ?>">
                                    <?php echo $status_label; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.8125rem; color: #64748b; font-weight: 400;">
                                <?php echo date_i18n('d M Y H:i:s', strtotime($post['created_at'])); ?>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-start;">
                                    <?php if (in_array($post['post_status'], ['draft', 'scheduled'])) : ?>
                                        <a href="?page=woo-autopublix&subpage=create-post&edit=<?php echo $post_id; ?>" title="Edit" style="background: transparent; border: none; padding: 4px; color: #64748b; cursor: pointer;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </a>
                                    <?php else: ?>
                                        <button title="View" style="background: transparent; border: none; padding: 4px; color: #64748b; cursor: pointer;">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        </button>
                                    <?php endif; ?>
                                    <button class="ap-delete-post" data-id="<?php echo $post_id; ?>" title="Delete" style="background: transparent; border: none; padding: 4px; color: #ef4444; cursor: pointer;">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($total_posts > $limit): ?>
            <div style="padding: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; border-top: 1px solid #f1f5f9;">
                <?php 
                $total_pages = ceil($total_posts / $limit);
                // Simple pagination logic
                for($p = 1; $p <= $total_pages; $p++):
                    $is_curr = ($p == $current_page);
                    $p_url = admin_url('admin.php?page=woo-autopublix&subpage=post-list&status='.$current_status.'&p='.$p);
                ?>
                    <a href="<?php echo esc_url($p_url); ?>" 
                       style="display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 8px; font-weight: 600; text-decoration: none; font-size: 0.875rem;
                              <?php echo $is_curr ? 'background: #8E33FF; color: #fff;' : 'background: #fff; border: 1px solid #e2e8f0; color: #0f172a;'; ?>">
                        <?php echo $p; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    // Search implementation
    $('#ap-post-search').on('keypress', function(e) {
        if (e.which == 13) {
            var search = $(this).val();
            window.location.href = '?page=woo-autopublix&subpage=post-list&search=' + encodeURIComponent(search) + '&status=<?php echo $current_status; ?>';
        }
    });

    // Delete post implementation
    $('.ap-delete-post').on('click', function() {
        if (!confirm('Are you sure you want to delete this post?')) return;
        var id = $(this).data('id');
        var $row = $(this).closest('tr');
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'woo_autopublix_delete_post',
                nonce: '<?php echo wp_create_nonce("woo_autopublix_admin"); ?>',
                id: id
            },
            success: function(response) {
                if (response.success) {
                    $row.fadeOut(300, function() { $(this).remove(); });
                } else {
                    alert('Error deleting post: ' + (response.data || 'Unknown error'));
                }
            }
        });
    });
});
</script>
