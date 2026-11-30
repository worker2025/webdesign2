<?php get_header(); ?>
<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('card'); ?>>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p class="meta"><?php echo esc_html(get_the_date()); ?> · <?php the_category(', '); ?></p>
      <?php the_excerpt(); ?>
    </article>
  <?php endwhile; ?>
  <?php the_posts_pagination(); ?>
<?php else : ?>
  <p>نوشته‌ای پیدا نشد.</p>
<?php endif; ?>
<?php get_footer(); ?>
