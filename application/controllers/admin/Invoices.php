<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Invoices extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('invoices_model');
        $this->load->model('credit_notes_model');
        $this->load->model('dhanbooks_billbook_model');
    }

    /* Get all invoices in case user go on index page */
    public function index($id = '')
    {
        $this->list_invoices($id);
    }

    /* List all invoices datatables */
    public function list_invoices($id = '')
    {
        if (staff_cant('view', 'invoices')
            && staff_cant('view_own', 'invoices')
            && get_option('allow_staff_view_invoices_assigned') == '0') {
            access_denied('invoices');
        }

        close_setup_menu();

        $this->load->model('payment_modes_model');
        $data['payment_modes']        = $this->payment_modes_model->get('', [], true);
        $data['invoiceid']            = $id;
        $data['title']                = _l('invoices');
        $data['invoices_years']       = $this->invoices_model->get_invoices_years();
        $data['invoices_sale_agents'] = $this->invoices_model->get_sale_agents();
        $data['invoices_statuses']    = $this->invoices_model->get_statuses();
        $data['invoices_table'] = App_table::find('invoices');
        
        $this->load->view('admin/invoices/manage', $data);
    }

    /* List all recurring invoices */
    public function recurring($id = '')
    {
        if (staff_cant('view', 'invoices')
            && staff_cant('view_own', 'invoices')
            && get_option('allow_staff_view_invoices_assigned') == '0') {
            access_denied('invoices');
        }

        close_setup_menu();

        $data['invoiceid']            = $id;
        $data['title']                = _l('invoices_list_recurring');
        $data['invoices_years']       = $this->invoices_model->get_invoices_years();
        $data['invoices_sale_agents'] = $this->invoices_model->get_sale_agents();
        $this->load->view('admin/invoices/recurring/list', $data);
    }

    public function table($clientid = '')
    {
        if (staff_cant('view', 'invoices')
            && staff_cant('view_own', 'invoices')
            && get_option('allow_staff_view_invoices_assigned') == '0') {
            ajax_access_denied();
        }
        
        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

        if($this->input->get('recurring')) {
            $this->app->get_table_data('recurring_invoices', [
                'data'     => $data,
            ]);
        } else {
            App_table::find('invoices')->output([
                'clientid' => $clientid,
                'data'     => $data,
            ]);
        }
    }

    public function client_change_data($customer_id, $current_invoice = '')
    {
        if ($this->input->is_ajax_request()) {
            $this->load->model('projects_model');
            $data                     = [];
            $data['billing_shipping'] = $this->clients_model->get_customer_billing_and_shipping_details($customer_id);
            $data['client_currency']  = $this->clients_model->get_customer_default_currency($customer_id);

            $data['customer_has_projects'] = customer_has_projects($customer_id);
            $data['billable_tasks']        = $this->tasks_model->get_billable_tasks($customer_id);

            if ($current_invoice != '') {
                $this->db->select('status');
                $this->db->where('id', $current_invoice);
                $current_invoice_status = $this->db->get(db_prefix() . 'invoices')->row()->status;
            }

            $_data['invoices_to_merge'] = !isset($current_invoice_status) || (isset($current_invoice_status) && $current_invoice_status != Invoices_model::STATUS_CANCELLED) ? $this->invoices_model->check_for_merge_invoice($customer_id, $current_invoice) : [];

            $data['merge_info'] = $this->load->view('admin/invoices/merge_invoice', $_data, true);

            $this->load->model('currencies_model');

            $__data['expenses_to_bill'] = !isset($current_invoice_status) || (isset($current_invoice_status) && $current_invoice_status != Invoices_model::STATUS_CANCELLED) ? $this->invoices_model->get_expenses_to_bill($customer_id) : [];

            $data['expenses_bill_info'] = $this->load->view('admin/invoices/bill_expenses', $__data, true);
            echo json_encode($data);
        }
    }

    public function update_number_settings($id)
    {
        $response = [
            'success' => false,
            'message' => '',
        ];

        if (staff_can('edit',  'invoices')) {
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'invoices', [
                'prefix' => $this->input->post('prefix'),
            ]);
            
            if ($this->db->affected_rows() > 0) {
                $this->invoices_model->save_formatted_number($id);
               
                $response['success'] = true;
                $response['message'] = _l('updated_successfully', _l('invoice'));
            }
        }
        
        echo json_encode($response);
        die;
    }

    public function validate_invoice_number()
    {
        $isedit          = $this->input->post('isedit');
        $number          = $this->input->post('number');
        $date            = $this->input->post('date');
        $original_number = $this->input->post('original_number');
        $number          = trim($number);
        $number          = ltrim($number, '0');

        if ($isedit == 'true') {
            if ($number == $original_number) {
                echo json_encode(true);
                die;
            }
        }

        if (total_rows('invoices', [
            'YEAR(date)' => date('Y', strtotime(to_sql_date($date))),
            'number' => $number,
            'status !=' => Invoices_model::STATUS_DRAFT,
        ]) > 0) {
            echo 'false';
        } else {
            echo 'true';
        }
    }

    public function add_note($rel_id)
    {
        if ($this->input->post() && user_can_view_invoice($rel_id)) {
            $this->misc_model->add_note($this->input->post(), 'invoice', $rel_id);
            echo $rel_id;
        }
    }

    public function get_notes($id)
    {
        if (user_can_view_invoice($id)) {
            $data['notes'] = $this->misc_model->get_notes($id, 'invoice');
            $this->load->view('admin/includes/sales_notes_template', $data);
        }
    }

    public function pause_overdue_reminders($id)
    {
        if (staff_can('edit',  'invoices')) {
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'invoices', ['cancel_overdue_reminders' => 1]);
        }
        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    public function resume_overdue_reminders($id)
    {
        if (staff_can('edit',  'invoices')) {
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'invoices', ['cancel_overdue_reminders' => 0]);
        }
        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    public function mark_as_cancelled($id)
    {
        if (staff_cant('edit', 'invoices') && staff_cant('create', 'invoices')) {
            access_denied('invoices');
        }

        $success = $this->invoices_model->mark_as_cancelled($id);

        if ($success) {
            set_alert('success', _l('invoice_marked_as_cancelled_successfully'));
        }

        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    public function unmark_as_cancelled($id)
    {
        if (staff_cant('edit', 'invoices') && staff_cant('create', 'invoices')) {
            access_denied('invoices');
        }
        $success = $this->invoices_model->unmark_as_cancelled($id);
        if ($success) {
            set_alert('success', _l('invoice_unmarked_as_cancelled'));
        }
        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    public function copy($id)
    {
        if (!$id) {
            redirect(admin_url('invoices'));
        }
        if (staff_cant('create', 'invoices')) {
            access_denied('invoices');
        }
        $new_id = $this->invoices_model->copy($id);
        if ($new_id) {
            set_alert('success', _l('invoice_copy_success'));
            redirect(admin_url('invoices/invoice/' . $new_id));
        } else {
            set_alert('success', _l('invoice_copy_fail'));
        }
        redirect(admin_url('invoices/invoice/' . $id));
    }

    public function get_merge_data($id)
    {
        $invoice = $this->invoices_model->get($id);
        $cf      = get_custom_fields('items');

        $i = 0;

        foreach ($invoice->items as $item) {
            $invoice->items[$i]['taxname']          = get_invoice_item_taxes($item['id']);
            $invoice->items[$i]['long_description'] = clear_textarea_breaks($item['long_description']);
            $this->db->where('item_id', $item['id']);
            $rel              = $this->db->get(db_prefix() . 'related_items')->result_array();
            $item_related_val = '';
            $rel_type         = '';
            foreach ($rel as $item_related) {
                $rel_type = $item_related['rel_type'];
                $item_related_val .= $item_related['rel_id'] . ',';
            }
            if ($item_related_val != '') {
                $item_related_val = substr($item_related_val, 0, -1);
            }
            $invoice->items[$i]['item_related_formatted_for_input'] = $item_related_val;
            $invoice->items[$i]['rel_type']                         = $rel_type;

            $invoice->items[$i]['custom_fields'] = [];

            foreach ($cf as $custom_field) {
                $custom_field['value']                 = get_custom_field_value($item['id'], $custom_field['id'], 'items');
                $invoice->items[$i]['custom_fields'][] = $custom_field;
            }
            $i++;
        }
        echo json_encode($invoice);
    }

    public function get_bill_expense_data($id)
    {
        $this->load->model('expenses_model');
        $expense = $this->expenses_model->get($id);

        $expense->qty              = 1;
        $expense->long_description = clear_textarea_breaks($expense->description);
        $expense->description      = $expense->name;
        $expense->rate             = $expense->amount;
        if ($expense->tax != 0) {
            $expense->taxname = [];
            array_push($expense->taxname, $expense->tax_name . '|' . $expense->taxrate);
        }
        if ($expense->tax2 != 0) {
            array_push($expense->taxname, $expense->tax_name2 . '|' . $expense->taxrate2);
        }
        echo json_encode($expense);
    }

    /* Add new invoice or update existing */
    public function invoice($id = '')
    {
        if ($id == '' && !$this->input->post()) {
            $this->load->model('dhanbooks_subscription_model');
            $invLimit = $this->dhanbooks_subscription_model->check_resource_limit('annual_invoices');
            if (!$invLimit['allowed']) {
                dhanbooks_trigger_limit_exceeded_response($invLimit, admin_url('invoices'));
            }
        }
        if ($this->input->post()) {
            $invoice_data = $this->input->post();
            if ($id == '') {
                if (staff_cant('create', 'invoices')) {
                    access_denied('invoices');
                }

                if (hooks()->apply_filters('validate_invoice_number', true)) {
                    $number = ltrim($invoice_data['number'], '0');
                    if (total_rows('invoices', [
                        'YEAR(date)' => (int) date('Y', strtotime(to_sql_date($invoice_data['date']))),
                        'number'     => $number,
                        'status !='  => Invoices_model::STATUS_DRAFT,
                    ])) {
                        set_alert('warning', _l('invoice_number_exists'));

                        redirect(admin_url('invoices/invoice'));
                    }
                }

                $id = $this->invoices_model->add($invoice_data);
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('invoice')));
                    $redUrl = admin_url('invoices/list_invoices/' . $id);

                    if (isset($invoice_data['save_and_record_payment'])) {
                        $this->session->set_userdata('record_payment', true);
                    } elseif (isset($invoice_data['save_and_send_later'])) {
                        $this->session->set_userdata('send_later', true);
                    }

                    redirect($redUrl);
                }
            } else {
                if (staff_cant('edit', 'invoices')) {
                    access_denied('invoices');
                }

                // If number not set, is draft
                if (hooks()->apply_filters('validate_invoice_number', true) && isset($invoice_data['number'])) {
                    $number = trim(ltrim($invoice_data['number'], '0'));
                    if (total_rows('invoices', [
                        'YEAR(date)' => (int) date('Y', strtotime(to_sql_date($invoice_data['date']))),
                        'number'     => $number,
                        'status !='  => Invoices_model::STATUS_DRAFT,
                        'id !='      => $id,
                    ])) {
                        set_alert('warning', _l('invoice_number_exists'));

                        redirect(admin_url('invoices/invoice/' . $id));
                    }
                }
                $success = $this->invoices_model->update($invoice_data, $id);
                if ($success) {
                    set_alert('success', _l('updated_successfully', _l('invoice')));
                }

                redirect(admin_url('invoices/list_invoices/' . $id));
            }
        }
        if ($id == '') {
            $title                  = _l('create_new_invoice');
            $data['billable_tasks'] = [];
        } else {
            $invoice = $this->invoices_model->get($id);

            if (!$invoice || !user_can_view_invoice($id)) {
                blank_page(_l('invoice_not_found'));
            }

            $data['invoices_to_merge'] = $this->invoices_model->check_for_merge_invoice($invoice->clientid, $invoice->id);
            $data['expenses_to_bill']  = $this->invoices_model->get_expenses_to_bill($invoice->clientid);

            $data['invoice']        = $invoice;
            $data['edit']           = true;
            $data['billable_tasks'] = $this->tasks_model->get_billable_tasks($invoice->clientid, !empty($invoice->project_id) ? $invoice->project_id : '');

            $title = _l('edit', _l('invoice')) . ' - ' . format_invoice_number($invoice->id);
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }

        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [
            'expenses_only !=' => 1,
        ]);

        $this->load->model('taxes_model');
        $data['taxes'] = $this->taxes_model->get();
        $this->load->model('invoice_items_model');

        $data['ajaxItems'] = false;
        if (total_rows(db_prefix() . 'items') <= ajax_on_total_items()) {
            $data['items'] = $this->invoice_items_model->get_grouped();
        } else {
            $data['items']     = [];
            $data['ajaxItems'] = true;
        }
        $data['items_groups'] = $this->invoice_items_model->get_groups();

        $this->load->model('currencies_model');
        $data['currencies'] = $this->currencies_model->get();

        $data['base_currency'] = $this->currencies_model->get_base_currency();

        $this->load->model('clients_model');
        $data['customer_groups'] = $this->clients_model->get_groups();
        $data['countries']       = get_all_countries();

        $data['staff']     = $this->staff_model->get('', ['active' => 1]);
        $data['title']     = $title;
        $data['bodyclass'] = 'invoice';
        $this->load->view('admin/invoices/invoice', $data);
    }

    /* Get all invoice data used when user click on invoiec number in a datatable left side*/
    public function get_invoice_data_ajax($id)
    {
        if (staff_cant('view', 'invoices')
            && staff_cant('view_own', 'invoices')
            && get_option('allow_staff_view_invoices_assigned') == '0') {
            echo _l('access_denied');
            die;
        }

        if (!$id) {
            die(_l('invoice_not_found'));
        }

        $invoice = $this->invoices_model->get($id);

        if (!$invoice || !user_can_view_invoice($id)) {
            echo _l('invoice_not_found');
            die;
        }

        $template_name = 'invoice_send_to_customer';

        if ($invoice->sent == 1) {
            $template_name = 'invoice_send_to_customer_already_sent';
        }

        $data = prepare_mail_preview_data($template_name, $invoice->clientid);

        // Check for recorded payments
        $this->load->model('payments_model');
        $data['invoices_to_merge']          = $this->invoices_model->check_for_merge_invoice($invoice->clientid, $id);
        $data['members']                    = $this->staff_model->get('', ['active' => 1]);
        $data['payments']                   = $this->payments_model->get_invoice_payments($id);
        $data['activity']                   = $this->invoices_model->get_invoice_activity($id);
        $data['totalNotes']                 = total_rows(db_prefix() . 'notes', ['rel_id' => $id, 'rel_type' => 'invoice']);
        $data['invoice_recurring_invoices'] = $this->invoices_model->get_invoice_recurring_invoices($id);

        $data['applied_credits'] = $this->credit_notes_model->get_applied_invoice_credits($id);
        // This data is used only when credit can be applied to invoice
        if (credits_can_be_applied_to_invoice($invoice->status)) {
            $data['credits_available'] = $this->credit_notes_model->total_remaining_credits_by_customer($invoice->clientid);

            if ($data['credits_available'] > 0) {
                $data['open_credits'] = $this->credit_notes_model->get_open_credits($invoice->clientid);
            }

            $customer_currency = $this->clients_model->get_customer_default_currency($invoice->clientid);
            $this->load->model('currencies_model');

            if ($customer_currency != 0) {
                $data['customer_currency'] = $this->currencies_model->get($customer_currency);
            } else {
                $data['customer_currency'] = $this->currencies_model->get_base_currency();
            }
        }

        $data['invoice'] = $invoice;

        $data['record_payment'] = false;
        $data['send_later']     = false;

        if ($this->session->has_userdata('record_payment')) {
            $data['record_payment'] = true;
            $this->session->unset_userdata('record_payment');
        } elseif ($this->session->has_userdata('send_later')) {
            $data['send_later'] = true;
            $this->session->unset_userdata('send_later');
        }

        $this->load->view('admin/invoices/invoice_preview_template', $data);
    }

    public function apply_credits($invoice_id)
    {
        $total_credits_applied = 0;
        foreach ($this->input->post('amount') as $credit_id => $amount) {
            $success = $this->credit_notes_model->apply_credits($credit_id, [
            'invoice_id' => $invoice_id,
            'amount'     => $amount,
        ]);
            if ($success) {
                $total_credits_applied++;
            }
        }

        if ($total_credits_applied > 0) {
            update_invoice_status($invoice_id, true);
            set_alert('success', _l('invoice_credits_applied'));
        }
        redirect(admin_url('invoices/list_invoices/' . $invoice_id));
    }

    public function get_invoices_total()
    {
        if ($this->input->post()) {
            load_invoices_total_template();
        }
    }

    /* Record new inoice payment view */
    public function record_invoice_payment_ajax($id)
    {
        $this->load->model('payment_modes_model');
        $this->load->model('payments_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [
            'expenses_only !=' => 1,
        ]);
        $data['invoice']  = $this->invoices_model->get($id);
        $data['payments'] = $this->payments_model->get_invoice_payments($id);
        $this->load->view('admin/invoices/record_payment_template', $data);
    }

    /* This is where invoice payment record $_POST data is send */
    public function record_payment()
    {
        if (staff_cant('create', 'payments')) {
            access_denied('Record Payment');
        }
        if ($this->input->post()) {
            $this->load->model('payments_model');
            $id = $this->payments_model->process_payment($this->input->post(), '');
            if ($id) {
                set_alert('success', _l('invoice_payment_recorded'));
                redirect(admin_url('payments/payment/' . $id));
            } else {
                set_alert('danger', _l('invoice_payment_record_failed'));
            }
            redirect(admin_url('invoices/list_invoices/' . $this->input->post('invoiceid')));
        }
    }

    /* Send invoice to email */
    public function send_to_email($id)
    {
        $canView = user_can_view_invoice($id);
        if (!$canView) {
            access_denied('Invoices');
        } else {
            if (staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices') && $canView == false) {
                access_denied('Invoices');
            }
        }

        try {
            $statementData = [];
            if ($this->input->post('attach_statement')) {
                $statementData['attach'] = true;
                $statementData['from']   = to_sql_date($this->input->post('statement_from'));
                $statementData['to']     = to_sql_date($this->input->post('statement_to'));
            }

            $success = $this->invoices_model->send_invoice_to_client(
                $id,
                '',
                $this->input->post('attach_pdf'),
                $this->input->post('cc'),
                false,
                $statementData
            );
        } catch (Exception $e) {
            $message = $e->getMessage();
            echo $message;
            if (strpos($message, 'Unable to get the size of the image') !== false) {
                show_pdf_unable_to_get_image_size_error();
            }
            die;
        }

        // In case client use another language
        load_admin_language();
        if ($success) {
            set_alert('success', _l('invoice_sent_to_client_success'));
        } else {
            set_alert('danger', _l('invoice_sent_to_client_fail'));
        }
        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    /* Delete invoice payment*/
    public function delete_payment($id, $invoiceid)
    {
        if (staff_cant('delete', 'payments')) {
            access_denied('payments');
        }
        $this->load->model('payments_model');
        if (!$id) {
            redirect(admin_url('payments'));
        }
        $response = $this->payments_model->delete($id);
        if ($response == true) {
            set_alert('success', _l('deleted', _l('payment')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('payment_lowercase')));
        }
        redirect(admin_url('invoices/list_invoices/' . $invoiceid));
    }

    /* Delete invoice */
    public function delete($id)
    {
        if (staff_cant('delete', 'invoices')) {
            access_denied('invoices');
        }
        if (!$id) {
            redirect(admin_url('invoices/list_invoices'));
        }
        $success = $this->invoices_model->delete($id);

        if ($success) {
            set_alert('success', _l('deleted', _l('invoice')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('invoice_lowercase')));
        }
        redirect(previous_url() ?: $_SERVER['HTTP_REFERER']);
    }

    public function delete_attachment($id)
    {
        $file = $this->misc_model->get_file($id);
        if ($file->staffid == get_staff_user_id() || is_admin()) {
            echo $this->invoices_model->delete_attachment($id);
        } else {
            header('HTTP/1.0 400 Bad error');
            echo _l('access_denied');
            die;
        }
    }

    /* Will send overdue notice to client */
    public function send_overdue_notice($id)
    {
        $canView = user_can_view_invoice($id);
        if (!$canView) {
            access_denied('Invoices');
        } else {
            if (staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices') && $canView == false) {
                access_denied('Invoices');
            }
        }

        $send = $this->invoices_model->send_invoice_overdue_notice($id);
        if ($send) {
            set_alert('success', _l('invoice_overdue_reminder_sent'));
        } else {
            set_alert('warning', _l('invoice_reminder_send_problem'));
        }
        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    /* Generates invoice PDF and senting to email of $send_to_email = true is passed */
    public function pdf($id)
    {
        if (!$id) {
            redirect(admin_url('invoices/list_invoices'));
        }

        $canView = user_can_view_invoice($id);
        if (!$canView) {
            access_denied('Invoices');
        } else {
            if (staff_cant('view', 'invoices') && staff_cant('view_own', 'invoices') && $canView == false) {
                access_denied('Invoices');
            }
        }

        $invoice        = $this->invoices_model->get($id);
        $requestedTpl   = $this->input->get('template');
        if ($requestedTpl && is_valid_invoice_template($requestedTpl)) {
            $invoice->invoice_template = resolve_invoice_template($requestedTpl);
        }
        $invoice        = hooks()->apply_filters('before_admin_view_invoice_pdf', $invoice);
        $invoice_number = format_invoice_number($invoice->id);

        try {
            $pdf = invoice_pdf($invoice);
        } catch (Exception $e) {
            $message = $e->getMessage();
            echo $message;
            if (strpos($message, 'Unable to get the size of the image') !== false) {
                show_pdf_unable_to_get_image_size_error();
            }
            die;
        }

        $type = 'D';

        if ($this->input->get('output_type')) {
            $type = $this->input->get('output_type');
        }

        if ($this->input->get('print')) {
            $type = 'I';
        }

        $pdf->Output(mb_strtoupper(slug_it($invoice_number)) . '.pdf', $type);
    }

    public function mark_as_sent($id)
    {
        if (!$id) {
            redirect(admin_url('invoices/list_invoices'));
        }
        if (!user_can_view_invoice($id)) {
            access_denied('Invoice Mark As Sent');
        }

        $success = $this->invoices_model->set_invoice_sent($id, true);

        if ($success) {
            set_alert('success', _l('invoice_marked_as_sent'));
        } else {
            set_alert('warning', _l('invoice_marked_as_sent_failed'));
        }

        redirect(admin_url('invoices/list_invoices/' . $id));
    }

    public function get_due_date()
    {
        if ($this->input->post()) {
            $date    = $this->input->post('date');
            $duedate = '';
            if (get_option('invoice_due_after') != 0) {
                $date    = to_sql_date($date);
                $d       = date('Y-m-d', strtotime('+' . get_option('invoice_due_after') . ' DAY', strtotime($date)));
                $duedate = _d($d);
                echo $duedate;
            }
        }
    }

    /**
     * Render dynamic invoice template preview HTML for saved or live unsaved form data.
     */
    public function preview_template()
    {
        if (!$this->input->post()) {
            show_404();
        }

        $invoiceId    = (int) $this->input->post('invoice_id');
        $isLiveForm   = $this->input->post('live_form') === '1';
        $templateSlug = resolve_invoice_template($this->input->post('invoice_template'));

        if (!$this->_can_access_invoice_template_preview($invoiceId, $isLiveForm)) {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        if ($invoiceId > 0 && !$isLiveForm) {
            $invoice = $this->invoices_model->get($invoiceId);
            if (!$invoice) {
                echo json_encode(['success' => false, 'message' => _l('invoice_not_found')]);
                die;
            }
            $invoice->invoice_template = $templateSlug;
        } else {
            $invoice = build_live_invoice_preview_object($this->input->post());
        }

        $html = render_invoice_template_html($invoice, [
            'admin_preview' => true,
            'template'      => $templateSlug,
        ]);

        echo json_encode([
            'success'  => true,
            'template' => $templateSlug,
            'meta'     => get_invoice_template_meta($templateSlug),
            'html'     => $html,
        ]);
        die;
    }

    /**
     * Generate dynamic invoice template PDF for live unsaved or saved invoice preview.
     */
    public function preview_pdf()
    {
        if (!$this->input->post()) {
            redirect(admin_url('invoices/invoice'));
        }

        $invoiceId    = (int) $this->input->post('invoice_id');
        $isLiveForm   = $this->input->post('live_form') === '1';
        $templateSlug = resolve_invoice_template($this->input->post('invoice_template'));

        if (!$this->_can_access_invoice_template_preview($invoiceId, $isLiveForm)) {
            access_denied('Invoices');
        }

        if ($invoiceId > 0 && !$isLiveForm) {
            $invoice = $this->invoices_model->get($invoiceId);
            if (!$invoice) {
                blank_page(_l('invoice_not_found'));
            }
            $invoice->invoice_template = $templateSlug;
        } else {
            $invoice = build_live_invoice_preview_object($this->input->post());
        }

        $invoice        = hooks()->apply_filters('before_admin_view_invoice_pdf', $invoice);
        $invoice_number = format_invoice_number($invoice);

        try {
            $pdf = invoice_pdf($invoice);
        } catch (Exception $e) {
            $message = $e->getMessage();
            echo $message;
            if (strpos($message, 'Unable to get the size of the image') !== false) {
                show_pdf_unable_to_get_image_size_error();
            }
            die;
        }

        $type = $this->input->get('print') ? 'I' : 'D';
        $pdf->Output(mb_strtoupper(slug_it($invoice_number ?: 'INVOICE-PREVIEW')) . '.pdf', $type);
    }

    /**
     * Persist selected invoice template for an existing invoice via AJAX.
     */
    public function update_template($id)
    {
        if (!$id || staff_cant('edit', 'invoices') || !user_can_view_invoice($id)) {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            die;
        }

        ensure_invoice_template_column();
        $templateSlug = resolve_invoice_template($this->input->post('invoice_template'));

        $this->db->where('id', (int) $id);
        $this->db->update(db_prefix() . 'invoices', ['invoice_template' => $templateSlug]);

        $invoice = $this->invoices_model->get($id);
        $html    = $invoice ? render_invoice_template_html($invoice, [
            'admin_preview' => true,
            'template'      => $templateSlug,
        ]) : '';

        $meta = get_invoice_template_meta($templateSlug);

        echo json_encode([
            'success'       => true,
            'template'      => $templateSlug,
            'template_name' => $meta['name'],
            'meta'          => $meta,
            'html'          => $html,
        ]);
        die;
    }

    private function _can_access_invoice_template_preview($invoiceId, $isLiveForm)
    {
        if ($invoiceId > 0) {
            if (!user_can_view_invoice($invoiceId)) {
                return false;
            }
            if ($isLiveForm && staff_cant('edit', 'invoices') && staff_cant('create', 'invoices')) {
                return false;
            }
            return true;
        }

        return staff_can('create', 'invoices')
            || staff_can('edit', 'invoices')
            || staff_can('view', 'invoices')
            || staff_can('view_own', 'invoices');
    }

    /**
     * AJAX: Create a BillBook-style Party (Customer/Supplier) directly from Invoice page and return for auto-select.
     *
     * @return void
     */
    public function quick_create_customer()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (staff_cant('create', 'customers')) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            return;
        }

        $post          = $this->input->post();
        $company       = trim((string) ($post['company'] ?? ''));
        $mobile        = trim((string) ($post['phonenumber'] ?? $post['mobile_number'] ?? ''));
        $gstin         = strtoupper(trim((string) ($post['vat'] ?? $post['gstin'] ?? '')));
        $pan           = strtoupper(trim((string) ($post['pan_number'] ?? '')));
        $email         = trim((string) ($post['email'] ?? ''));
        $billingStreet = trim((string) ($post['billing_street'] ?? ''));
        $billingCity   = trim((string) ($post['billing_city'] ?? ''));
        $billingState  = trim((string) ($post['billing_state'] ?? ''));
        $billingZip    = trim((string) ($post['billing_zip'] ?? ''));
        $billingCtry   = (int) ($post['billing_country'] ?? 0);

        if ($company === '') {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Customer / Party Name is required.']);
            return;
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
            return;
        }

        $this->load->model('clients_model');

        // Handle groups_in / Customer Category (including optional inline new category name)
        $groupsIn = [];
        if (!empty($post['groups_in'])) {
            $groupsIn = is_array($post['groups_in']) ? array_filter(array_map('intval', $post['groups_in'])) : [(int) $post['groups_in']];
        }
        $newCat = trim((string) ($post['new_category_name'] ?? ''));
        if ($newCat !== '' && empty($groupsIn)) {
            $existingGrp = $this->db->where('name', $newCat)->get(db_prefix() . 'customers_groups')->row();
            if ($existingGrp) {
                $groupsIn[] = (int) $existingGrp->id;
            } else {
                $this->db->insert(db_prefix() . 'customers_groups', ['name' => $newCat]);
                $grpId = (int) $this->db->insert_id();
                if ($grpId > 0) {
                    $groupsIn[] = $grpId;
                }
            }
        }

        $sameAsBilling = !empty($post['same_as_billing']);
        $shipStreet    = $sameAsBilling ? $billingStreet : trim((string) ($post['shipping_street'] ?? ''));
        $shipCity      = $sameAsBilling ? $billingCity : trim((string) ($post['shipping_city'] ?? ''));
        $shipState     = $sameAsBilling ? $billingState : trim((string) ($post['shipping_state'] ?? ''));
        $shipZip       = $sameAsBilling ? $billingZip : trim((string) ($post['shipping_zip'] ?? ''));
        $shipCountry   = $sameAsBilling ? $billingCtry : (int) ($post['shipping_country'] ?? 0);

        $clientPayload = [
            'company'               => $company,
            'phonenumber'           => $mobile,
            'vat'                   => $gstin,
            'address'               => $billingStreet,
            'city'                  => $billingCity,
            'state'                 => $billingState,
            'zip'                   => $billingZip,
            'country'               => $billingCtry,
            'billing_street'        => $billingStreet,
            'billing_city'          => $billingCity,
            'billing_state'         => $billingState,
            'billing_zip'           => $billingZip,
            'billing_country'       => $billingCtry,
            'shipping_street'       => $shipStreet,
            'shipping_city'         => $shipCity,
            'shipping_state'        => $shipState,
            'shipping_zip'          => $shipZip,
            'shipping_country'      => $shipCountry,
            'groups_in'             => $groupsIn,
            'donotsendwelcomeemail' => true,
        ];

        if (!empty($post['custom_fields']['customers']) && is_array($post['custom_fields']['customers'])) {
            $clientPayload['custom_fields'] = ['customers' => $post['custom_fields']['customers']];
        }

        $contactName  = trim((string) ($post['contact_person_name'] ?? ''));
        $contactPhone = trim((string) ($post['contact_person_phone'] ?? ''));
        $contactEmail = trim((string) ($post['contact_person_email'] ?? ''));
        $primaryEmail = $contactEmail !== '' ? $contactEmail : $email;
        $withContact  = false;

        if ($primaryEmail !== '' && filter_var($primaryEmail, FILTER_VALIDATE_EMAIL) && !$this->clients_model->get_contact_by_email($primaryEmail)) {
            $nameParts = preg_split('/\s+/', $contactName !== '' ? $contactName : $company, 2);
            $clientPayload['firstname'] = $nameParts[0] ?? $company;
            $clientPayload['lastname']  = $nameParts[1] ?? '';
            $clientPayload['email']     = $primaryEmail;
            if ($contactPhone !== '') {
                $clientPayload['contact_phonenumber'] = $contactPhone;
            }
            $clientPayload['password']   = bin2hex(random_bytes(8));
            $clientPayload['is_primary'] = 1;
            $withContact = true;
        }

        $clientId = $this->clients_model->add($clientPayload, $withContact);
        if (!$clientId) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Could not create party record.']);
            return;
        }

        if (staff_cant('view', 'customers')) {
            $this->clients_model->assign_admins(['customer_admins' => [get_staff_user_id()]], $clientId);
        }

        $this->dhanbooks_billbook_model->save_party_details((int) $clientId, [
            'party_type'           => $post['party_type'] ?? 'customer',
            'mobile_number'        => $mobile,
            'gstin'                => $gstin,
            'pan_number'           => $pan,
            'email'                => $email,
            'opening_balance'      => $post['opening_balance'] ?? 0,
            'balance_type'         => $post['balance_type'] ?? 'to_collect',
            'credit_period_days'   => $post['credit_period_days'] ?? 0,
            'credit_limit'         => $post['credit_limit'] ?? 0,
            'bank_account_holder'  => $post['bank_account_holder'] ?? '',
            'bank_account_number'  => $post['bank_account_number'] ?? '',
            'bank_ifsc'            => $post['bank_ifsc'] ?? '',
            'bank_name'            => $post['bank_name'] ?? '',
            'bank_branch'          => $post['bank_branch'] ?? '',
            'upi_id'               => $post['upi_id'] ?? '',
            'contact_person_name'  => $contactName,
            'contact_person_phone' => $contactPhone,
            'contact_person_email' => $contactEmail,
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Party saved and selected in invoice.',
            'client'  => [
                'id'   => (int) $clientId,
                'name' => $company,
            ],
        ]);
    }

    /**
     * AJAX: Find item by Barcode, HSN/SAC, ID, or Item Name for Scan Barcode modal.
     *
     * @return void
     */
    public function find_item_by_barcode()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (staff_cant('view', 'items') && staff_cant('create', 'invoices') && staff_cant('edit', 'invoices')) {
            http_response_code(403);
            echo json_encode(['found' => false, 'message' => _l('access_denied')]);
            return;
        }

        $code = trim((string) ($this->input->get_post('code', true) ?? ''));
        $item = $this->dhanbooks_billbook_model->find_item_by_barcode($code);
        if (!$item) {
            echo json_encode(['found' => false, 'message' => 'No matching item found for barcode / code "' . html_escape($code) . '".']);
            return;
        }

        echo json_encode(['found' => true, 'item' => $item]);
    }
}
