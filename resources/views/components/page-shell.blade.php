@props([
    'pageTitle',
    'seoTitle',
    'description',
    'keywords',
    'eyebrow' => 'Clicks Technology Limited',
    'canonical' => null,
    'ogImage' => null,
    'robots' => 'index, follow',
])

<x-app-layout
    :title="$seoTitle"
    :description="$description"
    :keywords="$keywords"
    :canonical="$canonical"
    :og-image="$ogImage"
    :robots="$robots"
>
    <main id="main-content" class="clicks-page-shell">
        <section class="section-padding">
            <div class="container">
                <div class="section-title style-2 text-center">
                    @if ($eyebrow)
                        <div class="tz-sub-tilte tz-sub-anim tx-subTitle">
                            <span class="sub-title">{{ $eyebrow }}</span>
                        </div>
                    @endif
                    <h1 class="tx-title">{{ $pageTitle }}</h1>
                    <p>Content coming soon.</p>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
