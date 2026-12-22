{{-- Blog post cards. $posts --}}
<div class="cp-posts">
    @foreach ($posts as $post)
        <a class="cp-post" href="{{ \App\Cms\Pages::url($post) }}" data-topic="{{ \Illuminate\Support\Str::slug($post['topic']) }}">
            <span class="cp-post__pic">@if ($post['image'])<img src="{{ asset($post['image']) }}" alt="" width="640" height="400" loading="lazy">@endif</span>
            @if ($post['topic'])<span class="cp-post__topic">{{ $post['topic'] }}</span>@endif
            <strong>{{ $post['title'] }}</strong>
            <span class="cp-post__intro">{{ $post['intro'] }}</span>
        </a>
    @endforeach
</div>
