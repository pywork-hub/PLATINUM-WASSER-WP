<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
    Container::make('post_meta', 'Настройки товара')
        ->where('post_type', '=', 'product')
        ->add_fields([
            Field::make('checkbox', 'recommended_badge', 'Рекомендуемый товар')
                ->set_option_value('yes'),

            Field::make('file', 'video', 'Видео товара')
                ->set_type(['video'])
                ->set_value_type('url'),

            Field::make('complex', 'characteristics', 'Характеристики')
                ->setup_labels([
                    'plural_name' => 'Характеристики',
                    'singular_name' => 'Характеристика',
                ])
                ->add_fields([
                    Field::make('text', 'label', 'Название')
                        ->set_required(true)
                        ->set_width(50),

                    Field::make('text', 'char_value', 'Значение')
                        ->set_required(true)
                        ->set_width(50),
                ]),

            Field::make('media_gallery', 'attachments', 'Файлы товара'),

            Field::make('complex', 'benefits', 'Преимущества')
                ->setup_labels([
                    'plural_name' => 'Преимущества',
                    'singular_name' => 'Преимущество',
                ])
                ->add_fields([
                    Field::make('image', 'icon', 'Иконка'),

                    Field::make('textarea', 'text', 'Текст')
                        ->set_rows(2)
                        ->set_required(true),
                ])
        ]);
});