<section class="s-numbers" style="{{ $styles }}">
  <div class="container">

    <div class="text-center">
      <x-title_text name="s-numbers" :title="$title" :description="$description"/>
    </div>

    <div class="s-numbers-list @if(count($numbers) < 3) s-numbers-list--center @endif">
      @foreach($numbers as $number)
        <div class="c-number">
          @if($number['image'])
            <x-media :media="$number['image']"/>
          @endif
          @if($number['number'])
            <div class="c-number__title" animation-number="{{ $number['number'] }}">{{ $number['number'] }}</div>
          @endif
          @if($number['description'])
            <div class="c-number__text">{!! $number['description'] !!}</div>
          @endif
        </div>
      @endforeach
    </div>

    @if($button && $button['link'])
      <x-button
        href="{{ $button['link']['url'] }}"
        target="{{ $button['link']['target'] }}"
        appearance="{!! $button['color'] !!}">
        {{ $button['link']['title'] }}
      </x-button>
    @endif
  </div>
</section>
