(function (window, document) {
  "use strict";

  function initDbInvoiceTemplates($) {
    if (!$ || window.__dbInvoiceTemplatesBound) {
      return;
    }
    window.__dbInvoiceTemplatesBound = true;

    var state = {
      activeWidget: null,
      previewTemplate: "simple",
      previewMode: "form", // 'form' | 'toolbar'
      invoiceId: 0,
      canEdit: true,
      lastHtml: "",
      lastPaper: "A4",
      cssHref: ""
    };

    function getFormElement($widget) {
      var $form = $widget ? $widget.closest("form.invoice-form, form._transaction_form") : $();
      if (!$form.length) {
        $form = $("#invoice-form");
      }
      if (!$form.length) {
        $form = $("form.invoice-form").first();
      }
      return $form;
    }

    function collectFormPayload($form, templateSlug) {
      var fields = $form.serializeArray();
      var currencyVal = $form.find('select[name="currency"]').val();
      if (currencyVal) {
        var hasCurrency = fields.some(function (f) {
          return f.name === "currency";
        });
        if (!hasCurrency) {
          fields.push({ name: "currency", value: currencyVal });
        }
      }

      fields = fields.filter(function (f) {
        return f.name !== "invoice_template";
      });
      fields.push({ name: "invoice_template", value: templateSlug });
      fields.push({ name: "live_form", value: "1" });

      var mergeCurrent = $form.find('input[name="merge_current_invoice"]').val();
      if (mergeCurrent) {
        fields.push({ name: "invoice_id", value: mergeCurrent });
      }

      if (typeof csrfData !== "undefined" && csrfData.token_name) {
        var hasCsrf = fields.some(function (f) {
          return f.name === csrfData.token_name;
        });
        if (!hasCsrf) {
          fields.push({ name: csrfData.token_name, value: csrfData.hash });
        }
      }

      return fields;
    }

    function closeWidgetDropdown($widget) {
      if (!$widget || !$widget.length) return;
      $widget.find(".db-tpl-dropdown.open").removeClass("open");
      if ($widget.hasClass("db-tpl-dropdown")) {
        $widget.removeClass("open");
      }
      $widget.closest(".db-tpl-dropdown.open").removeClass("open");
      $widget.find('[data-toggle="dropdown"]').attr("aria-expanded", "false");
    }

    function syncWidgetUI($widget, templateSlug) {
      if (!$widget || !$widget.length) return;

      var $card = $widget.find('.db-tpl-card[data-template="' + templateSlug + '"]');
      var tplName = $card.data("name") || templateSlug;
      var paper = $card.data("paper") || "A4";

      $widget.find("#invoice_template, .db-tpl-toolbar-selected-input").val(templateSlug);
      $widget.find(".db-tpl-current-name").text(tplName);
      var $pill = $widget.find(".db-tpl-current-paper");
      $pill.text(paper).toggleClass("is-a5", paper === "A5");

      $widget.find(".db-tpl-card").removeClass("is-selected");
      $widget.find(".db-tpl-btn-select").text("Select");

      $card.addClass("is-selected");
      $card.find(".db-tpl-btn-select").text("Selected");

      var $sub = $widget.find(".db-tpl-toolbar-sub");
      if ($sub.length) {
        $sub.html(
          "Selected: <strong>" +
            $("<div>").text(tplName).html() +
            " (" +
            $("<div>").text(paper).html() +
            ")</strong> &mdash; Click Preview to view with your live invoice data"
        );
      }
    }

    function updatePreviewPdfLinks(invoiceId, templateSlug) {
      var $previewRoot = $("#invoice");
      if (!$previewRoot.length) return;
      $previewRoot.find('a[href*="invoices/pdf/' + invoiceId + '"]').each(function () {
        var href = $(this).attr("href") || "";
        href = href.replace(/([?&])template=[^&]+(&|$)/, function (_, p1, p2) {
          return p2 === "&" ? p1 : "";
        });
        href = href.replace(/[?&]$/, "");
        var sep = href.indexOf("?") === -1 ? "?" : "&";
        $(this).attr("href", href + sep + "template=" + encodeURIComponent(templateSlug));
      });
    }

    function loadPreviewIntoTab(invoiceId, templateSlug) {
      $.post(admin_url + "invoices/preview_template", {
        invoice_id: invoiceId,
        invoice_template: templateSlug,
        live_form: "0"
      }).done(function (res) {
        var data = typeof res === "string" ? JSON.parse(res) : res;
        if (data && data.success && data.html) {
          var $target = $("#tab_invoice #db-invoice-template-container");
          if ($target.length) {
            $target.html(data.html);
          } else {
            $("#tab_invoice #invoice-preview").html(data.html);
          }
        }
      });
    }

    function applyTemplateSelection($widget, templateSlug, shouldClose) {
      var mode = $widget.data("mode") || "form";
      var invoiceId = parseInt($widget.data("invoice-id"), 10) || 0;
      var canEdit = String($widget.data("can-edit")) !== "0";

      syncWidgetUI($widget, templateSlug);

      if (shouldClose) {
        closeWidgetDropdown($widget);
      }

      if (mode === "form") {
        var $card = $widget.find('.db-tpl-card[data-template="' + templateSlug + '"]');
        var tplName = $card.data("name") || templateSlug;
        if (typeof alert_float === "function") {
          alert_float("success", "Template selected: " + tplName);
        }
        return;
      }

      if (mode === "toolbar" && invoiceId > 0) {
        if (canEdit) {
          $.post(admin_url + "invoices/update_template/" + invoiceId, {
            invoice_template: templateSlug
          })
            .done(function (res) {
              var data = typeof res === "string" ? JSON.parse(res) : res;
              if (data && data.success) {
                if (data.html) {
                  var $target = $("#tab_invoice #db-invoice-template-container");
                  if ($target.length) {
                    $target.html(data.html);
                  } else {
                    $("#tab_invoice #invoice-preview").html(data.html);
                  }
                }
                updatePreviewPdfLinks(invoiceId, templateSlug);
                if (typeof alert_float === "function") {
                  alert_float("success", "Invoice template updated to " + (data.template_name || templateSlug));
                }
              }
            })
            .fail(function () {
              if (typeof alert_float === "function") {
                alert_float("warning", "Could not save invoice template.");
              }
            });
        } else {
          updatePreviewPdfLinks(invoiceId, templateSlug);
          loadPreviewIntoTab(invoiceId, templateSlug);
        }
      }
    }

    function openPreviewModal($widget, templateSlug) {
      state.activeWidget = $widget;
      state.previewMode = $widget.data("mode") || "form";
      state.invoiceId = parseInt($widget.data("invoice-id"), 10) || 0;
      state.canEdit = String($widget.data("can-edit")) !== "0";
      state.previewTemplate = templateSlug || "simple";

      var $modal = $("#db-invoice-preview-modal");
      if (!$modal.length) return;

      $modal.modal("show");
      renderModalPreview(state.previewTemplate);
    }

    function renderModalPreview(templateSlug) {
      state.previewTemplate = templateSlug;
      var $modal = $("#db-invoice-preview-modal");
      var $pill = $modal.find('.db-preview-pill[data-template="' + templateSlug + '"]');

      $modal.find(".db-preview-pill").removeClass("active");
      $pill.addClass("active");

      var name = $pill.data("name") || templateSlug;
      var paperLabel = $pill.data("paper") || "A4 Portrait";
      $("#db-preview-modal-tpl-name").text(name);
      $("#db-preview-modal-paper-badge")
        .text(paperLabel)
        .toggleClass("is-a5", paperLabel.indexOf("A5") !== -1);

      var $useBtn = $("#db-preview-use-btn");
      if (state.previewMode === "toolbar" && !state.canEdit) {
        $useBtn.hide();
      } else {
        $useBtn.show();
      }

      var $stage = $("#db-preview-modal-stage");
      $stage.html(
        '<div class="db-preview-loader"><i class="fa-solid fa-spinner fa-spin fa-2x tw-mb-2"></i><span>Rendering ' +
          $("<div>").text(name).html() +
          " template preview...</span></div>"
      );

      var postData;
      if (state.previewMode === "form") {
        var $form = getFormElement(state.activeWidget);
        postData = collectFormPayload($form, templateSlug);
      } else {
        postData = {
          invoice_id: state.invoiceId,
          invoice_template: templateSlug,
          live_form: "0"
        };
      }

      $.post(admin_url + "invoices/preview_template", postData)
        .done(function (res) {
          var data = typeof res === "string" ? JSON.parse(res) : res;
          if (data && data.success) {
            state.lastHtml = data.html;
            state.lastPaper = (data.meta && data.meta.paper_size) || "A4";
            $stage.html(data.html);
            var $link = $stage.find('link[rel="stylesheet"]').first();
            if ($link.length) {
              state.cssHref = $link.attr("href");
            }
          } else {
            $stage.html('<div class="alert alert-warning">Unable to render preview.</div>');
          }
        })
        .fail(function (xhr) {
          var msg = "Failed to load invoice preview.";
          if (xhr && xhr.status === 403) {
            msg = "Access denied.";
          }
          $stage.html('<div class="alert alert-danger">' + msg + "</div>");
        });
    }

    function printPreviewHtml() {
      var htmlContent = $("#db-preview-modal-stage").html();
      if (!htmlContent) return;

      var isA5 = state.lastPaper === "A5";
      var pageRule = isA5
        ? "@page { size: A5 landscape; margin: 7mm; }"
        : "@page { size: A4 portrait; margin: 10mm; }";
      var cssTag = state.cssHref
        ? '<link rel="stylesheet" href="' + state.cssHref + '" />'
        : "";

      var win = window.open("", "_blank", "width=960,height=780");
      if (!win) {
        window.print();
        return;
      }

      win.document.open();
      win.document.write(
        "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Invoice Print Preview</title>" +
          cssTag +
          "<style>" +
          pageRule +
          "body{margin:0;padding:10px;background:#fff;-webkit-print-color-adjust:exact;print-color-adjust:exact;}" +
          ".db-inv-sheet{box-shadow:none !important;margin:0 auto !important;}" +
          "@media print{body{padding:0;}}" +
          "</style></head><body>" +
          htmlContent +
          "</body></html>"
      );
      win.document.close();
      win.focus();
      setTimeout(function () {
        win.print();
      }, 350);
    }

    function downloadPreviewPdf() {
      if (state.previewMode === "toolbar" && state.invoiceId > 0) {
        window.location.href =
          admin_url +
          "invoices/pdf/" +
          state.invoiceId +
          "?template=" +
          encodeURIComponent(state.previewTemplate);
        return;
      }

      var $form = getFormElement(state.activeWidget);
      var fields = collectFormPayload($form, state.previewTemplate);
      var $pdfForm = $("#db-invoice-preview-pdf-form");
      $pdfForm.empty();

      $.each(fields, function (_, field) {
        $pdfForm.append(
          $("<input>", {
            type: "hidden",
            name: field.name,
            value: field.value
          })
        );
      });

      $pdfForm.trigger("submit");
    }

    // Keep dropdown open when clicking empty whitespace inside the grid
    $(document).on("click", ".db-tpl-dropdown-menu", function (e) {
      e.stopPropagation();
    });

    // Select button inside template card
    $(document).on("click", ".db-tpl-btn-select", function (e) {
      e.preventDefault();
      e.stopPropagation();
      var $widget = $(this).closest("[data-db-tpl-widget]");
      var tpl = $(this).data("template");
      applyTemplateSelection($widget, tpl, true);
    });

    // Clicking card body (outside buttons) also selects it
    $(document).on("click", ".db-tpl-card", function (e) {
      if ($(e.target).closest("button").length) return;
      var $widget = $(this).closest("[data-db-tpl-widget]");
      var tpl = $(this).data("template");
      applyTemplateSelection($widget, tpl, true);
    });

    // Preview button inside template card
    $(document).on("click", ".db-tpl-btn-preview", function (e) {
      e.preventDefault();
      e.stopPropagation();
      var $widget = $(this).closest("[data-db-tpl-widget]");
      var tpl = $(this).data("template");
      closeWidgetDropdown($widget);
      openPreviewModal($widget, tpl);
    });

    // Top "Preview" button next to dropdown
    $(document).on("click", ".db-tpl-open-current-preview", function (e) {
      e.preventDefault();
      var $widget = $(this).closest("[data-db-tpl-widget]");
      var currentTpl =
        $widget.find("#invoice_template, .db-tpl-toolbar-selected-input").val() || "simple";
      openPreviewModal($widget, currentTpl);
    });

    // Switch template inside Preview Modal
    $(document).on("click", "#db-preview-modal-switcher .db-preview-pill", function (e) {
      e.preventDefault();
      var tpl = $(this).data("template");
      renderModalPreview(tpl);
    });

    // "Use This Template" inside Preview Modal
    $(document).on("click", "#db-preview-use-btn", function (e) {
      e.preventDefault();
      if (state.activeWidget && state.activeWidget.length) {
        applyTemplateSelection(state.activeWidget, state.previewTemplate, true);
      }
      $("#db-invoice-preview-modal").modal("hide");
    });

    // Print & Download PDF inside Preview Modal
    $(document).on("click", "#db-preview-print-btn", function (e) {
      e.preventDefault();
      printPreviewHtml();
    });

    $(document).on("click", "#db-preview-pdf-btn", function (e) {
      e.preventDefault();
      downloadPreviewPdf();
    });
  }

  if (typeof window.jQuery !== "undefined") {
    initDbInvoiceTemplates(window.jQuery);
  } else {
    document.addEventListener("DOMContentLoaded", function () {
      if (typeof window.jQuery !== "undefined") {
        initDbInvoiceTemplates(window.jQuery);
      }
    });
  }
})(window, document);
