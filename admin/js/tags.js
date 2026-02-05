/**
 * Tags Page Dynamic Functionality
 */
(function ($) {
    'use strict';

    let currentTags = [];
    let filteredTags = [];

    // Initialize on page load
    $(document).ready(function () {
        if ($('#ap-add-tag-form').length) {
            initTagsPage();
        }
    });

    function initTagsPage() {
        loadTags();
        bindEvents();
    }

    function bindEvents() {
        // Form submission
        $('#ap-add-tag-form').on('submit', handleCreateTag);

        // Search/filter
        $('.ap-header-search input').on('input', handleSearch);

        // Auto-generate slug from name
        $('input[name="name"]').on('input', function () {
            const name = $(this).val();
            const slug = generateSlug(name);
            $('input[name="slug"]').val(slug);
        });

        // Delete tag (delegated event)
        $(document).on('click', '.ap-icon-btn-delete', handleDeleteTag);

        // Edit tag (delegated event)
        $(document).on('click', '.ap-icon-btn', handleEditTag);
    }

    function loadTags(search = '') {
        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'GET',
            data: {
                action: 'get_tags',
                nonce: wooAutopublix.nonce,
                search: search
            },
            success: function (response) {
                if (response.success) {
                    currentTags = response.data.tags || [];
                    filteredTags = currentTags;
                    renderTags();
                }
            },
            error: function () {
                showNotification('Failed to load tags', 'error');
            }
        });
    }

    function renderTags() {
        const tbody = $('#ap-tags-list');
        tbody.empty();

        if (filteredTags.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem; color: var(--ap-text-muted);">
                        No results.
                    </td>
                </tr>
            `);
            $('.ap-table-info').text('Showing 0 of 0 rows');
            return;
        }

        filteredTags.forEach((tag, index) => {
            const row = `
                <tr style="border-bottom: 1px solid var(--ap-border);">
                    <td style="padding: 1rem 1.5rem; font-size: 0.875rem; color: var(--ap-text-secondary);">${index + 1}</td>
                    <td style="padding: 1rem 1.5rem; font-size: 0.875rem; font-weight: 500; color: var(--ap-text-main);">${escapeHtml(tag.name)}</td>
                    <td style="padding: 1rem 1.5rem; font-size: 0.875rem; color: var(--ap-text-secondary);">${escapeHtml(tag.slug)}</td>
                    <td style="padding: 1rem 1.5rem;">
                        <div class="ap-table-actions" style="display: flex; justify-content: center; gap: 0.5rem;">
                            <button class="ap-icon-btn" data-id="${tag.id}" style="background: transparent; border: none; padding: 0.375rem; cursor: pointer; color: var(--ap-text-main); display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: all 0.2s;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </button>
                            <button class="ap-icon-btn-delete" data-id="${tag.id}" style="background: transparent; border: none; padding: 0.375rem; cursor: pointer; color: var(--ap-text-main); display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: all 0.2s;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        $('.ap-table-info').text(`Showing ${filteredTags.length} of ${currentTags.length} rows`);
    }

    function handleCreateTag(e) {
        e.preventDefault();

        const formData = {
            action: 'create_tag',
            nonce: wooAutopublix.nonce,
            name: $('input[name="name"]').val(),
            slug: $('input[name="slug"]').val(),
            description: $('textarea[name="description"]').val()
        };

        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'POST',
            data: formData,
            success: function (response) {
                if (response.success) {
                    showNotification('Tag created successfully', 'success');
                    $('#ap-add-tag-form')[0].reset();
                    loadTags();
                } else {
                    showNotification(response.data.message || 'Failed to create tag', 'error');
                }
            },
            error: function () {
                showNotification('Failed to create tag', 'error');
            }
        });
    }

    function handleDeleteTag(e) {
        e.preventDefault();
        const tagId = $(this).data('id');

        if (!confirm('Are you sure you want to delete this tag?')) {
            return;
        }

        $.ajax({
            url: wooAutopublix.ajax_url,
            type: 'POST',
            data: {
                action: 'delete_tag',
                nonce: wooAutopublix.nonce,
                id: tagId
            },
            success: function (response) {
                if (response.success) {
                    showNotification('Tag deleted successfully', 'success');
                    loadTags();
                } else {
                    showNotification(response.data.message || 'Failed to delete tag', 'error');
                }
            },
            error: function () {
                showNotification('Failed to delete tag', 'error');
            }
        });
    }

    function handleEditTag(e) {
        e.preventDefault();
        const tagId = $(this).data('id');
        const tag = currentTags.find(t => t.id == tagId);

        if (!tag) return;

        // Populate form with tag data
        $('input[name="name"]').val(tag.name);
        $('input[name="slug"]').val(tag.slug);
        $('textarea[name="description"]').val(tag.description || '');

        // Change form to update mode
        $('#ap-add-tag-form').data('edit-id', tagId);
        $('#ap-add-tag-form button[type="submit"]').html(`
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Update Tag
        `);

        // Scroll to form
        $('html, body').animate({
            scrollTop: $('#ap-add-tag-form').offset().top - 100
        }, 500);
    }

    function handleSearch(e) {
        const query = $(this).val().toLowerCase();

        if (!query) {
            filteredTags = currentTags;
        } else {
            filteredTags = currentTags.filter(tag =>
                tag.name.toLowerCase().includes(query) ||
                tag.slug.toLowerCase().includes(query)
            );
        }

        renderTags();
    }

    function generateSlug(name) {
        return name
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function showNotification(message, type) {
        // Simple notification - you can replace with iziToast if available
        const color = type === 'success' ? '#10b981' : '#ef4444';
        const notification = $(`
            <div style="position: fixed; top: 20px; right: 20px; background: ${color}; color: white; padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 9999; animation: slideIn 0.3s ease;">
                ${message}
            </div>
        `);

        $('body').append(notification);

        setTimeout(() => {
            notification.fadeOut(300, function () {
                $(this).remove();
            });
        }, 3000);
    }

})(jQuery);

// Add slide-in animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style);
