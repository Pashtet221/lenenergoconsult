<?php get_header(); ?>
<main id="main-content" class="content-page">
  <div class="container">
    <?php if ( have_posts() ) : ?>
      <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'content-entry' ); ?>>
          <?php if ( is_singular() ) : ?>
            <?php the_title( '<h1>', '</h1>' ); ?>
            <?php the_content(); ?>
            <?php wp_link_pages(); ?>
          <?php else : ?>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
          <?php endif; ?>
        </article>
      <?php endwhile; ?>
      <?php if ( ! is_singular() ) : ?>
        <?php the_posts_pagination(); ?>
      <?php endif; ?>
    <?php else : ?>
      <h1><?php echo is_404() ? 'Страница не найдена' : 'Ничего не найдено'; ?></h1>
      <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Вернуться на главную</a></p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
