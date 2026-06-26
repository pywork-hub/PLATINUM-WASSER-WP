<?php
get_header();

$product = wc_get_product(get_the_ID());

if (!$product)
	return;

$product_id = $product->get_id();

$items = [];
$items[] = [
	'label' => 'Главная',
	'url' => home_url('/')
];
$items[] = [
	'label' => 'Каталог',
	'url' => get_permalink(wc_get_page_id('shop'))
];

$terms = get_the_terms($product_id, 'product_cat');

if ($terms && !is_wp_error($terms)) {

	usort($terms, function ($a, $b) {
		return count(get_ancestors($b->term_id, 'product_cat')) - count(get_ancestors($a->term_id, 'product_cat'));
	});

	$term = $terms[0];

	$parents = get_ancestors($term->term_id, 'product_cat');
	$parents = array_reverse($parents);

	foreach ($parents as $parent_id) {
		$parent = get_term($parent_id, 'product_cat');

		if ($parent && !is_wp_error($parent)) {
			$items[] = [
				'label' => $parent->name,
				'url' => get_term_link($parent)
			];
		}
	}

	$items[] = [
		'label' => $term->name,
		'url' => get_term_link($term)
	];
}

if (!empty($terms) && !is_wp_error($terms)) {

	$term_ids = wp_list_pluck($terms, 'term_id');

	$args = [
		'post_type' => 'product',
		'posts_per_page' => 10,
		'post_status' => 'publish',
		'meta_key' => 'total_sales',
		'orderby' => 'meta_value_num',
		'order' => 'DESC',
		'post__not_in' => [$product_id],
		'tax_query' => [
			[
				'taxonomy' => 'product_cat',
				'field' => 'term_id',
				'terms' => $term_ids
			]
		]
	];

	$query = new WP_Query($args);
}

$gallery_ids = $product->get_gallery_image_ids();

$media_ids = [];

if (has_post_thumbnail($product_id)) {
	$media_ids[] = get_post_thumbnail_id($product_id);
}

$media_ids = array_merge($media_ids, $gallery_ids);


$regular_price = (float) $product->get_regular_price();
$sale_price = (float) $product->get_sale_price();

$image_id = $product->get_image_id();

$in_stock = $product->is_in_stock();

if ($product->managing_stock()) {
	$stock = (int) $product->get_stock_quantity();
} else {
	$stock = $product->is_in_stock() ? '9999' : 0;
}

$sale_to = get_post_meta($product_id, '_sale_price_dates_to', true);
$sale_from = get_post_meta($product_id, '_sale_price_dates_from', true);

$recommended = carbon_get_post_meta($product_id, 'recommended_badge');
$video = carbon_get_post_meta($product_id, 'video');

$is_sale = $sale_price > 0 && $sale_price < $regular_price;

$content = trim(get_the_content());

$characteristics = carbon_get_post_meta(get_the_ID(), 'characteristics');
$attachments = carbon_get_post_meta(get_the_ID(), 'attachments');

$has_description = !empty($content);
$has_characteristics = !empty($characteristics);
$has_attachments = !empty($attachments);

$has_any = $has_description || $has_characteristics || $has_attachments;
?>

<main class="main">
	<section class="card">
		<div class="container">

			<?php
			get_template_part('components/breadcrumb', null, [
				'items' => $items,
			]);
			?>

			<div class="card__wrapper">

				<?php if (!empty($media_ids)): ?>
					<div class="card__media">

						<div class="card__gallery swiper">
							<div class="card__gallery-wrapper swiper-wrapper">

								<?php foreach ($media_ids as $id): ?>
									<div class="card__gallery-item swiper-slide">
										<?php echo wp_get_attachment_image($id, 'large'); ?>
									</div>
								<?php endforeach; ?>

							</div>
						</div>

						<?php if ($video): ?>
							<div class="card__video">
								<?php echo wp_oembed_get($video); ?>
							</div>
						<?php endif; ?>

					</div>
				<?php endif; ?>

				<div class="card__details">

					<div class="card__head">

						<h1 class="card__heading heading">
							<?php echo esc_html($product->get_name()); ?>
						</h1>

						<p class="card__sku">
							SKU: <?php echo esc_html($product->get_sku()); ?>
						</p>

					</div>

					<div class="card__body">

						<div class="card__excerpt">
							<?php echo $product->get_short_description(); ?>
						</div>

						<div class="card__price">

							<?php if ($is_sale): ?>
								<div class="card__price-current">
									<?php echo wc_price($sale_price); ?>
								</div>

								<div class="card__price-sale">
									<?php echo wc_price($regular_price); ?>
								</div>

								<div class="card__price-off">
									-<?php echo round((($regular_price - $sale_price) / $regular_price) * 100); ?>%
								</div>
							<?php else: ?>
								<div class="card__price-current">
									<?php echo wc_price($regular_price); ?>
								</div>
							<?php endif; ?>

						</div>

						<div class="card__stock <?php echo !$in_stock ? 'out' : ''; ?>">
							Количество в наличии: <?php echo $in_stock ? $stock : '0'; ?>
						</div>
					</div>
					<?php if ($in_stock): ?>
						<div class="card__foot">
							<?php $add_url = $product->add_to_cart_url(); ?>

							<div class="card__qty">
								<input type="number" class="card__qty-input" name="quantity" value="1" min="1"
									max="<?php echo esc_attr($stock); ?>" step="1">
								<div class="card__qty-box">
									<button type="button" class="card__qty-minus">-</button>
									<button type="button" class="card__qty-plus">+</button>
								</div>
							</div>

							<?php
							get_template_part('components/loader', null, [
								'class' => 'card__cart-loader loader primary-btn hidden'
							]);
							?>

							<a href="<?php echo esc_url($add_url); ?>" data-quantity="1"
								class="button add_to_cart_button ajax_add_to_cart card__cart primary-btn"
								data-product_id="<?php echo esc_attr($product->get_id()); ?>"
								data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
								aria-label="Добавить <?php echo esc_attr($product->get_name()); ?> в корзину" rel="nofollow">

								<i class="fa-solid fa-cart-plus"></i>
								<span>В корзину</span>

							</a>

						</div>
					<?php endif; ?>

					<?php $benefits = carbon_get_post_meta($product_id, 'benefits'); ?>
					<?php if (!empty($benefits)): ?>
						<ul class="card__benefits">
							<?php foreach ($benefits as $item): ?>
								<li class="card__benefit">
									<?php if (!empty($item['icon'])): ?>
										<span class="card__benefit-icon">
											<?php echo wp_get_attachment_image($item['icon'], 'thumbnail'); ?>
										</span>
									<?php endif; ?>
									<?php if (!empty($item['text'])): ?>
										<span class="card__benefit-text">
											<?php echo esc_html($item['text']); ?>
										</span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<section class="about">
		<?php if ($has_any): ?>
			<div class="about__top">
				<div class="container">
					<div class="about__top-wrapper">
						<ul class="about__list">

							<?php if ($has_description): ?>
								<li class="about__list-item">
									<a class="about__list-link" href="#description">Описание</a>
								</li>
							<?php endif; ?>

							<?php if ($has_characteristics): ?>
								<li class="about__list-item">
									<a class="about__list-link" href="#characteristics">Характеристики</a>
								</li>
							<?php endif; ?>

							<?php if ($has_attachments): ?>
								<li class="about__list-item">
									<a class="about__list-link" href="#attachments">Вложения</a>
								</li>
							<?php endif; ?>

						</ul>
					</div>
				</div>
			</div>
		<?php endif; ?>
		<div class="about__wrapper">
			<div class="container">
				<div class="about__body">
					<?php
					if (!empty($content)): ?>
						<div id="description" class="about__group">
							<h3 class="about__heading">Описание</h3>

							<div class="about__description">
								<?php the_content(); ?>
							</div>
						</div>
					<?php endif; ?>
					<?php if (!empty($characteristics)): ?>
						<div id="characteristics" class="about__group">
							<h3 class='about__heading'>Характеристики</h3>
							<ul class="about__characteristics">
								<?php foreach ($characteristics as $item): ?>
									<li class="about__characteristic">
										<span class="about__characteristic-label">
											<?php echo esc_html($item['label']); ?>
										</span>
										<span class="about__characteristic-value">
											<?php echo esc_html($item['char_value']); ?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<?php if (!empty($attachments)): ?>
						<div id="attachments" class="about__group">
							<h3 class='about__heading'>Вложения</h3>
							<ul class="about__attachments">
								<?php foreach ($attachments as $id):
									$url = wp_get_attachment_url($id);
									?>
									<li class='about__attachment'>
										<a class="about__attachment-link" href="<?php echo esc_url($url); ?>" download>
											📎 Скачать файл
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if (!empty($query) && $query->have_posts()): ?>
		<section class="catalog">

			<div class="container catalog__wrapper">

				<div class="catalog__head">
					<h2 class="catalog__heading heading">
						Похожие товары
					</h2>

					<a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="catalog__more">
						Весь каталог
					</a>
				</div>

				<ul class="catalog__products">

					<?php while ($query->have_posts()) {
						$query->the_post();

						global $product;

						get_template_part('template-parts/product', null, [
							'product' => $product,
							'class' => 'catalog__product'
						]);
					}

					wp_reset_postdata();
					?>

				</ul>

			</div>

		</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>