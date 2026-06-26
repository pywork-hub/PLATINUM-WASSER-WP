<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
  Container::make('theme_options', 'Главная страница')
    ->add_tab('Слайдер', [
      Field::make('complex', 'home_hero_slides', 'Слайды')
        ->set_max(10)
        ->add_fields([
          Field::make('image', 'image', 'Изображение (Десктоп)')
            ->set_required(true),

          Field::make('image', 'image_mobile', 'Изображение (Мобайл)')
            ->set_required(true),
            
          Field::make('text', 'heading', 'Заголовок')
            ->set_required(true),

          Field::make('textarea', 'description', 'Описание')
            ->set_required(true),

          Field::make('text', 'button_label', 'Текст кнопки')
            ->set_required(true),

          Field::make('text', 'button_link', 'Ссылка кнопки')
            ->set_required(true),
        ]),
    ])
    ->add_tab('Категории', [
      Field::make('association', 'home_product_categories', 'Категории')
        ->set_max(20)
        ->set_types([
          [
            'type' => 'term',
            'taxonomy' => 'product_cat',
          ]
        ])
    ])
    ->add_tab('Каталог', [
      Field::make('complex', 'home_catalog_sections', 'Секции каталога')
        ->set_layout('tabbed-vertical')
        ->add_fields([
          Field::make('text', 'heading', 'Заголовок секции')
            ->set_required(true),
          Field::make('file', 'video', 'Видео (MP4)')
            ->set_value_type('url')
            ->set_type(['video'])
            ->set_required(true),
          Field::make('association', 'products', 'Продукты')
            ->set_max(20)
            ->set_types([
              [
                'type' => 'post',
                'post_type' => 'product',
              ]
            ])
            ->set_required(true),
        ])
    ])
    ->add_tab('О компании', [
      Field::make('image', 'about_company_image', 'Изображение')
        ->set_value_type('id')
        ->set_required(true),
      Field::make('text', 'about_company_heading', 'Заголовок')
        ->set_required(true),
      Field::make('rich_text', 'about_company_description', 'Описание')
        ->set_required(true),
      Field::make('complex', 'about_company_stats', 'Статистика')
        ->set_max(3)
        ->set_required(true)
        ->add_fields([
          Field::make('text', 'label', 'Название')
            ->set_required(true),
          Field::make('text', 'stat', 'Значение')
            ->set_required(true),
        ]),
    ]);
});