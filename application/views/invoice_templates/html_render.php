<?php
defined('BASEPATH') or exit('No direct script access allowed');

$cssVersion = @filemtime(FCPATH . 'assets/css/invoice-templates.css') ?: '1.0';
$slug       = $tpl['template'];
$paperSize  = $tpl['meta']['paper_size'];
?>
<link rel="stylesheet" href="<?= e(base_url('assets/css/invoice-templates.css')) . '?v=' . $cssVersion; ?>" />
<div class="db-inv-sheet db-inv-tpl-<?= e($slug); ?> db-paper-<?= e($paperSize); ?>" data-template="<?= e($slug); ?>" data-paper="<?= e($paperSize); ?>">
    <?php
    $tplViewFile = __DIR__ . '/html/' . $slug . '.php';
    if (!file_exists($tplViewFile)) {
        $tplViewFile = __DIR__ . '/html/simple.php';
    }
    include $tplViewFile;
    ?>
</div>
