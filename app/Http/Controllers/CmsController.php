<?php

namespace App\Http\Controllers;

use App\Cms\Categories;
use App\Cms\Cms;
use App\Cms\Documents;
use App\Cms\Links;
use App\Cms\Pages;
use App\Cms\Products;
use App\Cms\Schema;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CmsController extends Controller
{
    private const PICTURE_TYPES = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];

    public function dashboard(): View
    {
        return view('cms.dashboard', [
            'counts' => ['products' => count(Products::all()), 'pages' => count(Pages::all()), 'categories' => count(Categories::all())],
        ]);
    }

    public function index(Request $request, string $type): View
    {
        $q = trim($request->string('q')->toString());
        $show = $request->string('show')->toString();
        $rows = match ($type) {
            'products' => array_map(static fn (array $p): array => ['key' => 'product/'.$p['sku'], 'title' => $p['name'], 'sub' => 'SKU '.$p['sku'].' · £'.number_format((float) Products::mainPack($p)['price'], 2), 'image' => $p['image'], 'url' => Products::url($p), 'status' => $p['status'], 'out' => ! Products::inStock($p), 'search' => $p['sku'].' '.implode(' ', array_column($p['variants'], 'sku'))], Products::all()),
            'pages' => array_map(static fn (array $p): array => ['key' => 'page/'.$p['slug'], 'title' => $p['title'], 'sub' => ($p['type'] === 'blog' ? 'Blog post · ' : '').Pages::url($p), 'image' => '', 'url' => Pages::url($p), 'status' => $p['status'], 'out' => false, 'search' => $p['slug']], Pages::all()),
            'categories' => array_map(static fn (array $c): array => ['key' => 'category/'.$c['path'], 'title' => $c['title'], 'sub' => Categories::url($c['path']).' · '.count(Categories::skus($c['path'])).' products', 'image' => $c['image'], 'url' => Categories::url($c['path']), 'status' => $c['status'], 'out' => false, 'search' => $c['path']], Categories::all()),
        };
        $edited = array_flip(Cms::make()->ids(['products' => 'product', 'pages' => 'page', 'categories' => 'category'][$type]));
        foreach ($rows as &$row) {
            $row['edited'] = isset($edited[explode('/', $row['key'], 2)[1]]);
        }
        unset($row);
        $rows = array_values(array_filter($rows, static fn (array $r): bool => ($q === '' || mb_stripos($r['title'].' '.$r['search'], $q) !== false)
            && match ($show) {
                'hidden' => $r['status'] === 'hidden', 'out' => $r['out'], 'edited' => $r['edited'], default => true
            }));
        if ($type !== 'categories') {
            usort($rows, static fn (array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));
        }
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('cms.list', [
            'type' => $type, 'q' => $q, 'show' => $show,
            'rows' => (new LengthAwarePaginator(array_slice($rows, ($page - 1) * 40, 40), count($rows), 40, $page, ['path' => route('cms.list', $type)]))->appends(array_filter(['q' => $q, 'show' => $show])),
        ]);
    }

    public function create(Request $request, string $type): RedirectResponse
    {
        $name = trim($request->validate(['name' => 'required|string|max:150'])['name']);
        if ($type === 'products') {
            $sku = strtoupper($request->validate(['sku' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9]+$/']], ['sku.regex' => 'Use only letters and numbers in the SKU.'])['sku']);
            if (Products::find($sku)) {
                return back()->withInput()->withErrors(['sku' => 'There is already a product with that SKU.']);
            }
            [$key, $data] = ['product/'.$sku, ['sku' => $sku, 'name' => $name, 'status' => 'hidden'] + Products::BLANK];
        } elseif ($type === 'pages') {
            $slug = Str::slug($name);
            if ($slug === '' || Pages::find($slug)) {
                return back()->withInput()->withErrors(['name' => $slug === '' ? 'Please use letters or numbers in the title.' : 'There is already a page with that name.']);
            }
            [$key, $data] = ['page/'.$slug, ['slug' => $slug, 'title' => $name, 'status' => 'hidden', 'type' => $request->input('kind') === 'blog' ? 'blog' : 'page', 'date' => now()->toDateString()] + Pages::BLANK];
        } else {
            $parent = trim($request->string('parent')->toString(), '/');
            $slug = Str::slug($name);
            $path = ($parent !== '' && Categories::find($parent) ? $parent.'/' : '').$slug;
            if ($slug === '' || Categories::find($path)) {
                return back()->withInput()->withErrors(['name' => $slug === '' ? 'Please use letters or numbers in the name.' : 'There is already a category with that name there.']);
            }
            [$key, $data] = ['category/'.$path, ['status' => 'hidden'] + Categories::blank($path, $name)];
        }
        Cms::make()->put($key, $data);

        return redirect()->route('cms.edit', $key)->with('done', 'Created. It is hidden until you set its status to Live.');
    }

    public function edit(string $key): View
    {
        $doc = Documents::find($key);
        abort_if(! $doc, 404);

        return view('cms.edit', [
            'doc' => $doc, 'edited' => Cms::make()->get($key) !== null, 'undo' => Cms::make()->hasPrevious($key), 'rev' => self::revision($doc['data']),
        ]);
    }

    public function save(Request $request, string $key): JsonResponse
    {
        $doc = Documents::find($key);
        abort_if(! $doc, 404);
        if ($request->input('rev') !== self::revision($doc['data'])) {
            return response()->json(['message' => 'Someone else has changed this since you opened it. Copy anything you need, then reload the page.'], 409);
        }

        $errors = [];
        $data = Schema::clean($doc['fields'], $request->input('data'), $errors);
        if (str_starts_with($key, 'product/')) {
            $data['sku'] = $doc['data']['sku'];
            $seen = [];
            foreach ($data['variants'] as $i => $v) {
                $code = strtoupper($v['sku']);
                $owner = Products::find($code);
                if (isset($seen[$code]) || ($owner && $owner['sku'] !== $data['sku'])) {
                    $errors['variants.'.$i.'.sku'] = 'This SKU is already used'.($owner && $owner['sku'] !== $data['sku'] ? ' by '.$owner['name'] : ' by another pack here').'.';
                }
                $seen[$code] = true;
            }
        } elseif (str_starts_with($key, 'page/')) {
            $data['slug'] = $doc['data']['slug'];
            if ($data['date'] !== '' && ! preg_match('~^\d{4}-\d{2}-\d{2}$~', $data['date'])) {
                $errors['date'] = 'Please pick a date.';
            }
            if (isset(Pages::FIXED[$data['slug']])) {
                $data['type'] = 'page';
            }
        } elseif (str_starts_with($key, 'category/')) {
            $data['path'] = $doc['data']['path'];
        }
        if ($errors) {
            return response()->json(['message' => count($errors) === 1 ? 'One thing needs fixing before this can be saved.' : count($errors).' things need fixing before this can be saved.', 'errors' => $errors], 422);
        }

        Cms::make()->put($key, $data);
        $doc = Documents::find($key);

        return response()->json(['message' => 'Saved. It is live now.', 'data' => $doc['data'], 'rev' => self::revision($doc['data']), 'preview' => $doc['preview'], 'title' => $doc['title'], 'undo' => Cms::make()->hasPrevious($key)]);
    }

    public function undo(string $key): RedirectResponse
    {
        abort_if(! Documents::find($key), 404);
        $done = Cms::make()->undo($key);
        // Undoing the first save of something made in the CMS would remove it: put it back
        if ($done && ! Documents::find($key)) {
            Cms::make()->undo($key);
            $done = false;
        }

        return redirect()->route('cms.edit', $key)->with($done ? 'done' : 'problem', $done ? 'The version before is back. Press Undo again to switch back.' : 'There is no earlier version.');
    }

    /** Back to the starting content, or gone for good when it was made in the CMS. */
    public function reset(string $key): RedirectResponse
    {
        $doc = Documents::find($key);
        abort_if(! $doc, 404);
        Cms::make()->forget($key);

        return $doc['deletable']
            ? redirect()->route('cms.list', $doc['back'])->with('done', $doc['title'].' has been deleted.')
            : redirect()->route('cms.edit', $key)->with('done', 'This is back to its starting content.');
    }

    /** What links and product boxes can point to. */
    public function choices(): JsonResponse
    {
        return response()->json([
            'links' => Links::choices(),
            'products' => array_values(array_map(static fn (array $p): array => ['sku' => (string) $p['sku'], 'name' => $p['name'], 'image' => asset($p['image']), 'hidden' => $p['status'] !== 'live'], Products::all())),
        ]);
    }

    public function pictures(Request $request): View|JsonResponse
    {
        $uploaded = collect(Cms::disk()->files('media'))->map(static fn (string $f): array => ['src' => '/media/'.basename($f), 'name' => basename($f), 'time' => Cms::disk()->lastModified($f), 'uploaded' => true])->sortByDesc('time')->values();
        $site = collect(['home-preview', 'products', 'club', 'home-v2'])->map(static fn (string $d): string => public_path('images/'.$d))->filter(static fn (string $d): bool => is_dir($d))
            ->flatMap(static fn (string $d) => File::allFiles($d))->filter(static fn ($f): bool => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true))
            ->map(static fn ($f): array => ['src' => str_replace('\\', '/', substr($f->getPathname(), strlen(public_path()))), 'name' => $f->getFilename(), 'uploaded' => false])->values();

        return $request->expectsJson() ? response()->json($uploaded->concat($site)) : view('cms.pictures', ['uploaded' => $uploaded, 'site' => $site]);
    }

    public function upload(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['picture' => ['required', 'file', 'mimetypes:'.implode(',', self::PICTURE_TYPES), 'max:8192', 'dimensions:max_width=8000,max_height=8000']], [
            'picture.mimetypes' => 'Please choose a JPG, PNG, WebP or GIF picture.', 'picture.max' => 'That picture is over 8MB. Please choose a smaller one.', 'picture.uploaded' => 'That picture is too large for this server.', 'picture.dimensions' => 'That picture is too large. Please keep it under 8000 pixels wide.',
        ]);
        $file = $request->file('picture');
        $extension = array_search($file->getMimeType(), self::PICTURE_TYPES, true);
        $name = (Str::limit(Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)), 60, '') ?: 'picture').'-'.Str::lower(Str::random(6)).'.'.$extension;
        abort_unless(Cms::disk()->put('media/'.$name, $file->getContent()), 500, 'The picture could not be saved.');

        return $request->expectsJson() ? response()->json(['src' => '/media/'.$name, 'name' => $name]) : back()->with('done', 'Picture added.');
    }

    public function removePicture(string $file): RedirectResponse
    {
        foreach (Cms::disk()->allFiles('content') as $doc) {
            if (str_contains((string) Cms::disk()->get($doc), '/media/'.$file)) {
                return back()->with('problem', 'That picture is in use, so it was not deleted. Change it on the page first.');
            }
        }
        Cms::disk()->delete('media/'.$file);

        return back()->with('done', 'Picture deleted.');
    }

    public function media(string $file): Response
    {
        $type = self::PICTURE_TYPES[pathinfo($file, PATHINFO_EXTENSION)] ?? null;
        $contents = $type ? Cms::disk()->get('media/'.$file) : null;
        abort_if($contents === null, 404);

        return response($contents, 200, ['Content-Type' => $type, 'Cache-Control' => 'public, max-age=31536000, immutable', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** @param array<string, mixed> $data */
    private static function revision(array $data): string
    {
        return md5((string) json_encode($data));
    }
}
