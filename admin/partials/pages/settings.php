<?php
/**
 * Settings Page Template
 */

$settings_manager = new Woo_Autopublix_Settings_Manager();
$user_id = get_current_user_id();
$profile = $settings_manager->get_profile_settings($user_id);
$business = $settings_manager->get_business_info($user_id);
$connections = $settings_manager->get_social_connections($user_id);

$active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'profile';
?>

<div class="ap-settings">
    <div class="ap-page-header">
        <div class="ap-title-stack">
            <h2 class="ap-page-title">Settings</h2>
            <p class="ap-page-subtitle">Configure your workspace and social integrations.</p>
        </div>
    </div>

    <div class="ap-tabs-wrapper" style="border-bottom: 1px solid var(--ap-border); margin-bottom: 2.5rem;">
        <div class="ap-tabs">
            <a href="?page=woo-autopublix&subpage=settings&tab=profile" class="ap-tab-item <?php echo $active_tab === 'profile' ? 'active' : ''; ?>">User Profile</a>
            <a href="?page=woo-autopublix&subpage=settings&tab=business" class="ap-tab-item <?php echo $active_tab === 'business' ? 'active' : ''; ?>">Business Info</a>
            <a href="?page=woo-autopublix&subpage=settings&tab=connections" class="ap-tab-item <?php echo $active_tab === 'connections' ? 'active' : ''; ?>">Connections</a>
        </div>
    </div>

    <div class="ap-settings-view">
        <?php if ($active_tab === 'profile' || $active_tab === 'business'): ?>
            <div class="ap-card" style="max-width: 800px;">
                <div class="ap-card-header">
                    <h3 class="ap-card-title"><?php echo ucfirst($active_tab); ?> Details</h3>
                </div>
                <div class="ap-card-content" style="padding: 2.5rem;">
                    <form id="ap-settings-form">
                        <input type="hidden" name="action" value="<?php echo 'woo_autopublix_update_' . $active_tab; ?>">
                        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('woo-autopublix-nonce'); ?>">

                        <?php if($active_tab === 'profile'): ?>
                            <div class="ap-form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                                <div class="ap-field">
                                    <label class="ap-label" style="display: block; color: var(--ap-text-muted); font-size: 0.75rem; margin-bottom: 0.75rem; text-transform: uppercase;">Full Name</label>
                                    <input type="text" name="name" value="<?php echo esc_attr($profile['name']); ?>" class="ap-input" style="background: #fff; border-color: var(--ap-border); color: var(--ap-text-main);">
                                </div>
                                <div class="ap-field">
                                    <label class="ap-label" style="display: block; color: var(--ap-text-muted); font-size: 0.75rem; margin-bottom: 0.75rem; text-transform: uppercase;">Email</label>
                                    <input type="email" value="<?php echo esc_attr($profile['email']); ?>" class="ap-input" readonly style="background: #f8fafc; border-color: var(--ap-border); color: var(--ap-text-muted); cursor: not-allowed;">
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="ap-field" style="margin-bottom: 2rem;">
                                <label class="ap-label" style="display: block; color: var(--ap-text-muted); font-size: 0.75rem; margin-bottom: 0.75rem; text-transform: uppercase;">Business Name</label>
                                <input type="text" name="business_name" value="<?php echo esc_attr($business['business_name']); ?>" class="ap-input" style="background: #fff; border-color: var(--ap-border); color: var(--ap-text-main);">
                            </div>
                        <?php endif; ?>

                        <div style="display: flex; justify-content: flex-end; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--ap-border);">
                            <button type="submit" class="ap-btn ap-btn-primary" style="padding-left: 3rem; padding-right: 3rem;">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="ap-grid ap-grid-2">
                <?php foreach($connections as $platform => $data): ?>
                    <div class="ap-card <?php echo $data['connected'] ? 'connected' : ''; ?>" style="border-left: 4px solid <?php echo $data['connected'] ? 'var(--ap-primary)' : 'var(--ap-border)'; ?>;">
                        <div class="ap-card-content" style="padding: 2rem; display: flex; align-items: center; gap: 2rem;">
                            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--ap-border);">
                                <?php echo Woo_Autopublix_Icons::get('ic-'.$platform, 'ap-icon-lg'); ?>
                            </div>
                            <div style="flex: 1;">
                                <h4 style="color: var(--ap-text-main); margin: 0 0 0.25rem 0;"><?php echo ucfirst($platform); ?></h4>
                                <p style="color: var(--ap-text-muted); font-size: 0.8125rem; margin: 0;"><?php echo $data['connected'] ? 'Connected to <b>'.$data['username'].'</b>' : 'Sync your content to '.ucfirst($platform); ?></p>
                            </div>
                            <button class="ap-btn <?php echo $data['connected'] ? 'ap-btn-secondary' : 'ap-btn-primary'; ?>" style="<?php echo $data['connected'] ? 'background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none;' : ''; ?>">
                                <?php echo $data['connected'] ? 'Disconnect' : 'Connect'; ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
jQuery(document).ready(function($) {
    $('#ap-settings-form').on('submit', function(e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert(response.data.message);
                $btn.prop('disabled', false).text('Save Changes');
            }
        });
    });
});
</script>
