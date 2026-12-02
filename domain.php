<?php
domain::add('movements', __DIR__, domain::OnlyThis, new domain([
		'folder' => 'movements/',
		'heading' => 'AW Movements',
		'local' => 'http://localhost/movements/%site%/',
		'live' => 'https://%site%.amadeusweb.in/',
		'local-base' => 'http://localhost/movements/',
		'live-base' => 'https://movements.amadeusweb.in/',
	],
	['%folder%www', '%folder%spanda/www', '%folder%joy/www'],
	false,
));
