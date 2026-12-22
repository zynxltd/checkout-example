{{-- This month's post from the blog, and the other eleven --}}
<nav class="cp-months" aria-label="Jobs for every month">
    @for ($m = 1; $m <= 12; $m++)
        @if ($jobs = \App\Cms\Pages::monthlyJobs($m))
            <a href="{{ \App\Cms\Pages::url($jobs) }}" @if ($m === now()->month) aria-current="true" @endif>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</a>
        @endif
    @endfor
</nav>
@if ($month)
    <div class="cp__body"><h2>In {{ now()->format('F') }}</h2>{!! $month['body'] !!}</div>
@endif
