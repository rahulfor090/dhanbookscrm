<?php
defined('BASEPATH') or exit('No direct script access allowed');

$templates       = get_invoice_templates();
$selectedSlug    = resolve_invoice_template($selected_template ?? (isset($invoice) ? ($invoice->invoice_template ?? null) : null));
$selectedMeta    = $templates[$selectedSlug];
$widgetMode      = $mode ?? 'form'; // 'form' | 'toolbar'
$invoiceIdAttr   = isset($invoice) && !empty($invoice->id) ? (int) $invoice->id : 0;
$canEditTemplate = isset($can_edit) ? (bool) $can_edit : true;
$cssVersion      = @filemtime(FCPATH . 'assets/css/invoice-templates.css') ?: '1.0';
?>
<link rel="stylesheet" href="<?= e(base_url('assets/css/invoice-templates.css')) . '?v=' . $cssVersion; ?>" />

<?php if ($widgetMode === 'form') { ?>
<div class="db-tpl-toolbar" data-db-tpl-widget data-mode="form" data-invoice-id="<?= $invoiceIdAttr; ?>">
    <input type="hidden" name="invoice_template" id="invoice_template" value="<?= e($selectedSlug); ?>" />

    <div class="db-tpl-toolbar-info">
        <span class="db-tpl-toolbar-icon"><i class="fa-solid fa-file-invoice"></i></span>
        <div>
            <div class="db-tpl-toolbar-title">Invoice Template Design</div>
            <div class="db-tpl-toolbar-sub">Choose from 8 A4 &amp; A5 layouts and preview with your live invoice data</div>
        </div>
    </div>

    <div class="db-tpl-toolbar-actions">
        <div class="dropdown db-tpl-dropdown">
            <button type="button"
                id="db-template-dropdown-btn"
                class="btn db-tpl-dropdown-btn dropdown-toggle"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">
                <i class="fa-solid fa-palette"></i>
                <span>Select Invoice Template:</span>
                <strong class="db-tpl-current-name"><?= e($selectedMeta['name']); ?></strong>
                <span class="db-tpl-paper-pill <?= $selectedMeta['paper_size'] === 'A5' ? 'is-a5' : ''; ?> db-tpl-current-paper"><?= e($selectedMeta['paper_size']); ?></span>
                <span class="caret"></span>
            </button>

            <div class="dropdown-menu dropdown-menu-right db-tpl-dropdown-menu" aria-labelledby="db-template-dropdown-btn">
                <div class="db-tpl-menu-header">
                    <h5><i class="fa-solid fa-layer-group tw-mr-1"></i> Select Invoice Template</h5>
                    <span>8 responsive A4 &amp; A5 templates</span>
                </div>
                <div class="db-tpl-grid">
                    <?php foreach ($templates as $slug => $tplItem) {
                        $isSel = ($slug === $selectedSlug); ?>
                    <div class="db-tpl-card<?= $isSel ? ' is-selected' : ''; ?>"
                        data-template="<?= e($slug); ?>"
                        data-name="<?= e($tplItem['name']); ?>"
                        data-paper="<?= e($tplItem['paper_size']); ?>">
                        <span class="db-tpl-card-badge"><i class="fa-solid fa-check"></i> Active</span>
                        <div class="db-tpl-thumb-wrap">
                            <img src="<?= e($tplItem['thumbnail_url']); ?>" alt="<?= e($tplItem['name']); ?>" loading="lazy" />
                        </div>
                        <div class="db-tpl-card-title">
                            <span class="db-tpl-card-name" title="<?= e($tplItem['name']); ?>"><?= e($tplItem['name']); ?></span>
                            <span class="db-tpl-paper-pill <?= $tplItem['paper_size'] === 'A5' ? 'is-a5' : ''; ?>"><?= e($tplItem['paper_size']); ?></span>
                        </div>
                        <div class="db-tpl-card-actions">
                            <button type="button" class="btn btn-default btn-xs db-tpl-btn-preview" data-template="<?= e($slug); ?>">
                                <i class="fa-regular fa-eye"></i> Preview
                            </button>
                            <button type="button" class="btn btn-primary btn-xs db-tpl-btn-select" data-template="<?= e($slug); ?>">
                                <?= $isSel ? 'Selected' : 'Select'; ?>
                            </button>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <button type="button" class="btn db-tpl-preview-trigger-btn db-tpl-open-current-preview">
            <i class="fa-regular fa-eye"></i> Preview
        </button>
    </div>
</div>
<?php } else { ?>
<div class="btn-group db-tpl-dropdown" data-db-tpl-widget data-mode="toolbar" data-invoice-id="<?= $invoiceIdAttr; ?>" data-can-edit="<?= $canEditTemplate ? '1' : '0'; ?>">
    <input type="hidden" class="db-tpl-toolbar-selected-input" value="<?= e($selectedSlug); ?>" />
    <button type="button"
        class="btn btn-default dropdown-toggle"
        data-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false"
        title="Select Invoice Template">
        <i class="fa-solid fa-palette"></i>
        <span class="hidden-xs">Template: <strong class="db-tpl-current-name"><?= e($selectedMeta['name']); ?></strong></span>
        <span class="db-tpl-paper-pill <?= $selectedMeta['paper_size'] === 'A5' ? 'is-a5' : ''; ?> db-tpl-current-paper"><?= e($selectedMeta['paper_size']); ?></span>
        <span class="caret"></span>
    </button>

    <div class="dropdown-menu dropdown-menu-right db-tpl-dropdown-menu">
        <div class="db-tpl-menu-header">
            <h5><i class="fa-solid fa-layer-group tw-mr-1"></i> Select Invoice Template</h5>
            <span><?= $canEditTemplate ? 'Click Select to apply or Preview to inspect' : 'Click Preview to view, print, or download'; ?></span>
        </div>
        <div class="db-tpl-grid">
            <?php foreach ($templates as $slug => $tplItem) {
                $isSel = ($slug === $selectedSlug); ?>
            <div class="db-tpl-card<?= $isSel ? ' is-selected' : ''; ?>"
                data-template="<?= e($slug); ?>"
                data-name="<?= e($tplItem['name']); ?>"
                data-paper="<?= e($tplItem['paper_size']); ?>">
                <span class="db-tpl-card-badge"><i class="fa-solid fa-check"></i> Active</span>
                <div class="db-tpl-thumb-wrap">
                    <img src="<?= e($tplItem['thumbnail_url']); ?>" alt="<?= e($tplItem['name']); ?>" loading="lazy" />
                </div>
                <div class="db-tpl-card-title">
                    <span class="db-tpl-card-name"><?= e($tplItem['name']); ?></span>
                    <span class="db-tpl-paper-pill <?= $tplItem['paper_size'] === 'A5' ? 'is-a5' : ''; ?>"><?= e($tplItem['paper_size']); ?></span>
                </div>
                <div class="db-tpl-card-actions">
                    <button type="button" class="btn btn-default btn-xs db-tpl-btn-preview" data-template="<?= e($slug); ?>">
                        <i class="fa-regular fa-eye"></i> Preview
                    </button>
                    <button type="button" class="btn btn-primary btn-xs db-tpl-btn-select" data-template="<?= e($slug); ?>">
                        <?= $isSel ? 'Selected' : 'Select'; ?>
                    </button>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php } ?>
