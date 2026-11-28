@props([
    'title' => null,
    'description' => null,
    'image' => null,
])

@php
    $defaultTitle = \App\Models\Shared\Setting::get('seo_home_title', config('brand.name') . ' - Luxury Nature Delivered');
    $defaultDesc = \App\Models\Shared\Setting::get('seo_home_description', 'Golden Green Leaf (GGL™) - Premium, pure, wood-pressed oils, single-origin teas, filter coffee, honey, and natural foods.');
    $keywords = \App\Models\Shared\Setting::get('seo_keywords', 'Golden Green Leaf, GGL, pure honey, cold pressed oils, organic tea, natural foods, Pudukkottai');
    $logoDark = \App\Models\Shared\Setting::get('logo_dark', config('brand.logo_dark'));
    $pageTitle = $title ? $title . ' | ' . config('brand.name') : $defaultTitle;
    $metaDesc = $description ?? $defaultDesc;
    $ogImage = $image ? (str_starts_with($image, 'http') ? $image : asset($image)) : asset($logoDark);
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $metaDesc }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="{{ config('brand.company') }}">
<meta http-equiv="content-language" content="{{ app()->getLocale() }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'ta' ? 'ta_IN' : 'en_IN' }}">
@if(app()->getLocale() === 'ta')
<meta property="og:locale:alternate" content="en_IN">
@else
<meta property="og:locale:alternate" content="ta_IN">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ url()->current() }}">
<meta property="twitter:title" content="{{ $pageTitle }}">
<meta property="twitter:description" content="{{ $metaDesc }}">
<meta property="twitter:image" content="{{ $ogImage }}">
