<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12 tw-mb-4 tw-flex tw-items-center tw-justify-between tw-flex-wrap tw-gap-2">
                <h4 class="tw-my-0 tw-font-bold tw-text-xl">Dhan Books — FAQs</h4>
                <div>
                    <a href="<?= admin_url('website_content/faq'); ?>" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i> New FAQ
                    </a>
                    <a href="<?= site_url('resources/faqs'); ?>" target="_blank" class="btn btn-default mleft5">
                        <i class="fa-solid fa-arrow-up-right-from-square tw-mr-1"></i> View Public FAQs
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
                                        <th>Order</th>
                                        <th>Category</th>
                                        <th>Question</th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($faqs)) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No FAQs found.</td>
                                    </tr>
                                    <?php } else { foreach ($faqs as $f) { ?>
                                    <tr>
                                        <td><?= (int)$f['sort_order']; ?></td>
                                        <td><span class="label label-info"><?= e($f['category']); ?></span></td>
                                        <td><strong><?= e($f['question']); ?></strong></td>
                                        <td>
                                            <?php if ($f['status'] == 1) { ?>
                                            <span class="label label-success">Published</span>
                                            <?php } else { ?>
                                            <span class="label label-default">Hidden</span>
                                            <?php } ?>
                                        </td>
                                        <td class="text-right">
                                            <a href="<?= admin_url('website_content/faq/' . $f['id']); ?>" class="btn btn-default btn-xs"><i class="fa fa-pen"></i></a>
                                            <a href="<?= admin_url('website_content/delete_faq/' . $f['id']); ?>" class="btn btn-danger btn-xs _delete"><i class="fa fa-trash"></i></a>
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
