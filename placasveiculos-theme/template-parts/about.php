<section class="section about" id="sobre" aria-labelledby="about-heading">
  <div class="container">
    <div class="about-inner">

      <!-- Visual -->
      <div class="about-visual reveal">
        <div class="about-image-wrapper">
          <?php $about_img = get_theme_mod('pv_about_image', ''); if ($about_img): ?>
            <img src="<?php echo esc_url($about_img); ?>"
                 alt="<?php esc_attr_e('Fábrica PlacasVeículos', 'placasveiculos'); ?>"
                 loading="lazy">
          <?php else: ?>
            <div class="about-image-placeholder">
              <span class="about-image-icon">🏭</span>
              <span><?php _e('Fábrica PlacasVeículos', 'placasveiculos'); ?></span>
            </div>
          <?php endif; ?>
        </div>

        <div class="about-badge" aria-hidden="true">
          <div class="about-badge-icon">🏆</div>
          <div class="about-badge-text">
            <strong><?php echo pv_mod('pv_about_badge_number', '+10'); ?></strong>
            <span><?php echo pv_mod('pv_about_badge_label', 'Anos fabricando placas'); ?></span>
          </div>
        </div>
      </div>

      <!-- Conteúdo -->
      <div class="about-content">
        <span class="section-tag"><?php echo pv_mod('pv_about_tag', 'Nossa História'); ?></span>
        <h2 class="section-title" id="about-heading">
          <?php echo pv_mod('pv_about_title', 'Tradição e inovação em placas veiculares'); ?>
        </h2>
        <p class="lead">
          <?php echo pv_mod('pv_about_lead', 'Somos especializados na fabricação de placas veiculares Mercosul, com mais de 10 anos de experiência atendendo revendedoras, despachantes e pessoas físicas em todo o Brasil.'); ?>
        </p>
        <p style="color:var(--color-text-light);">
          <?php echo pv_mod('pv_about_body', 'Nossa fábrica utiliza tecnologia de impressão UV de alta resolução, garantindo legibilidade, durabilidade e conformidade total com as normas vigentes do DENATRAN e Resolução CONTRAN.'); ?>
        </p>

        <ul class="about-list" role="list">
          <?php
          $item_defaults = [
              1 => 'Fábrica própria com equipamentos de última geração',
              2 => 'Capacidade de produção de 500+ placas por dia',
              3 => 'Materiais certificados e de procedência garantida',
              4 => 'Atendimento personalizado para empresas e revendas',
              5 => 'Rastreabilidade completa de cada placa produzida',
          ];
          foreach ($item_defaults as $n => $default):
              $item = get_theme_mod("pv_about_item_{$n}", $default);
              if (!$item) continue;
          ?>
            <li class="about-list-item">
              <span class="about-list-icon" aria-hidden="true">✓</span>
              <span class="about-list-text"><?php echo esc_html($item); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>

        <a href="<?php echo esc_url(pv_whatsapp_url('Olá! Gostaria de saber mais sobre a empresa e os produtos.')); ?>"
           class="btn btn--primary" target="_blank" rel="noopener noreferrer">
          <?php _e('Fale Conosco', 'placasveiculos'); ?>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
      </div>

    </div>
  </div>
</section>
