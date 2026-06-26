<?php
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

<footer class="footer">
  <?php if (!empty($advantages)): ?>
    <div class="footer__top">
      <div class="container">
        <div class="footer__top-wrapper">
          <div class="footer__slider">
            <div class="footer__swiper swiper">
              <ul class="footer__advantages swiper-wrapper">
                <?php foreach ($advantages as $advantage): ?>
                  <li class="footer__advantage swiper-slide">
                    <div class="footer__advantage-icon">
                      <?php
                      $image_id = $advantage['icon'];
                      $image_url = wp_get_attachment_image_url($image_id, 'full');
                      $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                      ?>
                      <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                    </div>
                    <div class="footer__advantage-box">
                      <div class="footer__advantage-heading">
                        <?php echo esc_html($advantage['heading']); ?>
                      </div>
                      <div class="footer__advantage-description">
                        <?php echo esc_html($advantage['description']); ?>
                      </div>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
            <div class="footer__pagination"></div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <div class="footer__content">
    <div class="container">
      <div class="footer__content-wrapper">
        <div class="footer__info">
          <?php
          $logo_id = get_theme_mod('custom_logo');

          if ($logo_id) {
            $logo_url = wp_get_attachment_image_url($logo_id, 'full');
            $logo_alt = get_bloginfo('name');
          }
          ?>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__info-logo">
            <?php if (!empty($logo_url)): ?>
              <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt); ?>" />
            <?php else: ?>
              <span class="footer__info-name">
                <?php bloginfo('name'); ?>
              </span>
            <?php endif; ?>
          </a>
          <ul class="footer__terms">
            <li class="footer__term">
              <?php echo esc_html($address); ?>
            </li>
            <li class="footer__term">
              <?php echo esc_html($workdays); ?>
            </li>
            <?php if ($email): ?>
              <li class='footer__term'>
                <a class='footer__term-link' href="mailto:<?php echo esc_attr($email); ?>">
                  <?php echo esc_html($email); ?>
                </a>
              </li>
            <?php endif; ?>
            <?php if ($viber): ?>
              <li class='footer__term'>
                <a class='footer__term-link'
                  href="viber://chat?number=<?php echo urlencode($viber_url); ?>">
                  Написать в Viber
                </a>
              </li>
            <?php endif; ?>
            <?php if ($telegram): ?>
              <li class='footer__term'>
                <a class='footer__term-link' href="https://t.me/<?php echo esc_attr($telegram_url); ?>">
                  Написать в Telegram
                </a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
        <div class="footer__cols">
          <?php
          $footer_menus = ['footer-menu-1', 'footer-menu-2', 'footer-menu-3'];

          foreach ($footer_menus as $theme_location) {
            if (has_nav_menu($theme_location)) {
              $locations = get_nav_menu_locations();
              $menu_id = $locations[$theme_location];
              $menu_obj = wp_get_nav_menu_object($menu_id);
              ?>
              <div class="footer__col">
                <?php if ($menu_obj) { ?>
                  <h3 class="footer__col-heading"><?php echo esc_html($menu_obj->name); ?></h3>
                <?php } ?>

                <?php wp_nav_menu([
                  'theme_location' => $theme_location,
                  'container' => false,
                  'menu_class' => 'footer__col-list',
                  'fallback_cb' => false,
                ]); ?>
              </div>
            <?php }
          } ?>
        </div>
      </div>
    </div>
  </div>
  <div class="footer__bottom">
    <div class="container">
      <div class="footer__bottom-wrapper">
        <p class='footer__bottom-copy'>2026 © «Крайт: Сантехника.Special»</p>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>