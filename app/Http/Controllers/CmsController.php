<?php

namespace App\Http\Controllers;

use App\Cms\Categories;
use App\Cms\Cms;
use App\Cms\Documents;
use App\Cms\Links;
use App\Cms\LiveContent;
use App\Cms\Pages;
use App\Cms\Products;
use App\Cms\Schema;
use App\Http\Middleware\CmsOnSite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CmsController extends Controller
{
    private const PICTURE_TYPES = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];

    public function dashboard(): View
    {
        $recent = [];
        foreach (Cms::make()->recent(8) as $r) {
            if ($doc = Documents::find($r['key'])) {
                $recent[] = ['title' => $doc['title'], 'key' => $r['key'], 'when' => Carbon::createFromTimestamp($r['time'])->diffForHumans()];
            }
        }
        $hidden = static fn (array $all): int => count(array_filter($all, static fn (array $x): bool => $x['status'] === 'hidden'));
        $out = count(array_filter(Products::all(), static fn (array $p): bool => ! Products::inStock($p)));
        $overview = [
            ['Products', count(Products::all()), route('cms.list', 'products')],
            ['Out of stock', $out, route('cms.list', ['products', 'show' => 'out'])],
            ['Categories', count(Categories::all()), route('cms.list', 'categories')],
            ['Pages & blog', count(Pages::all()), route('cms.list', 'pages')],
        ];
        $todo = array_filter([
            [count(array_filter(Pages::all(), self::needsWording(...))), 'page needs its final wording', 'pages need their final wording', route('cms.list', ['pages', 'show' => 'todo'])],
            [$out, 'product is out of stock', 'products are out of stock', route('cms.list', ['products', 'show' => 'out'])],
            [$hidden(Products::all()), 'product is hidden', 'products are hidden', route('cms.list', ['products', 'show' => 'hidden'])],
            [$hidden(Pages::all()), 'page is hidden', 'pages are hidden', route('cms.list', ['pages', 'show' => 'hidden'])],
            [$hidden(Categories::all()), 'category is hidden', 'categories are hidden', route('cms.list', ['categories', 'show' => 'hidden'])],
        ], static fn (array $t): bool => $t[0] > 0);

        return view('cms.dashboard', compact('recent', 'todo', 'overview'));
    }

    public function index(Request $request, string $type): View
    {
        $q = trim($request->string('q')->toString());
        $show = $request->string('show')->toString();
        $in = $type === 'products' && Categories::find($request->string('in')->toString()) ? $request->string('in')->toString() : '';
        $rows = match ($type) {
            'products' => array_map(static fn (array $p): array => ['key' => 'product/'.$p['sku'], 'sku' => (string) $p['sku'], 'title' => $p['name'], 'sub' => 'SKU '.$p['sku'], 'image' => $p['image'], 'url' => Products::url($p), 'status' => $p['status'], 'out' => ! Products::inStock($p), 'price' => (float) Products::mainPack($p)['price'], 'packs' => count($p['variants']), 'search' => $p['sku'].' '.implode(' ', array_column($p['variants'], 'sku'))], Products::all()),
            'pages' => array_map(static fn (array $p): array => ['key' => 'page/'.$p['slug'], 'title' => $p['title'], 'sub' => $p['type'] === 'blog' ? 'Blog post' : 'Information page', 'url' => Pages::url($p), 'status' => $p['status'], 'out' => false, 'todo' => self::needsWording($p), 'search' => $p['slug']], Pages::all()),
            'categories' => array_map(static fn (array $c): array => ['key' => 'category/'.$c['path'], 'path' => $c['path'], 'title' => $c['title'], 'count' => count(Categories::skus($c['path'])), 'url' => Categories::url($c['path']), 'status' => $c['status'], 'out' => false, 'search' => $c['path']], Categories::all()),
        };
        $edited = array_flip(Cms::make()->ids(['products' => 'product', 'pages' => 'page', 'categories' => 'category'][$type]));
        $inside = $in === '' ? null : array_flip(array_map(strval(...), Categories::skus($in)));
        foreach ($rows as &$row) {
            $row['edited'] = isset($edited[explode('/', $row['key'], 2)[1]]);
        }
        unset($row);
        $rows = array_values(array_filter($rows, static fn (array $r): bool => ($q === '' || mb_stripos($r['title'].' '.$r['search'], $q) !== false)
            && ($inside === null || isset($inside[$r['sku']]))
            && match ($show) {
                'hidden' => $r['status'] === 'hidden', 'out' => $r['out'], 'edited' => $r['edited'], 'todo' => ! empty($r['todo']), default => true
            }));
        // Categories show as a tree unless they are being searched
        $tree = null;
        if ($type === 'categories' && $q === '' && $show === '') {
            foreach ($rows as $row) {
                $tree[Categories::parent($row['path']) ?? ''][] = $row;
            }
        }
        if ($type !== 'categories') {
            usort($rows, static fn (array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));
        }
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('cms.list', [
            'type' => $type, 'q' => $q, 'show' => $show, 'in' => $in, 'tree' => $tree,
            'rows' => (new LengthAwarePaginator(array_slice($rows, ($page - 1) * 40, 40), count($rows), 40, $page, ['path' => route('cms.list', $type)]))->appends(array_filter(['q' => $q, 'show' => $show, 'in' => $in])),
        ]);
    }

    /** @param array<string, mixed> $p */
    private static function needsWording(array $p): bool
    {
        return str_contains($p['body'], 'To do:');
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
            'doc' => $doc, 'sections' => Documents::sections($key), 'edited' => Cms::make()->get($key) !== null, 'undo' => Cms::make()->hasPrevious($key), 'rev' => self::revision($doc['data']),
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

    /** Keep what is on the editor's screen for an hour, so the preview can show it before it is saved. */
    public function draft(Request $request, string $key): JsonResponse
    {
        $doc = Documents::find($key);
        abort_if(! $doc, 404);
        $errors = []; // unfinished is fine in a preview
        $data = Schema::clean($doc['fields'], $request->input('data'), $errors);
        Cache::put(CmsOnSite::cacheKey(), ['key' => $key, 'data' => array_intersect_key($doc['data'], ['sku' => 1, 'slug' => 1, 'path' => 1]) + $data], now()->addHour());

        return response()->json(['ok' => true]);
    }

    /** One stock or status change from the product list. */
    public function quick(Request $request, string $sku): JsonResponse
    {
        $doc = Documents::find('product/'.$sku);
        abort_if(! $doc, 404);
        $name = $request->string('field')->toString();
        if (! in_array($name, ['in_stock', 'status'], true) || ($name !== 'status' && $doc['data']['variants'])) {
            return response()->json(['message' => 'Open the product to change this.'], 422);
        }
        $errors = [];
        $value = $request->input('value');
        $clean = Schema::clean([$name => $doc['fields'][$name]], [$name => $value], $errors);
        if ($errors) {
            return response()->json(['message' => reset($errors)], 422);
        }
        Cms::make()->put('product/'.$sku, $clean + $doc['data']);

        return response()->json(['message' => 'Saved']);
    }

    /** Fill products from their pages on yougarden.com. Local machines only: it writes to the project's own files. */
    public function import(): View
    {
        abort_unless(app()->environment('local'), 404);
        $done = LiveContent::all();
        $skus = array_values(array_filter(array_map(strval(...), array_keys(Products::all())), static fn (string $sku): bool => LiveContent::url($sku) !== null));

        $missing = array_values(array_filter($skus, static fn (string $sku): bool => ! isset($done[$sku]['description'])));
        $media = array_values(array_filter($skus, static fn (string $sku): bool =>
            ! isset($done[$sku]) && count(Products::find($sku)['gallery']) < 2
        ));

        return view('cms.import', compact('skus', 'missing', 'media'));
    }

    public function importOne(Request $request, string $sku): JsonResponse
    {
        abort_unless(app()->environment('local') && Products::find($sku), 404);
        try {
            return response()->json(['found' => LiveContent::import(strtoupper($sku), $request->boolean('media')) !== null]);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'yougarden.com did not answer for '.$sku.'.'], 502);
        }
    }

    public function find(): JsonResponse
    {
        return response()->json(Documents::index());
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
