<?php
$class = $args['class'] ?? '';
$post = $args['post'];

$thumbnail_id = get_post_thumbnail_id($post->ID);
$image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : false;
?>

<li class="post <?php echo esc_attr($class); ?>">
  <a href="<?php echo esc_url(get_permalink($post)); ?>" class="post__link">
    <?php if ($image_url): ?>
      <div class="post__thumbnail">
        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title($post)); ?>">
      </div>
    <?php endif; ?>
    <h3 class="post__heading"><?php echo esc_html(get_the_title($post)); ?></h3>
  </a>
</li>