<?php
/* Template Name: Contact Page */
get_header();
?>

<section class="container mx-auto px-4 py-35">
    <h1 class="text-4xl font-bold mb-10 text-[#FF80AA] text-center">Get In Touch</h1>
    <p class="text-xl font-bold mb-10 text-black text-center">I'd love to hear from you!</p>

    <div class="flex flex-col lg:flex-row gap-10 max-w-6xl mx-auto bg-[rgb(255,252,255)] shadow-lg rounded-2xl">
        
        <!-- left side information -->
        <div class="md:w-5/12 flex flex-col gap-5">

            <div class=" p-10">
                <h3 class="text-2xl font-bold mb-2"><i class="fa-solid fa-envelope text-pink-300"></i>  Email Me</h3>
                <p class="mb-10 text-xl">shiner1027@gmail.com</p>

                <h3 class="text-2xl font-bold mb-2"><i class="fa-solid fa-phone text-pink-300"></i>  Call Me</h3>
                <p class="mb-10 text-xl">+60 11-1223 1712</p>

                <div class="flex gap-4 mt-4">
                    <a href="https://www.facebook.com" class="p-2 sm:p-3 bg-pink-300 rounded-full hover:bg-white transition">
                        <i class="fa-brands fa-facebook text-lg sm:text-2xl text-white hover:text-[#FFB6C1] transition"></i>
                    </a>
                    <a href="https://www.instagram.com/shine_capture.e/" class="p-2 sm:p-3 bg-pink-300 rounded-full hover:bg-white transition">
                        <i class="fa-brands fa-instagram text-lg sm:text-2xl text-white hover:text-[#FFB6C1] transition"></i>
                    </a>
                    <a href="mailto:shiner1027lee@gmail.com" class="p-2 sm:p-3 bg-pink-300 rounded-full hover:bg-white transition">
                        <i class="fa-regular fa-envelope text-lg sm:text-2xl text-white hover:text-[#FFB6C1] transition"></i>
                    </a>
                    <a href="https://www.tiktok.com" class="p-2 sm:p-3 bg-pink-300 rounded-full hover:bg-white transition">
                        <i class="fa-brands fa-tiktok text-lg sm:text-2xl text-white hover:text-[#FFB6C1] transition"></i>
                    </a>
                    <a href="https://wa.me/601112231712" class="p-2 sm:p-3 bg-pink-300 rounded-full hover:bg-white transition">
                        <i class="fa-brands fa-whatsapp text-lg sm:text-2xl text-white hover:text-[#FFB6C1] transition"></i>
                    </a>
                </div>

                <div class="mt-10 pt-15">
                    <img src="<?php echo get_template_directory_uri(); ?>/logo.png" class="w-full object-cover">
                </div>

            </div>

        </div>

        <!-- contact form -->
        <div class="lg:w-7/12 p-8">
            <?php
            echo do_shortcode('[contact-form-7 id="b47d39c" title="Contact form 1" html_class="w-full space-y-6"]');
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>

<style>
.wpcf7-form {
    display: flex;
    flex-direction: column;
    gap: 8px; 
    width: 100%;
    box-sizing: border-box;
}

.wpcf7-form p {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.wpcf7-form input[type="text"],
.wpcf7-form input[type="email"],
.wpcf7-form textarea {
    @apply w-full max-w-full p-3 rounded-xl border border-gray-300 focus:border-pink-200 focus:ring focus:ring-pink-200 outline-none transition;
}

.wpcf7-form input[type="submit"] {
    @apply bg-[#FF80AA] text-white font-bold py-3 px-6 rounded-xl hover:bg-pink-500 transition cursor-pointer;
}

.wpcf7-form input::placeholder,
.wpcf7-form textarea::placeholder {
    @apply text-gray-400;
}
</style>
