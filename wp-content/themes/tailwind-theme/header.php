<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-white text-black-900 font-serif flex flex-col min-h-screen'); ?>>

<header class="fixed top-0 left-0 w-full h-30 font-bold bg-[rgb(255,250,255)] shadow-md z-50 p-3 md:p-5 text-lg md:text-xl font-bold h-[80px] md:h-[120px]">
    <div class="container mx-auto h-full">
        <nav class="flex items-center justify-center h-full">
            <ul class="flex items-center justify-center h-full space-x-4 md:space-x-8">
                <li>
                    <a href="<?php echo home_url(); ?>" >
                        <img src="<?php echo get_template_directory_uri(); ?>/logo.png" class="h-15 w-15 md:h-25 md:w-25 object-cover rounded-3xl">
                    </a>
                <li>
                <li><a href="<?php echo get_permalink( get_page_by_path('projects') ); ?>" class="hover:text-[#fbaa95]">Portfolio</a></li>
                <li><a href="<?php echo get_permalink( get_page_by_path('get-in-touch') ); ?>" class="hover:text-[#fbaa95]">Contact Me</a></li>
            </ul>
        </nav>
    </div>
</header>
