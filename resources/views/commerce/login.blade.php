<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Store login · YouGarden</title><link rel="stylesheet" href="/css/commerce.css">
<body class="login"><form class="panel stack" action="/admin/login" method="post">@csrf
<strong>YOU GARDEN / COMMERCE</strong><h1>Sign in to your store</h1>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<label>Staff email<input type="email" required name="email" autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="primary">Sign in</button><a href="/">Back to storefront</a></form></body></html>
