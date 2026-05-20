<?php get_header(); ?>

<main id="main-content">

  <div class="breadcrumb-area">
    <div class="container">
      <nav class="breadcrumb" aria-label="<?php esc_attr_e('Navegação estrutural', 'placasveiculos'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Início', 'placasveiculos'); ?></a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span><?php the_title(); ?></span>
      </nav>
      <h1 class="section-title"><?php the_title(); ?></h1>
    </div>
  </div>

  <section class="section" style="background:var(--color-white);">
    <div class="container" style="max-width:800px;">
      <?php while (have_posts()): the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <?php if (has_post_thumbnail()): ?>
            <div style="margin-bottom:2rem;border-radius:var(--radius-lg);overflow:hidden;">
              <?php the_post_thumbnail('pv-thumb'); ?>
            </div>
          <?php endif; ?>
          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        </article>
      <?php endwhile; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
