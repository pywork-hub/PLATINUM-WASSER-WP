<?php
/*
Template Name: Свойства
*/

get_header();

$title = get_the_title();

$items = [];
$items[] = ['label' => 'Главная', 'url' => home_url('/')];
$items[] = ['label' => $title, 'url' => ''];
?>

<main class="main">
	<section class="head">
		<div class="container">
			<?php get_template_part('components/breadcrumb', null, ['items' => $items]); ?>
		</div>
	</section>

	<?php
	$heading = carbon_get_theme_option('properties_heading');
	$description = carbon_get_theme_option('properties_description');
	$image_id = carbon_get_theme_option('properties_image');
	$image_url = wp_get_attachment_image_url($image_id, 'full');
	$image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

	$items = carbon_get_theme_option('properties_items');
	?>
	<section class="content">
		<div class="container">
			<div class="wrapper">
				<h1 class='heading'><?php echo esc_html($heading); ?></h1>
				<div class='description'><?php echo wp_kses_post($description); ?></div>
				<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
				<?php if (!empty($items)): ?>
					<ul class='items'>
						<?php foreach ($items as $item) {
							$item_image_id = $item['image'];
							$item_image_url = wp_get_attachment_image_url($item_image_id, 'full');
							$item_image_alt = get_post_meta($item_image_id, '_wp_attachment_image_alt', true);

							$item_description = $item['description'];
							?>
							<li class="item">
								<img src="<?php echo esc_url($item_image_url); ?>" alt="<?php echo esc_attr($item_image_alt); ?>">
								<div class='description'>
									<?php echo wp_kses_post($item_description); ?>
								</div>
							</li>
						<?php } ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>