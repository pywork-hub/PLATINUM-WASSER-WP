<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
  Container::make('theme_options', 'Общие настройки')
    ->add_tab('Футер', [
      Field::make('complex', 'footer_advantages', 'Преимущества')
        ->set_max(8)
        ->set_required(true)
        ->add_fields([
          Field::make('image', 'icon', 'Изображение')
          ->set_value_type('id')
          ->set_required(true),
          Field::make('text', 'heading', 'Заголовок')
            ->set_required(true),
          Field::make('text', 'description', 'Описание')
            ->set_required(true),
        ]),
    ])
    ->add_tab('Контактные данные', [
      Field::make('text', 'address', 'Адрес')
      ->set_required(true),
      Field::make('text', 'workdays', 'Рабочие дни')
      ->set_required(true),
      Field::make('text', 'phone', 'Телефон')
      ->set_required(true),
      Field::make('text', 'email', 'Email'),
      Field::make('text', 'viber', 'Номер Viber'),
      Field::make('text', 'telegram', 'Номер Telegram'),
    ]);
});