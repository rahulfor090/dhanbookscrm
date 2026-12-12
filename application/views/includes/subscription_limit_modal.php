<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Reusable Dynamic Subscription Limit & Upgrade Popup -->
<div class="modal fade" id="dbSubscriptionLimitModal" tabindex="-1" role="dialog" aria-labelledby="dbLimitModalTitle" style="z-index: 10060;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius:16px; overflow:hidden; border:0; box-shadow:0 24px 60px rgba(15,23,42,0.22);">
            <div class="modal-header" style="background:linear-gradient(135deg,#0B3558 0%,#1E3A8A 100%); color:#FFFFFF; padding:20px 24px; border-bottom:0;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#FFFFFF; opacity:0.85;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div style="display:flex; align-items:center; gap:12px;">
                    <div style="width:42px; height:42px; border-radius:10px; background:rgba(245,196,67,0.18); color:#F5C443; display:flex; align-items:center; justify-content:center; font-size:18px;">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div>
                        <h4 class="modal-title" id="dbLimitModalTitle" style="margin:0; font-weight:800; color:#FFFFFF;">User Limit Reached!</h4>
                        <small id="dbLimitModalPlanTag" style="color:rgba(255,255,255,0.8);">Subscription Limit Notification</small>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding:24px; background:#F8FAFC;">
                <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:18px; margin-bottom:18px;">
                    <p id="dbLimitModalMessage" style="font-size:15px; font-weight:600; color:#0F172A; margin:0 0 8px;"></p>
                    <p id="dbLimitModalUpgradeMessage" style="font-size:13.5px; color:#475569; margin:0 0 14px;"></p>

                    <div class="row" id="dbLimitModalStats">
                        <div class="col-xs-3">
                            <small class="text-muted">Current Package</small>
                            <div id="dbLimitStatPlan" style="font-weight:700; color:#0B3558;">-</div>
                        </div>
                        <div class="col-xs-3">
                            <small class="text-muted">Allowed Limit</small>
                            <div id="dbLimitStatAllowed" style="font-weight:700; color:#0F172A;">-</div>
                        </div>
                        <div class="col-xs-3">
                            <small class="text-muted">Current Usage</small>
                            <div id="dbLimitStatUsed" style="font-weight:700; color:#DC2626;">-</div>
                        </div>
                        <div class="col-xs-3">
                            <small class="text-muted">Remaining</small>
                            <div id="dbLimitStatRemaining" style="font-weight:700; color:#059669;">0</div>
                        </div>
                    </div>
                </div>

                <h5 style="font-weight:700; color:#0F172A; margin:0 0 12px;">Available Upgrade Plans</h5>
                <div class="row" id="dbLimitUpgradeCards"></div>
            </div>
            <div class="modal-footer" style="background:#FFFFFF; border-top:1px solid #E2E8F0; padding:14px 24px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                <a href="<?= e(dhanbooks_upgrade_packages_url()); ?>" id="dbLimitViewPackagesBtn" class="btn btn-default">
                    <i class="fa-solid fa-layer-group"></i> View Packages
                </a>
                <div style="display:flex; gap:8px;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a href="<?= e(dhanbooks_upgrade_action_url()); ?>" id="dbLimitUpgradePrimaryBtn" class="btn btn-primary" style="background:#4F46E5; border-color:#4F46E5; font-weight:700;">
                        <i class="fa-solid fa-arrow-up-right-dots"></i> Upgrade Package
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
