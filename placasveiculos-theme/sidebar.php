<?php if (!is_active_sidebar('sidebar-main')) return; ?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e('Barra lateral', 'placasveiculos'); ?>">
  <?php dynamic_sidebar('sidebar-main'); ?>
</aside>
