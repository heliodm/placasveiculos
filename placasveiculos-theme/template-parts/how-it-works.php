<section class="section how-it-works" id="como-funciona" aria-labelledby="how-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php echo pv_mod('pv_howto_tag', 'Processo simples'); ?></span>
      <h2 class="section-title" id="how-heading">
        <?php echo pv_mod('pv_howto_title', 'Como funciona o pedido'); ?>
      </h2>
      <p class="section-subtitle">
        <?php echo pv_mod('pv_howto_subtitle', 'Em apenas 4 passos simples você recebe sua placa Mercosul homologada, onde estiver no Brasil.'); ?>
      </p>
    </div>

    <div class="steps-grid">
      <?php
      $step_defaults = [
          1 => ['Solicitação',  'Entre em contato pelo WhatsApp ou formulário e informe os dados do seu veículo.'],
          2 => ['Documentação', 'Envie o CRLV e documentos do proprietário. Verificamos tudo rapidamente.'],
          3 => ['Fabricação',   'Sua placa é produzida em nossa fábrica com equipamentos de última geração.'],
          4 => ['Entrega',      'Entregamos em todo o Brasil. Retire em nossa loja ou receba em casa com segurança.'],
      ];
      foreach ($step_defaults as $n => [$def_title, $def_desc]):
          $title = get_theme_mod("pv_step_{$n}_title", $def_title);
          $desc  = get_theme_mod("pv_step_{$n}_desc",  $def_desc);
      ?>
        <div class="step-card reveal reveal-delay-<?php echo $n; ?>" role="article">
          <div class="step-number" aria-hidden="true"><?php echo str_pad($n, 2, '0', STR_PAD_LEFT); ?></div>
          <h3 class="step-title"><?php echo esc_html($title); ?></h3>
          <p class="step-desc"><?php echo esc_html($desc); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top:3rem;">
      <a href="<?php echo esc_url(pv_whatsapp_url('Olá! Quero iniciar meu pedido de placa Mercosul.')); ?>"
         class="btn btn--primary" target="_blank" rel="noopener noreferrer">
        <?php echo pv_mod('pv_howto_btn', 'Iniciar meu Pedido Agora'); ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>

  </div>
</section>
