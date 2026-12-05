<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-10 col-md-offset-1">
                <h4 class="tw-font-bold tw-text-xl tw-mb-4"><?= e($title); ?></h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <?= form_open_multipart(admin_url('website_content/blog/' . ($blog['id'] ?? ''))); ?>
                        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                        <div class="row">
                            <div class="col-md-8">
                                <?= render_input('title', 'Title *', $blog['title'] ?? ''); ?>
                            </div>
                            <div class="col-md-4">
                                <?= render_input('category', 'Category *', $blog['category'] ?? 'Invoicing & Billing'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <?= render_input('author_name', 'Author Name', $blog['author_name'] ?? 'Dhan Books Editorial'); ?>
                            </div>
                            <div class="col-md-4">
                                <?= render_input('read_time', 'Read Time', $blog['read_time'] ?? '4 min read'); ?>
                            </div>
                            <div class="col-md-4">
                                <?= render_input('published_at', 'Publish Date (YYYY-MM-DD)', isset($blog['published_at']) ? date('Y-m-d', strtotime($blog['published_at'])) : date('Y-m-d'), 'date'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="excerpt" class="control-label">Short Excerpt</label>
                            <textarea name="excerpt" id="excerpt" rows="2" class="form-control"><?= e($blog['excerpt'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="content" class="control-label">Article Content (HTML)</label>
                            <textarea name="content" id="content" rows="10" class="form-control tinymce"><?= e($blog['content'] ?? ''); ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cover_image" class="control-label">Upload Cover Image</label>
                                    <input type="file" name="cover_image" id="cover_image" class="form-control" accept="image/*">
                                    <?php if (!empty($blog['image'])) { ?>
                                    <p class="help-block">Current: <code><?= e($blog['image']); ?></code></p>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <?= render_input('image', 'Or Image Path / URL', $blog['image'] ?? ''); ?>
                            </div>
                        </div>
                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="status" id="status" value="1" <?= !isset($blog) || $blog['status'] == 1 ? 'checked' : ''; ?>>
                            <label for="status">Published on Website</label>
                        </div>
                        <hr>
                        <div class="text-right">
                            <a href="<?= admin_url('website_content/blogs'); ?>" class="btn btn-default">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Blog Post</button>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
