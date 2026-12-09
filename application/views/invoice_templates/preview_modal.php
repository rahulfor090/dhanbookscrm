<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (defined('DB_INVOICE_PREVIEW_MODAL_INCLUDED')) {
    return;
}
define('DB_INVOICE_PREVIEW_MODAL_INCLUDED', true);

$templates = get_invoice_templates();
$jsVersion = @filemtime(FCPATH . 'assets/js/invoice-templates.js') ?: '1.0';
?>
<div class="modal fade" id="db-invoice-preview-modal" tabindex="-1" role="dialog" aria-labelledby="dbInvoicePreviewLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="dbInvoicePreviewLabel" style="color:#ffffff !important;display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <i class="fa-regular fa-file-lines"></i>
                    <span>Invoice Template Preview:</span>
                    <strong id="db-preview-modal-tpl-name">Simple</strong>
                    <span id="db-preview-modal-paper-badge" class="db-tpl-paper-pill">A4 Portrait</span>
                </h4>
            </div>

            <div class="db-preview-toolbar">
                <div class="db-preview-switcher" id="db-preview-modal-switcher">
                    <?php foreach ($templates as $slug => $tplItem) { ?>
                    <button type="button"
                        class="db-preview-pill"
                        data-template="<?= e($slug); ?>"
                        data-name="<?= e($tplItem['name']); ?>"
                        data-paper="<?= e($tplItem['paper_label']); ?>">
                        <?= e($tplItem['name']); ?>
                    </button>
                    <?php } ?>
                </div>

                <div class="db-preview-actions">
                    <button type="button" class="btn btn-success btn-sm" id="db-preview-use-btn">
                        <i class="fa-solid fa-check"></i> Use This Template
                    </button>
                    <button type="button" class="btn btn-default btn-sm" id="db-preview-print-btn">
                        <i class="fa-solid fa-print"></i> Print
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" id="db-preview-pdf-btn">
                        <i class="fa-regular fa-file-pdf"></i> Download PDF
                    </button>
                </div>
            </div>

            <div class="db-preview-stage" id="db-preview-modal-stage">
                <div class="db-preview-loader">
                    <i class="fa-solid fa-spinner fa-spin fa-2x tw-mb-2"></i>
                    <span>Rendering invoice preview...</span>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?= _l('close'); ?></button>
            </div>
        </div>
    </div>
</div>

<form id="db-invoice-preview-pdf-form" method="post" action="<?= admin_url('invoices/preview_pdf'); ?>" target="_blank" style="display:none;"></form>
<script src="<?= e(base_url('assets/js/invoice-templates.js')) . '?v=' . $jsVersion; ?>"></script>
