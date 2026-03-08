@extends('layouts.default-menu-page')
@section('content')
 <section class="relative bg-custom-primary-lite overflow-hidden">
  
  <!-- Background pattern -->
  <div class="absolute inset-0 
      bg-[radial-gradient(#d4d4d8_1px,transparent_1px)] 
      [background-size:22px_22px] 
      opacity-40">
  </div>

  <div class="relative max-w-7xl mx-auto px-6 py-28">
    
    <!-- Badge -->
    <div class="mb-6">
      <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-700 px-4 py-1 text-sm font-medium">
        • New Guide: Best Power Packs for 2026
      </span>
    </div>

    <!-- Heading -->
    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-custom-primary leading-tight">
      Train Smarter.
    </h1>

    <!-- Second Bold Line (lighter color) -->
    <h2 class="mt-2 text-4xl md:text-6xl font-extrabold text-custom-primary leading-tight">
      Recover Better
    </h2>
    <h2 class="mt-2 text-4xl md:text-6xl font-extrabold text-slate-400 leading-tight">
      Buy With Confidence
    </h2>

    <!-- Description -->
    <p class="mt-6 max-w-2xl text-slate-600 ">
      The most rigorous, data-driven equipment reviews on the web. We test everything so you don't have to guess.
    </p>

    <!-- Buttons -->
    <div class="mt-10 flex gap-4">
      <a href="/equipments"
        class="inline-flex gap-2 items-center justify-center rounded-xl bg-custom-primary text-white px-8 py-4 font-semibold shadow hover:bg-black transition"
            >
              Explore Equipment
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4" aria-hidden="true" data-id="element-111"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
      </a>

      <a href="/reviews"
        class="inline-flex gap-2 items-center justify-center rounded-xl bg-slate-100 text-slate-900 px-8 py-4 font-semibold hover:bg-slate-200 transition"
          >
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open w-4 h-4" aria-hidden="true" data-id="element-113"><path d="M12 7v14"></path><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"></path></svg>
            Read Expert Reviews
    </a>
    </div>
  </div>
</section>


<section class="bg-custom-white py-20">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Header -->
    <div class="flex items-start justify-between mb-12">
      <div>
        <h2 class="text-3xl font-bold text-custom-primary">
          Browse by Category
        </h2>
        <p class="mt-2 text-slate-600">
          Find exactly what you need for your training goals.
        </p>
      </div>

      <a href="#" class="text-sm font-medium text-slate-900 hover:underline">
        View all categories
      </a>
    </div>

    <!-- Grid -->
    <div class="grid md:grid-cols-4 gap-6">

      <!-- Card -->
      @foreach ($productCategories as $category)
      <div class="bg-custom-primary-lite border border-slate-200 rounded-2xl p-6 hover:shadow-lg transition">
        <div class="w-12 h-12 flex items-center justify-center bg-slate-100 rounded-xl mb-4">
          {!! $category['icon'] !!}
        </div>
        <h3 class="font-semibold text-lg text-custom-primary">
          {{ $category['title'] }}
        </h3>
        <p class="mt-2 text-sm text-slate-600">
          {{ $category['explainer'] }}
        </p>
      </div>
      @endforeach


    </div>
  </div>
</section>


<section class="bg-custom-primary-lite py-24">
  <div class="max-w-7xl mx-auto px-6">

    <div class="mb-12">
      <h2 class="text-3xl font-bold text-custom-primary">
        Top Rated Equipment
      </h2>
      <p class="mt-2 text-slate-600">
        Our highest scoring products across all categories.
      </p>
    </div>

    <div class="grid md:grid-cols-4 gap-8">
      @foreach ($topRatedProducts as $product)

        @php
            $rating = (float) $product['rating']['average'];
            $totalRatings = $product['rating']['totalRatings'];
            $fullStars = floor($rating);
            $emptyStars = 5 - $fullStars;
        @endphp

        <x-cards.product-card
            :image="$product['image']"
            :title="$product['title']"
            :valueLabel="$product['valueLabel']"
            :priceTagTitle="$product['priceTag']['title']"
            :priceTagCurrency="$product['priceTag']['currency']"
            :priceTagAmount="$product['priceTag']['price']"
            :fullStars="$fullStars"
            :emptyStars="$emptyStars"
            :totalRatings="$totalRatings"
            :rating="$rating"
            :explainer="$product['explainer']"
        />
      @endforeach
    </div>

  </div>
</section>




<section class="bg-custom-primary py-24">
  
  <div class="max-w-7xl mx-auto px-6 text-center">

    <!-- Heading -->
    <h2 class="text-3xl font-bold text-white">
      Why Trust EquipLab?
    </h2>

    <p class="mt-4 max-w-2xl mx-auto text-slate-400">
      We are an independent testing facility. We buy every product we review,
      test it for weeks, and never accept payment for positive reviews.
    </p>

    <!-- Grid -->
    <div class="mt-16 grid md:grid-cols-3 gap-12">

      <!-- Item -->
      <div class="flex flex-col items-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-full bg-slate-800 mb-5">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2F7D57" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check w-8 h-8" aria-hidden="true" data-id="element-156">
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
            <path d="m9 12 2 2 4-4"></path>
          </svg>
        </div>
        <h3 class="text-white font-semibold">100% Independent</h3>
        <p class="mt-3 text-sm text-slate-400 max-w-xs">
          No sponsored content. No brand influence. We work for you, the buyer.
        </p>
      </div>


      <div class="flex flex-col items-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-full bg-slate-800 mb-5">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2F7D57" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-8 h-8" aria-hidden="true" data-id="element-166">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
            <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
            <circle cx="9" cy="7" r="4"></circle></svg>
        </div>
        <h3 class="text-white font-semibold">Expert Team</h3>
        <p class="mt-3 text-sm text-slate-400 max-w-xs">
          Our reviewers include competitive lifters, coaches, and engineers.
        </p>
      </div>

      <div class="flex flex-col items-center">
        <div class="w-14 h-14 flex items-center justify-center rounded-full bg-slate-800 mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2F7D57" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award w-8 h-8" aria-hidden="true" data-id="element-171">
              <path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526">              
              </path><circle cx="12" cy="8" r="6"></circle></svg>
        </div>
        <h3 class="text-white font-semibold">Data Driven</h3>
        <p class="mt-3 text-sm text-slate-400 max-w-xs">
          We use sensors and metrics — not feelings — to grade performance.
        </p>
      </div>

    </div>
  </div>
</section>
<section class="bg-custom-primary-lite py-24">
  <div class="max-w-7xl mx-auto px-6">

    <!-- Header -->
    <div class="flex items-center justify-between mb-14">
      <div>
        <p class="text-xs font-semibold tracking-widest text-emerald-600 uppercase">
          Research Hub
        </p>
        <h2 class="mt-2 text-3xl font-bold text-custom-primary">
          Buying Guides & Analysis
        </h2>
      </div>

      <a href="#" class="text-sm  flex gap-2 font-medium text-slate-900 hover:underline">
        View all guides 
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-4 h-4" aria-hidden="true" data-id="element-111"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
      </a>
    </div>

    <!-- Content Layout -->
    <div class="grid md:grid-cols-2 gap-12 items-start">

      <!-- Featured Guide -->
      <div class="relative rounded-2xl overflow-hidden shadow-lg group">
         <img src="{{ $guidance['featured']['image'] }}"
                alt="{{ $product['title'] }}"
                class="w-full h-[420px] object-cover group-hover:scale-105 transition duration-500">
        <!-- <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61"
             class="w-full h-[420px] object-cover group-hover:scale-105 transition duration-500" /> -->

        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>

        <div class="absolute bottom-8 left-8 right-8 text-white">
          <span class="inline-block bg-white/20 backdrop-blur text-xs px-3 py-1 rounded-full mb-4">
            Deep Dive
          </span>

          <h3 class="text-2xl font-bold leading-snug">
            {{$guidance['featured']['title']}}
          </h3>

          <p class="mt-3 text-sm text-slate-200">
             {{$guidance['featured']['explainer']}}
          </p>
        </div>
      </div>

      <!-- Side List -->
      <div class="space-y-10">
         @foreach ($guidance['sideList'] as $guide)
        <div class="border-b border-slate-200 pb-6">
          <p class="text-xs text-emerald-600 font-semibold uppercase flex gap-1  items-center">
             {!! $guide['categoryIcon'] !!}
            {{$guide['category']}}
          </p>
          <h4 class="mt-2 font-semibold text-lg text-custom-primary">
           {{$guide['title']}}
          </h4>
          <p class="mt-2 text-sm text-slate-600">
            {{$guide['explainer']}}
          </p>
        </div>
        @endforeach

      </div>

    </div>
  </div>
</section>




@endsection

@push('scripts-stack')
		@vite('resources/js/welcome.ts')
	@endpush