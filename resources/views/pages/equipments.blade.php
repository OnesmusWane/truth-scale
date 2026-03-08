@extends('layouts.default-menu-page')

@section('content')

<div class="bg-custom-primary-lite min-h-screen">

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-6 pt-8">
        <nav class="text-sm text-slate-500">
            <a href="/">Home</a>
            <span class="mx-2">›</span>
            <span class="text-slate-800 font-medium">Home Gym</span>
        </nav>
    </div>

    <!-- Header -->
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <h1 class="text-3xl md:text-4xl font-bold text-custom-primary">
            Home Gym Essentials
        </h1>
        <p class="mt-4 text-slate-600 max-w-2xl">
            The foundation of your gym. Flooring, storage, and accessories that turn a garage into a training sanctuary.
        </p>
    </div>

    <!-- Category Tabs -->
    <div class="border-b mt-8">
        <div class="max-w-7xl mx-auto px-6 flex overflow-x-auto space-x-8 text-sm font-medium">
            <button class="equipment-tab py-4 cursor-pointer border-b-2 border-black text-black" data-filter="all">
                All Equipment
            </button>

            <button class="equipment-tab py-4 text-slate-500 hover:text-black cursor-pointer"  data-filter="strength">
                Strength Training
            </button>

            <button class="equipment-tab py-4 text-slate-500 hover:text-black cursor-pointer" data-filter="cardio">
                Cardio Equipment
            </button>

            <button class="equipment-tab py-4 text-slate-500 hover:text-black cursor-pointer" data-filter="recovery">
                Recovery & Mobility
            </button>

            <button class="equipment-tab py-4 text-slate-500 hover:text-black cursor-pointer" data-filter="home">
                Home Gym Essentials
            </button>
        </div>
    </div>

    <!-- Layout -->
    <div class="max-w-7xl mx-auto px-6 py-10 bg-white">
        <div class="flex flex-col lg:flex-row gap-10">

            <!-- Sidebar Filters -->
            <aside id="filters" 
                   class="w-full lg:w-64 bg-white border border-slate-200 rounded-xl p-6 space-y-8 hidden lg:block h-auto">

                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-lg">Filters</h3>
                    <button id="clear-filters" class="text-sm text-slate-500 hover:underline cursor-pointer">
                        Clear all
                    </button>
                </div>

                <!-- Price Range -->
                <div class="border-b border-neutral-200 py-6">
                    <button class="filter-group-toggle flex justify-between w-full font-semibold items-center">
                        PRICE RANGE
                        <span class="filter-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down w-4 h-4 text-neutral-500" aria-hidden="true" data-id="element-28"><path d="m6 9 6 6 6-6"></path></svg>
                        </span>
                    </button>

                    <div class="mt-4 space-y-2 filter-group text-slate-500">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" 
                            class="rounded filter-input"
                            data-filter="price"
                            value="under_50">
                            <span>Under $50</span>
                        </label>
                        <label class="flex items-center space-x-2">
                             <input type="checkbox" 
                            class="rounded filter-input"
                            data-filter="price"
                            value="50_to_200">
                            <span>$50 – $200</span>
                        </label>
                        <label class="flex items-center space-x-2">
                             <input type="checkbox" 
                            class="rounded filter-input"
                            data-filter="price"
                            value="200_to_500">
                            <span>$200 – $500</span>
                        </label>
                        <label class="flex items-center space-x-2">
                             <input type="checkbox" 
                            class="rounded filter-input"
                            data-filter="price"
                            value="500_to_1000">
                            <span>$500 – $100</span>
                        </label>
                        <label class="flex items-center space-x-2">
                             <input type="checkbox" 
                            class="rounded filter-input"
                            data-filter="price"
                            value="over_1000">
                            <span>$1000+</span>
                        </label>
                    </div>
                </div>

                <!-- Use Case -->
                <div class="border-b border-neutral-200 py-6">
                    <button class="filter-group-toggle flex justify-between w-full font-semibold">
                        USE CASE
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down w-4 h-4 text-neutral-500" aria-hidden="true" data-id="element-28"><path d="m6 9 6 6 6-6"></path></svg>
                        </span>
                    </button>

                    <div class="mt-4 space-y-2 filter-group text-slate-500">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Home Gym</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Garage Gym</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Commercial</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Apartment Friendly</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Outdoor</span>
                        </label>
                    </div>
                </div>

                <!-- Use Case -->
                <div class="border-b border-neutral-200 py-6">
                    <button class="filter-group-toggle flex justify-between w-full font-semibold">
                        EXPERIENCE LEVEL
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down w-4 h-4 text-neutral-500" aria-hidden="true" data-id="element-28"><path d="m6 9 6 6 6-6"></path></svg>
                        </span>
                    </button>

                    <div class="mt-4 space-y-2 filter-group text-slate-500">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Beginner</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Intermediate</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Advanced</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Professional</span>
                        </label>
                    </div>
                </div>
                <div>
                    <button class="filter-group-toggle flex justify-between w-full font-semibold">
                        BRAND
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down w-4 h-4 text-neutral-500" aria-hidden="true" data-id="element-28"><path d="m6 9 6 6 6-6"></path></svg>
                        </span>
                    </button>

                    <div class="mt-4 space-y-2 filter-group text-slate-500">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Rogue fitness</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Rep fitness</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Titan fitness</span>
                        </label>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" class="rounded">
                            <span>Bell of steel</span>
                        </label>
                    </div>
                </div>

            </aside>

            <!-- Product Area -->
            <div class="flex-1">

                <!-- Info Banner -->
                <div class="bg-emerald-100 border border-emerald-200 p-6 rounded-xl mb-8">
                    <p class="font-medium text-emerald-800">
                        Not sure what to look for?
                    </p>
                    <a href="#" class="text-emerald-700 underline text-sm">
                        Read our comprehensive Barbell Buying Guide →
                    </a>
                </div>

                <!-- Product Grid -->
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach ($products as $product)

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
                <div class="text-center mt-8">
                    <button id="load-more"
                        class="px-6 py-3 bg-black text-white rounded-lg hover:bg-gray-800">
                        Load More
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts-stack')
		@vite('resources/js/equipments.ts')
@endpush