<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Sign-in for the CMS: one shared login from config/cms.php. */
class CmsAuth extends Controller
{
    private const SESSION = 'cms_signed_in';

    /** The session remembers which login it was for, so changing the password signs everyone out. */
    public static function signedIn(): bool
    {
        return (string) config('cms.password') !== '' && hash_equals(self::stamp(), (string) session(self::SESSION, ''));
    }

    /** No password set: open on a local machine only. */
    public static function openLocally(): bool
    {
        return (string) config('cms.password') === '' && app()->environment('local');
    }

    /** Whether this visitor may use the CMS right now. */
    public static function allowed(): bool
    {
        return self::signedIn() || self::openLocally();
    }

    public function show(): View|RedirectResponse
    {
        if (self::signedIn() || self::openLocally()) {
            return redirect()->route('cms.home');
        }

        return view('cms.login', ['off' => (string) config('cms.password') === '']);
    }

    public function login(Request $request): RedirectResponse
    {
        $given = $request->validate(['username' => 'required|string|max:200', 'password' => 'required|string|max:200']);
        $password = (string) config('cms.password');
        $name = hash_equals((string) config('cms.username'), $given['username']);
        if ($password === '' || ! hash_equals($password, $given['password']) || ! $name) {
            return back()->withInput(['username' => $given['username']])->withErrors(['username' => 'That username and password do not match.']);
        }
        $request->session()->regenerate();
        session([self::SESSION => self::stamp()]);

        return redirect()->intended(route('cms.home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION);
        $request->session()->regenerate();

        return redirect()->route('cms.login');
    }

    private static function stamp(): string
    {
        return hash_hmac('sha256', config('cms.username').'|'.config('cms.password'), (string) config('app.key'));
    }
}
