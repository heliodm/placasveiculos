/* Customizer Live Preview */
(function ($) {
  wp.customize('pv_color_primary', function (value) {
    value.bind(function (v) {
      document.documentElement.style.setProperty('--color-primary', v);
    });
  });

  wp.customize('pv_color_accent', function (value) {
    value.bind(function (v) {
      document.documentElement.style.setProperty('--color-accent', v);
    });
  });
}(jQuery));
