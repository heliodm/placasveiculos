<?php get_header(); ?>

<main id="main-content">

  <!-- Breadcrumb -->
  <div class="breadcrumb-area">
    <div class="container">
      <nav class="breadcrumb" aria-label="<?php esc_attr_e('Navegação estrutural', 'placasveiculos'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Início', 'placasveiculos'); ?></a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span><?php _e('Blog', 'placasveiculos'); ?></span>
      </nav>
      <h1 class="section-title"><?php _e('Blog & Novidades', 'placasveiculos'); ?></h1>
    </div>
  </div>

  <section class="section" style="background:var(--color-light);">
    <div class="container">
      <?php if (have_posts()): ?>

        <div class="blog-grid">
          <?php while (have_posts()): the_post(); ?>

            <article <?php post_class('post-card'); ?> id="post-<?php the_ID(); ?>">
              <div class="post-card-thumb">
                <?php if (has_post_thumbnail()): ?>
                  <?php the_post_thumbnail('pv-card'); ?>
                <?php else: ?>
                  🚗
                <?php endif; ?>
              </div>
              <div class="post-card-body">
                <p class="post-card-category">
                  <?php the_category(', '); ?>
                </p>
                <h2 class="post-card-title">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="post-card-excerpt"><?php the_excerpt(); ?></p>
                <div class="post-meta">
                  <span><?php the_date(); ?></span>
                  <span>·</span>
                  <span><?php the_author(); ?></span>
                </div>
              </div>
            </article>

          <?php endwhile; ?>
        </div>

        <div style="display:flex;justify-content:center;margin-top:3rem;">
          <?php the_posts_pagination([
            'prev_text' => '← ' . __('Anterior', 'placasveiculos'),
            'next_text' => __('Próximo', 'placasveiculos') . ' →',
          ]); ?>
        </div>

      <?php else: ?>

        <div class="text-center" style="padding:4rem 0;">
          <p style="font-size:4rem;" aria-hidden="true">📋</p>
          <h2><?php _e('Nenhum post encontrado', 'placasveiculos'); ?></h2>
          <p class="lead"><?php _e('Em breve publicaremos novidades aqui.', 'placasveiculos'); ?></p>
        </div>

      <?php endif; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
