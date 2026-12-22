@php
$net=$series->sum();
$count=$daily->sum('orders_count');
$peak=max(1,$series->max());
$points=$series->values()->map(fn($v,$i)=>round(900*$i/($days-1),2).','.round(180-170*$v/$peak,2))->implode(' ');
@endphp
<section class="panel">
<div class="metrics">@foreach(['Net order value'=>$money($net),'Orders'=>number_format($count),'Average order value'=>$money($count?$net/$count:0),'Recorded refunds'=>$money($daily->sum('credits'))] as $title=>$value)
<div><strong>{{$title}}</strong><h2>{{$value}}</h2></div>@endforeach</div>
<div class="between"><strong>Net order value over time</strong><small>Peak {{$money($peak===1?0:$peak)}}</small></div>
<svg class="chart" viewBox="0 0 900 185" preserveAspectRatio="none" role="img" aria-label="Daily net order value">
<defs><linearGradient id="fade" x2="0" y2="1"><stop stop-color="#36b4ff" stop-opacity=".28"/><stop offset="100%" stop-color="#36b4ff" stop-opacity=".02"/></linearGradient></defs>
@foreach([10,52,95,138,180] as $y)<path d="M0 {{$y}}H900" stroke="#e5e5e5" stroke-dasharray="4 4"/>@endforeach
<polygon points="0,180 {{$points}} 900,180" fill="url(#fade)"/><polyline points="{{$points}}" fill="none" stroke="#0798ed" stroke-width="2.5" stroke-linejoin="round"/>
@foreach($series as $date=>$value)<rect x="{{900*($loop->index-.5)/($days-1)}}" width="{{900/($days-1)}}" height="185" fill="transparent"><title>{{$date}} · {{$money($value)}}</title></rect>@endforeach
</svg><div class="between">@foreach(range(0,3) as $tick)<small>{{$start->copy()->addDays(round(($days-1)*$tick/3))->format('j M')}}</small>@endforeach</div>
<small>Includes delivery, less recorded refunds. Excludes cancelled orders.</small></section>
@if(isset($segments))
<div class="grid"><section class="panel stack"><h3>Customer mix</h3>
<div class="between">Unique customer emails<b>{{$segments->buyers_count}}</b></div>
<div class="between">Ordered more than once this period<b>{{$segments->repeat_count??0}} · {{round(($segments->repeat_count??0)*100/max(1,$segments->buyers_count),1)}}%</b></div>
<div class="between">Club orders<b>{{$clubOrders}} · {{round($clubOrders*100/max(1,$count),1)}}%</b></div></section>
<section class="panel stack"><h3>Offer code performance</h3>@forelse($promos as $promo)<div class="between">{{$promo->code}} · {{$promo->uses_count}} orders<b>{{$money($promo->net_value)}}</b></div>@empty No offer codes used this period. @endforelse</section></div>
@else
<div class="shortcuts">
@foreach(['orders?filter=Open'=>[$open,'Orders to process'],'returns?filter=Return+requested'=>[$returns,'Returns to review'],'inventory?filter=Low'=>[$low->count(),'Low stock items']] as $link=>[$number,$text])
<a href="{{$base}}/{{$link}}" class="panel row"><b>{{$number}}</b>{{$text}}<span>›</span></a>@endforeach</div>
@endif
<div class="grid">
<section class="panel"><div class="between"><h3>Top products by units ordered</h3><a href="{{$base}}/products">Products →</a></div>
@forelse($best as $item)<div class="between line"><div class="row">@if($p=$products->get($item->sku))<img alt="" src="{{$p['image']}}"><a href="{{$base}}/products/{{$item->sku}}">{{$item->title}}</a>@else {{$item->title}} @endif</div><b>×{{$item->units}}</b></div>@empty No products ordered yet. @endforelse</section>
<div class="stack"><section class="panel stack"><h3>Sales by channel</h3>
@forelse($channels as $c)<div><div class="between">{{$c->channel}}<b>{{$money($c->revenue)}}</b></div><progress max="{{max(1,$net)}}" value="{{$c->revenue}}"></progress><small>{{$c->volume}} orders</small></div>@empty No sales yet. @endforelse</section>
<section class="panel stack"><h3>Delivery income</h3><h2>{{$money($daily->sum('shipping'))}}</h2><small>Before refunds</small></section></div></div>
<section class="panel flush"><div class="between tools"><h3>Latest orders</h3><a href="{{$base}}/orders">View all →</a></div>@include('commerce.table')</section>
