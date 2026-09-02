<section class="s-hero {{ $classes }}" style="{{ $styles }}">

  <div class="container">

    <div class="s-hero-content">
      <x-title_text name="s-hero-content__text" :title="$title" :description="$description"/>

      @if($button && $button['link'])
        <x-button href="{{ $button['link']['url'] }}"
                  target="{{ $button['link']['target'] }}"
                  appearance="{!! $button['color'] !!}">
          {!! $button['link']['title'] !!}
        </x-button>
      @endif
    </div>

    <div class="s-hero-image">
      <x-media class="window" :media="$image_background" cover animation-wipe/>
    </div>

  </div>

</section>
