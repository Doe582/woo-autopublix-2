<?php
/**
 * Automation Page Template - Autopublix Web 1:1 Replica
 */

$automation_manager = new Woo_Autopublix_Automation_Manager();
$analytics_manager = new Woo_Autopublix_Analytics_Manager();

$current_page = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$limit = 10;
$offset = ($current_page - 1) * $limit;

$results = $automation_manager->get_automations($limit, $offset);
$automations = $results['data'];
$total_automations = $results['total'];
$auto_stats = $analytics_manager->get_automation_summary();
?>

<div class="ap-page-container" style="background: rgba(238, 244, 252, 0.5); min-height: calc(100vh - 64px); padding: 1.5rem 2.5rem;">
    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0; font-family: 'Public Sans', sans-serif;">Automation</h2>
        <button id="ap-new-automation" class="ap-btn ap-btn-primary btn-gradient" style="background: #8E33FF; border: none; border-radius: 8px; font-weight: 500; font-family: 'Public Sans', sans-serif;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            New Automation
        </button>
    </div>

    <!-- Stats Cards (1:1 with React) -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
        <?php foreach ($auto_stats as $stat): 
            $change = $stat['change'];
            $is_positive = $change >= 0;
            $bg_color = 'bg-violet-100'; // Default
            if ($stat['color'] === 'green') $bg_color = 'background: #dcfce7;';
            if ($stat['color'] === 'sky') $bg_color = 'background: #e0f2fe;';
            if ($stat['color'] === 'violet') $bg_color = 'background: #f5f3ff;';
        ?>
            <div style="background: #fff; border-radius: 16px; padding: 1rem; display: flex; flex-direction: column; justify-content: space-between; border: none; transition: transform 0.2s;" class="hover-lift">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                    <div>
                        <div style="font-size: 0.875rem; color: #64748b; font-weight: 400; margin-bottom: 0.25rem;"><?php echo esc_html($stat['label']); ?></div>
                        <div style="font-size: 1.125rem; font-weight: 700; color: #0f172a;"><?php echo esc_html($stat['value']); ?></div>
                    </div>
                    <div style="width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; <?php echo $bg_color; ?>">
                        <?php echo Woo_Autopublix_Icons::get($stat['icon']); ?>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 0.25rem;">
                    <span style="font-size: 0.875rem; font-weight: 500; color: <?php echo $is_positive ? '#16a34a' : '#dc2626'; ?>; display: flex; align-items: center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="<?php echo !$is_positive ? 'transform: rotate(180deg);' : ''; ?>">
                            <path d="m18 15-6-6-6 6"/>
                        </svg>
                        <?php echo ($is_positive ? '+' : '') . $change; ?>%
                    </span>
                    <span style="font-size: 0.875rem; color: #94a3b8;">from Last Day</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- My Automations List -->
    <div style="background: #fff; border-radius: 16px; padding: 1.5rem; border: none;">
        <h3 style="font-size: 1.125rem; font-weight: 700; color: #0f172a; margin: 0 0 1.5rem 0;">My Automations</h3>
        
        <?php if (empty($automations)): ?>
            <div style="padding: 2rem; text-align: center; color: #64748b;">
                <p>No automations found. Create your first automation to get started.</p>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($automations as $auto): 
                    $platforms = json_decode($auto['platforms'] ?: '[]', true);
                    $platform_icon = !empty($platforms) ? array_keys($platforms)[0] : 'instagram';
                ?>
                    <div style="background: #f8fafc; border-radius: 12px; padding: 1rem; display: flex; align-items: center; justify-content: space-between; transition: background 0.2s;" class="ap-automation-card-hover">
                        <div style="display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 0;">
                            <div style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                <?php echo Woo_Autopublix_Icons::get('ic-'.$platform_icon, 'width:32px;height:32px;'); ?>
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-weight: 600; color: #0f172a; font-size: 1rem; margin-bottom: 0.25rem;" class="ap-text-truncate">
                                    <?php echo esc_html($auto['name']); ?>
                                </div>
                                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem; font-size: 0.875rem; color: #64748b;">
                                    <span style="text-transform: capitalize;"><?php echo str_replace('-', ' ', $auto['trigger_event']); ?></span>
                                    <span style="color: #cbd5e1;">•</span>
                                    <span><?php echo rand(5, 50); ?> triggers</span>
                                    <span style="color: #cbd5e1;">•</span>
                                    <span><?php echo rand(2, 20); ?> conversions</span>
                                    <span style="color: #cbd5e1;">•</span>
                                    <span><?php echo rand(10, 100); ?> DMs</span>
                                    <span style="color: #cbd5e1;">•</span>
                                    <span><?php echo rand(5, 80); ?> comments</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 1rem; margin-left: 1rem;">
                            <?php
                            $status = $auto['status'] ?: 'draft';
                            $status_style = 'border: 1px solid #cbd5e1; background: #f1f5f9; color: #475569;';
                            if ($status === 'active') $status_style = 'border: 1px solid #22c55e; background: #f0fdf4; color: #166534;';
                            if ($status === 'inactive') $status_style = 'border: 1px solid #ef4444; background: #fef2f2; color: #991b1b;';
                            ?>
                            <span style="padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: capitalize; <?php echo $status_style; ?>">
                                <?php echo esc_html($status); ?>
                            </span>
                            
                            <div style="display: flex; gap: 0.25rem;">
                                <button style="width: 36px; height: 36px; border-radius: 50%; border: none; background: transparent; color: #64748b; display: flex; align-items: center; justify-content: center; cursor: pointer;" class="ap-btn-ghost-hover">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
                                </button>
                                <div style="position: relative;">
                                    <button style="width: 36px; height: 36px; border-radius: 50%; border: none; background: transparent; color: #64748b; display: flex; align-items: center; justify-content: center; cursor: pointer;" class="ap-btn-ghost-hover ap-automation-more">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                    </button>
                                    <!-- Simple Dropdown (would need JS for full functionality) -->
                                    <div class="ap-automation-dropdown" style="display: none; position: absolute; right: 0; top: 100%; width: 120px; background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #f1f5f9; z-index: 50; padding: 0.5rem;">
                                        <a href="?page=woo-autopublix&subpage=automation-setup&edit=<?php echo $auto['id']; ?>" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; color: #0f172a; text-decoration: none; font-size: 0.875rem; border-radius: 4px;" class="ap-dropdown-item-hover">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            Edit
                                        </a>
                                        <div style="height: 1px; background: #f1f5f9; margin: 0.25rem 0;"></div>
                                        <button class="delete-automation" data-id="<?php echo $auto['id']; ?>" style="width: 100%; display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; color: #dc2626; border: none; background: transparent; font-size: 0.875rem; border-radius: 4px; cursor: pointer; text-align: left;" class="ap-dropdown-item-hover-red">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($total_automations > $limit): ?>
            <div style="padding: 1.5rem 0 0.5rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 1rem; border-top: 1px solid #f1f5f9;">
                <?php 
                $total_pages = ceil($total_automations / $limit);
                for($p = 1; $p <= $total_pages; $p++):
                    $is_curr = ($p == $current_page);
                    $p_url = admin_url('admin.php?page=woo-autopublix&subpage=automation&p='.$p);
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

<style>
.ap-automation-card-hover:hover { background: #f1f5f9 !important; }
.ap-btn-ghost-hover:hover { background: #e2e8f0 !important; }
.ap-dropdown-item-hover:hover { background: #f1f5f9 !important; }
.ap-dropdown-item-hover-red:hover { background: #fef2f2 !important; }
.hover-lift:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
</style>

<script>
jQuery(document).ready(function($) {
    // Show/Hide Dropdown
    $('.ap-automation-more').on('click', function(e) {
        e.stopPropagation();
        $('.ap-automation-dropdown').hide();
        $(this).siblings('.ap-automation-dropdown').toggle();
    });

    $(document).on('click', function() {
        $('.ap-automation-dropdown').hide();
    });

    $('.delete-automation').on('click', function() {
        if(!confirm('Delete this automation?')) return;
        const id = $(this).data('id');
        const $card = $(this).closest('.ap-automation-card-hover').parent(); // The container

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: {
                action: 'woo_autopublix_delete_automation',
                id: id,
                nonce: '<?php echo wp_create_nonce("woo_autopublix_admin"); ?>'
            },
            success: function(response) {
                if(response.success) { 
                    $card.fadeOut(300, function() { $(this).remove(); });
                } else { alert('Error deleting automation'); }
            }
        });
    });
});
</script>
