<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Sign in | YouGarden CMS</title>
    <link rel="stylesheet" href="{{ asset('css/cms.css') }}?v={{ \App\Support\AssetVersion::of('css/cms.css') }}">
</head>
<body class="signin">
<main>
    <h1>YouGarden CMS</h1>
    @if ($off)
        <p>The CMS is switched off here. To turn it on, set <code>CMS_PASSWORD</code> in this site's environment settings.</p>
    @else
        <form method="post" action="{{ route('cms.login.submit') }}">
            @csrf
            @error('username')<p class="note note--bad" role="alert">{{ $message }}</p>@enderror
            <label>Username<input type="text" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button type="submit" class="btn">Sign in</button>
        </form>
    @endif
</main>
</body>
</html>
