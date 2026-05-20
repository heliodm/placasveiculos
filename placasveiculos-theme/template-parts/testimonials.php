<section class="section testimonials" id="depoimentos" aria-labelledby="testimonials-heading">
  <div class="container">

    <div class="text-center">
      <span class="section-tag"><?php echo pv_mod('pv_testimonials_tag', 'Depoimentos'); ?></span>
      <h2 class="section-title" id="testimonials-heading">
        <?php echo pv_mod('pv_testimonials_title', 'O que nossos clientes dizem'); ?>
      </h2>
      <p class="section-subtitle">
        <?php echo pv_mod('pv_testimonials_subtitle', 'Mais de 50 mil clientes já confiaram em nós. Veja o que eles têm a dizer.'); ?>
      </p>
    </div>

    <div class="testimonials-grid">
      <?php
      $test_defaults = [
          1 => [
              'text'   => 'Serviço impecável! Recebi a placa do meu carro em 24h, perfeita, com toda a documentação. Recomendo sem hesitar.',
              'name'   => 'Carlos Silva',
              'role'   => 'Proprietário de veículo, SP',
              'avatar' => 'CS',
          ],
          2 => [
              'text'   => 'Trabalho como despachante e são meu fornecedor de placas há 5 anos. Qualidade constante, entrega pontual e atendimento excelente.',
              'name'   => 'Ana Rodrigues',
              'role'   => 'Despachante, MG',
              'avatar' => 'AR',
          ],
          3 => [
              'text'   => 'Placa da minha moto chegou em perfeito estado, embalagem ótima. O processo pelo WhatsApp foi super rápido e prático.',
              'name'   => 'Marcos Pereira',
              'role'   => 'Motociclista, RJ',
              'avatar' => 'MP',
          ],
      ];

      foreach ($test_defaults as $n => $d):
          $text   = get_theme_mod("pv_testimonial_{$n}_text",   $d['text']);
          $name   = get_theme_mod("pv_testimonial_{$n}_name",   $d['name']);
          $role   = get_theme_mod("pv_testimonial_{$n}_role",   $d['role']);
          $avatar = get_theme_mod("pv_testimonial_{$n}_avatar", $d['avatar']);
      ?>
        <article class="testimonial-card reveal reveal-delay-<?php echo $n; ?>"
                 aria-label="<?php printf(esc_attr__('Depoimento de %s', 'placasveiculos'), esc_attr($name)); ?>">

          <div class="testimonial-stars" aria-label="<?php esc_attr_e('5 de 5 estrelas', 'placasveiculos'); ?>">
            ★★★★★
          </div>

          <blockquote class="testimonial-text">
            "<?php echo esc_html($text); ?>"
          </blockquote>

          <div class="testimonial-author">
            <div class="testimonial-avatar" aria-hidden="true"><?php echo esc_html($avatar); ?></div>
            <div>
              <div class="testimonial-name"><?php echo esc_html($name); ?></div>
              <div class="testimonial-role"><?php echo esc_html($role); ?></div>
            </div>
          </div>

        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>
