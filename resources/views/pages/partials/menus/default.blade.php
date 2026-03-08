<header class="relative sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200">
    <!-- NAV BAR -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">

        <!-- Logo -->
        <div class="flex items-center">
          <a href="/" class="text-xl font-bold text-slate-900 tracking-tight">
            DISCOVERY<span class="text-slate-400">.ENGINE</span>
          </a>
        </div>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center space-x-8 h-full">
          <a href="/equipments" class="text-sm font-medium text-custom-primary hover:text-custom-primary cursor-pointer hover:border-custom-secondary hover:border-b-2">
              Equipments
          </a>
          <a href="/reviews" class="text-sm font-medium text-custom-primary hover:text-custom-primary cursor-pointer hover:border-custom-secondary hover:border-b-2">
            Reviews
          </a>

          <a href="/guides" class="text-sm font-medium text-custom-primary hover:text-custom-primary cursor-pointer hover:border-custom-secondary hover:border-b-2">
            Guides
          </a>
          
        </nav>

       
        <!-- Mobile menu button -->
        <button
        id="mobileMenuBtn"
        class="md:hidden text-slate-700 focus:outline-none"
        >
        ☰
        </button>
            <!-- MOBILE MENU -->
          <div id="mobileMenu" class="bg-white  top-0 absolute  h-screen left-0 w-screen right-0 z-50  hidden md:hidden">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/30 z-50 "></div>

            <!-- Panel -->
            <div class="absolute right-0 top-0 h-full w-80 bg-white shadow-xl flex flex-col z-50 ">
              
              <!-- Header -->
              <div class="flex items-center justify-between px-4 h-16 border-b">
                <span class="text-lg font-bold">
                  DISCOVERY<span class="text-slate-400">.ENGINE</span>
                </span>
                <button id="closeMobileMenu" class="text-xl">✕</button>
              </div>

              <!-- Nav -->
              <nav class="flex-1 overflow-y-auto">
                <a class="block px-4 py-4 font-medium border-b">Discover</a>

                <!-- Dogs -->
                <details class="border-b">
                  <summary class="px-4 py-4 font-medium cursor-pointer">
                    Dogs
                  </summary>
                  <div class="pl-6 pb-4 space-y-3 text-sm text-slate-600">
                    <a class="block">Food & Nutrition</a>
                    <a class="block">Grooming</a>
                    <a class="block">Toys & Enrichment</a>
                    <a class="block">Training Tools</a>
                    <a class="block">Beds & Crates</a>
                    <a class="block">Health & Supplements</a>
                  </div>
                </details>

                <!-- Kitchen -->
                <details class="border-b">
                  <summary class="px-4 py-4 font-medium cursor-pointer">
                    Kitchen
                  </summary>
                  <div class="pl-6 pb-4 space-y-3 text-sm text-slate-600">
                    <a class="block">Small Appliances</a>
                    <a class="block">Cookware</a>
                    <a class="block">Storage & Organization</a>
                    <a class="block">Cleaning Tools</a>
                    <a class="block">Smart Kitchen</a>
                  </div>
                </details>

                <!-- Gym -->
                <details class="border-b">
                  <summary class="px-4 py-4 font-medium cursor-pointer">
                    Gym
                  </summary>
                  <div class="pl-6 pb-4 space-y-3 text-sm text-slate-600">
                    <a class="block">Cardio</a>
                    <a class="block">Strength</a>
                    <a class="block">Recovery</a>
                    <a class="block">Smart Fitness</a>
                  </div>
                </details>

                <a class="block px-4 py-4 font-medium border-b">Comparisons</a>
                <a class="block px-4 py-4 font-medium">Expert Insights</a>
              </nav>
            </div>
          </div>



      </div>
    </div>


</header>
<script>
  const openBtn = document.getElementById('mobileMenuBtn');
  const closeBtn = document.getElementById('closeMobileMenu');
  const menu = document.getElementById('mobileMenu');

  openBtn.addEventListener('click', () => {
    menu.classList.remove('hidden');
  document.body.classList.remove('overflow-hidden');
  });

  closeBtn.addEventListener('click', () => {
    menu.classList.add('hidden');
  document.body.classList.add('overflow-hidden');
  });

</script>