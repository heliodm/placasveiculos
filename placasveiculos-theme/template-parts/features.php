<!-- Faixa de selos -->
<div class="badges-strip">
  <div class="container">
    <div class="badges-inner" role="list" aria-label="<?php esc_attr_e('Selos de qualidade', 'placasveiculos'); ?>">
      <?php
      $badges = [
        ['icon' => '🛡️', 'text' => 'Autorizado DENATRAN'],
        ['icon' => '✅', 'text' => 'Padrão Mercosul'],
        ['icon' => '🏭', 'text' => 'Fabricação Própria'],
        ['icon' => '🚀', 'text' => 'Entrega Expressa'],
        ['icon' => '🔒', 'text' => '100% Seguro'],
        ['icon' => '🇧🇷', 'text' => 'Produto Nacional'],
      ];
      foreach ($badges as $badge):
      ?>
        <div class="badge-item" role="listitem">
          <span class="badge-item-icon" aria-hidden="true"><?php echo $badge['icon']; ?></span>
          <?php echo esc_html($badge['text']); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Diferenciais -->
<section class="section features" id="diferenciais" aria-labelledby="features-heading">
  <div class="container">
    <div class="text-center">
      <span class="section-tag"><?php _e('Por que nos escolher', 'placasveiculos'); ?></span>
      <h2 class="section-title" id="features-heading">
        <?php _e('Diferenciais que nos destacam no mercado', 'placasveiculos'); ?>
      </h2>
      <p class="section-subtitle">
        <?php _e('Combinamos tecnologia de ponta, experiência e atendimento de excelência para entregar a melhor placa veicular do mercado.', 'placasveiculos'); ?>
      </p>
    </div>

    <div class="features-grid">
      <?php
      $features = [
        [
          'icon'  => '🏆',
          'title' => __('Qualidade Certificada', 'placasveiculos'),
          'desc'  => __('Materiais de alta durabilidade com tratamento UV e resistência às intempéries. Garantia de fábrica em todos os produtos.', 'placasveiculos'),
        ],
        [
          'icon'  => '⚡',
          'title' => __('Produção Ágil', 'placasveiculos'),
          'desc'  => __('Processo automatizado que garante entrega em 24h. Atendemos grandes volumes sem abrir mão da qualidade.', 'placasveiculos'),
        ],
        [
          'icon'  => '🔒',
          'title' => __('100% Regularizado', 'placasveiculos'),
          'desc'  => __('Todas as placas seguem rigorosamente as normas Mercosul e DENATRAN. Documentação completa inclusa.', 'placasveiculos'),
        ],
        [
          'icon'  => '🚚',
          'title' => __('Entrega em Todo Brasil', 'placasveiculos'),
          'desc'  => __('Enviamos para qualquer estado. Embalagem reforçada para garantir que sua placa chegue perfeita.', 'placasveiculos'),
        ],
      ];
      foreach ($features as $i => $f):
      ?>
        <div class="feature-card reveal reveal-delay-<?php echo $i + 1; ?>"
             role="article"
             aria-label="<?php echo esc_attr($f['title']); ?>">
          <div class="feature-icon" aria-hidden="true"><?php echo $f['icon']; ?></div>
          <h3 class="feature-title"><?php echo esc_html($f['title']); ?></h3>
          <p class="feature-desc"><?php echo esc_html($f['desc']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
