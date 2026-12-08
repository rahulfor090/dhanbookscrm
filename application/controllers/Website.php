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
    }

    private function render($view, $data = [])
    {
        $default_title = $data['title'] ?? 'Dhan Books — Cloud Accounting & Business Management';
        $default_image = $data['og_image'] ?? dhanbooks_logo_url();
        $og_image_meta = $data['og_image_meta'] ?? [];
        if (empty($og_image_meta) && empty($data['og_image'])) {
            $og_image_meta = dhanbooks_image_meta_info('assets/images/dhanbooks-logo.jpg');
        }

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
}
