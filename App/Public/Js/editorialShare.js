/**
 * Módulo ES Vanilla de interactividad editorial para El Profeta del Código.
 * Gestiona: menú móvil accesible, impresión de artículo, copia de enlace,
 * registro de compartidos vía CSRF/httpRequest y confirmación en formularios destructivos.
 */

/**
 * Inicializa las interacciones editoriales del periódico.
 *
 * @returns {void}
 */
export function editorialShare() {
  initPrintButtons();
  initShareTracking();
  initConfirmForms();
  initQuickTags();
  initBreakingRotator();
}

/**
 * Permite imprimir el despacho actual sin scripts inline en las vistas.
 *
 * @returns {void}
 */
function initPrintButtons() {
  document.querySelectorAll("[data-print-article]").forEach((btn) => {
    if (btn.dataset.npPrintBound === "1") return;
    btn.dataset.npPrintBound = "1";
    btn.addEventListener("click", () => window.print());
  });
}

/**
 * Registra clics de compartir en redes compatibles y copia de enlace directo.
 *
 * @returns {void}
 */
function initShareTracking() {
  document.querySelectorAll("[data-share-panel]").forEach((panel) => {
    if (panel.dataset.npShareBound === "1") return;
    panel.dataset.npShareBound = "1";

    const endpoint = panel.dataset.shareEndpoint || "";
    const counterEl = panel.querySelector("[data-share-counter]");

    const reportShare = async (network) => {
      if (!endpoint) return;
      try {
        const res = await httpRequest(endpoint, {
          method: "POST",
          body: { network },
        });
        if (res && res.data && typeof res.data.shares_count === "number" && counterEl) {
          const formatted = res.data.shares_count.toLocaleString("es-CL");
          counterEl.textContent = counterEl.textContent.replace(/[\d.,]+/, formatted);
        }
      } catch (_err) {
        // Silencioso: nunca bloquea el flujo real de compartir
      }
    };

    panel.querySelectorAll("[data-share-network]").forEach((link) => {
      link.addEventListener("click", () => {
        const network = link.dataset.shareNetwork || "x";
        reportShare(network);
      });
    });

    const copyBtn = panel.querySelector("[data-copy-url]");
    if (copyBtn) {
      copyBtn.addEventListener("click", async () => {
        const url = copyBtn.dataset.copyUrl || window.location.href;
        const copiedLabel = copyBtn.dataset.copiedText || "Enlace copiado";
        try {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(url);
          }
          const span = copyBtn.querySelector("span");
          if (span) {
            const prev = span.textContent;
            span.textContent = copiedLabel;
            window.setTimeout(() => {
              span.textContent = prev;
            }, 2200);
          }
          reportShare("copy");
        } catch (_err) {
          // Fallback silencioso
        }
      });
    }
  });
}

/**
 * Intercepta formularios destructivos con atributo data-confirm.
 *
 * @returns {void}
 */
function initConfirmForms() {
  document.querySelectorAll("form[data-confirm]").forEach((form) => {
    if (form.dataset.npConfirmBound === "1") return;
    form.dataset.npConfirmBound = "1";

    form.addEventListener("submit", async (event) => {
      if (form.dataset.npConfirmed === "1") {
        delete form.dataset.npConfirmed;
        return;
      }
      event.preventDefault();
      const msg = form.getAttribute("data-confirm") || "¿Confirmar acción?";
      const accepted = typeof window.confirmDialog === "function"
        ? await window.confirmDialog({
          message: msg,
          danger: true,
          closeOnBackdrop: false,
        })
        : false;
      if (accepted) {
        form.dataset.npConfirmed = "1";
        if (typeof form.requestSubmit === "function") {
          form.requestSubmit();
        } else {
          form.submit();
        }
      }
    });
  });
}

/**
 * Permite insertar rápidamente etiquetas existentes del catálogo dentro del componente tagsInput.
 *
 * @returns {void}
 */
function initQuickTags() {
  document.querySelectorAll("[data-quick-tags-bar]").forEach((bar) => {
    if (bar.dataset.npQuickBound === "1") return;
    bar.dataset.npQuickBound = "1";

    const container = bar.parentElement;
    if (!container) return;

    bar.addEventListener("click", (event) => {
      const btn = event.target.closest("[data-quick-tag]");
      if (!btn) return;
      const tagText = (btn.dataset.quickTag || "").trim();
      if (!tagText) return;

      const textEntry = container.querySelector(".ui-tags-entry, .ui-tags-input");
      if (textEntry) {
        textEntry.value = tagText;
        textEntry.dispatchEvent(new KeyboardEvent("keydown", { key: "Enter", bubbles: true }));
        textEntry.focus();
      }
    });
  });
}

/**
 * Rota suavemente las noticias de Última Hora una sobre otra con pausa al pasar el cursor o enfocar.
 * Respeta `prefers-reduced-motion` y permite navegación manual anterior/siguiente.
 *
 * @returns {void}
 */
function initBreakingRotator() {
  const prefersReduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  document.querySelectorAll("[data-breaking-rotator]").forEach((bar) => {
    if (bar.classList.contains("pt-slider")) return;
    if (bar.dataset.npBreakingBound === "1") return;
    bar.dataset.npBreakingBound = "1";

    const slides = Array.from(bar.querySelectorAll("[data-breaking-slide]"));
    if (slides.length <= 1) return;

    const counter = bar.querySelector("[data-breaking-counter]");
    const prevBtn = bar.querySelector("[data-breaking-prev]");
    const nextBtn = bar.querySelector("[data-breaking-next]");
    const intervalMs = Math.max(2500, parseInt(bar.dataset.breakingInterval || "4800", 10) || 4800);

    let current = 0;
    let timer = null;

    const showSlide = (nextIdx) => {
      current = (nextIdx + slides.length) % slides.length;
      slides.forEach((slide, idx) => {
        const active = idx === current;
        slide.classList.toggle("is-active", active);
        slide.setAttribute("aria-hidden", active ? "false" : "true");
        const link = slide.querySelector("a");
        if (link) {
          link.tabIndex = active ? 0 : -1;
        }
      });
      if (counter) {
        counter.textContent = `${current + 1} / ${slides.length}`;
      }
    };

    const stopTimer = () => {
      if (timer !== null) {
        window.clearInterval(timer);
        timer = null;
      }
    };

    const startTimer = () => {
      if (prefersReduced) return;
      stopTimer();
      timer = window.setInterval(() => showSlide(current + 1), intervalMs);
    };

    if (prevBtn) {
      prevBtn.addEventListener("click", () => {
        showSlide(current - 1);
        startTimer();
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener("click", () => {
        showSlide(current + 1);
        startTimer();
      });
    }

    bar.addEventListener("mouseenter", stopTimer);
    bar.addEventListener("mouseleave", startTimer);
    bar.addEventListener("focusin", stopTimer);
    bar.addEventListener("focusout", startTimer);

    showSlide(0);
    startTimer();
  });
}
