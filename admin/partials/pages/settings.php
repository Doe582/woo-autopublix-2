<?php
/**
 * Settings Page Template - 1:1 Replication
 */

$settings_manager = new Woo_Autopublix_Settings_Manager();
$user_id = get_current_user_id();
$settings = $settings_manager->get_user_settings($user_id);

$profile = $settings['profile'];
$business = $settings['business'];
$connections = $settings['connections'];
$store_connections = $settings['store_connections'];
$current_timezone = $settings['timezone'];

// Platform naming for icons
$social_platforms = [
    'instagram' => 'Instagram',
    'facebook' => 'Facebook',
    'linkedin' => 'LinkedIn',
    'twitter' => 'Twitter'
];

$store_platforms = [
    'woocommerce' => 'WooCommerce',
    'shopify' => 'Shopify',
    'amazon' => 'Amazon'
];
?>

<div class="ap-settings-container">
    <div class="ap-page-header" style="margin-bottom: 2rem;">
        <h2 class="ap-page-title" style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">Settings</h2>
        <p class="ap-page-subtitle" style="color: var(--ap-text-secondary); font-size: 0.875rem;">Configure your workspace and social integrations.</p>
    </div>

    <!-- Tab Navigation -->
    <div class="ap-tabs-wrapper" style="background: #fff; padding: 0.5rem; border-radius: 12px; margin-bottom: 2rem; display: inline-flex; border: 1px solid var(--ap-border);">
        <div class="ap-tabs-list" style="display: flex; gap: 0.5rem;">
            <button class="ap-tab-trigger active" data-tab="general">General</button>
            <button class="ap-tab-trigger" data-tab="social">Social Connections</button>
            <button class="ap-tab-trigger" data-tab="store">Store Connections</button>
            <button class="ap-tab-trigger" data-tab="timezone">Timezone</button>
        </div>
    </div>

    <div class="ap-tab-content active" id="tab-general">
        <motion-wrapper>
            <!-- Profile Section -->
            <div class="ap-card" style="margin-bottom: 2rem;">
                <div class="ap-card-header">
                    <h3 class="ap-card-title">Profile</h3>
                    <p class="ap-card-subtitle" style="font-size: 0.8125rem; color: var(--ap-text-secondary);">Update your account information</p>
                </div>
                <div class="ap-card-content" style="padding-top: 1.5rem;">
                    <form id="ap-profile-form">
                        <input type="hidden" name="action" value="woo_autopublix_update_profile">
                        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('woo-autopublix-nonce'); ?>">
                        
                        <div class="ap-profile-upload" style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 2rem;">
                            <div class="ap-avatar-wrapper" style="position: relative; width: 80px; height: 80px;">
                                <img src="<?php echo esc_url($profile['image']); ?>" id="ap-avatar-preview" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid var(--ap-border);">
                                <label for="ap-avatar-input" style="position: absolute; bottom: 0; right: 0; background: var(--ap-primary); color: #fff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid #fff;">
                                    <?php echo Woo_Autopublix_Icons::get('pencil', 'ap-icon-xs'); ?>
                                </label>
                                <input type="file" id="ap-avatar-input" style="display: none;" accept="image/*">
                            </div>
                            <div>
                                <h4 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.25rem;">Profile Picture</h4>
                                <p style="font-size: 0.75rem; color: var(--ap-text-secondary);">Click to upload. PNG, JPG or GIF. Max 2MB.</p>
                            </div>
                        </div>

                        <div class="ap-grid ap-grid-3" style="grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div class="ap-field">
                                <label class="ap-label">First Name</label>
                                <input type="text" name="firstname" value="<?php echo esc_attr($profile['firstname']); ?>" class="ap-input" placeholder="First Name">
                            </div>
                            <div class="ap-field">
                                <label class="ap-label">Last Name</label>
                                <input type="text" name="lastname" value="<?php echo esc_attr($profile['lastname']); ?>" class="ap-input" placeholder="Last Name">
                            </div>
                            <div class="ap-field">
                                <label class="ap-label">Email</label>
                                <input type="email" value="<?php echo esc_attr($profile['email']); ?>" class="ap-input" readonly style="background: #f8fafc; cursor: not-allowed;">
                            </div>
                        </div>

                        <div class="ap-field" style="margin-bottom: 2rem;">
                            <label class="ap-label">Bio</label>
                            <textarea name="bio" class="ap-input" style="min-height: 100px; padding-top: 0.75rem;" placeholder="Tell us about yourself..."><?php echo esc_textarea($profile['bio']); ?></textarea>
                        </div>

                        <button type="submit" class="ap-btn ap-btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- Business Info Section -->
            <div class="ap-card">
                <div class="ap-card-header">
                    <h3 class="ap-card-title">Business Information</h3>
                    <p class="ap-card-subtitle" style="font-size: 0.8125rem; color: var(--ap-text-secondary);">Update your business details</p>
                </div>
                <div class="ap-card-content" style="padding-top: 1.5rem;">
                    <form id="ap-business-form">
                        <input type="hidden" name="action" value="woo_autopublix_update_business">
                        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('woo-autopublix-nonce'); ?>">

                        <div class="ap-grid ap-grid-2" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                            <div class="ap-field">
                                <label class="ap-label">Website</label>
                                <input type="url" name="website" value="<?php echo esc_url($business['website']); ?>" class="ap-input" placeholder="https://example.com">
                            </div>
                            <div class="ap-field">
                                <label class="ap-label">Phone</label>
                                <input type="text" name="phone" value="<?php echo esc_attr($business['phone']); ?>" class="ap-input" placeholder="+1 (555) 000-0000">
                            </div>
                        </div>

                        <div class="ap-field" style="margin-bottom: 2rem;">
                            <label class="ap-label">Address</label>
                            <textarea name="address" class="ap-input" style="min-height: 80px; padding-top: 0.75rem;" placeholder="Business address..."><?php echo esc_textarea($business['address']); ?></textarea>
                        </div>

                        <button type="submit" class="ap-btn ap-btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </motion-wrapper>
    </div>

    <div class="ap-tab-content" id="tab-social">
        <div class="ap-grid ap-grid-2" style="grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <?php foreach($social_platforms as $id => $label): 
                $connected = $connections[$id]['connected'] ?? false;
                $username = $connections[$id]['username'] ?? '';
            ?>
                <div class="ap-card <?php echo $connected ? 'connected' : ''; ?>" style="border-left: 4px solid <?php echo $connected ? '#10b981' : 'var(--ap-border)'; ?>;">
                    <div class="ap-card-content" style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem;">
                        <div class="ap-platform-icon-box" style="background: #f8fafc; padding: 1rem; border-radius: 12px; border: 1px solid var(--ap-border);">
                            <?php echo Woo_Autopublix_Icons::get('ic-'.$id, 'ap-icon-lg'); ?>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="font-size: 1rem; font-weight: 600; margin: 0;"><?php echo $label; ?></h4>
                            <p style="font-size: 0.8125rem; color: var(--ap-text-secondary); margin: 0;">
                                <?php echo $connected ? 'Connected as <b>' . esc_html($username) . '</b>' : 'Sync your content to ' . $label; ?>
                            </p>
                        </div>
                        <button class="ap-btn <?php echo $connected ? 'ap-btn-outline' : 'ap-btn-primary'; ?>" style="<?php echo $connected ? 'color: #ef4444; border-color: #fee2e2; background: #fffafb;' : ''; ?>">
                            <?php echo $connected ? 'Disconnect' : 'Connect'; ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="ap-tab-content" id="tab-store">
        <div class="ap-grid ap-grid-2" style="grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <?php foreach($store_platforms as $id => $label): 
                $connected = $store_connections[$id]['connected'] ?? false;
                $username = $store_connections[$id]['username'] ?? '';
            ?>
                <div class="ap-card <?php echo $connected ? 'connected' : ''; ?>" style="border-left: 4px solid <?php echo $connected ? '#10b981' : 'var(--ap-border)'; ?>;">
                    <div class="ap-card-content" style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem;">
                        <div class="ap-platform-icon-box" style="background: #f8fafc; padding: 1rem; border-radius: 12px; border: 1px solid var(--ap-border);">
                            <?php echo Woo_Autopublix_Icons::get('ic-'.$id, 'ap-icon-lg'); ?>
                        </div>
                        <div style="flex: 1;">
                            <h4 style="font-size: 1rem; font-weight: 600; margin: 0;"><?php echo $label; ?></h4>
                            <p style="font-size: 0.8125rem; color: var(--ap-text-secondary); margin: 0;">
                                <?php echo $connected ? 'Connected as <b>' . esc_html($username) . '</b>' : 'Sync products from ' . $label; ?>
                            </p>
                        </div>
                        <button class="ap-btn <?php echo $connected ? 'ap-btn-outline' : 'ap-btn-primary'; ?>" style="<?php echo $connected ? 'color: #ef4444; border-color: #fee2e2; background: #fffafb;' : ''; ?>">
                            <?php echo $connected ? 'Disconnect' : 'Connect'; ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="ap-tab-content" id="tab-timezone">
        <div class="ap-card" style="max-width: 600px;">
            <div class="ap-card-header">
                <h3 class="ap-card-title">Timezone Settings</h3>
                <p class="ap-card-subtitle" style="font-size: 0.8125rem; color: var(--ap-text-secondary);">Configure your timezone for accurate post scheduling</p>
            </div>
            <div class="ap-card-content" style="padding-top: 1.5rem;">
                <form id="ap-timezone-form">
                    <input type="hidden" name="action" value="woo_autopublix_update_timezone">
                    <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('woo-autopublix-nonce'); ?>">

                    <div class="ap-field" style="margin-bottom: 2rem;">
                        <label class="ap-label">Select Timezone</label>
                        <select name="timezone" class="ap-input">
                            <?php
                            $tz_list = wp_timezone_choice($current_timezone);
                            echo $tz_list;
                            ?>
                        </select>
                    </div>

                    <div class="ap-info-box" style="background: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 12px; padding: 1.25rem; margin-bottom: 2rem;">
                        <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                            <div style="color: #7c3aed;">
                                <?php echo Woo_Autopublix_Icons::get('active-automation', 'ap-icon-sm'); ?>
                            </div>
                            <div>
                                <h4 style="font-size: 0.875rem; font-weight: 600; color: #4c1d95; margin-bottom: 0.25rem;">How it works</h4>
                                <ul style="margin: 0; padding: 0; list-style: none; font-size: 0.8125rem; color: #6d28d9; line-height: 1.5;">
                                    <li>• All scheduled posts will publish at the correct time</li>
                                    <li>• Times are converted automatically from UTC</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="ap-btn ap-btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.ap-tab-trigger {
    padding: 0.5rem 1.5rem;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: var(--ap-text-secondary);
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}
.ap-tab-trigger:hover {
    background: #f1f5f9;
    color: var(--ap-text-main);
}
.ap-tab-trigger.active {
    background: #ede9fe;
    color: #7c3aed;
    font-weight: 600;
}
.ap-tab-content {
    display: none;
}
.ap-tab-content.active {
    display: block;
    animation: fadeIn 0.3s ease-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.ap-input {
    width: 100%;
    padding: 0.625rem 1rem;
    border: 1px solid var(--ap-border);
    border-radius: 8px;
    font-size: 0.875rem;
    transition: border-color 0.2s;
}
.ap-input:focus {
    border-color: var(--ap-primary);
    outline: none;
    box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.1);
}
.ap-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--ap-text-secondary);
    text-transform: uppercase;
    margin-bottom: 0.5rem;
    letter-spacing: 0.025em;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Tab Switching
    $('.ap-tab-trigger').on('click', function() {
        const tab = $(this).data('tab');
        $('.ap-tab-trigger').removeClass('active');
        $(this).addClass('active');
        $('.ap-tab-content').removeClass('active');
        $('#tab-' + tab).addClass('active');
    });

    // Form Submissions
    $('#ap-profile-form, #ap-business-form, #ap-timezone-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const oldText = $btn.text();

        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: $form.serialize(),
            success: function(response) {
                if (response.success) {
                    alert('Settings updated successfully!');
                } else {
                    alert('Error: ' + (response.data ? response.data.message : 'Unknown error'));
                }
            },
            error: function() {
                alert('Connection error. Please try again.');
            },
            complete: function() {
                $btn.prop('disabled', false).text(oldText);
            }
        });
    });

    // Avatar Preview
    $('#ap-avatar-input').on('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#ap-avatar-preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
