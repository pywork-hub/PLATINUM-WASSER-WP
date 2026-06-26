<?php
get_header();
?>

<main class="main">
  <?php
  $slides = carbon_get_theme_option('home_hero_slides');

  if (!empty($slides)): ?>
    <section class="hero">
      <div class="container">
        <div class="hero__wrapper swiper">
          <button class="hero__prev swiper-btn" aria-label="Previous">
            <i class="fa-solid fa-arrow-left-long"></i>
          </button>
          <ul class="hero__items swiper-wrapper">
            <?php foreach ($slides as $slide):
              $image_id = $slide['image'];
              $image_mobile_id = $slide['image_mobile'];
              $image_url = wp_get_attachment_image_url($image_id, 'full');
              $image_mobile_url = wp_get_attachment_image_url($image_mobile_id, 'full');
              $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);

              $heading = $slide['heading'];
              $description = $slide['description'];
              $button_label = $slide['button_label'];
              $button_link = $slide['button_link'];
              ?>
              <li class="hero__item swiper-slide">
                <picture>
                  <?php if ($image_mobile_url): ?>
                    <source media="(max-width: 1000px)" srcset="<?php echo esc_url($image_mobile_url); ?>">
                  <?php endif; ?>

                  <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">
                </picture>
                <div class="hero__item-box">
                  <h2 class="hero__item-heading">
                    <?php echo esc_html($heading); ?>
                  </h2>
                  <div class="hero__item-description">
                    <?php echo wp_kses_post($description); ?>
                  </div>
                  <a class="hero__item-button primary-btn" href="<?php echo esc_url($button_link); ?>">
                    <?php echo esc_html($button_label); ?>
                  </a>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
          <button class="hero__next swiper-btn" aria-label="Next">
            <i class="fa-solid fa-arrow-right-long"></i>
          </button>
          <div class="hero__pagination"></div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $categories = carbon_get_theme_option('home_product_categories');

  if (!empty($categories)): ?>
    <section class="categories">
      <div class="container">
        <div class="categories__wrapper">
          <button class="categories__prev swiper-btn" aria-label="Previous">
            <i class="fa-solid fa-arrow-left-long"></i>
          </button>
          <div class="categories__slider swiper">
            <ul class="categories__list swiper-wrapper">
              <?php foreach ($categories as $cat) {
                $term_id = (int) $cat['id'];
                $category = get_term($term_id, 'product_cat');

                if (!$category || is_wp_error($category))
                  continue;

                get_template_part('template-parts/category', null, array(
                  'category' => $category,
                  'class' => 'categories__item swiper-slide'
                ));
              }
              ?>
            </ul>
          </div>
          <button class="categories__next swiper-btn" aria-label="Next">
            <i class="fa-solid fa-arrow-right-long"></i>
          </button>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php
  $sections = carbon_get_theme_option('home_catalog_sections');

  if (!empty($sections)): ?>

    <?php foreach ($sections as $index => $section):
      $heading = $section['heading'];
      $video = $section['video'];
      $products = $section['products'];

      if (empty($products))
        continue;

      $slider_id = 'catalog-swiper-' . $index;
      ?>
      <section class="products">
        <div class="container">
          <div class="products__wrapper">
            <h2 class="products__heading heading">Лучшие предложения</h2>
            <div class="products__box">
              <video class='products__video' src="<?php echo esc_url($video); ?>" autoplay muted loop playsinline></video>
              <div class="products__slider">
                <div class="products__swiper swiper">
                  <ul class="products__list swiper-wrapper">
                    <?php foreach ($products as $prd) {
                      $product_id = (int) $prd['id'];
                      $product = wc_get_product($product_id);

                      if (!$product || is_wp_error($product))
                        continue;

                      get_template_part('template-parts/product', null, array(
                        'product' => $product,
                        'class' => 'products__item swiper-slide'
                      ));
                    }
                    ?>
                  </ul>
                </div>
                <button class="products__prev" data-target="<?php echo esc_attr($slider_id); ?>" aria-label="Назад">
                  <i class="fa-solid fa-arrow-left-long"></i>
                </button>
                <button class="products__next" data-target="<?php echo esc_attr($slider_id); ?>" aria-label="Вперёд">
                  <i class="fa-solid fa-arrow-right-long"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
    <?php endforeach; ?>
  <?php endif; ?>
  <?php
  $image = carbon_get_theme_option('about_company_image');
  $heading = carbon_get_theme_option('about_company_heading');
  $description = carbon_get_theme_option('about_company_description');
  $stats = carbon_get_theme_option('about_company_stats');
  ?>
  <section class="about">
    <div class="container">
      <div class="about__wrapper">
        <div class="about__thumbnail">
          <?php echo wp_get_attachment_image($image, 'large'); ?>
        </div>
        <div class="about__box">
          <h2 class="about__heading heading">
            <?php echo esc_html($heading); ?>
          </h2>
          <div class="about__description">
            <?php echo wp_kses_post($description); ?>
          </div>
          <?php if (!empty($stats)): ?>
            <div class="about__stats">
              <?php foreach ($stats as $item): ?>
                <div class="about__stat">
                  <div class="about__stat-value">
                    <?php echo esc_html($item['stat']); ?>
                  </div>
                  <div class="about__stat-label">
                    <?php echo esc_html($item['label']); ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>