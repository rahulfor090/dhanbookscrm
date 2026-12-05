<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Website_content extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        if (!is_admin()) {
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
        $data['faqs']  = $this->website_content_model->get_faqs([], false);
        $data['title'] = 'Website FAQs';
        $this->load->view('admin/website_content/faqs', $data);
    }

    public function faq($id = '')
    {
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
        if (!$id) {
            redirect(admin_url('website_content/faqs'));
        }
        if ($this->website_content_model->delete_faq($id)) {
            set_alert('success', 'FAQ deleted.');
        }
        redirect(admin_url('website_content/faqs'));
    }
}
