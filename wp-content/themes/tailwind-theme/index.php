<?php get_header(); ?>

<style>
  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  .animate-float {
    animation: float 3s ease-in-out infinite;
  }
</style>

<main class="container mx-auto px-6 py-40 flex flex-col md:flex-row items-center md:items-start gap-16">
    <div class="w-full md:w-1/2 p-8 rounded-2xl shadow-md">
        <p class="inline-block px-2 py-2 bg-[rgb(240,200,240)] font-bold ">Welcome to my portfolio</p>
        <h1 class="py-10 text-black text-5xl font-bold">Hello, I'm Shin Er!</h1>
        <p class="text-gray-800 leading-relaxed mb-10">I am passionate about capturing the beauty and emotion of every moment through photography and video. 
            From portraits and events to behind-the-scenes film footage, I aim to tell unique stories in every frame. 
            Explore my work and let the visuals speak for themselves. 
        </p>
        <a href="<?php echo get_permalink( get_page_by_path('projects') ); ?>" class="self-start mt-4 px-5 py-2 bg-pink-200 text-black font-semibold rounded-full shadow hover:bg-[#fbaa95] hover:text-white transition flex items-center gap-1 inline-block">
            View My Work
            <span class="text-lg">→</span>
        </a>
    </div>
    
    <div class="w-full md:w-1/2 flex justify-center">
        <img src="<?php echo get_template_directory_uri(); ?>/er.png" class="object-cover w-96 h-96 md:w-[480px] md:h-[480px] animate-float">
    </div>
    
</main>

<?php get_footer(); ?>
