<?php
/*
Template Name: Контакты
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
	$heading = carbon_get_theme_option('contacts_heading');
	$advantages = carbon_get_theme_option('footer_advantages');
	$address = carbon_get_theme_option('address');
	$workdays = carbon_get_theme_option('workdays');
	$phone = carbon_get_theme_option('phone');
	$email = carbon_get_theme_option('email');
	$viber = carbon_get_theme_option('viber');
	$telegram = carbon_get_theme_option('telegram');
	$phone_url = preg_replace('/[^\d+]/', '', $phone);
	$viber_url = preg_replace('/[^\d]/', '', $viber);
	$telegram_url = preg_replace('/[^\d]/', '', $telegram);
	?>
	<section class="content">
		<div class="container">
			<div class="wrapper">
				<h1 class='heading'><?php echo esc_html($heading); ?></h1>
				<div class="box">
					<div class="about">
						<ul class="terms">
            <li class="term">
              <?php echo esc_html($address); ?>
            </li>
            <li class="term">
              <?php echo esc_html($workdays); ?>
            </li>
            <?php if ($email): ?>
              <li class='term'>
                <a class='link' href="mailto:<?php echo esc_attr($email); ?>">
                  <?php echo esc_html($email); ?>
                </a>
              </li>
            <?php endif; ?>
            <?php if ($viber): ?>
              <li class='term'>
                <a class='link'
                  href="viber://chat?number=<?php echo urlencode($viber_url); ?>">
                  Написать в Viber
                </a>
              </li>
            <?php endif; ?>
            <?php if ($telegram): ?>
              <li class='term'>
                <a class='link' href="https://t.me/<?php echo esc_attr($telegram_url); ?>">
                  Написать в Telegram
                </a>
              </li>
            <?php endif; ?>
          </ul>
					<iframe class='map' src="https://yandex.ru/map-widget/v1/?um=constructor%3A809933d2df5c2ddf149f16a56affee6738753f56a2eafebb2f336094a2a701eb&amp;source=constructor" width="100%" height="345" frameborder="0"></iframe>
					</div>
					<div class="form">
						<?php echo do_shortcode('[contact-form-7 id="7ba28f8" title="Контакты"]'); ?>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>