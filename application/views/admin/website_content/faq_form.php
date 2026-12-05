<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <h4 class="tw-font-bold tw-text-xl tw-mb-4"><?= e($title); ?></h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <?= form_open(admin_url('website_content/faq/' . ($faq['id'] ?? ''))); ?>
                        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                        <div class="row">
                            <div class="col-md-8">
                                <?= render_input('category', 'Category *', $faq['category'] ?? 'Getting Started'); ?>
                            </div>
                            <div class="col-md-4">
                                <?= render_input('sort_order', 'Sort Order', $faq['sort_order'] ?? '0', 'number'); ?>
                            </div>
                        </div>
                        <?= render_input('question', 'Question *', $faq['question'] ?? ''); ?>
                        <div class="form-group">
                            <label for="answer" class="control-label">Answer *</label>
                            <textarea name="answer" id="answer" rows="5" class="form-control" required><?= e($faq['answer'] ?? ''); ?></textarea>
                        </div>
                        <div class="checkbox checkbox-primary">
                            <input type="checkbox" name="status" id="status" value="1" <?= !isset($faq) || $faq['status'] == 1 ? 'checked' : ''; ?>>
                            <label for="status">Published on Website</label>
                        </div>
                        <hr>
                        <div class="text-right">
                            <a href="<?= admin_url('website_content/faqs'); ?>" class="btn btn-default">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save FAQ</button>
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
