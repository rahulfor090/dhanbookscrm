<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?= form_open($this->uri->uri_string(), ['id' => 'invoice-form', 'class' => '_transaction_form invoice-form']); ?>
            <?php if (isset($invoice)) {
                echo form_hidden('isedit');
            } ?>
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-font-bold tw-text-lg tw-text-neutral-700 tw-flex tw-items-center tw-space-x-2">
                    <span>
                        <?= e(isset($invoice) ? format_invoice_number($invoice) : _l('create_new_invoice')); ?>
                    </span>
                    <?= isset($invoice) ? format_invoice_status($invoice->status) : ''; ?>
                </h4>
                <?php $this->load->view('admin/invoices/invoice_template'); ?>
            </div>
            <?= form_close(); ?>
            <?php $this->load->view('invoice_templates/preview_modal'); ?>
            <?php $this->load->view('admin/invoice_items/item'); ?>
            <?php $this->load->view('admin/invoices/billbook_party_modal'); ?>

            <!-- Scan Barcode Modal -->
            <div class="modal fade" id="db_barcode_scan_modal" tabindex="-1" role="dialog" aria-labelledby="dbBarcodeScanTitle">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <h4 class="modal-title" id="dbBarcodeScanTitle"><i class="fa-solid fa-barcode tw-mr-1"></i> Scan or Enter Barcode</h4>
                        </div>
                        <div class="modal-body">
                            <div id="db_barcode_error" class="alert alert-danger hide"></div>
                            <div class="form-group">
                                <label for="db_barcode_input">Barcode / SKU / HSN / Item Name</label>
                                <input type="text" id="db_barcode_input" class="form-control" placeholder="Scan barcode or type code..." autocomplete="off">
                            </div>
                            <p class="text-muted tw-text-xs tw-mb-0">Works with USB barcode scanners (press Enter) or manual lookup.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="button" id="db_barcode_lookup_btn" class="btn btn-primary">Add Item</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function() {
        validate_invoice_form();
        // Init accountacy currency symbol
        init_currency();
        // Project ajax search
        init_ajax_project_search_by_customer_id();
        // Maybe items ajax search
        init_ajax_search('items', '#item_select.ajax-search', undefined, admin_url + 'items/search');
    });
</script>
</body>

</html>