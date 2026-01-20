jQuery(document).ready(function ($) {
    console.log('Woo Autopublix Admin Loaded');

    // Helper to send post data
    function sendPostData(status) {
        var $btn = status === 'published' ? $('#publish-btn') : $('#save-draft-btn');
        var originalText = $btn.text();
        $btn.text('Processing...').prop('disabled', true);

        var content = $('#post-content').val();
        var id = $('input[name="post_id"]').val();
        var platforms = [];
        $('input[name="platforms[]"]:checked').each(function () {
            platforms.push($(this).val());
        });

        // Simple validation
        if (platforms.length === 0) {
            alert('Please select at least one platform.');
            $btn.text(originalText).prop('disabled', false);
            return;
        }

        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'POST',
            data: {
                action: 'woo_autopublix_create_post',
                nonce: wooAutopublix.nonce,
                content: content,
                platforms: platforms,
                status: status, // 'draft' or 'published' or 'scheduled'
                id: id
            },
            success: function (response) {
                if (response.success) {
                    alert('Success: ' + response.data.message);
                    if (!id || id == 0) {
                        // Redirect to edit or list on create success
                        window.location.href = window.location.href.split('&')[0] + '&subpage=posts';
                    } else {
                        // Just reload or stay
                        window.location.reload();
                    }
                } else {
                    alert('Error: ' + response.data.message);
                }
            },
            error: function (xhr, status, error) {
                alert('Ajax Error: ' + error);
            },
            complete: function () {
                $btn.text(originalText).prop('disabled', false);
            }
        });
    }

    // Bind Buttons
    $('#save-draft-btn').on('click', function (e) {
        e.preventDefault();
        sendPostData('draft');
    });

    $('#publish-btn').on('click', function (e) {
        e.preventDefault();
        sendPostData('published');
    });

    // Delete Post Handler
    $(document).on('click', '.delete-post-btn', function (e) {
        e.preventDefault();
        if (!confirm('Are you sure you want to delete this post?')) return;

        var id = $(this).data('id');
        var $row = $(this).closest('tr');

        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'POST',
            data: {
                action: 'woo_autopublix_delete_post',
                nonce: wooAutopublix.nonce,
                id: id
            },
            success: function (response) {
                if (response.success) {
                    $row.fadeOut(300, function () { $(this).remove(); });
                } else {
                    alert('Error: ' + response.data.message);
                }
            }
        });
    });

    // Live Preview Logic (Simplified)
    $('#post-content').on('input', function () {
        var txt = $(this).val();
        // Update some preview element if it existed with a specific ID
        // For now, no direct ID on preview text in template, but easy to add.
    });

    // Mobile Menu Toggle
    $('#mobile-menu-toggle').on('click', function () {
        // Toggle logic
    });
});
