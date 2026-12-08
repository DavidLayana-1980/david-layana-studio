(function ($) {
  "use strict";

  $(function () {
    // 1. Pestañas en Studio Admin
    var $tabButtons = $(".studio-tab-btn");
    var $tabPanels = $(".studio-tab-panel");

    if ($tabButtons.length && $tabPanels.length) {
      var activateTab = function (tabId) {
        $tabButtons.each(function () {
          var isMatch = $(this).data("tab") === tabId;
          $(this)
            .toggleClass("is-active", isMatch)
            .attr("aria-selected", String(isMatch));
        });
        $tabPanels.each(function () {
          var isMatch = $(this).data("tab-panel") === tabId;
          $(this).toggleClass("is-active", isMatch);
        });
      };

      var initialHash = window.location.hash.replace(/^#tab-/, "");
      if (
        initialHash &&
        $tabButtons.filter('[data-tab="' + initialHash + '"]').length
      ) {
        activateTab(initialHash);
      }

      $tabButtons.on("click", function () {
        var tabId = String($(this).data("tab") || "general");
        activateTab(tabId);
        if (window.history && window.history.replaceState) {
          window.history.replaceState(null, "", "#tab-" + tabId);
        }
      });
    }

    // 2. Selector de imagen única (wp.media) en Studio Admin y Metabox Work
    $(document).on("click", ".studio-media-select", function (e) {
      e.preventDefault();
      if (typeof wp === "undefined" || !wp.media) return;

      var $control = $(this).closest(".studio-media-control");
      var $input = $control.find(".studio-media-id");
      var $previewWrap = $control.find(".studio-media-preview-wrap");
      var $previewImg = $control.find(".studio-media-preview");
      var $removeBtn = $control.find(".studio-media-remove");
      var title = $(this).data("title") || "Seleccionar imagen";

      var frame = wp.media({
        title: title,
        button: { text: "Usar esta imagen" },
        library: { type: "image" },
        multiple: false,
      });

      frame.on("select", function () {
        var attachment = frame.state().get("selection").first().toJSON();
        if (!attachment || !attachment.id) return;
        var url =
          attachment.sizes && attachment.sizes.medium
            ? attachment.sizes.medium.url
            : attachment.url;
        $input.val(attachment.id);
        $previewImg.attr("src", url);
        $previewWrap.show();
        $removeBtn.show();
      });

      frame.open();
    });

    $(document).on("click", ".studio-media-remove", function (e) {
      e.preventDefault();
      var $control = $(this).closest(".studio-media-control");
      $control.find(".studio-media-id").val("0");
      $control.find(".studio-media-preview").attr("src", "");
      $control.find(".studio-media-preview-wrap").hide();
      $(this).hide();
    });

    // 3. Selector múltiple de Biblioteca de Medios para _work_gallery
    $(document).on("click", ".studio-gallery-add", function (e) {
      e.preventDefault();
      if (typeof wp === "undefined" || !wp.media) return;

      var targetSelector = $(this).data("target") || "#work_gallery";
      var $textarea = $(targetSelector);
      var $thumbs = $("#studioGalleryThumbs");

      var frame = wp.media({
        title: "Añadir capturas a la galería del Caso de Estudio",
        button: { text: "Añadir a la galería" },
        library: { type: "image" },
        multiple: true,
      });

      frame.on("select", function () {
        var selection = frame.state().get("selection").toJSON();
        if (!selection || !selection.length) return;

        var existingLines = ($textarea.val() || "")
          .split(/\r?\n/)
          .map(function (line) {
            return line.trim();
          })
          .filter(Boolean);

        selection.forEach(function (att) {
          if (!att || !att.id) return;
          var idStr = String(att.id);
          if (existingLines.indexOf(idStr) === -1) {
            existingLines.push(idStr);
            if ($thumbs.length) {
              var thumbUrl =
                att.sizes && att.sizes.thumbnail
                  ? att.sizes.thumbnail.url
                  : att.url;
              $thumbs.append(
                $("<img>", {
                  src: thumbUrl,
                  alt: att.alt || att.title || "",
                }),
              );
            }
          }
        });

        $textarea.val(existingLines.join("\n"));
      });

      frame.open();
    });

    $(document).on("click", ".studio-gallery-clear", function (e) {
      e.preventDefault();
      var targetSelector = $(this).data("target") || "#work_gallery";
      $(targetSelector).val("");
      $("#studioGalleryThumbs").empty();
    });
  });
})(jQuery);