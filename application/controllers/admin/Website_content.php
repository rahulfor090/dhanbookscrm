<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Website_content extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $canManage = function_exists('dhanbooks_can_manage_blogs') ? dhanbooks_can_manage_blogs() : is_admin();
        if (!$canManage) {
            access_denied('Website Content');
        }
        $this->load->model('website_content_model');
    }

    public function index()
    {
        redirect(admin_url('website_content/blogs'));
    }

    // ==================== BLOG MANAGEMENT ====================

    public function blogs()
    {
        $data['blogs'] = $this->website_content_model->get_blogs([], false);
        $data['title'] = 'Website Blog Posts';
        $this->load->view('admin/website_content/blogs', $data);
    }

    public function blog($id = '')
    {
        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('title', 'Title', 'required|trim');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');

            if ($this->form_validation->run() !== false) {
                $post            = $this->input->post();
                $post['content'] = html_purify($this->input->post('content', false));

                // Handle optional cover image upload
                if (!empty($_FILES['cover_image']['name'])) {
                    $upload_dir = FCPATH . 'uploads/dhanbooks_blog/';
                    if (!is_dir($upload_dir)) {
                        @mkdir($upload_dir, 0755, true);
                    }
                    $ext     = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
                    if (in_array($ext, $allowed)) {
                        $filename = 'blog_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_dir . $filename)) {
                            $post['image'] = 'uploads/dhanbooks_blog/' . $filename;
                        }
                    }
                }

                $saved_id = $this->website_content_model->save_blog($post, $id);
                if ($saved_id) {
                    set_alert('success', $id ? 'Blog post updated successfully.' : 'Blog post created successfully.');
                    redirect(admin_url('website_content/blogs'));
                }
            }
        }

        $data['blog']  = $id ? $this->website_content_model->get_blog_by_id($id) : null;
        if ($id && !$data['blog']) {
            show_404();
        }
        $data['title'] = $id ? 'Edit Blog Post' : 'New Blog Post';
        $this->load->view('admin/website_content/blog_form', $data);
    }

    public function delete_blog($id)
    {
        if (!$id) {
            redirect(admin_url('website_content/blogs'));
        }
        if ($this->website_content_model->delete_blog($id)) {
            set_alert('success', 'Blog post deleted.');
        }
        redirect(admin_url('website_content/blogs'));
    }

    // ==================== FAQ MANAGEMENT ====================

    public function faqs()
    {
        if (!is_admin()) {
            access_denied('Website Content');
        }
        $data['faqs']  = $this->website_content_model->get_faqs([], false);
        $data['title'] = 'Website FAQs';
        $this->load->view('admin/website_content/faqs', $data);
    }

    public function faq($id = '')
    {
        if (!is_admin()) {
            access_denied('Website Content');
        }
        if ($this->input->post()) {
            $this->load->library('form_validation');
            $this->form_validation->set_rules('question', 'Question', 'required|trim');
            $this->form_validation->set_rules('answer', 'Answer', 'required|trim');
            $this->form_validation->set_rules('category', 'Category', 'required|trim');

            if ($this->form_validation->run() !== false) {
                $post     = $this->input->post();
                $saved_id = $this->website_content_model->save_faq($post, $id);
                if ($saved_id) {
                    set_alert('success', $id ? 'FAQ updated successfully.' : 'FAQ created successfully.');
                    redirect(admin_url('website_content/faqs'));
                }
            }
        }

        $data['faq']   = $id ? $this->website_content_model->get_faq_by_id($id) : null;
        if ($id && !$data['faq']) {
            show_404();
        }
        $data['title'] = $id ? 'Edit FAQ' : 'New FAQ';
        $this->load->view('admin/website_content/faq_form', $data);
    }

    public function delete_faq($id)
    {
        if (!is_admin()) {
            access_denied('Website Content');
        }
        if (!$id) {
            redirect(admin_url('website_content/faqs'));
        }
        if ($this->website_content_model->delete_faq($id)) {
            set_alert('success', 'FAQ deleted.');
        }
        redirect(admin_url('website_content/faqs'));
    }

    // ==================== DEDICATED BLOGGER ACCOUNT ====================

    public function blogger_account()
    {
        if (!is_admin()) {
            access_denied('Blogger Account Management');
        }

        $this->load->model('dhanbooks_subscription_model');
        $roleMap       = $this->dhanbooks_subscription_model->ensure_standard_roles();
        $bloggerRoleId = (int) ($roleMap['blogger'] ?? 0);

        if ($this->input->post()) {
            $action = trim((string) $this->input->post('action', true));

            if ($action === 'toggle_status') {
                $sid       = (int) $this->input->post('staffid');
                $newActive = (int) $this->input->post('active') === 1 ? 1 : 0;
                $staffRow  = $this->db->where('staffid', $sid)->where('role', $bloggerRoleId)->where('admin', 0)->get(db_prefix() . 'staff')->row();
                if ($staffRow) {
                    $this->db->where('staffid', $sid)->update(db_prefix() . 'staff', ['active' => $newActive]);
                    set_alert('success', $newActive ? 'Blogger account activated.' : 'Blogger account deactivated.');
                }
                redirect(admin_url('website_content/blogger_account'));
            }

            $this->load->library('form_validation');
            $this->form_validation->set_rules('firstname', 'First Name', 'required|trim|max_length[50]');
            $this->form_validation->set_rules('lastname', 'Last Name', 'required|trim|max_length[50]');
            $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[100]');

            $editId   = (int) $this->input->post('staffid');
            $password = (string) $this->input->post('password', false);
            if ($editId <= 0 || trim($password) !== '') {
                $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            }

            if ($this->form_validation->run() !== false) {
                $email    = strtolower(trim((string) $this->input->post('email', true)));
                $first    = trim((string) $this->input->post('firstname', true));
                $last     = trim((string) $this->input->post('lastname', true));
                $isActive = $this->input->post('active') ? 1 : 0;

                $dup = $this->db->where('LOWER(email)', $email);
                if ($editId > 0) {
                    $dup->where('staffid !=', $editId);
                }
                if ($dup->get(db_prefix() . 'staff')->row()) {
                    set_alert('danger', 'That email address is already assigned to another CRM user.');
                    redirect(admin_url('website_content/blogger_account'));
                }

                if ($editId > 0) {
                    $existing = $this->db->where('staffid', $editId)->where('role', $bloggerRoleId)->where('admin', 0)->get(db_prefix() . 'staff')->row();
                    if ($existing) {
                        $upd = [
                            'firstname' => $first,
                            'lastname'  => $last,
                            'email'     => $email,
                            'active'    => $isActive,
                        ];
                        if (trim($password) !== '') {
                            $upd['password'] = app_hash_password($password);
                        }
                        $this->db->where('staffid', $editId)->update(db_prefix() . 'staff', $upd);
                        set_alert('success', 'Blogger account updated.');
                    }
                } else {
                    $this->db->insert(db_prefix() . 'staff', [
                        'email'           => $email,
                        'firstname'       => $first,
                        'lastname'        => $last,
                        'password'        => app_hash_password($password),
                        'role'            => $bloggerRoleId,
                        'admin'           => 0,
                        'active'          => $isActive,
                        'is_not_staff'    => 1,
                        'datecreated'     => date('Y-m-d H:i:s'),
                        'media_path_slug' => slug_it($first . ' ' . $last),
                    ]);
                    set_alert('success', 'Separate blogging-only account created cleanly!');
                }
                redirect(admin_url('website_content/blogger_account'));
            }
        }

        $editId   = (int) $this->input->get('edit');
        $editUser = null;
        if ($editId > 0) {
            $editUser = $this->db->where('staffid', $editId)->where('role', $bloggerRoleId)->where('admin', 0)->get(db_prefix() . 'staff')->row();
        }

        $bloggers = $this->db->where('role', $bloggerRoleId)->where('admin', 0)->order_by('staffid', 'DESC')->get(db_prefix() . 'staff')->result_array();

        $data['bloggers']    = $bloggers;
        $data['edit_user']   = $editUser;
        $data['blogger_url'] = site_url('blog-login');
        $data['title']       = 'Blogger Login Account (Blog-Only Access)';
        $this->load->view('admin/website_content/blogger_account', $data);
    }
}
