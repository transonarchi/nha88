<?php
defined( 'FW' ) || die( 'Forbidden' );

Nha88\Frontend\Template::partial(
	'home/projects',
	[
		'keyword' => Nha88\Support\Request::keyword(),
		'page'    => ( new Nha88\Repository\ProjectRepository() )->search( Nha88\Support\Request::keyword(), Nha88\Support\Request::page() ),
		'url'     => (string) get_permalink(),
		'block'   => true,
	]
);
