<footer>

  <div class="sub-footer" animation-translate="bottom">
    <div class="sub-footer-inner text-center">
      @if($footer_secondary_text)
        <x-title tag="h2">{!! $footer_secondary_text !!}</x-title>
      @endif
      @if($footer_secondary_button && $footer_secondary_button['link'])
        <x-button
          href="{{ $footer_secondary_button['link']['url'] }}"
          target="{{ $footer_secondary_button['link']['target'] }}"
          appearance="primary"
        >
          {!! $footer_secondary_button['link']['title'] !!}
        </x-button>
      @endif
    </div>
  </div>

  <div class="footer">
    <div class="container">
      <div class="footer-columns">
        <div class="footer-columns-item">
          @if($footer_logo)
            <x-image variant="logo" :lg="$footer_logo"/>
          @endif
        </div>
        <div class="footer-columns-item">
          @menu('footer_navigation')
        </div>
        <div class="footer-columns-item">
          <div class="footer-columns-item__text">
            {!! $footer_horaire !!}
          </div>
        </div>
        <div class="footer-columns-item">
          <p>{!! $address !!}</p>
          <a href="tel:+33{{ $phone }}">{!! $phone !!}</a>
          <a href="mailto:{{ $email }}">{!! $email !!}</a>
          <div class="footer-columns-item__text">
            @if($footer_text)
              {!! $footer_text !!}
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="copy-footer">
    <div class="container">
      @menu('legal_navigation')
      <x-socials/>
    </div>
  </div>
</footer>
