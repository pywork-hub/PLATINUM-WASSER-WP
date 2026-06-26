<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<header class="header">
		<div class="header__top">
			<div class="container">
				<div class="header__top-wrapper">
					<div class="header__identity">
						<?php
						$logo_id = get_theme_mod('custom_logo');

						if ($logo_id) {
							$logo_url = wp_get_attachment_image_url($logo_id, 'full');
							$logo_alt = get_bloginfo('name');
						}
						?>
						<a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
							<?php if (!empty($logo_url)): ?>
								<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>" />
							<?php else: ?>
								<span class="header__logo-text">
									<?php bloginfo('name'); ?>
								</span>
							<?php endif; ?>
						</a>
					</div>
					<?php
					if (has_nav_menu('header-menu-1')) { ?>
						<div class="header__top-slider">
							<button class="header__top-prev swiper-btn" aria-label="Previous">
								<i class="fa-solid fa-arrow-left-long"></i>
							</button>
							<div class="header__top-swiper swiper">
								<?php
								wp_nav_menu([
									'theme_location' => 'header-menu-1',
									'container' => false,
									'menu_class' => 'header__top-menu header__menu swiper-wrapper',
									'fallback_cb' => false,
								]);
								?>
							</div>
							<button class="header__top-next swiper-btn" aria-label="Next">
								<i class="fa-solid fa-arrow-right-long"></i>
							</button>
						</div>
					<?php } ?>
					<div class="header__contact">
						<?php
						$phone = carbon_get_theme_option('phone');
						$email = carbon_get_theme_option('email');
						$viber = carbon_get_theme_option('viber');
						$telegram = carbon_get_theme_option('telegram');
						$phone_url = preg_replace('/[^\d+]/', '', $phone);
						$viber_url = preg_replace('/[^\d]/', '', $viber);
						$telegram_url = preg_replace('/[^\d]/', '', $telegram);
						?>
						<i class="fa-solid fa-phone"></i>
						<div class="header__contact-box">
							<a class="header__contact-phone" href="tel:<?php echo esc_attr($phone_url); ?>">
								<?php echo esc_html($phone); ?>
							</a>
							<div class="header__contact-methods">
								<span class='header__contact-toggle'>все способы связи</span>
								<div class="header__contact-dropdown">
									<ul class='header__contact-list'>
										<li class='header__contact-item'>
											<a class='header__contact-link' href="tel:<?php echo esc_attr($phone_url); ?>">
												<?php echo esc_html($phone); ?>
											</a>
										</li>
										<?php if ($email): ?>
											<li class='header__contact-item'>
												<a class='header__contact-link' href="mailto:<?php echo esc_attr($email); ?>">
													<?php echo esc_html($email); ?>
												</a>
											</li>
										<?php endif; ?>
										<?php if ($viber): ?>
											<li class='header__contact-item'>
												<a class='header__contact-link'
													href="viber://chat?number=<?php echo esc_attr($viber_url); ?>">
													Написать в Viber
												</a>
											</li>
										<?php endif; ?>
										<?php if ($telegram): ?>
											<li class='header__contact-item'>
												<a class='header__contact-link' href="https://t.me/<?php echo esc_attr($telegram_url); ?>">
													Написать в Telegram
												</a>
											</li>
										<?php endif; ?>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="header__content">
			<div class="container">
				<div class="header__content-wrapper">
					<div class="header__catalog-wrapper">
						<a class='header__catalog primary-btn' href='<?php echo esc_url(wc_get_page_permalink('shop')); ?>'>
							<i class="fa-solid fa-bars"></i>
							<span>Каталог</span>
						</a>
					</div>
					<form class="header__search" role="search" method="get"
						action="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">
						<input class='header__search-field' type="text" name="s" placeholder='Поиск товаров'
							value="<?php echo esc_attr(get_search_query()); ?>">
						<button class='header__search-submit' type="submit">
							<i class="fa-brands fa-sistrix"></i>
						</button>
					</form>
					<div class="header__buttons">
						<?php if (is_user_logged_in()): ?>
							<a href="<?php echo esc_url(wc_get_account_endpoint_url('dashboard')); ?>" class="header__button">
								<i class="fa-regular fa-user"></i>
							</a>
						<?php else: ?>
							<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="header__button">
								<i class="fa-regular fa-user"></i>
							</a>
						<?php endif; ?>
						<?php
						$wishlist_page = get_page_by_path('wishlist');
						$wishlist_url = $wishlist_page ? get_permalink($wishlist_page->ID) : '#';
						?>
						<a class="header__button header__wishlist" href="<?php echo esc_url($wishlist_url); ?>">
							<i class="fa-regular fa-heart"></i>
						</a>
						<div class="header__button">
							<?php echo do_shortcode('[xoo_wsc_cart]'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
		$parent_categories = get_terms([
			'taxonomy' => 'product_cat',
			'hide_empty' => false,
			'parent' => 0,
		]);

		if (!empty($parent_categories) && !is_wp_error($parent_categories)): ?>
			<div class="header__bottom">
				<div class="container">
					<div class="header__bottom-wrapper">
						<ul class="header__bottom-list">
							<li class="header__bottom-item">
									<a class="header__bottom-link">
										assssssssssssssssssssssssssssssssssssssssssssssssassssssssssssssssssssssssssssssssssssssssssssssssassssssssssssssssssssssssssssssssssssssssssssssssassssssssssssssssssssssssssssssssssssssssssssssss
									</a>
								</li>
							<?php foreach ($parent_categories as $cat): ?>
								<li class="header__bottom-item">
									<a class="header__bottom-link" href="<?php echo esc_url(get_term_link($cat)); ?>">
										<?php echo esc_html($cat->name); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</header>