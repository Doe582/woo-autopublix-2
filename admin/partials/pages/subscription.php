<?php
/**
 * Subscription Page Template
 */

$sub_manager = new Woo_Autopublix_Subscription_Manager();
$current_plan = $sub_manager->get_user_subscription(get_current_user_id());
$plans = $sub_manager->get_available_plans();
?>

<div class="ap-subscription">
    <div class="ap-page-header">
        <div class="ap-title-stack">
            <h2 class="ap-page-title">Subscription</h2>
            <p class="ap-page-subtitle">Premium features for serious social media automation.</p>
        </div>
    </div>

    <!-- Active Subscription Glass Card -->
    <div class="ap-card" style="background: var(--ap-primary-light); border: 1px solid var(--ap-primary);">
        <div class="ap-card-content" style="padding: 3rem; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span class="ap-badge ap-badge-primary" style="background: var(--ap-primary); color: #fff; padding: 0.4rem 1rem; border-radius: 999px; font-weight: 700; font-size: 0.75rem; letter-spacing: 0.05em;"><?php echo strtoupper($current_plan['plan_name']); ?> PLAN</span>
                <h3 style="color: var(--ap-text-main); font-size: 2.5rem; margin: 1.5rem 0 0.5rem 0;">$<?php echo $current_plan['amount']; ?><span style="font-size: 1rem; color: var(--ap-text-muted); font-weight: 400;">/month</span></h3>
                <p style="color: var(--ap-text-muted); margin: 0;">Next renewal: <b style="color: var(--ap-text-main);"><?php echo $current_plan['expiry_date']; ?></b></p>
            </div>
            
            <div style="width: 300px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="font-size: 0.8125rem; font-weight: 600; color: var(--ap-text-main);">Monthly Usage</span>
                    <span style="font-size: 0.8125rem; color: var(--ap-text-muted);">45%</span>
                </div>
                <div style="height: 10px; background: #fff; border-radius: 20px; border: 1px solid var(--ap-border); overflow: hidden;">
                    <div style="width: 45%; height: 100%; background: linear-gradient(to right, var(--ap-primary), var(--ap-accent)); border-radius: 20px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing Grid -->
    <h3 style="color: var(--ap-text-main); font-size: 1.5rem; font-weight: 700; margin: 4rem 0 2rem 0; text-align: center;">Choose Your Power</h3>
    <div class="ap-grid ap-grid-4" style="gap: 2rem;">
        <?php foreach($plans as $plan): 
            $is_current = ($plan['name'] === ucfirst($current_plan['plan_name']));
        ?>
            <div class="ap-card ap-pricing-card <?php echo $plan['id'] === 'pro' ? 'featured' : ''; ?>" style="position: relative; border-color: <?php echo $plan['id'] === 'pro' ? 'var(--ap-primary)' : 'var(--ap-border)'; ?>;">
                <?php if($plan['id'] === 'pro'): ?>
                    <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--ap-primary); color: #fff; font-size: 0.625rem; font-weight: 900; padding: 0.3rem 0.8rem; border-radius: 20px; letter-spacing: 0.1em;">MOST POPULAR</div>
                <?php endif; ?>
                <div class="ap-card-content" style="padding: 2.5rem; text-align: center;">
                    <h4 style="color: var(--ap-text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;"><?php echo $plan['name']; ?></h4>
                    <div style="font-size: 2.5rem; font-weight: 800; color: var(--ap-text-main); margin-bottom: 2rem;">$<?php echo $plan['price']; ?><span style="font-size: 1rem; color: var(--ap-text-muted); font-weight: 400;">/mo</span></div>
                    
                    <ul style="list-style: none; padding: 0; margin: 0 0 2.5rem 0; text-align: left; font-size: 0.875rem; color: var(--ap-text-main);">
                        <?php foreach($plan['features'] as $f): ?>
                            <li style="margin-bottom: 0.8rem; display: flex; gap: 0.5rem; align-items: flex-start;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>
                                <span><?php echo $f; ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <button class="ap-btn <?php echo $plan['id'] === 'pro' ? 'ap-btn-primary' : 'ap-btn-secondary'; ?>" style="width: 100%; justify-content: center; height: 50px; background: <?php echo $is_current ? 'rgba(255,255,255,0.05)' : ''; ?>; cursor: <?php echo $is_current ? 'default' : 'pointer'; ?>;">
                        <?php echo $is_current ? 'Current Plan' : 'Select Plan'; ?>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
