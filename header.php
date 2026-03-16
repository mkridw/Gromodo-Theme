<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<header class="site-header">

<!-- Top Bar -->
<div class="header-top">
    <div class="container">
        <p>✨Discover Your Dream Property with Estatein <u>Learn more</u></p>
    </div>
</div>

<!-- Bottom Bar -->
<div class="header-bottom">

    <div class="header-grid">

        <!-- Logo -->
        <div class="header-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Group1.png" alt="logo">
        </div>

        <!-- Menu -->
        <nav class="header-menu">
            <a href="#">Home</a>
            <a href="#">Services</a>
            <a href="#">About</a>
            <a href="#">Blog</a>
        </nav>

        <!-- Button -->
        <div class="header-button">
            <a href="#" class="btn">Contact Us</a>
        </div>

    </div>

</div>

</header>