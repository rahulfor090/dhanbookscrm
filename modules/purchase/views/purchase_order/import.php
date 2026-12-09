<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body tw-bg-gradient-to-l tw-from-transparent tw-to-neutral-50">
                        <?php echo $import->importGuidelinesInfoHtml(); ?>
                    </div>
                </div>

                <div class="tw-flex tw-justify-between tw-items-center tw-mb-3">
                    <h4 class="tw-my-0 tw-font-bold tw-text-lg tw-text-neutral-700 tw-flex tw-items-center tw-gap-x-2">
                        <?php echo _l('import_purchase_orders'); ?>
                    </h4>
                    <?php echo $import->downloadSampleFormHtml(); ?>
                </div>

                <div class="panel_s">
                    <div class="panel-body">
                        <?php echo $import->maxInputVarsWarningHtml(); ?>

                        <?php if (!$import->isSimulation()) { ?>
                            <?php echo $import->createSampleTableHtml(); ?>
                        <?php } else { ?>
                            <div class="tw-mb-6">
                                <?php echo $import->simulationDataInfo(); ?>
                            </div>
                            <?php echo $import->createSampleTableHtml(true); ?>
                        <?php } ?>

                        <div class="tw-mt-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <?php echo form_open_multipart($this->uri->uri_string(), ['id' => 'import_form']); ?>
                                    <?php echo form_hidden('pur_order_import', 'true'); ?>

                                    <?php echo render_input('file_csv', 'choose_csv_file', '', 'file'); ?>

                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary import btn-import-submit">
                                            <?php echo _l('import'); ?>
                                        </button>
                                        <button type="button" class="btn btn-default simulate btn-import-submit">
                                            <?php echo _l('simulate_import'); ?>
                                        </button>
                                    </div>

                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script src="<?php echo base_url('assets/plugins/jquery-validation/additional-methods.min.js'); ?>"></script>
<script>
$(function() {
    appValidateForm($('#import_form'), {
        file_csv: {
            required: true,
            extension: 'csv'
        }
    });

    // Import / Simulate buttons
    $('.btn-import-submit').on('click', function() {
        var isSimulate = $(this).hasClass('simulate');
        if (isSimulate) {
            $('<input>').attr({ type: 'hidden', name: 'simulate', value: '1' }).appendTo('#import_form');
        } else {
            $('#import_form').find('input[name="simulate"]').remove();
        }
        if ($('#import_form').valid()) {
            $('#import_form').submit();
        }
    });
});
</script>
</body>
</html>
