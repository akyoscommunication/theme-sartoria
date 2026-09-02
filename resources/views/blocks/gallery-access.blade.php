<section class="s-gallery" style="{{ $styles }}">
  <div class="container">
    <x-title_text name="s-gallery" :title="$title" :description="$description"/>

    @if(count($gallery) < 4)
      <div class="s-gallery-grid">
        @foreach($gallery as $item)
          @include('akyos-access::partials.gallery-media', ['media' => $item])
        @endforeach
      </div>
    @else
      <div class="s-gallery-slider">
        <x-slider
          name="gallery"
          :per="3"
          :perMd="3"
          :perSm="2"
          :perXs="1"
          :modules="['navigation']"
          :extra="['spaceBetween' => 20]"
        >
          @foreach($gallery as $item)
            <div class="swiper-slide" animation-stagger>
              @include('akyos-access::partials.gallery-media', ['media' => $item])
            </div>
          @endforeach
        </x-slider>
      </div>
    @endif
  </div>
</section>
