{{-- Only CMS editors get this. Not shown inside the CMS preview or any other frame --}}
<a id="cms-edit-button" href="{{ route('cms.edit', $key) }}" style="position:fixed;z-index:900;left:76px;bottom:16px;display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border:2px solid #fff;border-radius:99px;background:#812881;color:#fff;font:700 15px/1 system-ui,sans-serif;text-decoration:none;box-shadow:0 4px 14px rgb(0 0 0 / .25)">Edit this page</a>
<style>@media (max-width: 699px), print { #cms-edit-button { display: none !important; } }</style>
<script>if (window.top !== window.self) document.getElementById('cms-edit-button').remove();</script>
