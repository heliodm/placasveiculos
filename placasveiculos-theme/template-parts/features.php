<div id="diferenciais-wrap">

<!-- Faixa de selos -->
<div class="badges-strip">
  <div class="container">
    <div class="badges-inner" role="list" aria-label="<?php esc_attr_e('Selos de qualidade', 'placasveiculos'); ?>">
      <?php
      $badge_defaults = [
          1 => ['🛡️', 'Autorizado DENATRAN'],
          2 => ['✅', 'Padrão Mercosul'],
          3 => ['🏭', 'Fabricação Própria'],
          4 => ['🚀', 'Entrega Expressa'],
          5 => ['🔒', '100% Seguro'],
          6 => ['🇧🇷', 'Produto Nacional'],
      ];
      foreach ($badge_defaults as $n => [$def_icon, $def_text]):
          $icon = get_theme_mod("pv_badge_{$n}_icon", $def_icon);
          $text = get_theme_mod("pv_badge_{$n}_text", $def_text);
          if (!$icon && !$text) continue;
      ?>
        <div class="badge-item" role="listitem">
          <span class="badge-item-icon" aria-hidden="true"><?php echo esc_html($icon); ?></span>
          <?php echo esc_html($text); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Diferenciais -->
<section class="section features" id="diferenciais" aria-labelledby="features-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php echo pv_mod('pv_features_tag', 'Por que nos escolher'); ?></span>
      <h2 class="section-title" id="features-heading">
        <?php echo pv_mod('pv_features_title', 'Diferenciais que nos destacam no mercado'); ?>
      </h2>
      <p class="section-subtitle">
        <?php echo pv_mod('pv_features_subtitle', 'Combinamos tecnologia de ponta, experiência e atendimento de excelência para entregar a melhor placa veicular do mercado.'); ?>
      </p>
    </div>

    <div class="features-grid">
      <?php
      $feat_defaults = [
          1 => ['🏆', 'Qualidade Certificada',  'Materiais de alta durabilidade com tratamento UV e resistência às intempéries. Garantia de fábrica em todos os produtos.'],
          2 => ['⚡', 'Produção Ágil',           'Processo automatizado que garante entrega em 24h. Atendemos grandes volumes sem abrir mão da qualidade.'],
          3 => ['🔒', '100% Regularizado',        'Todas as placas seguem rigorosamente as normas Mercosul e DENATRAN. Documentação completa inclusa.'],
          4 => ['🚚', 'Entrega em Todo Brasil',   'Enviamos para qualquer estado. Embalagem reforçada para garantir que sua placa chegue perfeita.'],
      ];
      foreach ($feat_defaults as $n => [$def_icon, $def_title, $def_desc]):
          $icon  = get_theme_mod("pv_feature_{$n}_icon",  $def_icon);
          $title = get_theme_mod("pv_feature_{$n}_title", $def_title);
          $desc  = get_theme_mod("pv_feature_{$n}_desc",  $def_desc);
      ?>
        <div class="feature-card reveal reveal-delay-<?php echo $n; ?>"
             role="article"
             aria-label="<?php echo esc_attr($title); ?>">
          <div class="feature-icon" aria-hidden="true"><?php echo esc_html($icon); ?></div>
          <h3 class="feature-title"><?php echo esc_html($title); ?></h3>
          <p class="feature-desc"><?php echo esc_html($desc); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

</div><!-- #diferenciais-wrap -->
