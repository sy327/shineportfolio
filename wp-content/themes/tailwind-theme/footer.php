<footer>
<div class="w-full px-6 py-12 bg-[rgb(250,240,250)]">
    
    <div class="flex justify-center">
      <a href="https://www.facebook.com" class="p-3 bg-white rounded-full mx-2 hover:bg-[#FFF0F5] transition">
        <i class="fa-brands fa-facebook text-2xl text-black hover:text-[#FFB6C1] transition"></i>
      </a>
      <a href="https://www.instagram.com/shine_capture.e/" class="p-3 bg-white rounded-full mx-2 hover:bg-[#FFF0F5] transition">
        <i class="fa-brands fa-instagram text-2xl text-black hover:text-[#FFB6C1] transition"></i>
      </a>
      <a href="mailto:shiner1027lee@gmail.com" class="p-3 bg-white rounded-full mx-2 hover:bg-[#FFF0F5] transition">
        <i class="fa-solid fa-envelope text-2xl text-black hover:text-[#FFB6C1] transition"></i>
      </a>
      <a href="https://www.tiktok.com" class="p-3 bg-white rounded-full mx-2 hover:bg-[#FFF0F5] transition">
        <i class="fa-brands fa-tiktok text-2xl text-black hover:text-[#FFB6C1] transition"></i>
      </a>
      <a href="https://wa.me/601112231712" class="p-3 bg-white rounded-full mx-2 hover:bg-[#FFF0F5] transition">
        <i class="fa-brands fa-whatsapp text-2xl text-black hover:text-[#FFB6C1] transition"></i>
      </a>
    </div>

    <div class="my-8">
      <ul class="flex items-center justify-center h-full space-x-8">
                <li><a href="<?php echo home_url(); ?>" class="hover:text-[#fbaa95]">Home</a></li>
                <li><a href="<?php echo get_permalink( get_page_by_path('projects') ); ?>" class="hover:text-[#fbaa95]">Portfolio</a></li>
                <li><a href="<?php echo get_permalink( get_page_by_path('get-in-touch') ); ?>" class="hover:text-[#fbaa95]">Contact Me</a></li>
        </ul>
    </div>
    
    <div class="border-t border-gray-300 py-4 text-center">
        <p class="text-sm text-gray-700">Copyright &copy; 2025<span class="uppercase tracking-wider font-medium opacity-70 text-black"> Shine Capture Sdn. Bhd. </span>All Rights Reserved.</p>
    </div>
  </div>

</footer>
<?php wp_footer(); ?>
</body>
</html>
