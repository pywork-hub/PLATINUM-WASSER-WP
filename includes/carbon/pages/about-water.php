<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
  Container::make('theme_options', 'О воде')
    ->add_tab('Блок 1', [
      Field::make('text', 'about_water_block_1_heading', 'Заголовок')
        ->set_required(true),
			Field::make('textarea', 'about_water_block_1_description_1', 'Описание 1')
        ->set_required(true),
			Field::make('image', 'about_water_block_1_image', 'Изображение')
        ->set_required(true),
			Field::make('textarea', 'about_water_block_1_description_2', 'Описание 2')
        ->set_required(true),
    ])
		->add_tab('Блок 2', [
			Field::make('text', 'about_water_block_2_heading', 'Заголовок')
        ->set_required(true),
			Field::make('textarea', 'about_water_block_2_description', 'Описание')
        ->set_required(true),
    ])
    ->add_tab('Бейджи', [
      Field::make('complex', 'about_water_badges', 'Слайды')
        ->set_max(12)
        ->add_fields([
          Field::make('image', 'image', 'Изображение')
            ->set_required(true),
          Field::make('text', 'heading', 'Заголовок')
            ->set_required(true),
        ]),
    ]);
});