<?php
$class = $args['class'] ?? '';

$category = $args['category'];

$link = get_term_link($category);
$thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
$image = wp_get_attachment_image_url($thumbnail_id, 'medium');
?>

<li class="category <?php echo esc_attr($class); ?>">
	<a href="<?php echo esc_url($link); ?>" class="category__card">
		<?php if ($image): ?>
			<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($category->name); ?>">
		<?php endif; ?>
		<h4 class='category__heading'><?php echo esc_html($category->name); ?></h4>
		<div class="category__overlay"></div>
	</a>
</li>