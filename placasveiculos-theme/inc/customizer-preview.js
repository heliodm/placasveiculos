/* PlacasVeículos – customizer-preview.js
 * Live preview via postMessage para TODAS as cores do tema.
 * Conteúdo textual usa selective_refresh (re-render server-side).
 */
(function () {
  'use strict';

  /* ----------------------------------------------------------
     Mapa: setting ID → CSS custom property
     ---------------------------------------------------------- */
  var colorMap = {
    pv_color_primary:      '--color-primary',
    pv_color_primary_dark: '--color-primary-dark',
    pv_color_accent:       '--color-accent',
    pv_color_accent_dark:  '--color-accent-dark',
    pv_color_text:         '--color-text',
    pv_color_text_light:   '--color-text-light',
    pv_color_light:        '--color-light',
    pv_color_gray:         '--color-gray',
    pv_color_border:       '--color-border',
    pv_color_success:      '--color-success',
  };

  Object.keys(colorMap).forEach(function (settingId) {
    wp.customize(settingId, function (value) {
      value.bind(function (newVal) {
        document.documentElement.style.setProperty(colorMap[settingId], newVal);
      });
    });
  });

}());
