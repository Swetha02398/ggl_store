{{-- Collection Showcase - Forwarded to Our Collections (Compact 3-Column Layout) --}}
@include('site.home.partials.our-collections', [
    'bestSellers' => $bestSellers ?? collect(),
    'newArrivals' => $newArrivals ?? collect(),
    'trendingProducts' => $trendingProducts ?? ($featuredProducts ?? ($featured ?? collect())),
    'featuredProducts' => $featuredProducts ?? ($featured ?? collect())
])
