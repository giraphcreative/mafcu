<!DOCTYPE html>
<!--[if IE 7]><html class="ie ie7" <?php language_attributes(); ?>><![endif]-->
<!--[if IE 8]><html class="ie ie8" <?php language_attributes(); ?>><![endif]-->
<!--[if !(IE 7) | !(IE 8)  ]><!--><html <?php language_attributes(); ?>><!--<![endif]-->
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width,initial-scale=1" />

<title><?php wp_title( '|', true, 'right' ); ?> <?php bloginfo( 'sitename' ) ?></title>

<link rel="profile" href="http://gmpg.org/xfn/11" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />

<!--[if lt IE 9]>
<script src="<?php echo get_template_directory_uri(); ?>/js/html5.js" type="text/javascript"></script>
<![endif]-->

<?php wp_head(); ?>
<script src="https://kit.fontawesome.com/731c28f6f9.js" crossorigin="anonymous"></script>
<link href="<?php bloginfo( "template_url" ) ?>/css/main.css?v=17" rel="stylesheet" type="text/css">
<?php print get_field( 'scripts-header', 'option' ); ?>

<link rel="icon" type="image/png" href="/wp-content/themes/mafcu/favicon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/wp-content/themes/mafcu/favicon/favicon.svg" />
<link rel="shortcut icon" href="/wp-content/themes/mafcu/favicon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/wp-content/themes/mafcu/favicon/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="Mid-Atlantic" />
<link rel="manifest" href="/wp-content/themes/mafcu/favicon/site.webmanifest" />

</head>
<body <?php body_class(); ?>>
<header>
	<div class="header-container">
		<div class="header-inner">
			<div class="logo">
				<a href="/" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
					<img src="<?php bloginfo( "template_url" ) ?>/img/logo.svg" alt="<?php bloginfo( 'name' ); ?>">
				</a>
			</div>

			<nav>
				<button class="menu-toggle">Show/hide Menu</button>
				<?php wp_nav_menu( array( 'theme_location' => 'main-menu', 'menu_class' => 'nav-menu' ) ); ?>
			</nav>

			<div class="search">
				<button class="search-toggle"></button>
				<div class="search-form">
					<?php print get_search_form(); ?>
				</div>
			</div>

			<div class="aux">
				<a href="https://appointments.mafcu.org/#/services" class="btn blue"><i class="fa-solid fa-messages"></i> Make an Appointment</a>
				<a href="https://mafcu.giraph.io/locations-and-atms/" class="btn green"><i class="fa-solid fa-location-dot"></i> Locations &amp; Hours</a>
				<a href="https://onlinebanking.mafcu.org/mafcuonline/uux.aspx#/login" class="btn yellow"><i class="fa-solid fa-lock-keyhole"></i> Online Services Login</a>
			</div>
		</div>
	</div>
</header>
<div class="header-spacer"></div>
<div class="container">

<section class="content">
	<a name="content"></a>
	<?php

$emergency_content = get_field( 'emergency_content', 'option' );
$emergency_link = get_field( 'emergency_link', 'option' );
$emergency_color = get_field( 'emergency_color', 'option' );

$unique_id = md5( $emergency_content );

if ( !empty( $emergency_content) ) : ?>
<div class="emergency-container <?php print $emergency_color ?>" data-id="<?php print $unique_id; ?>">
    <a class="close">close emergency bar</a>
    <?php if ( !empty( $emergency_link ) ) print '<a href="' . $emergency_link . '">'; ?>
    <div class="emergency">
        <?php print $emergency_content ?>
    </div>
    <?php if ( !empty( $emergency_link ) ) print '</a>'; ?>
</div>
<?php endif; ?>
