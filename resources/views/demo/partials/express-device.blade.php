{{-- Only included while Google Pay is switched on (prototype tools): iPhone, iPad and Mac keep Apple Pay,
     every other device gets Google Pay in its place.
     Runs inline, before the buttons, so the wrong one never flashes up. iPadOS reports itself as Macintosh. --}}
<script>if (!/iPhone|iPad|iPod|Macintosh/i.test(navigator.userAgent)) document.documentElement.classList.add('use-gpay');</script>
