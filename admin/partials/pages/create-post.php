<?php
/**
 * Create Post Page Template - Autopublix Web 1:1 Replica
 */

$settings_manager = new Woo_Autopublix_Settings_Manager();
$connections = $settings_manager->get_social_connections(get_current_user_id());

// Handle edit mode if ID provided
$edit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$post_data = ['content' => '', 'platforms' => []];
if ($edit_id) {
    $post_manager = new Woo_Autopublix_Post_Manager();
    $existing = $post_manager->get_post($edit_id);
    if ($existing) {
        $post_data['content'] = $existing['content'];
        $post_data['platforms'] = json_decode($existing['platforms'], true) ?: [];
    }
}
?>

<div class="ap-page-container">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--ap-text-main);">Create New Post</h2>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <button id="ap-ai-suggest" class="ap-btn ap-btn-outline">
                <span>✨ AI Optimize</span>
            </button>
            <button id="ap-save-draft" class="ap-btn ap-btn-outline">Save Draft</button>
            <button id="ap-publish-now" class="ap-btn ap-btn-primary">
                <?php echo $edit_id ? 'Update Post' : 'Publish Now'; ?>
            </button>
        </div>
    </div>

    <div class="ap-grid ap-grid-2" style="grid-template-columns: 1fr 400px; align-items: start;">
        <!-- Editor Section -->
        <div class="ap-card ap-card-no-padding">
            <div class="ap-card-header" style="padding: 1.25rem; border-bottom: 1px solid var(--ap-border);">
                <h3 class="ap-card-title">Compose Content</h3>
            </div>
            <div style="padding: 1.5rem;">
                <!-- Textarea -->
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--ap-text-muted); margin-bottom: 0.75rem; letter-spacing: 0.025em;">Content</label>
                    <textarea id="ap-post-content" 
                        style="width: 100%; min-height: 240px; padding: 1.25rem; border: 1px solid var(--ap-border); border-radius: 12px; font-size: 1rem; line-height: 1.6; resize: vertical; outline: none; transition: border-color 0.2s;" 
                        placeholder="Write something engaging for your audience..."><?php echo esc_textarea($post_data['content']); ?></textarea>
                    <div style="display: flex; justify-content: flex-end; margin-top: 0.5rem;">
                        <span style="font-size: 0.75rem; color: var(--ap-text-muted);"><span id="ap-char-count">0</span> characters</span>
                    </div>
                </div>

                <!-- Platform Selection -->
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--ap-text-muted); margin-bottom: 1rem; letter-spacing: 0.025em;">Publish to</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 1rem;">
                        <?php foreach(['facebook', 'instagram', 'linkedin', 'twitter'] as $platform): 
                            $is_connected = isset($connections[$platform]) && $connections[$platform]['connected'];
                            $is_selected = in_array($platform, $post_data['platforms']);
                        ?>
                            <label class="ap-platform-label" style="cursor: <?php echo $is_connected ? 'pointer' : 'not-allowed'; ?>; opacity: <?php echo $is_connected ? '1' : '0.5'; ?>;">
                                <input type="checkbox" name="platforms[]" value="<?php echo $platform; ?>" style="display: none;" <?php echo !$is_connected ? 'disabled' : ''; ?> <?php echo $is_selected ? 'checked' : ''; ?>>
                                <div class="ap-platform-card" style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1rem; border: 2px solid var(--ap-border); border-radius: 12px; transition: all 0.2s; background: #ffffff;">
                                    <?php echo Woo_Autopublix_Icons::get('ic-' . $platform, 'ap-icon-sm'); ?>
                                    <span style="margin-top: 0.5rem; font-size: 0.75rem; font-weight: 600; text-transform: capitalize;"><?php echo $platform; ?></span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div style="position: sticky; top: 100px;">
            <div class="ap-card" style="background: #ffffff; padding: 1.5rem;">
                <h3 class="ap-card-title" style="margin-bottom: 1.5rem;">Smart Preview</h3>
                
                <!-- Instagram Card Style Preview -->
                <div style="background: #ffffff; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                    <div style="padding: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); padding: 2px;">
                            <div style="width: 100%; height: 100%; border-radius: 50%; background: #eee; border: 2px solid white;"></div>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 0.8125rem;">autopublix_user</div>
                            <div style="font-size: 0.6875rem; color: #64748b;">San Francisco, CA</div>
                        </div>
                        <button style="background: none; border: none; font-size: 1.25rem;">...</button>
                    </div>
                    
                    <!-- Media Placeholder -->
                    <div style="aspect-ratio: 1/1; background: #f8fafc; display: flex; align-items: center; justify-content: center; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                         <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                    </div>

                    <div style="padding: 1rem;">
                        <div style="display: flex; gap: 1rem; margin-bottom: 0.75rem;">
                            <span>❤️</span> <span>💬</span> <span>✈️</span>
                        </div>
                        <div id="ap-preview-content" style="font-size: 0.875rem; color: #1e293b; line-height: 1.5; min-height: 48px; white-space: pre-wrap;">Writing your content...</div>
                        <div style="margin-top: 0.5rem; font-size: 0.625rem; color: #94a3b8; text-transform: uppercase;">A few seconds ago</div>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; padding: 1rem; background: #f8fafc; border-radius: 8px; border: 1px solid var(--ap-border);">
                    <p style="font-size: 0.75rem; color: var(--ap-text-secondary); line-height: 1.5; margin: 0;">
                        Preview shows how your post might look on mobile feeds. Links and media will automatically be optimized.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ap-platform-label input:checked + .ap-platform-card {
    border-color: var(--ap-primary) !important;
    background: #f5f3ff !important;
    box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1) !important;
}
#ap-post-content:focus {
    border-color: var(--ap-primary) !important;
}
</style>

<script>
jQuery(document).ready(function($) {
    const $textarea = $('#ap-post-content');
    const $preview = $('#ap-preview-content');
    const $charCount = $('#ap-char-count');

    const updatePreview = () => {
        const val = $textarea.val();
        $preview.text(val || 'Writing your content...');
        $charCount.text(val.length);
    };

    $textarea.on('input', updatePreview);
    updatePreview();

    $('#ap-publish-now, #ap-save-draft').on('click', function() {
        const isDraft = $(this).attr('id') === 'ap-save-draft';
        const content = $textarea.val();
        const platforms = [];
        $('input[name="platforms[]"]:checked').each(function() {
            platforms.push($(this).val());
        });

        if(!content) { alert('Please enter some content'); return; }
        if(platforms.length === 0 && !isDraft) { alert('Please select at least one platform'); return; }

        const $btn = $(this);
        const originalText = $btn.text();
        $btn.prop('disabled', true).text('Processing...');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'woo_autopublix_create_post',
                id: <?php echo $edit_id; ?>,
                content: content,
                platforms: platforms,
                status: isDraft ? 'draft' : 'published',
                nonce: wooAutopublix.nonce
            },
            success: function(response) {
                if(response.success) {
                    window.location.href = '<?php echo admin_url('admin.php?page=woo-autopublix&subpage=posts'); ?>';
                } else {
                    alert('Error: ' + response.data.message);
                    $btn.prop('disabled', false).text(originalText);
                }
            }
        });
    });
});
</script>
