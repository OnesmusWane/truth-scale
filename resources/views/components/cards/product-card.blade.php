   <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-xl transition cursor-pointer">

        <!-- Image -->
        <div class="relative">
            <img src="{{ $image }}"
                alt="{{ $title }}"
                class="h-52 w-full object-cover">

            <span class="absolute top-3 left-3 bg-black text-white text-xs px-3 py-1 rounded-full">
                {{ $valueLabel }}
            </span>
        </div>

        <!-- Content -->
        <div class="p-6">
            <!-- Brand + Price -->
            <div class="flex justify-between text-xs text-slate-500 uppercase tracking-wide">
                <span>{{ $priceTagTitle}}</span>
                <span>
                    {{ $priceTagCurrency }}
                    {{ $priceTagAmount }}
                </span>
            </div>

            <!-- Title -->
            <h3 class="mt-2 font-semibold text-lg text-custom-primary">
                {{ $title }}
            </h3>

            <!-- Rating -->
            <div class="mt-2 flex items-center text-sm">
                <div class="flex">
                    @for ($i = 0; $i < $fullStars; $i++)
                        <span class="text-amber-500">★</span>
                    @endfor

                    @for ($i = 0; $i < $emptyStars; $i++)
                        <span class="text-slate-300">★</span>
                    @endfor
                </div>

                <span class="text-slate-600 ml-2">
                    {{ number_format($rating, 1) }} ({{ $totalRatings }})
                </span>
            </div>

            <!-- Explainer -->
            <p class="mt-4 text-sm text-slate-600 italic">
                “{{ $explainer }}”
            </p>

        </div>
    </div>