{{-- Returning visitor note: one thin line. Shared by the drawer and the basket page; dismissing one hides both. --}}
<div class="yg-welcome-back {{ $class ?? '' }}" role="status" data-returning-note>
    <svg class="yg-welcome-back__icon" viewBox="0 0 20 20" width="18" height="18" aria-hidden="true"><circle cx="10" cy="10" r="10" fill="currentColor"/><path d="m5.8 10.3 2.9 2.9 5.6-6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <p class="yg-welcome-back__text"><strong>Welcome back!</strong> <span>We saved your basket.</span></p>
    <button type="button" class="yg-welcome-back__close" data-dismiss-returning-note aria-label="Dismiss welcome back message">@include('demo.partials.icon', ['name' => 'close', 'class' => '', 'width' => 15, 'height' => 15])</button>
</div>
