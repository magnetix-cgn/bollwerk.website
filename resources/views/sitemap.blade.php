{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach($paths as $path)
@foreach(array_keys(\App\Support\Language::OPTIONS) as $locale)
    <url>
        <loc>{{ \App\Support\Seo::url($path, $locale) }}</loc>
@foreach(array_keys(\App\Support\Language::OPTIONS) as $alternate)
        <xhtml:link rel="alternate" hreflang="{{ $alternate }}" href="{{ \App\Support\Seo::url($path, $alternate) }}" />
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ \App\Support\Seo::url($path, 'de') }}" />
    </url>
@endforeach
@endforeach
</urlset>
