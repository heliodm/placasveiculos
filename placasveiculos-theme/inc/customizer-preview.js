/* PlacasVeículos – customizer-preview.js
 * Live preview via postMessage para as cores do tema.
 * O restante do conteúdo usa selective_refresh (re-render server-side).
 */
(function ($) {
  'use strict';

  // Cores – atualização instantânea via CSS custom properties
  wp.customize('pv_color_primary', function (value) {
    value.bind(function (v) {
      document.documentElement.style.setProperty('--color-primary', v);
      // Recalcula dark (~30% mais escura) para manter consistência
      document.documentElement.style.setProperty('--color-primary-dark', shadeColor(v, -30));
    });
  });

  wp.customize('pv_color_accent', function (value) {
    value.bind(function (v) {
      document.documentElement.style.setProperty('--color-accent', v);
      document.documentElement.style.setProperty('--color-accent-dark', shadeColor(v, -10));
    });
  });

  /**
   * Escurece (negativo) ou clareia (positivo) uma cor hex.
   * @param {string} hex  Ex: '#003087'
   * @param {number} pct  Percentual (-100 a 100)
   * @returns {string}
   */
  function shadeColor(hex, pct) {
    var num = parseInt(hex.replace('#', ''), 16);
    var r   = Math.min(255, Math.max(0, (num >> 16)       + Math.round(255 * pct / 100)));
    var g   = Math.min(255, Math.max(0, (num >> 8 & 0xff) + Math.round(255 * pct / 100)));
    var b   = Math.min(255, Math.max(0, (num & 0xff)      + Math.round(255 * pct / 100)));
    return '#' + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
  }

}(jQuery));
