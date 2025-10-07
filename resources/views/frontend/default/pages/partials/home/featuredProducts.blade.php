@if(($specialCategoriesLeft->count() ?? 0) || ($specialCategoriesRight->count() ?? 0))
<section class="featured-products my-5">
    <div class="container">
        <h2 class="mb-4 text-center">
            {{ getSetting('special_categories_sub_title') ?? localize('Special Categories') }}
        </h2>

        <div class="row g-4">

            @php
                // merge left and right special categories into single collection
                $specialCategories = collect($specialCategoriesLeft)->merge($specialCategoriesRight);
            @endphp

            @foreach($specialCategories as $category)
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="category-card text-center">
                        <a href="{{ route('category.products', $category->id) }}">
                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="img-fluid rounded">
                            <h3 class="mt-2">{{ $category->name }}</h3>
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
@endif
