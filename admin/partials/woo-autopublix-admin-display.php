<?php
/**
 * Main View Wrapper
 * 
 * This file is responsible for creating the full-screen layout 
 * (sidebar + main content) and loading the correct partial based on routing.
 */

// Hide default WP Admin UI (Sidebar/Toolbar) for Full Screen Experience
// This mimics the React "Full Screen" mode in the native plugin.
?>
<!-- Google Fonts Restoration -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* Bulletproof Layout Fallback */
    div#wpcontent, #wpfooter { margin-left: 0 !important; }
    #adminmenumain, #wpadminbar, #wpfooter { display: none !important; }
    html.wp-toolbar { padding-top: 0 !important; }
    #wpbody-content { padding-bottom: 0 !important; }
    .wrap { margin: 0 !important; padding: 0 !important; max-width: 100% !important; }
    
    .woo-autopublix-wrapper {
        display: flex !important;
        flex-direction: row !important;
        width: 100% !important;
        height: 100vh !important;
        background: #f8fafc !important; /* Base Slate-50 */
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        z-index: 99999 !important;
    }
</style>

<div class="woo-autopublix-wrapper" id="ap-app-root">
    
    <!-- Sidebar -->
    <?php include_once plugin_dir_path( __FILE__ ) . 'layout/sidebar.php'; ?>

    <!-- Main Content Area -->
    <div class="ap-main-content">
        
        <!-- Top Header -->
        <?php include_once plugin_dir_path( __FILE__ ) . 'layout/header.php'; ?>

        <!-- Page Content -->
        <main class="ap-page-container">
            <?php
            switch ($subpage) {
                case 'posts':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/post-list.php';
                    break;
                case 'create-post':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/create-post.php';
                    break;
                case 'tags':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/tags.php';
                    break;
                case 'automation':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/automation.php';
                    break;
                case 'analytics':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/analytics.php';
                    break;
                case 'settings':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/settings.php';
                    break;
                case 'subscription':
                    include_once plugin_dir_path( __FILE__ ) . 'pages/subscription.php';
                    break;
                case 'dashboard':
                default:
                    include_once plugin_dir_path( __FILE__ ) . 'pages/dashboard.php';
                    break;
            }
            ?>
        </main>
    </div>

</div>
