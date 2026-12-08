<div class="order-live" data-order-live="{{ $statusUrl }}" data-revision="{{ $revision }}" @if(!$liveLabel) hidden @endif>
    @if($liveLabel) <p class="order-live-label">{{ $liveLabel }}</p> @endif
    <p class="order-live-message" role="status"></p>
    <button class="report-button order-live-refresh" type="button" hidden>Muat pembaruan</button>
</div>

@pushOnce('scripts')
    <script src="{{ asset('js/order-live.js') }}" defer></script>
@endPushOnce
