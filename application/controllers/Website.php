<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Website extends App_Controller
{
    public function __construct()
    {
        parent::__construct();

        // If accessed inside a tenant instance, hand off to standard client portal
        if (function_exists('perfex_saas_is_tenant') && perfex_saas_is_tenant()) {
            redirect(site_url('clients'));
        }

        $this->load->model('website_content_model');
        $this->load->model('knowledge_base_model');
        $this->load->model('dhanbooks_demo_model');
    }

    private function render($view, $data = [])
    {
        $default_title = $data['title'] ?? 'Dhan Books — Cloud Accounting & Business Management';
        $default_image = $data['og_image'] ?? dhanbooks_logo_url();
        $og_image_meta = $data['og_image_meta'] ?? [];
        if (empty($og_image_meta) && empty($data['og_image'])) {
            $og_image_meta = dhanbooks_image_meta_info('assets/images/dhanbooks-logo.jpg');
        }

        $blockedDates = array_map(function ($b) {
            return $b->blocked_date;
        }, $this->dhanbooks_demo_model->get_blocked_dates(true));

        $shared = [
            'solutions_by_category' => $this->website_content_model->get_solutions_by_category(),
            'solutions_catalog'     => $this->website_content_model->get_solutions_catalog(),
            'current_nav'           => $data['current_nav'] ?? 'home',
            'og_type'               => $data['og_type'] ?? 'website',
            'og_url'                => $data['og_url'] ?? current_url(),
            'og_image'              => $default_image,
            'og_image_alt'          => $data['og_image_alt'] ?? $default_title,
            'og_image_meta'         => $og_image_meta,
            'article_meta'          => $data['article_meta'] ?? [],
            'demo_timezones'        => $this->dhanbooks_demo_model->get_supported_timezones(),
            'demo_blocked_dates'    => $blockedDates,
            'demo_allowed_weekdays' => $this->dhanbooks_demo_model->get_allowed_weekdays(),
        ];
        $view_data = array_merge($shared, $data);

        $this->load->view('website/layout/header', $view_data);
        $this->load->view('website/' . $view, $view_data);
        $this->load->view('website/layout/footer', $view_data);
    }

    public function index()
    {
        $pricing = $this->website_content_model->get_public_packages();
        $data = [
            'title'         => 'Dhan Books — Modern Cloud Accounting & Business Management Software',
            'description'   => 'Simplify your business with Dhan Books. Complete cloud accounting, invoicing, payments, CRM, projects, e-invoicing, and real-time business analytics.',
            'current_nav'   => 'home',
            'pricing'       => $pricing,
            'blogs'         => $this->website_content_model->get_blogs(['limit' => 3], true),
            'faqs'          => array_slice($this->website_content_model->get_faqs([], true), 0, 5),
            'kb_groups'     => $this->website_content_model->get_help_center_groups(),
            'og_url'        => site_url(),
            'og_image'      => dhanbooks_logo_url(),
            'og_image_meta' => dhanbooks_image_meta_info('assets/images/dhanbooks-logo.jpg'),
        ];
        $this->render('home', $data);
    }

    public function solutions()
    {
        $data = [
            'title'       => 'Business Solutions — Dhan Books',
            'description' => 'Explore all built-in accounting, invoicing, CRM, project management, automation, and reporting solutions in Dhan Books.',
            'current_nav' => 'solutions',
        ];
        $this->render('solutions', $data);
    }

    public function solution($slug = '')
    {
        $solution = $this->website_content_model->get_solution_by_slug($slug);
        if (!$solution) {
            show_404();
        }
        $data = [
            'title'       => $solution['title'] . ' — Dhan Books Solutions',
            'description' => $solution['short_desc'],
            'current_nav' => 'solutions',
            'solution'    => $solution,
        ];
        $this->render('solution_detail', $data);
    }

    public function pricing()
    {
        $pricing = $this->website_content_model->get_public_packages();
        $data = [
            'title'       => 'Pricing & Plans — Dhan Books',
            'description' => 'Transparent SaaS pricing plans synced live with Dhan Books packages. Start with a free trial and scale as your business grows.',
            'current_nav' => 'pricing',
            'pricing'     => $pricing,
            'faqs'        => $this->website_content_model->get_faqs(['category' => 'Pricing & Subscriptions'], true),
        ];
        $this->render('pricing', $data);
    }

    public function blog()
    {
        $q              = trim((string)$this->input->get('q', true));
        $category       = trim((string)$this->input->get('category', true));
        $blogs          = $this->website_content_model->get_blogs(['q' => $q, 'category' => $category], true);
        $featured_image = dhanbooks_first_raster_blog_image($blogs);

        $data = [
            'title'           => 'Blog & Insights — Dhan Books',
            'description'     => 'Articles, guides, and insights on cloud accounting, invoicing automation, CRM workflows, and business growth.',
            'current_nav'     => 'resources',
            'blogs'           => $blogs,
            'categories'      => $this->website_content_model->get_blog_categories(true),
            'active_category' => $category,
            'search_query'    => $q,
            'og_url'          => site_url('resources/blog'),
            'og_image'        => dhanbooks_blog_image_url($featured_image, true),
            'og_image_meta'   => dhanbooks_image_meta_info($featured_image ?: 'assets/images/dhanbooks-logo.jpg'),
        ];
        $this->render('blog', $data);
    }

    public function blog_post($slug = '')
    {
        $post = $this->website_content_model->get_blog_by_slug($slug, true);
        if (!$post) {
            show_404();
        }
        $related = array_values(array_filter(
            $this->website_content_model->get_blogs(['category' => $post['category'], 'limit' => 4], true),
            function ($item) use ($post) {
                return (int)$item['id'] !== (int)$post['id'];
            }
        ));
        $post_image    = trim((string)($post['image'] ?? ''));
        $og_image      = dhanbooks_blog_image_url($post_image, true);
        $og_image_meta = dhanbooks_image_meta_info(
            dhanbooks_is_raster_image_path($post_image) ? $post_image : 'assets/images/dhanbooks-logo.jpg'
        );

        $data = [
            'title'         => $post['title'] . ' — Dhan Books Blog',
            'description'   => $post['excerpt'] ?: $post['title'],
            'current_nav'   => 'resources',
            'post'          => $post,
            'related_posts' => array_slice($related, 0, 3),
            'og_type'       => 'article',
            'og_url'        => site_url('resources/blog/' . $post['slug']),
            'og_image'      => $og_image,
            'og_image_alt'  => $post['title'],
            'og_image_meta' => $og_image_meta,
            'article_meta'  => [
                'published_time' => !empty($post['published_at']) ? date('c', strtotime($post['published_at'])) : '',
                'section'        => $post['category'] ?? '',
                'author'         => $post['author_name'] ?? '',
            ],
        ];
        $this->render('blog_detail', $data);
    }

    public function help_center()
    {
        $q = trim((string)$this->input->get('q', true));
        $data = [
            'title'        => 'Help Center & Documentation — Dhan Books',
            'description'  => 'Search Dhan Books documentation, user guides, and Knowledge Base articles organized by category.',
            'current_nav'  => 'resources',
            'groups'       => $this->website_content_model->get_help_center_groups($q),
            'search_query' => $q,
            'active_slug'  => '',
        ];
        $this->render('help_center', $data);
    }

    public function help_search()
    {
        $this->help_center();
    }

    public function help_category($slug = '')
    {
        if (!$slug) {
            redirect(site_url('resources/help-center'));
        }
        $groups = $this->website_content_model->get_help_center_groups('', $slug);
        $data = [
            'title'        => (!empty($groups[0]['name']) ? $groups[0]['name'] . ' — ' : '') . 'Help Center — Dhan Books',
            'description'  => 'Browse Help Center documentation articles by category.',
            'current_nav'  => 'resources',
            'groups'       => $groups,
            'search_query' => '',
            'active_slug'  => $slug,
        ];
        $this->render('help_center', $data);
    }

    public function help_article($slug = '')
    {
        if (!$slug) {
            redirect(site_url('resources/help-center'));
        }
        $article = $this->website_content_model->get_help_article($slug);
        if (!$article) {
            show_404();
        }
        add_views_tracking('kb_article', $article->articleid);
        $data = [
            'title'            => $article->subject . ' — Dhan Books Help Center',
            'description'      => mb_substr(strip_tags($article->description), 0, 155),
            'current_nav'      => 'resources',
            'article'          => $article,
            'related_articles' => $this->knowledge_base_model->get_related_articles($article->articleid, true),
        ];
        $this->render('help_article', $data);
    }

    public function faqs()
    {
        $q        = trim((string)$this->input->get('q', true));
        $category = trim((string)$this->input->get('category', true));
        $faqs     = $this->website_content_model->get_faqs(['q' => $q, 'category' => $category], true);

        $grouped = [];
        foreach ($faqs as $faq) {
            $grouped[$faq['category']][] = $faq;
        }

        $data = [
            'title'           => 'Frequently Asked Questions — Dhan Books',
            'description'     => 'Find answers to common questions about Dhan Books accounting, invoicing, pricing packages, and security.',
            'current_nav'     => 'resources',
            'grouped_faqs'    => $grouped,
            'categories'      => $this->website_content_model->get_faq_categories(true),
            'active_category' => $category,
            'search_query'    => $q,
        ];
        $this->render('faqs', $data);
    }

    public function refund_policy()
    {
        $data = [
            'title'       => 'Refund and Cancellation Policy — Dhan Books',
            'description' => 'Read the Dhan Books subscription cancellation, trial, and refund policy.',
            'current_nav' => 'home',
        ];
        $this->render('refund_policy', $data);
    }

    // ==================== BOOK FREE DEMO ====================

    public function book_demo()
    {
        $data = [
            'title'       => 'Book a Free Live CRM Demo — Dhan Books',
            'description' => 'Schedule a personalized 30-minute walkthrough of Dhan Books accounting, GST billing, inventory, and CRM.',
            'current_nav' => 'demo',
        ];
        $this->render('book_demo', $data);
    }

    public function demo_slots()
    {
        header('Content-Type: application/json; charset=utf-8');
        $date      = trim((string) $this->input->get('date', true));
        $timezone  = trim((string) $this->input->get('timezone', true));
        $excludeId = $this->input->get('exclude_id') ? (int) $this->input->get('exclude_id') : null;

        if ($date === '') {
            $date = (new DateTimeImmutable('today', new DateTimeZone(Dhanbooks_demo_model::DEFAULT_TIMEZONE)))->format('Y-m-d');
        }

        $res = $this->dhanbooks_demo_model->get_available_slots_for_date($date, $timezone, $excludeId);
        echo json_encode($res);
    }

    public function submit_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim|min_length[2]|max_length[150]');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|trim|min_length[8]|max_length[20]');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('company_name', 'Company / Business Name', 'required|trim|min_length[2]|max_length[200]');
        $this->form_validation->set_rules('business_type', 'Business Type', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('demo_date', 'Demo Date', 'required|trim');
        $this->form_validation->set_rules('slot_id', 'Time Slot', 'required|integer|greater_than[0]');

        if ($this->form_validation->run() === false) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => trim(strip_tags(validation_errors(' ', ' '))),
            ]);
            return;
        }

        $payload = [
            'full_name'       => $this->input->post('full_name', true),
            'mobile_number'   => $this->input->post('mobile_number', true),
            'email'           => $this->input->post('email', true),
            'company_name'    => $this->input->post('company_name', true),
            'business_type'   => $this->input->post('business_type', true),
            'employees_count' => $this->input->post('employees_count', true),
            'requirements'    => $this->input->post('requirements', true),
            'demo_date'       => $this->input->post('demo_date', true),
            'slot_id'         => (int) $this->input->post('slot_id'),
            'timezone'        => $this->input->post('timezone', true),
        ];

        $res = $this->dhanbooks_demo_model->create_booking($payload);
        if (!$res['success']) {
            http_response_code(422);
            echo json_encode($res);
            return;
        }

        $b = $res['booking'];
        echo json_encode([
            'success' => true,
            'message' => $res['message'],
            'booking' => [
                'booking_code' => $b->booking_code,
                'full_name'    => $b->full_name,
                'email'        => $b->email,
                'company_name' => $b->company_name,
                'demo_date'    => $b->demo_date,
                'slot_label'   => $b->slot_label,
                'timezone'     => $b->timezone,
                'status'       => $b->status,
                'manage_url'   => site_url('book-free-demo/manage?code=' . urlencode($b->booking_code) . '&token=' . urlencode($b->manage_token)),
            ],
        ]);
    }

    public function manage_demo()
    {
        $code  = trim((string) $this->input->get_post('code', true));
        $token = trim((string) $this->input->get_post('token', true));
        $email = trim((string) $this->input->get_post('email', true));

        $booking = null;
        $error   = '';

        if ($code !== '') {
            if ($token !== '') {
                $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
            } elseif ($email !== '') {
                $candidate = $this->dhanbooks_demo_model->get_booking_by_code($code);
                if ($candidate && strtolower($candidate->email) === strtolower($email)) {
                    $booking = $candidate;
                }
            }
            if (!$booking) {
                $error = 'Booking not found or verification details did not match.';
            }
        }

        $data = [
            'title'       => 'Manage Demo Booking — Dhan Books',
            'description' => 'Reschedule or cancel your scheduled Dhan Books live CRM demo.',
            'current_nav' => 'demo',
            'booking'     => $booking,
            'lookup_code' => $code,
            'lookup_email'=> $email,
            'error_msg'   => $error,
        ];
        $this->render('demo_manage', $data);
    }

    public function reschedule_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $code    = trim((string) $this->input->post('booking_code', true));
        $token   = trim((string) $this->input->post('manage_token', true));
        $newDate = trim((string) $this->input->post('demo_date', true));
        $newSlot = (int) $this->input->post('slot_id');
        $tz      = trim((string) $this->input->post('timezone', true));

        $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid booking reference or token.']);
            return;
        }

        $res = $this->dhanbooks_demo_model->reschedule_booking($booking->id, $newDate, $newSlot, $tz, 'customer');
        if (!$res['success']) {
            http_response_code(422);
        }
        echo json_encode($res);
    }

    public function cancel_demo()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (strtoupper($this->input->method()) !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
            return;
        }

        $code   = trim((string) $this->input->post('booking_code', true));
        $token  = trim((string) $this->input->post('manage_token', true));
        $reason = trim((string) $this->input->post('reason', true));

        $booking = $this->dhanbooks_demo_model->get_booking_by_code($code, $token);
        if (!$booking) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Invalid booking reference or token.']);
            return;
        }

        $res = $this->dhanbooks_demo_model->cancel_booking($booking->id, $reason);
        echo json_encode($res);
    }

    // ==================== NEWSLETTER ====================

    public function subscribe_newsletter()
    {
        $isAjax = $this->input->is_ajax_request() || stripos((string) $this->input->get_request_header('Accept'), 'application/json') !== false;
        if (strtoupper($this->input->method()) !== 'POST') {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
                return;
            }
            redirect(site_url('#newsletter'));
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|max_length[180]');

        if ($this->form_validation->run() === false) {
            $msg = trim(strip_tags(validation_errors(' ', ' '))) ?: 'Please enter a valid email address.';
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => $msg]);
                return;
            }
            $this->session->set_flashdata('newsletter_error', $msg);
            redirect(site_url('#newsletter'));
        }

        $email = trim((string) $this->input->post('email', true));
        $res   = $this->website_content_model->subscribe_newsletter($email, $this->input->ip_address());

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($res);
            return;
        }

        $this->session->set_flashdata(!empty($res['success']) ? 'newsletter_success' : 'newsletter_error', $res['message']);
        redirect(site_url('#newsletter'));
    }
}
