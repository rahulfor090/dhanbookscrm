<?php defined('BASEPATH') or exit('No direct script access allowed');
if ($invoice->status == Invoices_model::STATUS_DRAFT) { ?>
<div class="alert alert-info">
    <?= _l('invoice_draft_status_info'); ?>
</div>
<?php }
if (isset($invoice->scheduled_email) && $invoice->scheduled_email) { ?>
<div class="alert alert-warning">
    <?= e(_l('invoice_will_be_sent_at', _dt($invoice->scheduled_email->scheduled_at))); ?>
    <?php if (staff_can('edit', 'invoices') || $invoice->addedfrom == get_staff_user_id()) { ?>
    <a href="#"
        onclick="edit_invoice_scheduled_email(<?= $invoice->scheduled_email->id; ?>); return false;">
        <?= _l('edit'); ?>
    </a>
    <?php } ?>
</div>
<?php } ?>
<div id="invoice-preview">
    <div class="row">
        <?php

      if ($invoice->recurring > 0 || $invoice->is_recurring_from != null) {
          $recurring_invoice           = $invoice;
          $show_recurring_invoice_info = true;

          if ($invoice->is_recurring_from != null) {
              $recurring_invoice = $this->invoices_model->get($invoice->is_recurring_from);
              // Maybe recurring invoice not longer recurring?
              if ($recurring_invoice->recurring == 0) {
                  $show_recurring_invoice_info = false;
              } else {
                  $next_recurring_date_compare = $recurring_invoice->last_recurring_date;
              }
          } else {
              $next_recurring_date_compare = $recurring_invoice->date;
              if ($recurring_invoice->last_recurring_date) {
                  $next_recurring_date_compare = $recurring_invoice->last_recurring_date;
              }
          }
          if ($show_recurring_invoice_info) {
              if ($recurring_invoice->custom_recurring == 0) {
                  $recurring_invoice->recurring_type = 'MONTH';
              }
              $next_date = date('Y-m-d', strtotime('+' . $recurring_invoice->recurring . ' ' . strtoupper($recurring_invoice->recurring_type), strtotime($next_recurring_date_compare)));
          } ?>
        <div class="col-md-12">
            <div class="mbot10">
                <?php if ($invoice->is_recurring_from == null
         && $recurring_invoice->cycles > 0
         && $recurring_invoice->cycles == $recurring_invoice->total_cycles) { ?>
                <div class="alert alert-info no-mbot">
                    <?= e(_l('recurring_has_ended', _l('invoice_lowercase'))); ?>
                </div>
                <?php } elseif ($show_recurring_invoice_info) { ?>
                <span class="label label-info">
                    <?php
               if ($recurring_invoice->status == Invoices_model::STATUS_DRAFT) {
                   echo '<i class="fa-solid fa-circle-exclamation fa-fw text-warning tw-mr-1" data-toggle="tooltip" title="' . _l('recurring_invoice_draft_notice') . '"></i>';
               }
                    echo _l('cycles_remaining'); ?>:&nbsp;
                    <b>
                        <?= e($recurring_invoice->cycles == 0 ? _l('cycles_infinity') : $recurring_invoice->cycles - $recurring_invoice->total_cycles);
                    ?>
                    </b>
                </span>
                <?php
            if ($recurring_invoice->cycles == 0 || $recurring_invoice->cycles != $recurring_invoice->total_cycles) {
                echo '<span class="label label-info tw-ml-1"><i class="fa-regular fa-circle-question fa-fw tw-mr-1" data-toggle="tooltip" data-title="' . _l('recurring_recreate_hour_notice', _l('invoice')) . '"></i> ' . _l('next_invoice_date', '&nbsp;<b>' . e(_d($next_date)) . '</b>') . '</span>';
            }
                } ?>
            </div>
            <?php if ($invoice->is_recurring_from != null) { ?>
            <?= '<p class="text-muted' . ($show_recurring_invoice_info ? ' mtop15' : '') . '">' . _l('invoice_recurring_from', '<a href="' . admin_url('invoices/list_invoices/' . $invoice->is_recurring_from) . '" onclick="init_invoice(' . $invoice->is_recurring_from . ');return false;">' . e(format_invoice_number($invoice->is_recurring_from)) . '</a></p>'); ?>
            <?php } ?>
        </div>
        <div class="clearfix"></div>
        <hr class="hr-10" />
        <?php } ?>
        <?php if ($invoice->project_id) { ?>
        <div class="col-md-12">
            <h4 class="font-medium mtop15 mbot20"><?= _l('related_to_project', [
                _l('invoice_lowercase'),
                _l('project_lowercase'),
                '<a href="' . admin_url('projects/view/' . $invoice->project_id) . '" target="_blank">' . e($invoice->project_data->name) . '</a>',
            ]); ?></h4>
        </div>
        <?php } ?>
        <div class="col-md-12">
            <div id="db-invoice-template-container">
                <?= render_invoice_template_html($invoice, ['admin_preview' => true]); ?>
            </div>
        </div>
    </div>
    <?php if (count($invoice->attachments) > 0) { ?>
    <div class="clearfix"></div>
    <hr />
    <p class="tw-text-neutral-700 tw-font-medium">
        <?= _l('invoice_files'); ?>
    </p>
    <?php foreach ($invoice->attachments as $attachment) {
        $attachment_url = site_url('download/file/sales_attachment/' . $attachment['attachment_key']);
        if (! empty($attachment['external'])) {
            $attachment_url = $attachment['external_link'];
        } ?>
    <div class="mbot15 row inline-block full-width"
        data-attachment-id="<?= e($attachment['id']); ?>">
        <div class="col-md-8">
            <a href="<?= e($attachment_url); ?>"
                target="_blank"><?= e($attachment['file_name']); ?></a>
            <br />
            <small class="text-muted">
                <?= e($attachment['filetype']); ?></small>
        </div>
        <div class="col-md-4 text-right tw-space-x-2">
            <?php if ($attachment['visible_to_customer'] == 0) {
                $icon    = 'fa-toggle-off';
                $tooltip = _l('show_to_customer');
            } else {
                $icon    = 'fa-toggle-on';
                $tooltip = _l('hide_from_customer');
            } ?>
            <a href="#" data-toggle="tooltip" class="text-muted"
                onclick="toggle_file_visibility(<?= e($attachment['id']); ?>,<?= e($invoice->id); ?>,this); return false;"
                data-title="<?= e($tooltip); ?>">
                <i class="fa <?= e($icon); ?> fa-lg"
                    aria-hidden="true"></i>
            </a>
            <?php if ($attachment['staffid'] == get_staff_user_id() || is_admin()) { ?>
            <a href="#" class="text-muted"
                onclick="delete_invoice_attachment(<?= e($attachment['id']); ?>); return false;">
                <i class="fa-regular fa-trash-can"></i>
            </a>
            <?php } ?>
        </div>
    </div>
    <?php
    } ?>
    <?php } ?>
</div>