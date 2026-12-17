{{-- schema.org structured data (JSON-LD) for search engines --}}
@php
    $sdHome = url('/');
    $sdName = $siteSetting->company_name ?? 'Cariox';
    $sdLogo = $siteSetting->logo_url ?? asset('assets/images/logo.png');
    $sdPlain = fn ($html, $limit = 300) => \Illuminate\Support\Str::limit(
        \Illuminate\Support\Str::squish(html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        $limit
    );

    $sdOrg = array_filter([
        '@type' => 'Organization',
        '@id' => $sdHome . '#organization',
        'name' => $sdName,
        'url' => $sdHome,
        'logo' => $sdLogo,
        'email' => $siteSetting->official_email ?? null,
        'telephone' => $siteSetting->official_phone ?? null,
        'sameAs' => array_values(array_filter([
            $siteSetting->facebook_link ?? null,
            $siteSetting->instagram_link ?? null,
            $siteSetting->linkedin_link ?? null,
            $siteSetting->twitter_link ?? null,
            $siteSetting->youtube_link ?? null,
            $siteSetting->pinterest_link ?? null,
        ])) ?: null,
    ]);

    $sdGraph = [
        $sdOrg,
        ['@type' => 'WebSite', '@id' => $sdHome . '#website', 'url' => $sdHome, 'name' => $sdName, 'publisher' => ['@id' => $sdHome . '#organization']],
    ];

    if (request()->routeIs('product-detail') && isset($product) && $product instanceof \App\Models\Product) {
        $sdImage = optional($product->images->first())->image;
        $sdGraph[] = array_filter([
            '@type' => 'Product',
            'name' => $product->product_title,
            'url' => url()->current(),
            'description' => $sdPlain($product->sub_title ?: $product->description) ?: null,
            'image' => $sdImage ? asset('storage/' . $sdImage) : null,
            'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand->name] : null,
            'category' => optional($product->category)->name,
            'manufacturer' => ['@id' => $sdHome . '#organization'],
        ]);
    }

    if (request()->routeIs('blog-detail') && isset($blog) && $blog instanceof \App\Models\Blog) {
        $sdGraph[] = array_filter([
            '@type' => 'BlogPosting',
            'headline' => \Illuminate\Support\Str::limit($blog->title, 110),
            'url' => url()->current(),
            'mainEntityOfPage' => url()->current(),
            'description' => $sdPlain($blog->short_description ?: $blog->detailed_description) ?: null,
            'image' => $blog->image ? asset('storage/' . $blog->image) : null,
            'datePublished' => optional($blog->date ? rescue(fn () => \Illuminate\Support\Carbon::parse($blog->date), $blog->created_at, false) : $blog->created_at)->toAtomString(),
            'dateModified' => optional($blog->updated_at)->toAtomString(),
            'author' => ['@type' => $blog->author ? 'Person' : 'Organization', 'name' => $blog->author ?: $sdName],
            'publisher' => ['@id' => $sdHome . '#organization'],
        ]);
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $sdGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
