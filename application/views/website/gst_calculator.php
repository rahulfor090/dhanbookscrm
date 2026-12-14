<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url('resources/free-business-tools'); ?>">Free Business Tools</a> <span>/</span>
            <span>GST Calculator</span>
        </div>
        <h1>Free Online GST Calculator</h1>
        <p>Instantly compute GST-exclusive and GST-inclusive invoice totals with CGST, SGST, and IGST breakdowns.</p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <div class="db-tool-grid">
            <div class="db-card">
                <h2 style="margin:0 0 18px; font-size:1.35rem; color:#0B3558;">Enter Amount &amp; GST Rate</h2>

                <div class="db-tool-field">
                    <label>Tax Calculation Mode</label>
                    <div class="db-tool-seg">
                        <button type="button" class="db-seg-btn is-active" data-gst-mode="exclusive">GST Exclusive (+ GST)</button>
                        <button type="button" class="db-seg-btn" data-gst-mode="inclusive">GST Inclusive (Extract GST)</button>
                    </div>
                </div>

                <div class="db-tool-field">
                    <label for="db-gst-amount">Amount (₹)</label>
                    <input type="number" id="db-gst-amount" value="10000" min="0" step="0.01" class="db-tool-input">
                </div>

                <div class="db-tool-field">
                    <label>GST Slab (%)</label>
                    <div class="db-tool-slabs">
                        <?php foreach ([0, 3, 5, 12, 18, 28] as $rate) { ?>
                        <button type="button" class="db-slab-btn<?= $rate === 18 ? ' is-active' : ''; ?>" data-gst-rate="<?= $rate; ?>"><?= $rate; ?>%</button>
                        <?php } ?>
                    </div>
                    <input type="number" id="db-gst-rate" value="18" min="0" max="100" step="0.1" class="db-tool-input" style="margin-top:10px;" placeholder="Or enter custom %">
                </div>

                <div class="db-tool-field" style="margin-bottom:0;">
                    <label>Supply Type</label>
                    <div class="db-tool-seg">
                        <button type="button" class="db-seg-btn is-active" data-gst-supply="intra">Intra-State (CGST + SGST)</button>
                        <button type="button" class="db-seg-btn" data-gst-supply="inter">Inter-State (IGST)</button>
                    </div>
                </div>
            </div>

            <div class="db-card db-tool-summary-card">
                <span class="db-hk-pill" style="background:rgba(255,255,255,0.14); color:#F5C443; margin-bottom:12px;">Live Calculation</span>
                <div class="db-tool-res-row">
                    <span>Net Taxable Value</span>
                    <strong id="db-gst-net">₹10,000.00</strong>
                </div>
                <div class="db-tool-res-row" id="db-gst-split-row-1">
                    <span id="db-gst-label-1">CGST (9%)</span>
                    <strong id="db-gst-val-1">₹900.00</strong>
                </div>
                <div class="db-tool-res-row" id="db-gst-split-row-2">
                    <span id="db-gst-label-2">SGST (9%)</span>
                    <strong id="db-gst-val-2">₹900.00</strong>
                </div>
                <div class="db-tool-res-row">
                    <span>Total GST</span>
                    <strong id="db-gst-total-tax">₹1,800.00</strong>
                </div>
                <div class="db-tool-res-grand">
                    <span>Gross Invoice Total</span>
                    <strong id="db-gst-gross">₹11,800.00</strong>
                </div>

                <div style="margin-top:22px; display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="<?= site_url('resources/invoice-templates'); ?>" class="db-btn db-btn-outline-light" style="flex:1;">Preview Invoice Layouts</a>
                    <a href="<?= site_url('authentication/register'); ?>" class="db-btn db-btn-gold" style="flex:1;">Create GST Bills Free</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var mode = 'exclusive';
  var supply = 'intra';
  var amtEl = document.getElementById('db-gst-amount');
  var rateEl = document.getElementById('db-gst-rate');

  function fmt(n) {
    return '₹' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function recalc() {
    var amt = Math.max(0, parseFloat(amtEl.value) || 0);
    var rate = Math.max(0, parseFloat(rateEl.value) || 0);
    var net = 0, tax = 0, gross = 0;

    if (mode === 'exclusive') {
      net = amt;
      tax = (amt * rate) / 100;
      gross = net + tax;
    } else {
      gross = amt;
      net = rate > 0 ? (amt / (1 + rate / 100)) : amt;
      tax = gross - net;
    }

    document.getElementById('db-gst-net').textContent = fmt(net);
    document.getElementById('db-gst-total-tax').textContent = fmt(tax);
    document.getElementById('db-gst-gross').textContent = fmt(gross);

    var row2 = document.getElementById('db-gst-split-row-2');
    if (supply === 'intra') {
      row2.style.display = 'flex';
      document.getElementById('db-gst-label-1').textContent = 'CGST (' + (rate / 2) + '%)';
      document.getElementById('db-gst-label-2').textContent = 'SGST (' + (rate / 2) + '%)';
      document.getElementById('db-gst-val-1').textContent = fmt(tax / 2);
      document.getElementById('db-gst-val-2').textContent = fmt(tax / 2);
    } else {
      row2.style.display = 'none';
      document.getElementById('db-gst-label-1').textContent = 'IGST (' + rate + '%)';
      document.getElementById('db-gst-val-1').textContent = fmt(tax);
    }
  }

  document.querySelectorAll('[data-gst-mode]').forEach(function (b) {
    b.addEventListener('click', function () {
      mode = b.getAttribute('data-gst-mode');
      document.querySelectorAll('[data-gst-mode]').forEach(function (x) { x.classList.remove('is-active'); });
      b.classList.add('is-active');
      recalc();
    });
  });

  document.querySelectorAll('[data-gst-supply]').forEach(function (b) {
    b.addEventListener('click', function () {
      supply = b.getAttribute('data-gst-supply');
      document.querySelectorAll('[data-gst-supply]').forEach(function (x) { x.classList.remove('is-active'); });
      b.classList.add('is-active');
      recalc();
    });
  });

  document.querySelectorAll('[data-gst-rate]').forEach(function (b) {
    b.addEventListener('click', function () {
      rateEl.value = b.getAttribute('data-gst-rate');
      document.querySelectorAll('[data-gst-rate]').forEach(function (x) { x.classList.remove('is-active'); });
      b.classList.add('is-active');
      recalc();
    });
  });

  amtEl.addEventListener('input', recalc);
  rateEl.addEventListener('input', recalc);
  recalc();
});
</script>
