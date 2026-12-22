<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12 tw-mb-4 tw-flex tw-items-center tw-justify-between tw-flex-wrap tw-gap-2">
                <h4 class="tw-my-0 tw-font-bold tw-text-xl">Dhan Books — Blog Posts</h4>
                <div>
                    <a href="<?= admin_url('website_content/blog'); ?>" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i> New Blog Post
                    </a>
                    <?php if (is_admin()) { ?>
                    <a href="<?= admin_url('website_content/blogger_account'); ?>" class="btn btn-info mleft5">
                        <i class="fa-solid fa-user-pen tw-mr-1"></i> Blogger Login Account
                    </a>
                    <?php } ?>
                    <a href="<?= site_url('resources/blog'); ?>" target="_blank" class="btn btn-default mleft5">
                        <i class="fa-solid fa-arrow-up-right-from-square tw-mr-1"></i> View Public Blog
                    </a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Author</th>
                                        <th>Published</th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($blogs)) { ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No blog posts found. Create your first post above.</td>
                                    </tr>
                                    <?php } else { foreach ($blogs as $b) { ?>
                                    <tr>
                                        <td>
                                            <strong><?= e($b['title']); ?></strong><br>
                                            <small class="text-muted">/resources/blog/<?= e($b['slug']); ?></small>
                                        </td>
                                        <td><span class="label label-info"><?= e($b['category']); ?></span></td>
                                        <td><?= e($b['author_name']); ?></td>
                                        <td><?= date('M d, Y', strtotime($b['published_at'])); ?></td>
                                        <td>
                                            <?php if ($b['status'] == 1) { ?>
                                            <span class="label label-success">Published</span>
                                            <?php } else { ?>
                                            <span class="label label-default">Draft</span>
                                            <?php } ?>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= site_url('resources/blog/' . $b['slug']); ?>" target="_blank" class="btn btn-default btn-xs" title="Preview"><i class="fa fa-eye"></i></a>
                                            <a href="<?= admin_url('website_content/blog/' . $b['id']); ?>" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pen"></i></a>
                                            <a href="<?= admin_url('website_content/delete_blog/' . $b['id']); ?>" class="btn btn-danger btn-xs _delete" title="Delete"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
