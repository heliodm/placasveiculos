<section class="section how-it-works" id="como-funciona" aria-labelledby="how-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php _e('Processo simples', 'placasveiculos'); ?></span>
      <h2 class="section-title" id="how-heading">
        <?php _e('Como funciona o pedido', 'placasveiculos'); ?>
      </h2>
      <p class="section-subtitle">
        <?php _e('Em apenas 4 passos simples você recebe sua placa Mercosul homologada, onde estiver no Brasil.', 'placasveiculos'); ?>
      </p>
    </div>

    <div class="steps-grid">
      <?php
      $steps = [
        [
          'n'     => '01',
          'title' => __('Solicitação', 'placasveiculos'),
          'desc'  => __('Entre em contato pelo WhatsApp ou formulário e informe os dados do seu veículo.', 'placasveiculos'),
        ],
        [
          'n'     => '02',
          'title' => __('Documentação', 'placasveiculos'),
          'desc'  => __('Envie o CRLV e documentos do proprietário. Verificamos tudo rapidamente.', 'placasveiculos'),
        ],
        [
          'n'     => '03',
          'title' => __('Fabricação', 'placasveiculos'),
          'desc'  => __('Sua placa é produzida em nossa fábrica com equipamentos de última geração.', 'placasveiculos'),
        ],
        [
          'n'     => '04',
          'title' => __('Entrega', 'placasveiculos'),
          'desc'  => __('Entregamos em todo o Brasil. Retire em nossa loja ou receba em casa com segurança.', 'placasveiculos'),
        ],
      ];
      foreach ($steps as $i => $step):
      ?>
        <div class="step-card reveal reveal-delay-<?php echo $i + 1; ?>" role="article">
          <div class="step-number" aria-hidden="true"><?php echo esc_html($step['n']); ?></div>
          <h3 class="step-title"><?php echo esc_html($step['title']); ?></h3>
          <p class="step-desc"><?php echo esc_html($step['desc']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top:3rem;">
      <a href="<?php echo esc_url(pv_whatsapp_url('Olá! Quero iniciar meu pedido de placa Mercosul.')); ?>"
         class="btn btn--primary" target="_blank" rel="noopener noreferrer">
        <?php _e('Iniciar meu Pedido Agora', 'placasveiculos'); ?>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <line x1="5" y1="12" x2="19" y2="12"/>
          <polyline points="12 5 19 12 12 19"/>
        </svg>
      </a>
    </div>

  </div>
</section>
