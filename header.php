<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="head">
  <div class="wrap">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo pushp_img( 'logo.png' ); ?>" alt="Pushp Brand"></a>
    <a class="back" href="<?php echo esc_url( home_url( '/' ) ); ?>" onclick="if(history.length>1){history.back();return false;}">&larr; Back</a>
  </div>
</header>
