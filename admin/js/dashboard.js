/**
 * Dashboard Dynamic Stats Loading
 */
(function ($) {
    'use strict';

    $(document).ready(function () {
        if ($('.ap-stat-card').length) {
            loadDashboardStats();
        }
    });

    function loadDashboardStats() {
        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'GET',
            data: {
                action: 'get_dashboard_stats',
                nonce: wooAutopublix.nonce
            },
            success: function (response) {
                if (response.success) {
                    updateStats(response.data);
                }
            },
            error: function () {
                console.error('Failed to load dashboard stats');
            }
        });
    }

    function updateStats(stats) {
        // Update stat values
        $('.ap-stat-card').each(function () {
            const card = $(this);

            if (card.hasClass('ap-stat-bg-purple')) {
                card.find('.ap-stat-value').text(stats.published_count || 0);
            } else if (card.hasClass('ap-stat-bg-amber')) {
                card.find('.ap-stat-value').text(stats.scheduled_count || 0);
            } else if (card.hasClass('ap-stat-bg-emerald')) {
                card.find('.ap-stat-value').text((stats.engagement_rate || 0) + '%');
            } else if (card.hasClass('ap-stat-bg-red')) {
                card.find('.ap-stat-value').text(stats.active_platforms || 0);
            }
        });
    }

})(jQuery);
