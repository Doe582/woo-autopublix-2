<?php
/**
 * Automation Page Template - Autopublix Web 1:1 Replica
 */

$automation_manager = new Woo_Autopublix_Automation_Manager();
$automations = $automation_manager->get_automations();
?>

<div class="ap-page-container">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--ap-text-main);">Automations</h2>
        </div>
        <button id="ap-new-automation" class="ap-btn ap-btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Create Workflow
        </button>
    </div>

    <!-- Active Workflows Grid -->
    <div class="ap-grid ap-grid-2">
        <?php if (empty($automations)): ?>
            <div class="ap-card" style="grid-column: span 2; padding: 4rem; text-align: center;">
                <div style="background: var(--ap-bg-overlay); width: 64px; height: 64px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--ap-primary)" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--ap-text-main); margin-bottom: 0.5rem;">No Active Workflows</h3>
                <p style="color: var(--ap-text-secondary); max-width: 420px; margin: 0 auto 2rem; font-size: 0.875rem;">Automate your posting schedule based on WooCommerce events or fixed times.</p>
                <button class="ap-btn ap-btn-primary">Start Your First Automation</button>
            </div>
        <?php else: ?>
            <?php foreach ($automations as $auto): ?>
                <div class="ap-card ap-card-no-padding">
                    <div style="padding: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                            <div style="background: var(--ap-bg-overlay); padding: 0.75rem; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--ap-primary)" stroke-width="2.5"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                            </div>
                            <label class="ap-premium-switch">
                                <input type="checkbox" <?php echo ($auto['status'] === 'active') ? 'checked' : ''; ?>>
                                <span class="ap-switch-slider"></span>
                            </label>
                        </div>
                        <h4 style="font-size: 1.125rem; font-weight: 700; color: var(--ap-text-main); margin: 0 0 0.5rem 0;"><?php echo esc_html($auto['name']); ?></h4>
                        <p style="font-size: 0.8125rem; color: var(--ap-text-secondary); margin-bottom: 1.5rem;">Trigger: <span style="font-weight: 600; color: var(--ap-primary);"><?php echo esc_html($auto['trigger_event']); ?></span></p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid var(--ap-border);">
                            <div style="display: flex; gap: 0.25rem;">
                                <?php 
                                $platforms = json_decode($auto['platforms'], true) ?: [];
                                foreach($platforms as $p) echo Woo_Autopublix_Icons::get('ic-'.$p, 'ap-icon-sm');
                                ?>
                            </div>
                            <button class="delete-automation" data-id="<?php echo $auto['id']; ?>" style="background: none; border: none; cursor: pointer; color: #ef4444; opacity: 0.7; transition: opacity 0.2s;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.ap-premium-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
.ap-premium-switch input { opacity: 0; width: 0; height: 0; }
.ap-switch-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #e2e8f0; transition: .3s; border-radius: 24px; }
.ap-switch-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background: #fff; transition: .3s; border-radius: 50%; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
input:checked + .ap-switch-slider { background: var(--ap-primary); }
input:checked + .ap-switch-slider:before { transform: translateX(20px); }
.delete-automation:hover { opacity: 1 !important; }
</style>

<script>
jQuery(document).ready(function($) {
    $('.delete-automation').on('click', function() {
        if(!confirm('Delete this automation?')) return;
        const id = $(this).data('id');
        const $card = $(this).closest('.ap-card');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'woo_autopublix_delete_automation',
                id: id,
                nonce: wooAutopublix.nonce
            },
            success: function(response) {
                if(response.success) { 
                    $card.css('transform', 'scale(0.95)').css('opacity', '0');
                    setTimeout(() => $card.remove(), 300);
                } else { alert('Error: ' + response.data.message); }
            }
        });
    });
});
</script>
