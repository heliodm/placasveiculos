<?php get_header(); ?>

<main id="main-content">

  <div class="breadcrumb-area">
    <div class="container">
      <nav class="breadcrumb" aria-label="<?php esc_attr_e('Navegação estrutural', 'placasveiculos'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Início', 'placasveiculos'); ?></a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php _e('Blog', 'placasveiculos'); ?></a>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <span><?php the_title(); ?></span>
      </nav>
    </div>
  </div>

  <section class="section" style="background:var(--color-white);">
    <div class="container" style="max-width:800px;">
      <?php while (have_posts()): the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

          <header style="margin-bottom:2rem;">
            <p style="font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--color-primary);margin-bottom:.5rem;">
              <?php the_category(', '); ?>
            </p>
            <h1 style="margin-bottom:1rem;"><?php the_title(); ?></h1>
            <div style="display:flex;gap:1rem;font-size:.85rem;color:var(--color-text-light);">
              <span><?php the_date(); ?></span>
              <span>·</span>
              <span><?php the_author(); ?></span>
            </div>
          </header>

          <?php if (has_post_thumbnail()): ?>
            <div style="margin-bottom:2rem;border-radius:var(--radius-lg);overflow:hidden;">
              <?php the_post_thumbnail('pv-thumb'); ?>
            </div>
          <?php endif; ?>

          <div class="entry-content"><?php the_content(); ?></div>

          <footer style="margin-top:3rem;padding-top:2rem;border-top:1px solid var(--color-border);">
            <?php
            $tags = get_the_tag_list('', ', ');
            if ($tags): ?>
              <p style="font-size:.875rem;color:var(--color-text-light);">
                <strong><?php _e('Tags:', 'placasveiculos'); ?></strong> <?php echo $tags; ?>
              </p>
            <?php endif; ?>
          </footer>

        </article>

        <?php if (comments_open() || get_comments_number()): ?>
          <?php comments_template(); ?>
        <?php endif; ?>

      <?php endwhile; ?>
    </div>
  </section>

</main>

<?php get_footer(); ?>
