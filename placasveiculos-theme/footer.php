<footer class="site-footer" aria-label="<?php esc_attr_e('Rodapé do site', 'placasveiculos'); ?>">
  <div class="container">
    <div class="footer-grid">

      <!-- Marca -->
      <div class="footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="<?php bloginfo('name'); ?>">
          <span class="logo-icon" aria-hidden="true">🚗</span>
          <span class="logo-text"><?php bloginfo('name'); ?></span>
        </a>
        <p><?php _e('Fabricamos placas veiculares Mercosul com excelência, agilidade e total conformidade com a legislação brasileira. Atendemos todo o Brasil.', 'placasveiculos'); ?></p>

        <div class="footer-social" aria-label="<?php esc_attr_e('Redes sociais', 'placasveiculos'); ?>">
          <a href="<?php echo esc_url(pv_whatsapp_url()); ?>" class="social-btn" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
          </a>
          <a href="#" class="social-btn" aria-label="Instagram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
              <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
              <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
            </svg>
          </a>
          <a href="#" class="social-btn" aria-label="Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
            </svg>
          </a>
        </div>
      </div>

      <!-- Links rápidos -->
      <nav class="footer-nav" aria-label="<?php esc_attr_e('Navegação do rodapé', 'placasveiculos'); ?>">
        <h4><?php _e('Navegação', 'placasveiculos'); ?></h4>
        <?php
        wp_nav_menu([
          'theme_location' => 'footer',
          'container'      => false,
          'fallback_cb'    => function() {
            echo '<ul>';
            $items = [
              home_url('/') => 'Início',
              '#produtos'        => 'Produtos',
              '#como-funciona'   => 'Como Funciona',
              '#sobre'           => 'Sobre Nós',
              '#contato'         => 'Contato',
            ];
            foreach ($items as $url => $label) {
              printf('<li><a href="%s">%s</a></li>', esc_url($url), esc_html($label));
            }
            echo '</ul>';
          },
        ]);
        ?>
      </nav>

      <!-- Produtos -->
      <div class="footer-nav">
        <h4><?php _e('Produtos', 'placasveiculos'); ?></h4>
        <ul>
          <li><a href="#produtos"><?php _e('Placa Carro Mercosul', 'placasveiculos'); ?></a></li>
          <li><a href="#produtos"><?php _e('Placa Moto Mercosul', 'placasveiculos'); ?></a></li>
          <li><a href="#produtos"><?php _e('Placa Especial', 'placasveiculos'); ?></a></li>
          <li><a href="#produtos"><?php _e('Placa Personalizada', 'placasveiculos'); ?></a></li>
          <li><a href="#produtos"><?php _e('Segunda Via', 'placasveiculos'); ?></a></li>
        </ul>
      </div>

      <!-- Contato -->
      <div class="footer-nav">
        <h4><?php _e('Contato', 'placasveiculos'); ?></h4>
        <ul>
          <li>
            <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', get_theme_mod('pv_phone', '11999999999'))); ?>">
              📞 <?php echo pv_phone(); ?>
            </a>
          </li>
          <li>
            <a href="mailto:<?php echo esc_attr(get_theme_mod('pv_email', 'contato@placasveiculos.com.br')); ?>">
              ✉️ <?php echo pv_email(); ?>
            </a>
          </li>
          <li>📍 <?php echo pv_address(); ?></li>
          <li>
            <a href="<?php echo esc_url(pv_whatsapp_url('Olá! Gostaria de mais informações.')); ?>"
               target="_blank" rel="noopener noreferrer">
              💬 <?php _e('WhatsApp', 'placasveiculos'); ?>
            </a>
          </li>
        </ul>
      </div>

    </div><!-- .footer-grid -->
  </div><!-- .container -->

  <!-- Footer Bottom -->
  <div class="footer-bottom">
    <div class="container" style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
      <p class="footer-bottom-text">
        &copy; <?php echo date('Y'); ?> <strong><?php bloginfo('name'); ?></strong>.
        <?php _e('Todos os direitos reservados.', 'placasveiculos'); ?>
      </p>
      <nav class="footer-bottom-links" aria-label="<?php esc_attr_e('Links legais', 'placasveiculos'); ?>">
        <a href="#"><?php _e('Política de Privacidade', 'placasveiculos'); ?></a>
        <a href="#"><?php _e('Termos de Uso', 'placasveiculos'); ?></a>
      </nav>
    </div>
  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
