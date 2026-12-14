<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url('resources/free-business-tools'); ?>">Free Business Tools</a> <span>/</span>
            <span>Invoice Templates</span>
        </div>
        <h1>Invoice Design Templates (8 A4 &amp; A5 Layouts)</h1>
        <p>Explore and preview every GST &amp; BillBook invoice design layout live. Click any layout below to display its full design preview.</p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <!-- Template Selector Cards -->
        <div class="db-tpl-showcase-grid" role="tablist" aria-label="Invoice Design Layouts">
            <?php foreach ($templates as $slug => $meta) {
                $isActive = ($slug === $active_slug);
            ?>
            <button type="button"
                    class="db-tpl-showcase-card<?= $isActive ? ' is-active' : ''; ?>"
                    data-pub-tpl-btn="<?= e($slug); ?>"
                    data-pub-tpl-name="<?= e($meta['name']); ?>"
                    data-pub-tpl-paper="<?= e($meta['paper_label']); ?>">
                <div class="db-tpl-showcase-thumb">
                    <img src="<?= e($meta['thumbnail_url']); ?>" alt="<?= e($meta['name']); ?> Invoice Template" loading="lazy">
                </div>
                <div class="db-tpl-showcase-meta">
                    <span class="db-tpl-showcase-name"><?= e($meta['name']); ?></span>
                    <span class="db-tpl-showcase-pill"><?= e($meta['paper_size']); ?></span>
                </div>
                <p class="db-tpl-showcase-desc"><?= e($meta['description']); ?></p>
            </button>
            <?php } ?>
        </div>

        <!-- Live Invoice Design Layout Display Stage -->
        <div class="db-tpl-live-stage">
            <div class="db-tpl-live-bar">
                <div>
                    <span style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:#4F46E5; display:block;">Live Invoice Design Layout</span>
                    <h2 id="db-pub-tpl-heading" style="margin:2px 0 0; font-size:1.35rem; color:#0B3558;">
                        <?= e($templates[$active_slug]['name'] ?? 'Simple'); ?> (<?= e($templates[$active_slug]['paper_label'] ?? 'A4 Portrait'); ?>)
                    </h2>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                    <button type="button" id="db-pub-tpl-print-btn" class="db-btn db-btn-outline db-btn-sm">
                        <i class="fa-solid fa-print"></i> Print Layout
                    </button>
                    <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold db-btn-sm">
                        Use This Layout Free <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="db-tpl-live-canvas" id="db-pub-tpl-canvas">
                <?php foreach ($rendered_templates as $slug => $html) { ?>
                <div class="db-pub-tpl-panel" data-pub-tpl-panel="<?= e($slug); ?>" style="<?= $slug === $active_slug ? '' : 'display:none;'; ?>">
                    <?= $html; ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var btns = document.querySelectorAll('[data-pub-tpl-btn]');
  var panels = document.querySelectorAll('[data-pub-tpl-panel]');
  var heading = document.getElementById('db-pub-tpl-heading');
  var printBtn = document.getElementById('db-pub-tpl-print-btn');

  btns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var slug = btn.getAttribute('data-pub-tpl-btn');
      var name = btn.getAttribute('data-pub-tpl-name');
      var paper = btn.getAttribute('data-pub-tpl-paper');

      btns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');

      panels.forEach(function (p) {
        p.style.display = p.getAttribute('data-pub-tpl-panel') === slug ? 'block' : 'none';
      });
      if (heading) {
        heading.textContent = name + ' (' + paper + ')';
      }
    });
  });

  if (printBtn) {
    printBtn.addEventListener('click', function () {
      window.print();
    });
  }
});
</script>
