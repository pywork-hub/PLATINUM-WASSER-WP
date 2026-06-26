<?php
/*
Template Name: История бренда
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
	$block_1_heading = carbon_get_theme_option('history_block_1_heading');
	$block_1_description = carbon_get_theme_option('history_block_1_description');
	$block_1_image_id = carbon_get_theme_option('history_block_1_image');
	$block_1_image_url = wp_get_attachment_image_url($block_1_image_id, 'full');
	$block_1_image_alt = get_post_meta($block_1_image_id, '_wp_attachment_image_alt', true);
	?>

	<section class="block block-1">
		<div class="container">
			<div class="block__wrapper">
				<h1 class='block__heading'><?php echo esc_html($block_1_heading); ?></h1>
				<div class='block__box'>
					<div class='block__description'><?php echo wp_kses_post($block_1_description); ?></div>
					<img src="<?php echo esc_url($block_1_image_url); ?>" alt="<?php echo esc_attr($block_1_image_alt); ?>">
				</div>
			</div>
		</div>
	</section>

	<?php
	$block_2_heading = carbon_get_theme_option('history_block_2_heading');
	$block_2_description = carbon_get_theme_option('history_block_2_description');
	$block_2_image_id = carbon_get_theme_option('history_block_2_image');
	$block_2_image_url = wp_get_attachment_image_url($block_2_image_id, 'full');
	$block_2_image_alt = get_post_meta($block_2_image_id, '_wp_attachment_image_alt', true);
	?>
	<section class="block block-2">
		<div class="container">
			<div class="block__wrapper">
				<h2 class='block__subheading'><?php echo esc_html($block_2_heading); ?></h2>
				<div class='block__box'>
					<img src="<?php echo esc_url($block_2_image_url); ?>" alt="<?php echo esc_attr($block_2_image_alt); ?>">
					<div class='block__description'><?php echo wp_kses_post($block_2_description); ?></div>
				</div>
			</div>
		</div>
	</section>

	<?php
	$badges = carbon_get_theme_option('history_badges');

	if (!empty($badges)): ?>
		<section class="badges">
			<div class="container">
				<div class="badges__wrapper">
					<ul class="badges__list">
						<?php foreach ($badges as $badge) {
							$image_id = $badge['image'];
							$image_url = wp_get_attachment_image_url($image_id, 'full');
							$image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

							$heading = $badge['heading'];
							?>
							<li class="badges__item">
								<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
								<h4 class='badges__item-heading'>
									<?php echo esc_html($heading); ?>
								</h4>
							</li>
						<?php } ?>
					</ul>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>