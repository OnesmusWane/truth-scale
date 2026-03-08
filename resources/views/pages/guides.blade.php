@extends('layouts.default-menu-page')

@section('content')
    <section class="py-20 bg-custom-primary-lite border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-emerald-600 text-sm font-semibold tracking-widest uppercase">
                Knowledge Hub
            </p>

            <h1 class="text-4xl md:text-5xl font-bold mt-4">
                Research & Buying Guides
            </h1>

            <p class="mt-6 text-slate-600 max-w-2xl mx-auto">
                In-depth analysis, scientific breakdowns, and comprehensive guides to help you build the perfect gym.
            </p>
        </div>
    </section>
   <div id="blogPage" class="bg-white min-h-screen">

    <div class="max-w-7xl mx-auto px-4 py-8">

        <!-- Top Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- LEFT: Featured Article -->
            <div class="lg:col-span-2">

                <div class="relative rounded-2xl overflow-hidden group cursor-pointer">

                    <img 
                        src="https://images.unsplash.com/photo-1599058917212-d750089bc07e"
                        class="w-full h-[300px] md:h-[400px] object-cover group-hover:scale-105 transition duration-500"
                    />

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                    <div class="absolute bottom-6 left-6 text-white max-w-xl">
                        <span class="text-xs bg-white/20 px-3 py-1 rounded-full">
                            Featured Deep Dive
                        </span>

                        <h1 class="mt-4 text-2xl md:text-4xl font-bold leading-tight">
                            The Real Cost of a Home Gym vs. Gym Membership
                        </h1>

                        <p class="mt-3 text-sm md:text-base text-white/80">
                            We crunched the numbers over 1, 3, and 5 years.
                            The break-even point might surprise you.
                        </p>

                        <div class="mt-4 flex items-center gap-4 text-xs text-white/70">
                            <span>James Wilson</span>
                            <span>•</span>
                            <span>14 min read</span>
                        </div>
                    </div>

                </div>

                <!-- Category Tabs -->
                <div class="mt-8 border-b border-slate-200 ">
                    <div id="categoryTabs" class="flex gap-6 text-sm overflow-x-auto pb-2">
                        <button class="tab active-tab" data-category="all">All</button>
                        <button class="tab" data-category="buying">Buying Guides</button>
                        <button class="tab" data-category="deep">Deep Dives</button>
                        <button class="tab" data-category="how">How-To</button>
                        <button class="tab" data-category="science">Science</button>
                    </div>
                </div>
                
                   <div id="articlesGrid"
             class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-10">

            @foreach($articles as $article)
            <div 
                class="article-card group"
                data-category="{{ $article['category'] }}"
                data-title="{{ strtolower($article['title']) }}"
            >

                <!-- Image -->
                <div class="rounded-2xl overflow-hidden">
                    <img 
                        src="{{ $article['image'] }}"
                        class="w-full h-64 object-cover group-hover:scale-105 transition duration-500"
                    >
                </div>

                <!-- Content -->
                <div class="mt-4">

                    <div class="flex justify-between items-center text-xs text-emerald-600 uppercase tracking-wide font-semibold">
                        <span>{{ strtoupper($article['category_label']) }}</span>
                        <span class="text-slate-400 normal-case font-normal">
                            {{ $article['date'] }}
                        </span>
                    </div>

                    <h3 class="mt-3 text-xl font-semibold text-slate-900 group-hover:text-black transition">
                        {{ $article['title'] }}
                    </h3>

                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        {{ $article['excerpt'] }}
                    </p>

                    <div class="mt-5 flex justify-between items-center text-xs text-slate-500">
                        <span>{{ $article['author'] }}</span>
                        <span>{{ $article['read_time'] }} min read</span>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
         <div class="flex justify-center mt-12">
                <span class="text-center py-2 px-4 border border-slate-200 rounded-sm cursor-pointer">Load More</span>
            </div>

            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="space-y-6">

                <!-- Search -->
                <div class="bg-white p-4 rounded-xl border border-slate-200">
                    <input 
                        id="searchInput"
                        type="text"
                        placeholder="Search guides..."
                        class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-black text-sm"
                    />
                </div>

                <!-- Popular Topics -->
                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <h3 class="font-semibold text-sm mb-4">Popular Topics</h3>

                    <div class="flex flex-wrap gap-2">
                        @foreach(['Home Gym','Budget','Recovery','Science','Cardio','Strength','Nutrition','DIY'] as $tag)
                            <button class="topic-tag px-3 py-1 bg-slate-100 text-xs rounded-full hover:bg-black hover:text-white transition">
                                {{ $tag }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="bg-black text-white p-6 rounded-xl">
                    <h3 class="font-semibold text-lg">Join the Lab</h3>
                    <p class="text-sm text-white/70 mt-2">xxx
                        Get our latest deep dives delivered to your inbox weekly.
                    </p>

                    <div class="mt-4 space-y-3">
                        <input 
                            id="emailInput"
                            type="email"
                            placeholder="Your email address"
                            class="w-full px-4 py-2 rounded-lg text-black text-sm"
                        />

                        <button 
                            id="subscribeBtn"
                            class="w-full bg-white text-black py-2 rounded-lg text-sm font-medium hover:bg-slate-200 transition"
                        >
                            Subscribe
                        </button>

                        <p id="subscribeMessage" class="text-xs hidden"></p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
<style>
    .guide-tab {
        padding-bottom: 8px;
        border-bottom: 2px solid transparent;
        color: #64748b;
    }
    .guide-tab.active {
        border-color: black;
        color: black;
    }
</style>