<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', function () {
	Container::make('theme_options', 'Контакты')
		->add_tab('Контент', [
			Field::make('text', 'contacts_heading', 'Заголовок')
				->set_required(true),
		]);
});