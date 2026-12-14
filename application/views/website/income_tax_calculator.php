<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="db-page-hero">
    <div class="db-container">
        <div class="db-breadcrumb">
            <a href="<?= site_url(); ?>">Home</a> <span>/</span>
            <a href="<?= site_url('resources/free-business-tools'); ?>">Free Business Tools</a> <span>/</span>
            <span>Income Tax Calculator</span>
        </div>
        <h1>Free Income Tax Calculator (FY 2025-26 / 2026-27)</h1>
        <p>Compare your annual tax liability under the New Tax Regime vs. Old Tax Regime side-by-side.</p>
    </div>
</section>

<section class="db-section">
    <div class="db-container">
        <div class="db-tool-grid">
            <div class="db-card">
                <h2 style="margin:0 0 18px; font-size:1.35rem; color:#0B3558;">Income &amp; Deductions</h2>

                <div class="db-tool-field">
                    <label for="db-it-income">Gross Annual Income (₹)</label>
                    <input type="number" id="db-it-income" value="1500000" min="0" step="1000" class="db-tool-input">
                </div>

                <div class="db-tool-field">
                    <label for="db-it-80c">Section 80C Investments (PPF, ELSS, LIC) — max ₹1,50,000</label>
                    <input type="number" id="db-it-80c" value="150000" min="0" max="150000" step="1000" class="db-tool-input">
                </div>

                <div class="db-tool-field">
                    <label for="db-it-80d">Section 80D Health Insurance &amp; NPS 80CCD(1B) (₹)</label>
                    <input type="number" id="db-it-80d" value="25000" min="0" step="1000" class="db-tool-input">
                </div>

                <div class="db-tool-field" style="margin-bottom:0;">
                    <label for="db-it-hra">HRA / Home Loan Interest Exemption (Old Regime) (₹)</label>
                    <input type="number" id="db-it-hra" value="0" min="0" step="1000" class="db-tool-input">
                </div>
            </div>

            <div class="db-card db-tool-summary-card">
                <span class="db-hk-pill" style="background:rgba(255,255,255,0.14); color:#F5C443; margin-bottom:12px;">Regime Comparison</span>
                <div class="db-tool-res-row">
                    <span>New Regime Taxable Income (after ₹75,000 std. deduction)</span>
                    <strong id="db-it-new-taxable">₹14,25,000</strong>
                </div>
                <div class="db-tool-res-row">
                    <span>New Regime Total Tax (incl. 4% Cess)</span>
                    <strong id="db-it-new-tax" style="color:#F5C443;">₹0</strong>
                </div>
                <div class="db-tool-res-row">
                    <span>Old Regime Taxable Income (after deductions)</span>
                    <strong id="db-it-old-taxable">₹12,75,000</strong>
                </div>
                <div class="db-tool-res-row">
                    <span>Old Regime Total Tax (incl. 4% Cess)</span>
                    <strong id="db-it-old-tax">₹0</strong>
                </div>
                <div class="db-tool-res-grand">
                    <span id="db-it-rec-label">Recommended Regime</span>
                    <strong id="db-it-rec-val">—</strong>
                </div>

                <div style="margin-top:22px; display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="<?= site_url('solutions/virtual-cfo'); ?>" class="db-btn db-btn-outline-light" style="flex:1;">Explore Virtual CFO</a>
                    <a href="<?= site_url('book-free-demo'); ?>" data-open-demo-modal="1" class="db-btn db-btn-gold" style="flex:1;">Consult With DhanBooks</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var elInc = document.getElementById('db-it-income');
  var el80c = document.getElementById('db-it-80c');
  var el80d = document.getElementById('db-it-80d');
  var elHra = document.getElementById('db-it-hra');

  function fmt(n) {
    return '₹' + Math.round(n || 0).toLocaleString('en-IN');
  }

  function calcNewTax(taxable) {
    if (taxable <= 1200000) return 0; // Sec 87A rebate up to ₹12L under FY 2025-26/2026-27 slabs
    var slabs = [
      [400000, 0],
      [400000, 0.05],
      [400000, 0.10],
      [400000, 0.15],
      [400000, 0.20],
      [400000, 0.25],
      [Infinity, 0.30]
    ];
    var rem = taxable, tax = 0;
    for (var i = 0; i < slabs.length; i++) {
      var chunk = Math.min(rem, slabs[i][0]);
      tax += chunk * slabs[i][1];
      rem -= chunk;
      if (rem <= 0) break;
    }
    return tax * 1.04;
  }

  function calcOldTax(taxable) {
    if (taxable <= 500000) return 0; // Sec 87A rebate
    var tax = 0;
    if (taxable > 1000000) {
      tax += (taxable - 1000000) * 0.30 + 112500;
    } else if (taxable > 500000) {
      tax += (taxable - 500000) * 0.20 + 12500;
    }
    return tax * 1.04;
  }

  function recalc() {
    var inc = Math.max(0, parseFloat(elInc.value) || 0);
    var d80c = Math.min(150000, Math.max(0, parseFloat(el80c.value) || 0));
    var d80d = Math.max(0, parseFloat(el80d.value) || 0);
    var dHra = Math.max(0, parseFloat(elHra.value) || 0);

    var newTaxable = Math.max(0, inc - 75000);
    var oldTaxable = Math.max(0, inc - 50000 - d80c - d80d - dHra);

    var newTax = calcNewTax(newTaxable);
    var oldTax = calcOldTax(oldTaxable);

    document.getElementById('db-it-new-taxable').textContent = fmt(newTaxable);
    document.getElementById('db-it-old-taxable').textContent = fmt(oldTaxable);
    document.getElementById('db-it-new-tax').textContent = fmt(newTax);
    document.getElementById('db-it-old-tax').textContent = fmt(oldTax);

    var diff = Math.abs(newTax - oldTax);
    if (newTax <= oldTax) {
      document.getElementById('db-it-rec-label').textContent = 'New Regime Saves You';
      document.getElementById('db-it-rec-val').textContent = fmt(diff);
    } else {
      document.getElementById('db-it-rec-label').textContent = 'Old Regime Saves You';
      document.getElementById('db-it-rec-val').textContent = fmt(diff);
    }
  }

  [elInc, el80c, el80d, elHra].forEach(function (el) { el.addEventListener('input', recalc); });
  recalc();
});
</script>
