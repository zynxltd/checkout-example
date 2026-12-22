<?php

namespace App\Http\Controllers;

use App\Cms\Products;
use App\Commerce\Ledger;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CommerceController extends Controller
{
    private function local(): bool
    {
        return app()->environment('local', 'testing') && in_array(request()->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true);
    }

    public function index()
    {
        return $this->local() && ! request()->has('login') ? redirect('/admin/demo') : view('commerce.login');
    }

    public function login(Request $r)
    {
        $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = DB::table('shop_staff')->where(['email' => strtolower($r->email), 'enabled' => true])->first();
        if (! $user || ! Hash::check($r->password, $user->password)) {
            return back()->withErrors('Check your email and password.');
        }
        session()->regenerate();
        session(['staff' => $user->id]);

        return redirect('/admin/store');
    }

    public function logout()
    {
        session()->forget('staff');
        session()->regenerate(true);

        return redirect('/admin?login');
    }

    private function staff(bool $sample)
    {
        if ($sample) {
            abort_unless($this->local(), 404);

            return (object) ['name' => 'Demo manager', 'role' => 'Owner'];
        }

        return DB::table('shop_staff')->where('enabled', true)->find(session('staff', 0));
    }

    public function show(Request $r, string $space, string $page = 'home', ?string $id = null)
    {
        $sample = $space === 'demo';
        if (! $user = $this->staff($sample)) {
            return redirect('/admin?login');
        }
        $base = '/admin/'.$space;
        if ($page==='search') {
            $term=trim($r->validate(['q'=>'required|string|max:100'])['q']);
            $hits=[];
            $orders=DB::table('shop_orders')->where('sample',$sample)
              ->where(fn($b)=>$b->where('number','like',"%$term%")->orWhere('email','like',"%$term%")->orWhere('name','like',"%$term%")->orWhere('tracking','like',"%$term%"))
              ->latest('placed_at')->take(6)->get();
            foreach($orders as $o) $hits[]=['Order',$o->number.' · '.$o->name,$base.'/orders/'.$o->id];
            foreach($orders->unique('email') as $o) $hits[]=['Customer',$o->name.' · '.$o->email,$base.'/customers/'.$o->id];
            foreach(collect(Products::basketEntries())->filter(fn($p)=>stripos($p['sku'].' '.$p['name'],$term)!==false)->take(6) as $p)
                $hits[]=['Product',$p['sku'].' · '.$p['name'],$base.'/products/'.rawurlencode($p['sku'])];
            return response()->json($hits)->header('Cache-Control','private, no-store');
        }
        $pages = ['home' => 'Home', 'orders' => 'Orders', 'returns' => 'Returns', 'products' => 'Products', 'inventory' => 'Inventory', 'customers' => 'Customers', 'discounts' => 'Discounts', 'analytics' => 'Analytics', 'activity' => 'Activity', 'team' => 'Team'];
        abort_unless(isset($pages[$page]) && (! $id || in_array($page, ['orders', 'customers', 'products'])), 404);
        $r->validate(['q' => 'nullable|string|max:120', 'filter' => 'nullable|string', 'days' => 'nullable|in:7,30,90']);
        $q = trim((string) $r->query('q'));
        $filter = $r->query('filter');
        $days = (int) $r->query('days', 30);
        $orders = DB::table('shop_orders')->where('sample', $sample);
        $events = DB::table('shop_events')->where('sample', $sample)->latest('id');
        $offers = DB::table('shop_offers')->where('sample', $sample);
        $sorts=match($page){
            'customers'=>['recent'=>'Most recent','spent'=>'Highest spend','purchases'=>'Most orders'],
            'products','inventory'=>['catalogue'=>'Catalogue order','name'=>'Name A–Z','price'=>'Lowest price','stock'=>'Lowest stock'],
            default=>['new'=>'Newest first','old'=>'Oldest first','total'=>'Highest total']
        };
        $sort=$r->query('sort');
        if(!is_string($sort)||!isset($sorts[$sort])) $sort=array_key_first($sorts);
        $pending = ['Unfulfilled', 'Packing', 'On hold'];
        $open = (clone $orders)->whereIn('status', $pending)->count();
        $returns = (clone $orders)->where('status', 'Return requested')->count();
        $products = collect(Products::basketEntries())->keyBy('sku');
        $stock = DB::table('shop_stock')->where('sample', $sample)->get()->keyBy('sku');
        $low = $stock->filter(fn ($s) => $s->quantity <= $s->threshold);
        $money = fn ($n) => '£'.number_format($n / 100, 2);
        $write = $user->role !== 'Analyst';
        $owner = $user->role === 'Owner';
        if ($page === 'team') {
            abort_unless(! $sample && $owner, 403);
            $team = DB::table('shop_staff')->get(['id', 'name', 'email', 'role', 'enabled']);
        }
        if ($page === 'orders' && $id) {
            $order = (clone $orders)->find($id);
            abort_unless($order, 404);
            $lines = DB::table('shop_lines')->where('order_id', $id)->get();
            $history = $events->where('subject', 'Order '.$order->id)->get();
            $next = Ledger::NEXT[$order->status];
        } elseif (in_array($page, ['orders', 'returns', 'customers'])) {
            if ($page === 'returns') {
                $orders->whereIn('status', ['Returned', 'Return requested']);
            }
            if ($id) {
                $customer = (clone $orders)->find($id);
                abort_unless($customer, 404);
                $orders->where('email', $customer->email);
                $history = $events->where('subject', 'Customer '.sha1($customer->email))->get();
            }
            if ($id) {
                $q = '';
                $filter = null;
            }
            if ($q !== '') {
                $orders->where(fn ($b) => $b->where('number', 'like', "%$q%")->orWhere('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('tracking', 'like', "%$q%"));
            }
            if ($filter === 'Open') {
                $orders->whereIn('status', $pending);
            } elseif ($filter === 'Club') {
                $orders->where('club', true);
            } elseif ($filter) {
                $orders->where('status', $filter);
            }
            if($page==='orders' && $r->filled('period')){
                $r->validate(['period'=>'in:1,7,30,90']);
                $orders->where('placed_at','>=',today()->subDays($r->integer('period')-1));
            }
            $summary = (clone $orders)->selectRaw("email,max(id) as ref,max(name) as customer,count(*) as purchases,sum(case when status='Cancelled' then 0 else total-credited end) as spent,max(placed_at) as recent")->groupBy('email');
            if ($id) {
                $stats = $summary->first();
            }
            $listing = $page === 'customers' && ! $id ? $summary->orderByDesc($sort)->orderBy('email') : $orders->orderBy($sort==='total'?'total':'placed_at',$sort==='old'?'asc':'desc')->orderByDesc('id');
            if ($r->has('csv')) {
                return $this->csv($listing->cursor(), $page === 'customers' && ! $id ? ['customer', 'email', 'purchases', 'spent', 'recent'] : ['number', 'placed_at', 'name', 'email', 'channel', 'status', 'total', 'credited']);
            }
            $rows = $listing->paginate(20)->withQueryString();
        } elseif (in_array($page, ['products', 'inventory'])) {
            if ($id) {
                $product = $products->get($id);
                abort_unless($product, 404);
                $history = $events->where('subject', $id)->limit(50)->get();
            }
            $matches = $products->filter(fn ($p) => str_contains(strtolower(implode(' ', [$p['sku'], $p['name'], $p['variant']])), strtolower($q)) && match ($filter) {
                'Low' => $low->has($p['sku']),'Untracked' => ! $stock->has($p['sku']),'Tracked' => $stock->has($p['sku']),default => true
            });
            if($sort!=='catalogue') $matches=$matches->sortBy(fn($p)=>$sort==='stock'?($stock->get($p['sku'])->quantity??PHP_INT_MAX):($sort==='name'?strtolower($p['name']):$p['price']));
            if ($r->has('csv')) {
                return $this->csv($matches->map(fn ($p) => (object) ($p + ['quantity' => $stock->get($p['sku'])->quantity ?? 'Untracked'])), ['sku', 'name', 'variant', 'price', 'quantity']);
            }
            $num = max(1, $r->integer('page', 1));
            $rows = (new LengthAwarePaginator($matches->forPage($num, 20), $matches->count(), 20, $num, ['path' => $r->url()]))->withQueryString();
        } elseif (in_array($page, ['home', 'analytics'])) {
            $start = today()->subDays($days - 1);
            $sales = (clone $orders)->where('placed_at', '>=', $start)->where('status', '!=', 'Cancelled');
            $daily = (clone $sales)->selectRaw('date(placed_at) as day,sum(total-credited) as revenue,count(*) as orders_count,sum(credited) as credits,sum(delivery) as shipping')->groupByRaw('date(placed_at)')->get()->keyBy('day');
            $series = collect(range(0, $days - 1))->mapWithKeys(fn ($i) => [$start->copy()->addDays($i)->toDateString() => 0])->replace($daily->pluck('revenue', 'day'));
            if ($page === 'analytics') {
                $buyers = (clone $sales)->selectRaw('email,count(*) as visits')->groupBy('email');
                $segments = DB::query()->fromSub($buyers, 'buyers')->selectRaw('count(*) as buyers_count,sum(case when visits>1 then 1 else 0 end) as repeat_count')->first();
                $clubOrders = (clone $sales)->where('club', true)->count();
                $promos = (clone $sales)->whereNotNull('code')->selectRaw('code,count(*) as uses_count,sum(total-credited) as net_value')->groupBy('code')->orderByDesc('uses_count')->get();
            }
            $channels = (clone $sales)->selectRaw('channel,sum(total-credited) as revenue,count(*) as volume')->groupBy('channel')->orderByDesc('revenue')->get();
            $best = DB::table('shop_lines')->whereIn('order_id', $sales->select('id'))->selectRaw('sku,max(name) as title,sum(qty) as units,sum(amount) as gross')->groupBy('sku')->orderByDesc('units')->take(8)->get();
            $rows = $orders->latest('placed_at')->limit(6)->get();
            if ($r->has('csv')) {
                return $this->csv($daily, ['day', 'revenue', 'orders_count', 'credits', 'shipping']);
            }
        } elseif ($page === 'activity') {
            $rows = $events->paginate(30);
        } elseif ($page === 'discounts') {
            $codes = $offers->latest('id')->get();
        }

        return response()->view('commerce.main', get_defined_vars())->header('Cache-Control', 'private, no-store');
    }

    private function csv($rows, $keys)
    {
        return response()->streamDownload(function () use ($rows, $keys) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $keys, ',', '"', '');
            foreach ($rows as $row) {
                $values = [];
                foreach ($keys as $key) {
                    $value = (string) $row->$key;
                    if (in_array($key, ['spent', 'total', 'credited', 'revenue', 'shipping', 'credits'])) {
                        $value = number_format($value / 100, 2, '.', '');
                    }
                    $values[] = preg_match('/^[\s]*[=+@-]/', $value) ? "'".$value : $value;
                }
                fputcsv($file, $values, ',', '"', '');
            }
            fclose($file);
        }, 'yougarden-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv', 'Cache-Control' => 'no-store']);
    }

    public function save(Request $r, string $space, string $action)
    {
        $sample = $space === 'demo';
        $user = $this->staff($sample);
        abort_unless($user && $user->role !== 'Analyst', 403);
        if (! in_array($action, ['status', 'note', 'customer', 'stock','bulk'])) {
            abort_unless($user->role === 'Owner', 403);
        }
        $r->validate(['id' => 'sometimes|required|integer', 'reason' => 'nullable|string|max:800']);
        DB::transaction(function () use ($sample, $user, $r, $action) {
            $log = fn ($key, $message) => Ledger::log($sample, $user->name, $key, $message);
            if($action==='bulk'){
                $data=$r->validate(['ids'=>'required|array|min:1|max:20','ids.*'=>'integer|distinct','target'=>'required|in:Packing,On hold,Unfulfilled']);
                $batch=DB::table('shop_orders')->where('sample',$sample)->whereIn('id',$data['ids'])->orderBy('id')->lockForUpdate()->get();
                abort_unless($batch->count()===count($data['ids']),404);
                foreach($batch as $order){
                    if(!in_array($data['target'],Ledger::NEXT[$order->status],true))
                        throw ValidationException::withMessages(['target'=>'No changes made. Check the current status of '.$order->number.'.']);
                    DB::table('shop_orders')->where('id',$order->id)->update(['status'=>$data['target']]);
                    $log('Order '.$order->id,$order->status.' → '.$data['target'].' · Bulk update');
                }
                return;
            }
            if (in_array($action, ['status', 'credit', 'note', 'customer'])) {
                $o = DB::table('shop_orders')->where('sample', $sample)->lockForUpdate()->find($r->integer('id'));
                abort_unless($o, 404);
                $subject = 'Order '.$o->id;
                $update = DB::table('shop_orders')->where('id', $o->id);
                if ($action === 'status') {
                    $r->validate(['status' => ['required', Rule::in(Ledger::NEXT[$o->status])], 'from' => ['required', Rule::in([$o->status])], 'carrier' => 'required_if:status,Dispatched|nullable|string|max:100', 'tracking' => 'required_if:status,Dispatched|nullable|string|max:120']);
                    $change = ['status' => $r->status];
                    if ($r->status === 'Dispatched') {
                        $change += $r->only('tracking', 'carrier');
                    }
                    if ($r->status === 'Cancelled' || ($r->status === 'Returned' && $r->boolean('restock'))) {
                        Ledger::adjustOrder($o, 1);
                    }
                    $update->update($change);
                    $log($subject, $o->status.' → '.$r->status.' '.$r->reason);
                } else {
                    $r->validate(['reason' => 'required|string|max:800']);
                    if ($action === 'credit') {
                        $r->validate(['amount' => 'required|numeric|decimal:0,2|min:0.01|max:'.(($o->total - $o->credited) / 100)]);
                        $update->increment('credited', (int) round($r->amount * 100));
                        $log($subject, 'External refund recorded £'.$r->amount.' · '.$r->reason);
                    } else {
                        $log($action === 'customer' ? 'Customer '.sha1($o->email) : $subject, $r->reason);
                    }
                }
            } elseif ($action === 'stock') {
                $r->validate(['sku' => 'required|string', 'delta' => 'required|integer|between:-100000,100000', 'threshold' => 'required|integer|between:0,100000', 'reason' => 'required|string|max:255']);
                abort_unless(collect(Products::basketEntries())->keyBy('sku')->has($r->sku), 404);
                $key = ['sample' => $sample, 'sku' => $r->sku];
                $old = DB::table('shop_stock')->where($key)->lockForUpdate()->first();
                $qty = ($old->quantity ?? 0) + $r->delta;
                if ($qty < 0) {
                    throw ValidationException::withMessages(['delta' => 'Adjustment would leave negative stock.']);
                }
                DB::table('shop_stock')->updateOrInsert($key, ['quantity' => $qty, 'threshold' => $r->threshold]);
                $log($r->sku, sprintf('%+d units · %d on hand · alert at %d · %s', $r->delta, $qty, $r->threshold, $r->reason));
            } elseif ($action === 'offer') {
                $r->merge(['code' => strtoupper($r->string('code')->trim())]);
                $data = $r->validate(['code' => ['required', 'regex:/^[A-Z0-9_-]{3,32}$/', 'not_in:TEST,EM0000,VOUCHER', Rule::unique('shop_offers')->where('sample', $sample)], 'kind' => 'required|in:Percent,Fixed', 'amount' => $r->kind === 'Percent' ? 'required|integer|between:1,100' : 'required|numeric|decimal:0,2|between:0.01,10000', 'starts' => 'required|date_format:Y-m-d', 'ends' => 'required|date_format:Y-m-d|after_or_equal:starts']);
                if ($r->kind === 'Fixed') {
                    $data['amount'] = round($r->amount * 100);
                }
                DB::table('shop_offers')->insert($data + ['sample' => $sample]);
                $log($r->code, 'Discount created');
            } elseif ($action === 'toggle') {
                $offer = DB::table('shop_offers')->where('sample', $sample)->lockForUpdate()->find($r->integer('id'));
                abort_unless($offer, 404);
                DB::table('shop_offers')->where('id', $offer->id)->update(['enabled' => ! $offer->enabled]);
                $log($offer->code, $offer->enabled ? 'Discount paused' : 'Discount resumed');
            } elseif ($action === 'staff' && ! $sample) {
                $data = $r->validate(['name' => 'required|string|max:100', 'email' => 'required|email|max:180|lowercase|unique:shop_staff', 'role' => 'required|in:Analyst,Fulfilment', 'password' => 'required|string|min:12|max:72']);
                $data['password'] = Hash::make($data['password']);
                DB::table('shop_staff')->insert($data);
                $log('Team', 'Added '.$r->name.' · '.$r->role);
            } elseif ($action === 'access' && ! $sample) {
                $staff = DB::table('shop_staff')->where('role', '!=', 'Owner')->lockForUpdate()->find($r->integer('id'));
                abort_unless($staff, 404);
                DB::table('shop_staff')->where('id', $staff->id)->update(['enabled' => ! $staff->enabled]);
                $log('Team', ($staff->enabled ? 'Disabled ' : 'Enabled ').$staff->name);
            } else {
                abort(404);
            }
        });

        return back()->with('saved', 'Changes saved');
    }
}
