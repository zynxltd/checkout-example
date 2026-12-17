{{-- Returning visitor note: one thin line. Shared by the drawer and the basket page; dismissing one hides both. --}}
<div class="yg-welcome-back {{ $class ?? '' }}" role="status" data-returning-note>
    <p class="yg-welcome-back__text"><strong>Welcome back!</strong> <span>We saved your basket.</span></p>
    <button type="button" class="yg-welcome-back__close" data-dismiss-returning-note aria-label="Dismiss welcome back message">@include('demo.partials.icon', ['name' => 'close', 'class' => '', 'width' => 15, 'height' => 15])</button>
</div>
