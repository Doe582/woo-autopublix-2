<?php
/**
 * Post List Page Template - Autopublix Web 1:1 Replica
 */

$post_manager = new Woo_Autopublix_Post_Manager();

$current_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'all';
$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

// Get counts for tabs
$counts = [
    'all' => $post_manager->get_count('all'),
    'published' => $post_manager->get_count('published'),
    'scheduled' => $post_manager->get_count('scheduled'),
    'draft' => $post_manager->get_count('draft'),
];

// Fetch filtered posts
$posts = $post_manager->get_posts([
    'post_status' => ($current_status === 'all') ? '' : $current_status,
    'search' => $search_query
]);
?>

<div class="ap-page-container">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--ap-text-main);">All Posts</h2>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <!-- Search Interface -->
            <form method="get" style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="hidden" name="page" value="woo-autopublix">
                <input type="hidden" name="subpage" value="posts">
                <div style="position: relative;">
                    <input type="text" name="s" value="<?php echo esc_attr($search_query); ?>" 
                           placeholder="Search posts..." class="ap-sub-menu-item" 
                           style="width: 240px; padding: 0.5rem 1rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem;">
                </div>
                <button type="submit" class="ap-btn ap-btn-outline">Search</button>
            </form>
            <a href="?page=woo-autopublix&subpage=create-post" class="ap-btn ap-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                Create New Post
            </a>
        </div>
    </div>

    <!-- Tabs Navigation (1:1 with React Tabs) -->
    <div style="background: #ffffff; border-radius: var(--ap-radius); padding: 0.5rem; display: flex; gap: 0.25rem; margin-bottom: 1.5rem; border: 1px solid var(--ap-border);">
        <?php 
        $tabs = [
            ['value' => 'all', 'label' => 'All'],
            ['value' => 'draft', 'label' => 'Draft'],
            ['value' => 'published', 'label' => 'Published'],
            ['value' => 'scheduled', 'label' => 'Upcoming'],
        ];

        foreach ($tabs as $tab): 
            $value = $tab['value'];
            $label = $tab['label'];
            $is_active = $current_status === $value;
            $url = admin_url('admin.php?page=woo-autopublix&subpage=posts' . ($value !== 'all' ? '&status='.$value : ''));
        ?>
            <a href="<?php echo esc_url($url); ?>" 
               style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 10px; text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s;
                      <?php echo $is_active ? 'background: #f5f3ff; color: #0f172a;' : 'color: var(--ap-text-secondary);'; ?>">
                <span><?php echo esc_html($label); ?></span>
                <span style="display: flex; align-items: center; justify-content: center; min-width: 20px; height: 18px; padding: 0 4px; border-radius: 4px; font-size: 0.75rem; font-weight: 700;
                             <?php echo $is_active ? 'background: #0f172a; color: #ffffff;' : 'background: #f1f5f9; color: #475569;'; ?>">
                    <?php echo esc_html($counts[$value === 'upcoming' ? 'scheduled' : $value]); ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Data Table -->
    <div class="ap-card ap-card-no-padding">
        <div class="ap-table-wrapper">
            <table class="ap-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Content</th>
                        <th>Platform</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align: right; width: 100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($posts)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 4rem; color: var(--ap-text-secondary);">No posts found.</td></tr>
                    <?php else: $i = 1; foreach ($posts as $post): ?>
                        <tr>
                            <td style="color: var(--ap-text-secondary);"><?php echo $i++; ?></td>
                            <td>
                                <div style="font-weight: 500; color: var(--ap-text-main);"><?php echo esc_html(wp_trim_words($post['content'], 10)); ?></div>
                            </td>
                            <td>
                                <span style="text-transform: capitalize; font-size: 0.8125rem; color: var(--ap-text-secondary);">
                                    <?php 
                                    $platforms = json_decode($post['platforms'], true) ?: [];
                                    echo implode(', ', array_map('ucfirst', $platforms));
                                    ?>
                                </span>
                            </td>
                            <td>
                                <span class="ap-badge <?php echo ($post['post_status'] === 'published') ? 'ap-badge-success' : 'ap-badge-warning'; ?>">
                                    <?php echo esc_html(ucfirst($post['post_status'])); ?>
                                </span>
                            </td>
                            <td style="color: var(--ap-text-secondary); font-size: 0.8125rem;">
                                <?php echo date_i18n(get_option('date_format'), strtotime($post['created_at'])); ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 0.25rem;">
                                    <a href="?page=woo-autopublix&subpage=create-post&id=<?php echo $post['id']; ?>" class="ap-btn-outline" style="padding: 0.4rem; border-radius: 6px;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <button class="ap-btn-outline ap-delete-post" data-id="<?php echo $post['id']; ?>" style="padding: 0.4rem; border-radius: 6px; color: #ef4444;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('.ap-delete-post').on('click', function() {
        if(!confirm('Are you sure you want to delete this post?')) return;
        const id = $(this).data('id');
        const $row = $(this).closest('tr');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'woo_autopublix_delete_post',
                id: id,
                nonce: wooAutopublix.nonce
            },
            success: function(response) {
                if(response.success) { 
                    $row.fadeOut(function() { $(this).remove(); });
                } else { 
                    alert('Failed to delete post: ' + response.data.message); 
                }
            }
        });
    });
});
</script>
