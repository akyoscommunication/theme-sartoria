<section class="s-banner bg-color-secondary" style="{{ $styles }}">
  <div class="container">

    <div>
      <x-title_text name="s-banner" :title="$title" :description="$description"/>
    </div>

    <div class="s-banner-list">
      @if(count($elements) <= 4)
        <div class="s-banner-list-wrapper">
          @foreach($elements as $element)
            @if($element['link'])
              <a href="{{ $element['link']['url'] }}" target="_blank" animation-stagger>
                @endif
                <x-media :media="$element['image']"/>
                @if($element['link'])
              </a>
            @endif
          @endforeach
        </div>
      @else
        <x-slider
          name="banner"
          :per="1"
          :perMd="1"
          :perSm="1"
          :perXs="1"
          :modules="['navigation']"
        >
          @foreach(array_chunk($elements, 4) as $chunk)
            <div class="swiper-slide" animation-stagger>
              <div class="swiper-slide-grid">
                @foreach($chunk as $logo)
                  @if($logo['link'])
                    <a href="{{ $logo['link']['url'] }}" target="_blank">
                      @endif
                      <x-image variant="logo" :lg="$logo['image']"/>
                      @if($logo['link'])
                    </a>
                  @endif
                @endforeach
              </div>
            </div>
          @endforeach

    </x-slider>
    @endif
  </div>
  </div>
</section>
