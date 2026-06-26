<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
  Container::make('theme_options', 'Свойства')
    ->add_tab('Контент', [
      Field::make('text', 'properties_heading', 'Заголовок')
        ->set_required(true),
			Field::make('textarea', 'properties_description', 'Описание')
        ->set_required(true),
			Field::make('image', 'properties_image', 'Изображение')
        ->set_required(true),
			Field::make('complex', 'properties_items', 'Слайды')
        ->add_fields([
          Field::make('image', 'image', 'Изображение')
            ->set_required(true),
					Field::make('textarea', 'description', 'Описание')
        		->set_required(true),
        ]),
    ]);
});