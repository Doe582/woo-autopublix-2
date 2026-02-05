<?php
/**
 * Tags Page - Autopublix Web 1:1 Replica
 */
?>
<div class="ap-page-container" style="min-height: calc(100vh - 64px);">
    <div class="ap-page-header" style="margin-bottom: 2rem;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--ap-text-main); margin: 0;">Tags</h2>
    </div>

    <div class="ap-tags-container" style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 1.5rem; align-items: start;">
        <!-- Left: Add New Tag Form -->
        <div class="ap-card" style="background: var(--ap-bg-card); border: 1px solid var(--ap-border); border-radius: 12px; padding: 1.5rem; box-shadow: var(--ap-shadow-sm);">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--ap-text-main); margin: 0 0 1.5rem 0;">Add New Tag</h3>
            
            <form id="ap-add-tag-form" class="ap-form">
                <div class="ap-form-group" style="margin-bottom: 1.25rem;">
                    <label class="ap-label" style="display: block; font-size: 0.875rem; font-weight: 500; color: var(--ap-text-main); margin-bottom: 0.5rem;">Name</label>
                    <input type="text" name="name" class="ap-input" placeholder="Enter Name" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem; background: var(--ap-bg-card); color: var(--ap-text-main); transition: all 0.2s;">
                    <p class="ap-help-text" style="font-size: 0.75rem; color: var(--ap-text-muted); margin-top: 0.375rem; line-height: 1.4;">The name is how it appears on your site.</p>
                </div>

                <div class="ap-form-group" style="margin-bottom: 1.25rem;">
                    <label class="ap-label" style="display: block; font-size: 0.875rem; font-weight: 500; color: var(--ap-text-main); margin-bottom: 0.5rem;">Slug</label>
                    <input type="text" name="slug" class="ap-input" placeholder="Enter Slug" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem; background: var(--ap-bg-card); color: var(--ap-text-main); transition: all 0.2s;">
                    <p class="ap-help-text" style="font-size: 0.75rem; color: var(--ap-text-muted); margin-top: 0.375rem; line-height: 1.4;">The slug is the URL-friendly version of the name. It is usually lowercase and contains only letters, numbers, and hyphens.</p>
                </div>

                <div class="ap-form-group" style="margin-bottom: 1.25rem;">
                    <label class="ap-label" style="display: block; font-size: 0.875rem; font-weight: 500; color: var(--ap-text-main); margin-bottom: 0.5rem;">Description</label>
                    <textarea name="description" class="ap-textarea" placeholder="Enter Description" rows="4" style="width: 100%; padding: 0.625rem 0.75rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem; background: var(--ap-bg-card); color: var(--ap-text-main); resize: vertical; font-family: inherit; transition: all 0.2s;"></textarea>
                    <p class="ap-help-text" style="font-size: 0.75rem; color: var(--ap-text-muted); margin-top: 0.375rem; line-height: 1.4;">The description is not prominent by default; however, some themes may show it.</p>
                </div>

                <div class="ap-form-actions" style="margin-top: 1.5rem;">
                    <button type="submit" class="ap-btn ap-btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        Add New Tag
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: All Tags Table -->
        <div class="ap-card" style="background: var(--ap-bg-card); border: 1px solid var(--ap-border); border-radius: 12px; overflow: hidden;">
            <div class="ap-card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid var(--ap-border);">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--ap-text-main); margin: 0;">All Tags</h3>
                <div class="ap-header-search">
                    <input type="text" placeholder="Filter name..." class="ap-input" style="width: 200px; padding: 0.5rem 0.75rem; border: 1px solid var(--ap-border); border-radius: 8px; font-size: 0.875rem; background: var(--ap-bg-card); color: var(--ap-text-main);">
                </div>
            </div>
            
            <div class="ap-card-content" style="padding: 0;">
                <table class="ap-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--ap-border); background: var(--ap-bg-overlay);">
                            <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: var(--ap-text-secondary); text-transform: uppercase; width: 60px;">SR</th>
                            <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: var(--ap-text-secondary); text-transform: uppercase;">Name</th>
                            <th style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 600; color: var(--ap-text-secondary); text-transform: uppercase;">Slug</th>
                            <th style="padding: 0.75rem 1.5rem; text-align: center; font-size: 0.75rem; font-weight: 600; color: var(--ap-text-secondary); text-transform: uppercase; width: 100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ap-tags-list">
                        <!-- Tags will be loaded dynamically via AJAX -->
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem; color: var(--ap-text-muted);">
                                Loading tags...
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="ap-table-footer" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.5rem; border-top: 1px solid var(--ap-border);">
                    <div class="ap-table-info" style="font-size: 0.875rem; color: var(--ap-text-secondary);">Showing 2 of 2 rows</div>
                    <div class="ap-pagination" style="display: flex; gap: 0.5rem;">
                        <button class="ap-btn ap-btn-outline" disabled style="padding: 0.5rem 1rem; font-size: 0.875rem; border-radius: 8px; opacity: 0.5; cursor: not-allowed;">Previous</button>
                        <button class="ap-btn ap-btn-outline" disabled style="padding: 0.5rem 1rem; font-size: 0.875rem; border-radius: 8px; opacity: 0.5; cursor: not-allowed;">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ap-input:focus,
.ap-textarea:focus {
    outline: none;
    border-color: var(--ap-accent);
    box-shadow: 0 0 0 3px rgba(142, 51, 255, 0.1);
}

.ap-icon-btn:hover {
    background: rgba(142, 51, 255, 0.1) !important;
    color: var(--ap-accent) !important;
}

.ap-icon-btn-delete:hover {
    background: rgba(239, 68, 68, 0.1) !important;
    color: #ef4444 !important;
}

.ap-table tr:hover {
    background: var(--ap-bg-overlay);
}
</style>
