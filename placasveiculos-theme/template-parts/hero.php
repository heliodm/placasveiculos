<section class="hero" id="inicio" aria-label="<?php esc_attr_e('Área principal', 'placasveiculos'); ?>">

  <div class="hero-bg" aria-hidden="true">
    <div class="hero-bg-pattern"></div>
    <div class="hero-bg-lines"></div>
    <div class="hero-floating hero-floating-1"></div>
    <div class="hero-floating hero-floating-2"></div>
  </div>

  <div class="container">
    <div class="hero-inner">

      <div class="hero-content">

        <div class="hero-badge" aria-label="<?php esc_attr_e('Destaque', 'placasveiculos'); ?>">
          <span class="hero-badge-dot" aria-hidden="true"></span>
          <?php echo pv_mod('pv_hero_badge', 'Padrão Mercosul Oficial · Autorizado DENATRAN'); ?>
        </div>

        <h1 class="hero-title">
          <?php
          $raw   = get_theme_mod('pv_hero_title', 'Placas Veiculares Mercosul com Qualidade e Agilidade');
          $words = explode(' ', $raw, 3);
          if (count($words) >= 2) {
              echo esc_html($words[0]) . ' <span class="highlight">' . esc_html($words[1]) . '</span>';
              if (isset($words[2])) echo '<br>' . esc_html($words[2]);
          } else {
              echo esc_html($raw);
          }
          ?>
        </h1>

        <p class="hero-subtitle">
          <?php echo pv_mod('pv_hero_sub', 'Fabricamos placas para carros e motos seguindo o padrão Mercosul com tecnologia de ponta, entrega rápida e total conformidade com o DENATRAN.'); ?>
        </p>

        <div class="hero-actions">
          <a href="<?php echo esc_url(pv_whatsapp_url('Olá! Quero solicitar um orçamento de placas veiculares.')); ?>"
             class="btn btn--accent" target="_blank" rel="noopener noreferrer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <?php _e('Solicitar Orçamento', 'placasveiculos'); ?>
          </a>
          <a href="#produtos" class="btn btn--outline">
            <?php _e('Ver Produtos', 'placasveiculos'); ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>

        <div class="hero-stats" role="list" aria-label="<?php esc_attr_e('Estatísticas', 'placasveiculos'); ?>">
          <?php
          $stats = [
              ['pv_hero_stat1_n', 'pv_hero_stat1_l', '50k+', 'Placas Entregues'],
              ['pv_hero_stat2_n', 'pv_hero_stat2_l', '10+',  'Anos de Mercado'],
              ['pv_hero_stat3_n', 'pv_hero_stat3_l', '98%',  'Clientes Satisfeitos'],
          ];
          foreach ($stats as [$key_n, $key_l, $def_n, $def_l]):
          ?>
            <div class="hero-stat" role="listitem">
              <div class="hero-stat-number"><?php echo pv_mod($key_n, $def_n); ?></div>
              <div class="hero-stat-label"><?php echo pv_mod($key_l, $def_l); ?></div>
            </div>
          <?php endforeach; ?>
        </div>

      </div><!-- .hero-content -->

      <div class="hero-visual" aria-hidden="true">
        <div class="plate-showcase">

          <?php
          $plates = [
            [
              'img_key'   => 'pv_hero_plate_car_img',
              'label'     => __('Placa Mercosul — Carro', 'placasveiculos'),
              'alt'       => 'Placa Mercosul para Carro',
              'css_class' => '',
              'letters'   => 'ABC',
              'numbers'   => '1D23',
            ],
            [
              'img_key'   => 'pv_hero_plate_moto_img',
              'label'     => __('Placa Mercosul — Moto', 'placasveiculos'),
              'alt'       => 'Placa Mercosul para Moto',
              'css_class' => 'plate-moto',
              'letters'   => 'XYZ',
              'numbers'   => '9A87',
            ],
          ];
          foreach ($plates as $plate):
            $custom_img = get_theme_mod($plate['img_key'], '');
          ?>
            <div class="plate-card">
              <div class="plate-card-label"><?php echo esc_html($plate['label']); ?></div>

              <?php if ($custom_img): ?>
                <div class="plate-photo">
                  <img src="<?php echo esc_url($custom_img); ?>"
                       alt="<?php echo esc_attr($plate['alt']); ?>"
                       loading="lazy">
                </div>
              <?php else: ?>
                <div class="plate-mercosul <?php echo esc_attr($plate['css_class']); ?>">
                  <div class="plate-mercosul-top">
                    <span class="plate-top-country">BRASIL</span>
                    <div class="plate-top-flag">
                      <span class="flag-bar flag-green"></span>
                      <span class="flag-bar flag-yellow"></span>
                      <span class="flag-bar flag-blue"></span>
                    </div>
                    <span class="plate-top-country">BR</span>
                  </div>
                  <div class="plate-mercosul-body">
                    <span class="plate-text"><?php echo esc_html($plate['letters']); ?><span><?php echo esc_html($plate['numbers']); ?></span></span>
                  </div>
                  <div class="plate-mercosul-bottom"></div>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

          <div class="plate-glow"></div>
        </div>
      </div>

    </div>
  </div>

</section>
