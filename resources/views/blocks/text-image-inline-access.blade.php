<section class="s-text-image-inline {{ $classes }}" style="{{ $styles }}">

  <div class="container">

    @if(isset($title) && $title['value'])
      <x-title :tag="$title['tag']" animation-mask>{!! $title['value'] !!}</x-title>
    @endif

    <div class="s-text-image-inline-row {{ $position }}">
      <div class="s-text-image-inline-wrapper s-text-image-inline-wrapper--text" animation-stagger>

        @if(isset($content))
          {!! $content !!}
        @endif

        @if($button && !empty($button['link']['url']))
          <x-button
            href="{{ $button['link']['url'] }}"
            target="{{ $button['link']['target'] }}"
            appearance="{{ $button['color'] }}"
          >
            {!! $button['link']['title'] !!}
          </x-button>
        @endif
      </div>
      @if($images && isset($images[0]))
        <div class="s-text-image-inline-wrapper s-text-image-inline-wrapper--image" animation-stagger>
          <x-slider
            name="content--2"
            :per="1"
            :perMd="1"
            :perSm="1"
            :perXs="1"
            :modules="['navigation']"
            :extra="['spaceBetween' => 0]"
          >
            @foreach($images as $image)
              <div class="swiper-slide">
                <x-media :media="$image" animation-wipe animation-stagger/>
              </div>
            @endforeach
          </x-slider>
        </div>
      @endif
    </div>
  </div>

</section>
