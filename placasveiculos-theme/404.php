<?php get_header(); ?>

<main id="main-content">
  <section class="section" style="background:var(--color-light);min-height:70vh;display:flex;align-items:center;">
    <div class="container text-center">

      <div style="font-size:6rem;margin-bottom:1.5rem;" aria-hidden="true">🚧</div>

      <h1 style="font-size:clamp(4rem,12vw,8rem);color:var(--color-primary);line-height:1;margin-bottom:.5rem;">404</h1>
      <h2><?php _e('Página não encontrada', 'placasveiculos'); ?></h2>
      <p class="lead" style="max-width:480px;margin:1rem auto 2rem;">
        <?php _e('Ops! A página que você procura não existe ou foi removida. Que tal voltar para o início?', 'placasveiculos'); ?>
      </p>

      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary">
          <?php _e('← Voltar ao Início', 'placasveiculos'); ?>
        </a>
        <a href="<?php echo esc_url(pv_whatsapp_url()); ?>"
           class="btn btn--accent"
           target="_blank" rel="noopener noreferrer">
          <?php _e('Falar no WhatsApp', 'placasveiculos'); ?>
        </a>
      </div>

    </div>
  </section>
</main>

<?php get_footer(); ?>
