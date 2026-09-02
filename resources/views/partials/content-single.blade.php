@php
  use Akyos\Access\Support\SinglePostHelper;

  $terms = get_the_terms(get_the_ID(), 'category');
  $term = array_shift($terms);
  $singleEnhanced = SinglePostHelper::isEnabled();
@endphp

<article @if($singleEnhanced) class="single--enhanced" @endif>

  <section class="single-header">
    <x-image :lg="get_post_thumbnail_id(get_the_ID())"/>
    <div class="container container--sm">
      <x-title position="center" tag="h1">{{ get_the_title() }}</x-title>
    </div>
  </section>

  <section class="single-content">
    @include('akyos-access::partials.single-article-content', ['showDate' => true])

    @if($term && $getPostsTerm($term->slug, 3, 'category', [get_the_ID()]))
      <div class="single-content__other-posts">
        <div class="container">
          <x-title tag="h2" position="left">Voir plus d'articles</x-title>
          <div class="other-posts__grid">
            @foreach($getPostsTerm($term->slug, 4, 'category', [get_the_ID()]) as $post)
              <x-post :post="$post" animation-stagger/>
            @endforeach
          </div>
          <x-button href="/nos-actualites" appearance="primary">Découvrir les autres articles</x-button>
        </div>
      </div>
    @endif
  </section>
</article>
