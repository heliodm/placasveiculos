<section class="section products" id="produtos" aria-labelledby="products-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php echo pv_mod('pv_products_tag', 'Nossos Produtos'); ?></span>
      <h2 class="section-title" id="products-heading">
        <?php echo pv_mod('pv_products_title', 'Placas para todos os veículos'); ?>
      </h2>
      <p class="section-subtitle">
        <?php echo pv_mod('pv_products_subtitle', 'Linha completa de placas veiculares Mercosul para carros, motos e veículos especiais, com personalização disponível.'); ?>
      </p>
    </div>

    <div class="products-grid">

      <?php
      $product_defaults = [
          1 => [
              'badge'    => 'Mais Vendido',
              'category' => 'Carro / Utilitário',
              'title'    => 'Placa Mercosul para Carro',
              'desc'     => 'Placa padrão Mercosul para automóveis, seguindo todas as especificações do DENATRAN. Alumínio premium com impressão UV de alta definição.',
              'bg'       => 'bg-blue',
              'wa_msg'   => 'Olá! Tenho interesse na Placa Mercosul para Carro. Pode me passar mais informações?',
              'plate'    => ['ABC', '1D23', '', ''],
              'delay'    => '',
          ],
          2 => [
              'badge'    => '',
              'category' => 'Motocicleta',
              'title'    => 'Placa Mercosul para Moto',
              'desc'     => 'Placa Mercosul no formato menor, específica para motocicletas. Resistente a vibração, intempéries e desbotamento.',
              'bg'       => 'bg-navy',
              'wa_msg'   => 'Olá! Tenho interesse na Placa Mercosul para Moto. Pode me passar mais informações?',
              'plate'    => ['XYZ', '9A87', 'plate-moto', ''],
              'delay'    => 'reveal-delay-2',
          ],
          3 => [
              'badge'    => 'Premium',
              'category' => 'Especial / Premium',
              'title'    => 'Placa Edição Especial',
              'desc'     => 'Para veículos que merecem destaque. Placas com acabamento diferenciado, disponíveis em variações autorizadas pelo DETRAN.',
              'bg'       => 'bg-dark',
              'wa_msg'   => 'Olá! Tenho interesse nas Placas Especiais. Pode me passar mais informações?',
              'plate'    => ['ABC', '1D23', '', 'special'],
              'delay'    => 'reveal-delay-3',
          ],
      ];

      foreach ($product_defaults as $n => $p):
          $badge    = get_theme_mod("pv_product_{$n}_badge",    $p['badge']);
          $category = get_theme_mod("pv_product_{$n}_category", $p['category']);
          $title    = get_theme_mod("pv_product_{$n}_title",    $p['title']);
          $desc     = get_theme_mod("pv_product_{$n}_desc",     $p['desc']);
          [$plate_letters, $plate_numbers, $plate_class, $plate_style] = $p['plate'];
          $is_special = ($plate_style === 'special');
      ?>
        <article class="product-card reveal <?php echo esc_attr($p['delay']); ?>"
                 aria-label="<?php echo esc_attr($title); ?>">

          <?php $custom_img = get_theme_mod("pv_product_{$n}_img", ''); ?>
          <div class="product-card-visual <?php echo esc_attr($p['bg']); ?>">
            <?php if ($badge): ?>
              <span class="product-card-badge"><?php echo esc_html($badge); ?></span>
            <?php endif; ?>

            <?php if ($custom_img): ?>
              <div class="product-plate-photo">
                <img src="<?php echo esc_url($custom_img); ?>"
                     alt="<?php echo esc_attr($title); ?>"
                     loading="lazy">
              </div>
            <?php else: ?>
              <div class="plate-mercosul <?php echo esc_attr($plate_class); ?>"
                   <?php if ($is_special) echo 'style="background:#111;border-color:#333;"'; ?>>
                <div class="plate-mercosul-top">
                  <span class="plate-top-country">BRASIL</span>
                  <div class="plate-top-flag">
                    <span class="flag-bar flag-green"></span>
                    <span class="flag-bar flag-yellow"></span>
                    <span class="flag-bar flag-blue"></span>
                  </div>
                  <span class="plate-top-country">BR</span>
                </div>
                <div class="plate-mercosul-body" <?php if ($is_special) echo 'style="background:#111;"'; ?>>
                  <span class="plate-text" <?php if ($is_special) echo 'style="color:#FFD700;"'; ?>>
                    <?php echo esc_html($plate_letters); ?><span <?php if ($is_special) echo 'style="color:#fff;"'; ?>><?php echo esc_html($plate_numbers); ?></span>
                  </span>
                </div>
                <div class="plate-mercosul-bottom"></div>
              </div>
            <?php endif; ?>
          </div>

          <div class="product-card-body">
            <p class="product-card-category"><?php echo esc_html($category); ?></p>
            <h3 class="product-card-title"><?php echo esc_html($title); ?></h3>
            <p class="product-card-desc"><?php echo esc_html($desc); ?></p>
            <a href="<?php echo esc_url(pv_whatsapp_url($p['wa_msg'])); ?>"
               class="btn btn--primary" target="_blank" rel="noopener noreferrer">
              <?php _e('Solicitar Orçamento', 'placasveiculos'); ?>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          </div>

        </article>
      <?php endforeach; ?>

    </div>

  </div>
</section>
