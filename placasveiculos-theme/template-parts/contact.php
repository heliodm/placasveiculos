<section class="section contact" id="contato" aria-labelledby="contact-heading">
  <div class="container">

    <div class="contact-inner">

      <!-- Informações de Contato -->
      <div class="contact-info">
        <span class="section-tag"><?php _e('Fale Conosco', 'placasveiculos'); ?></span>
        <h2 class="section-title" id="contact-heading">
          <?php _e('Entre em contato', 'placasveiculos'); ?>
        </h2>
        <p class="section-subtitle">
          <?php _e('Estamos prontos para atender seu pedido. Escolha o canal de contato de sua preferência.', 'placasveiculos'); ?>
        </p>

        <div class="contact-cards" role="list">

          <div class="contact-card" role="listitem">
            <div class="contact-card-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
              </svg>
            </div>
            <div>
              <div class="contact-card-label"><?php _e('WhatsApp', 'placasveiculos'); ?></div>
              <a href="<?php echo esc_url(pv_whatsapp_url()); ?>"
                 class="contact-card-value"
                 target="_blank" rel="noopener noreferrer">
                <?php echo pv_phone(); ?>
              </a>
            </div>
          </div>

          <div class="contact-card" role="listitem">
            <div class="contact-card-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.09 7.8 19.79 19.79 0 01.07 4.18 2 2 0 012.06 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.18 9.91a16 16 0 006.91 6.91l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
              </svg>
            </div>
            <div>
              <div class="contact-card-label"><?php _e('Telefone', 'placasveiculos'); ?></div>
              <a href="tel:<?php echo esc_attr(preg_replace('/\D/', '', get_theme_mod('pv_phone', '11999999999'))); ?>"
                 class="contact-card-value">
                <?php echo pv_phone(); ?>
              </a>
            </div>
          </div>

          <div class="contact-card" role="listitem">
            <div class="contact-card-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </div>
            <div>
              <div class="contact-card-label"><?php _e('E-mail', 'placasveiculos'); ?></div>
              <a href="mailto:<?php echo esc_attr(get_theme_mod('pv_email', 'contato@placasveiculos.com.br')); ?>"
                 class="contact-card-value">
                <?php echo pv_email(); ?>
              </a>
            </div>
          </div>

          <div class="contact-card" role="listitem">
            <div class="contact-card-icon" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
            </div>
            <div>
              <div class="contact-card-label"><?php _e('Endereço', 'placasveiculos'); ?></div>
              <span class="contact-card-value"><?php echo pv_address(); ?></span>
            </div>
          </div>

        </div>
      </div><!-- .contact-info -->

      <!-- Formulário -->
      <div class="contact-form-wrapper">
        <h3 class="contact-form-title"><?php _e('Envie uma mensagem', 'placasveiculos'); ?></h3>
        <p class="contact-form-subtitle">
          <?php _e('Preencha o formulário e entraremos em contato em até 2 horas.', 'placasveiculos'); ?>
        </p>

        <form id="pv-contact-form" class="form-grid" novalidate
              aria-label="<?php esc_attr_e('Formulário de contato', 'placasveiculos'); ?>">

          <?php wp_nonce_field('pv_nonce', 'pv_form_nonce'); ?>

          <div class="form-group">
            <label class="form-label" for="pv-name">
              <?php _e('Nome *', 'placasveiculos'); ?>
            </label>
            <input type="text" id="pv-name" name="name" class="form-input"
                   placeholder="<?php esc_attr_e('Seu nome completo', 'placasveiculos'); ?>"
                   required autocomplete="name">
          </div>

          <div class="form-group">
            <label class="form-label" for="pv-email">
              <?php _e('E-mail *', 'placasveiculos'); ?>
            </label>
            <input type="email" id="pv-email" name="email" class="form-input"
                   placeholder="<?php esc_attr_e('seu@email.com', 'placasveiculos'); ?>"
                   required autocomplete="email">
          </div>

          <div class="form-group">
            <label class="form-label" for="pv-phone">
              <?php _e('Telefone / WhatsApp', 'placasveiculos'); ?>
            </label>
            <input type="tel" id="pv-phone" name="phone" class="form-input"
                   placeholder="<?php esc_attr_e('(11) 9 9999-9999', 'placasveiculos'); ?>"
                   autocomplete="tel">
          </div>

          <div class="form-group">
            <label class="form-label" for="pv-type">
              <?php _e('Tipo de Placa', 'placasveiculos'); ?>
            </label>
            <select id="pv-type" name="type" class="form-select">
              <option value=""><?php _e('Selecione...', 'placasveiculos'); ?></option>
              <option value="carro"><?php _e('Placa para Carro', 'placasveiculos'); ?></option>
              <option value="moto"><?php _e('Placa para Moto', 'placasveiculos'); ?></option>
              <option value="especial"><?php _e('Placa Especial', 'placasveiculos'); ?></option>
              <option value="frota"><?php _e('Frota / Empresa', 'placasveiculos'); ?></option>
              <option value="segunda-via"><?php _e('Segunda Via', 'placasveiculos'); ?></option>
            </select>
          </div>

          <div class="form-group full">
            <label class="form-label" for="pv-message">
              <?php _e('Mensagem *', 'placasveiculos'); ?>
            </label>
            <textarea id="pv-message" name="message" class="form-textarea"
                      placeholder="<?php esc_attr_e('Descreva seu pedido ou dúvida...', 'placasveiculos'); ?>"
                      required></textarea>
          </div>

          <div class="form-group full">
            <button type="submit" class="btn btn--primary form-submit" id="pv-submit">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="22" y1="2" x2="11" y2="13"/>
                <polygon points="22 2 15 22 11 13 2 9 22 2"/>
              </svg>
              <?php _e('Enviar Mensagem', 'placasveiculos'); ?>
            </button>
          </div>

          <div id="pv-form-message" class="form-group full" style="display:none;" role="alert" aria-live="polite"></div>

        </form>
      </div><!-- .contact-form-wrapper -->

    </div><!-- .contact-inner -->

  </div>
</section>
