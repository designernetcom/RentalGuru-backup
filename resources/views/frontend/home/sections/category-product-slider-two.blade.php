@php
    $categoryProductSliderSectionTwo = json_decode($categoryProductSliderSectionTwo->value, true); // Decode as array
    $products = collect(); // Default empty collection
    $category = null; // Initialize $category

    $lastKey = [];
    foreach ($categoryProductSliderSectionTwo as $key => $categoryValue) {
        if ($categoryValue === null) {
            break;
        }
        $lastKey = [$key => $categoryValue];
    }

    if (array_keys($lastKey)[0] === 'category') {
        $category = \App\Models\Category::find($lastKey['category']);
        if ($category) {
            $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                ->with(['variants', 'category', 'productImageGalleries'])
                ->where('category_id', $category->id)->orderBy('id', 'DESC')->take(12)->get();
        }
    } elseif (array_keys($lastKey)[0] === 'sub_category') {
        $category = \App\Models\SubCategory::find($lastKey['sub_category']);
        if ($category) {
            $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                ->with(['variants', 'category', 'productImageGalleries'])
                ->where('sub_category_id', $category->id)->orderBy('id', 'DESC')->take(12)->get();
        }
    } else {
        $category = \App\Models\ChildCategory::find($lastKey['child_category']);
        if ($category) {
            $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                ->with(['variants', 'category', 'productImageGalleries'])
                ->where('child_category_id', $category->id)->orderBy('id', 'DESC')->take(12)->get();
        }
    }
@endphp
<section id="wsus__electronic">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="wsus__section_header">
                    <h3>{{ $category ? $category->name : 'Unknown Category' }}</h3>
                    @if ($category)
                        <a class="see_btn" href="{{ route('products.index', ['category' => $category->slug]) }}">see more <i class="fas fa-caret-right"></i></a>
                    @endif
                </div>
            </div>
        </div>
        <div class="row flash_sell_slider">
            @if ($products->isNotEmpty())
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            @else
                <p>No products found for this category.</p>
            @endif
        </div>
    </div>
</section>