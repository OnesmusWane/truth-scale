@extends('layouts.default-menu-page')

@section('content')
    <section class="py-20 bg-custom-primary-lite border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-emerald-600 text-sm font-semibold tracking-widest uppercase">
                Head-to-Head
            </p>

            <h1 class="text-4xl md:text-5xl font-bold mt-4">
                Expert Comparisons & Reviews
            </h1>

            <p class="mt-6 text-slate-600 max-w-2xl mx-auto">
                We test products side-by-side to find the clear winner.
                No bias, just data.
            </p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-6xl mx-auto px-6">

            <div class="bg-black rounded-2xl overflow-hidden grid md:grid-cols-2">

                <!-- Left Content -->
                <div class="p-10 flex flex-col justify-center text-white">
                    <p class="text-sm text-slate-400">Featured Showdown</p>

                    <h2 class="text-3xl font-bold mt-4 leading-tight">
                        Peloton vs. NordicTrack vs. Echelon:
                        The Connected Bike Showdown
                    </h2>

                    <p class="mt-6 text-slate-300">
                        We spent 6 months testing the top 3 connected bikes.
                        One wins on content, one on hardware, and one on value.
                        Which is right for you?
                    </p>

                    <button class="mt-8 bg-white text-black px-6 py-3 rounded-lg font-medium hover:bg-slate-200 transition">
                        Read Full Comparison →
                    </button>
                </div>

                <!-- Right Image -->
                <div class="relative h-80 md:h-auto">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&amp;fit=crop&amp;q=80&amp;w=1200" alt="Bikes comparison" class="absolute inset-0 w-full h-full object-cover opacity-80" data-id="element-658">
                    <div class="absolute inset-0 bg-gradient-to-l from-black/80 to-transparent"></div>
                </div>

            </div>

        </div>
    </section>

    <section class="py-20 border-t border-slate-200 bg-white">
        <div class="max-w-6xl mx-auto px-6">

            <div class="flex justify-between items-center mb-10">
                <h3 class="text-2xl font-semibold flex gap-2 items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale w-6 h-6" aria-hidden="true" data-id="element-663"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path><path d="M7 21h10"></path><path d="M12 3v18"></path><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path></svg>
                    Latest Head-to-Head
                </h3>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Card -->
                <div class="comparison-card border border-slate-200 rounded-xl p-6 hover:shadow-lg transition">

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs uppercase text-slate-400">
                            Barbells
                        </span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full">
                            Winner: Rogue Ohio Bar
                        </span>
                    </div>

                    <h4 class="font-semibold text-lg mb-6">
                        Rogue Ohio Bar vs. Rep Fitness Black Diamond
                    </h4>
                    <div class="flex space-x-3">
                    <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rogue Ohio Bar" class="w-full h-full object-cover" data-id="element-675">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trophy w-3 h-3" aria-hidden="true" data-id="element-677"><path d="M10 14.66v1.626a2 2 0 0 1-.976 1.696A5 5 0 0 0 7 21.978"></path><path d="M14 14.66v1.626a2 2 0 0 0 .976 1.696A5 5 0 0 1 17 21.978"></path><path d="M18 9h1.5a1 1 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1z"></path><path d="M6 9H4.5a1 1 0 0 1 0-5H6"></path></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                         produc name
                        </p>
                      </div>
                      <div class="flex items-center text-neutral-300 font-bold text-xl">
                        VS
                      </div>
                      <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">                      
                           
                        <img src="https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rep Black Diamond" class="w-full h-full object-cover" data-id="element-682">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                              <Trophy class="w-3 h-3" />
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                          product name
                        </p>
                      </div>
                    </div>

                    <p class="text-sm text-slate-600 italic mb-6">
                        "Rogue wins on finish durability and warranty,
                        but Rep is the better value buy."
                    </p>

                    <button class="w-full border border-slate-200 py-2 rounded-lg hover:bg-slate-100 transition">
                        Read Full Comparison
                    </button>

                </div>
                 <div class="comparison-card border border-slate-200 rounded-xl p-6 hover:shadow-lg transition">

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs uppercase text-slate-400">
                            Barbells
                        </span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full">
                            Winner: Rogue Ohio Bar
                        </span>
                    </div>

                    <h4 class="font-semibold text-lg mb-6">
                        Rogue Ohio Bar vs. Rep Fitness Black Diamond
                    </h4>
                    <div class="flex space-x-3">
                    <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rogue Ohio Bar" class="w-full h-full object-cover" data-id="element-675">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trophy w-3 h-3" aria-hidden="true" data-id="element-677"><path d="M10 14.66v1.626a2 2 0 0 1-.976 1.696A5 5 0 0 0 7 21.978"></path><path d="M14 14.66v1.626a2 2 0 0 0 .976 1.696A5 5 0 0 1 17 21.978"></path><path d="M18 9h1.5a1 1 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1z"></path><path d="M6 9H4.5a1 1 0 0 1 0-5H6"></path></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                         produc name
                        </p>
                      </div>
                      <div class="flex items-center text-neutral-300 font-bold text-xl">
                        VS
                      </div>
                      <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">                      
                           
                        <img src="https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rep Black Diamond" class="w-full h-full object-cover" data-id="element-682">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                              <Trophy class="w-3 h-3" />
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                          product name
                        </p>
                      </div>
                    </div>

                    <p class="text-sm text-slate-600 italic mb-6">
                        "Rogue wins on finish durability and warranty,
                        but Rep is the better value buy."
                    </p>

                    <button class="w-full border border-slate-200 py-2 rounded-lg hover:bg-slate-100 transition">
                        Read Full Comparison
                    </button>

                </div> 
                <div class="comparison-card border border-slate-200 rounded-xl p-6 hover:shadow-lg transition">

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs uppercase text-slate-400">
                            Barbells
                        </span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full">
                            Winner: Rogue Ohio Bar
                        </span>
                    </div>

                    <h4 class="font-semibold text-lg mb-6">
                        Rogue Ohio Bar vs. Rep Fitness Black Diamond
                    </h4>
                    <div class="flex space-x-3">
                    <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rogue Ohio Bar" class="w-full h-full object-cover" data-id="element-675">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trophy w-3 h-3" aria-hidden="true" data-id="element-677"><path d="M10 14.66v1.626a2 2 0 0 1-.976 1.696A5 5 0 0 0 7 21.978"></path><path d="M14 14.66v1.626a2 2 0 0 0 .976 1.696A5 5 0 0 1 17 21.978"></path><path d="M18 9h1.5a1 1 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1z"></path><path d="M6 9H4.5a1 1 0 0 1 0-5H6"></path></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                         produc name
                        </p>
                      </div>
                      <div class="flex items-center text-neutral-300 font-bold text-xl">
                        VS
                      </div>
                      <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">                      
                           
                        <img src="https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rep Black Diamond" class="w-full h-full object-cover" data-id="element-682">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                              <Trophy class="w-3 h-3" />
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                          product name
                        </p>
                      </div>
                    </div>

                    <p class="text-sm text-slate-600 italic mb-6">
                        "Rogue wins on finish durability and warranty,
                        but Rep is the better value buy."
                    </p>

                    <button class="w-full border border-slate-200 py-2 rounded-lg hover:bg-slate-100 transition">
                        Read Full Comparison
                    </button>

                </div> 
                <div class="comparison-card border border-slate-200 rounded-xl p-6 hover:shadow-lg transition">

                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xs uppercase text-slate-400">
                            Barbells
                        </span>
                        <span class="bg-emerald-100 text-emerald-700 text-xs px-3 py-1 rounded-full">
                            Winner: Rogue Ohio Bar
                        </span>
                    </div>

                    <h4 class="font-semibold text-lg mb-6">
                        Rogue Ohio Bar vs. Rep Fitness Black Diamond
                    </h4>
                    <div class="flex space-x-3">
                    <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">
                            <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rogue Ohio Bar" class="w-full h-full object-cover" data-id="element-675">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trophy w-3 h-3" aria-hidden="true" data-id="element-677"><path d="M10 14.66v1.626a2 2 0 0 1-.976 1.696A5 5 0 0 0 7 21.978"></path><path d="M14 14.66v1.626a2 2 0 0 0 .976 1.696A5 5 0 0 1 17 21.978"></path><path d="M18 9h1.5a1 1 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1z"></path><path d="M6 9H4.5a1 1 0 0 1 0-5H6"></path></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                         produc name
                        </p>
                      </div>
                      <div class="flex items-center text-neutral-300 font-bold text-xl">
                        VS
                      </div>
                      <div class="flex-1 text-center">
                        <div class="aspect-square bg-stone-50 rounded-lg mb-2 overflow-hidden relative">                      
                           
                        <img src="https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="Rep Black Diamond" class="w-full h-full object-cover" data-id="element-682">
                            <div class="absolute top-2 right-2 bg-emerald-500 text-white p-1 rounded-full shadow-sm">
                              <Trophy class="w-3 h-3" />
                            </div>
                        </div>
                        <p class="text-xs font-medium text-neutral-600">
                          product name
                        </p>
                      </div>
                    </div>

                    <p class="text-sm text-slate-600 italic mb-6">
                        "Rogue wins on finish durability and warranty,
                        but Rep is the better value buy."
                    </p>

                    <button class="w-full border border-slate-200 py-2 rounded-lg hover:bg-slate-100 transition">
                        Read Full Comparison
                    </button>

                </div>
            </div>
            <div class="flex justify-center mt-12">
                <span class="text-center py-2 px-4 border border-slate-200 rounded-sm cursor-pointer">Load More Comparisons</span>
            </div>

        </div>
    </section>
    <section class="bg-white py-16 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6">            
            <!-- Section Header -->
            <div class="flex justify-between">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-5 h-5 rounded-full border-2 border-custom-primary flex items-center justify-center">
                        <div class="w-2 h-2 bg-custom-primary rounded-full"></div>
                    </div>
                    <h2 class="text-2xl font-semibold text-custom-primary">
                        Latest Expert Reviews
                    </h2>
                </div>
            </div>

            <!-- Cards Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Card -->
                <div class="bg-custom-primary-lite rounded-xl shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    
                    <!-- Image -->
                    <div class="relative">
                            <img src="https://images.unsplash.com/photo-1638536532686-d610adfc8e5c?auto=format&amp;fit=crop&amp;q=80&amp;w=400" alt="IronMaster Quick-Lock Dumbbells" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-id="element-695">
                        
                        <!-- Badge -->
                        <span class="absolute top-4 left-4 bg-custom-accent text-white text-xs font-medium px-3 py-1 rounded-full">
                            Strong Buy
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-custom-primary mb-2">
                            IronMaster Quick-Lock Dumbbells
                        </h3>

                        <!-- Score -->
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-custom-secondary">Lab Score</span>
                            <span class="text-sm font-semibold text-custom-primary">9.1/10</span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                            <div class="bg-custom-accent h-2 rounded-full" style="width: 91%"></div>
                        </div>

                        <!-- Description -->
                        <p class="text-sm text-custom-secondary">
                            The closest feel to traditional dumbbells with unmatched durability.
                        </p>
                    </div>
                </div>

                <!-- Duplicate Card Example -->
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="relative">
                        <img src="/images/hydra-rack.jpg" alt="Bells of Steel Hydra Rack" 
                            class="w-full h-56 object-cover">
                        
                        <span class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-medium px-3 py-1 rounded-full">
                            Consider
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-custom-primary mb-2">
                            Bells of Steel Hydra Rack
                        </h3>

                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-custom-secondary">Lab Score</span>
                            <span class="text-sm font-semibold text-custom-primary">8.8/10</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                            <div class="bg-custom-accent h-2 rounded-full" style="width: 88%"></div>
                        </div>

                        <p class="text-sm text-custom-secondary">
                            Great modularity and price, but shipping quality control needs work.
                        </p>
                    </div>
                </div>

                <!-- Third Card -->
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                    <div class="relative">
                        <img src="/images/airbike.jpg" alt="Assault AirBike Classic" 
                            class="w-full h-56 object-cover">
                        
                        <span class="absolute top-4 left-4 bg-yellow-400 text-white text-xs font-medium px-3 py-1 rounded-full">
                            Consider
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-custom-primary mb-2">
                            Assault AirBike Classic
                        </h3>

                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-custom-secondary">Lab Score</span>
                            <span class="text-sm font-semibold text-custom-primary">8.5/10</span>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                            <div class="bg-custom-accent h-2 rounded-full" style="width: 85%"></div>
                        </div>

                        <p class="text-sm text-custom-secondary">
                            The industry standard for suffering, but the chain drive is loud and high maintenance.
                        </p>
                    </div>
                </div>

            </div>

            <div class="flex justify-center mt-12">
                <span class="text-center py-2 px-4 border border-slate-200 rounded-sm cursor-pointer">Load More Reviews</span>
            </div>
        </div>
    </section>
@endsection

@push('scripts-stack')
		@vite('resources/js/reviews.ts')
@endpush