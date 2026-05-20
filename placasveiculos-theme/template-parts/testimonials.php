<section class="section testimonials" id="depoimentos" aria-labelledby="testimonials-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php _e('Depoimentos', 'placasveiculos'); ?></span>
      <h2 class="section-title" id="testimonials-heading">
        <?php _e('O que nossos clientes dizem', 'placasveiculos'); ?>
      </h2>
      <p class="section-subtitle">
        <?php _e('Mais de 50 mil clientes já confiaram em nós. Veja o que eles têm a dizer.', 'placasveiculos'); ?>
      </p>
    </div>

    <div class="testimonials-grid">
      <?php
      $testimonials = [
        [
          'text'   => __('Serviço impecável! Recebi a placa do meu carro em 24h, perfeita, com toda a documentação. Recomendo sem hesitar.', 'placasveiculos'),
          'name'   => 'Carlos Silva',
          'role'   => __('Proprietário de veículo, SP', 'placasveiculos'),
          'avatar' => 'CS',
          'stars'  => 5,
        ],
        [
          'text'   => __('Trabalho como despachante e são meu fornecedor de placas há 5 anos. Qualidade constante, entrega pontual e atendimento excelente.', 'placasveiculos'),
          'name'   => 'Ana Rodrigues',
          'role'   => __('Despachante, MG', 'placasveiculos'),
          'avatar' => 'AR',
          'stars'  => 5,
        ],
        [
          'text'   => __('Placa da minha moto chegou em perfeito estado, embalagem ótima. O processo pelo WhatsApp foi super rápido e prático.', 'placasveiculos'),
          'name'   => 'Marcos Pereira',
          'role'   => __('Motociclista, RJ', 'placasveiculos'),
          'avatar' => 'MP',
          'stars'  => 5,
        ],
      ];
      foreach ($testimonials as $i => $t):
      ?>
        <article class="testimonial-card reveal reveal-delay-<?php echo $i + 1; ?>"
                 aria-label="<?php printf(esc_attr__('Depoimento de %s', 'placasveiculos'), esc_attr($t['name'])); ?>">

          <div class="testimonial-stars" aria-label="<?php printf(esc_attr__('%d de 5 estrelas', 'placasveiculos'), $t['stars']); ?>">
            <?php for ($s = 0; $s < $t['stars']; $s++) echo '★'; ?>
          </div>

          <blockquote class="testimonial-text">
            "<?php echo esc_html($t['text']); ?>"
          </blockquote>

          <div class="testimonial-author">
            <div class="testimonial-avatar" aria-hidden="true"><?php echo esc_html($t['avatar']); ?></div>
            <div>
              <div class="testimonial-name"><?php echo esc_html($t['name']); ?></div>
              <div class="testimonial-role"><?php echo esc_html($t['role']); ?></div>
            </div>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
