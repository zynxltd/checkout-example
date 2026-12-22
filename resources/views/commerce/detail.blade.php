<a class="back" href="{{$base}}/{{$page}}">‹ All {{strtolower($pages[$page])}}</a>
<div class="grid"><div class="stack">
@if(isset($order))
<section class="panel stack"><div class="between"><h3>Order items</h3><span class="pill">{{$order->status}}</span></div>
@foreach($lines as $line)<div class="between line"><div class="row">@if($p=$products->get($line->sku))<img src="{{$p['image']}}" alt="">@endif<div>{{$line->name}}<small>{{$line->sku}}</small></div></div><b>×{{$line->qty}}</b><span class="private">{{$money($line->amount)}}</span></div>@endforeach
<div class="private stack">@foreach(['Subtotal'=>$order->subtotal,'Discount '.$order->code=>-$order->discount,'Delivery'=>$order->delivery,'Total'=>$order->total,'Recorded refunds'=>$order->credited] as $k=>$v)<div class="between">{{$k}}<b>{{$money($v)}}</b></div>@endforeach</div></section>
@if($write&&$next)
<form class="panel stack" action="{{$base}}/status" method="post">@csrf<h3>Fulfilment</h3>
<input type="hidden" name="id" value="{{$id}}"><input type="hidden" name="from" value="{{$order->status}}">
<label>Update status<select name="status" required onchange="document.querySelectorAll('[data-status]').forEach(el=>el.hidden=el.dataset.status!==this.value)"><option value="">Choose next step</option>@foreach($next as $n)<option>{{$n}}</option>@endforeach</select></label>
<div data-status="Dispatched" hidden><label>Carrier<input name="carrier"></label><label>Tracking reference<input name="tracking"></label></div>
<div data-status="Returned" hidden><label><input type="checkbox" name="restock" value="1"> Return items to stock</label></div>
<div data-status="Cancelled" hidden>Cancellation restores debited stock. Process payment refunds separately.</div>
<label>Internal note<input name="reason"></label><button class="primary">Update order</button></form>@endif
@elseif(isset($customer))
<section class="panel stack"><h3>{{$customer->email}}</h3><div class="between">{{$stats->purchases}} orders <b>{{$money($stats->spent)}} spent</b></div></section>
<section class="panel flush">@include('commerce.table')</section>
@else
<section class="panel stack"><img class="hero" src="{{$product['image']}}" alt=""><strong>{{$product['variant']}}</strong><div class="between">SKU {{$id}}<b>{{$money($product['price']*100)}}</b></div><a href="{{$product['url']}}">View on store ↗</a></section>
@endif
<section class="panel private"><h3>Timeline</h3>
@if($write&&!isset($product))<form class="stack" method="post" action="{{$base}}/{{isset($customer)?'customer':'note'}}">@csrf<input type="hidden" name="id" value="{{$id}}"><textarea name="reason" required placeholder="Add an internal note" aria-label="Internal note"></textarea><button>Add note</button></form>@endif
@include('commerce.events')</section></div>
<div class="stack">
@if(isset($order))
<section class="panel stack"><h3>Ship to</h3><a href="{{$base}}/customers/{{$id}}">{{$order->name}}</a><span class="private">{{$order->email}}</span>{{$order->address}}<small>{{$order->placed_at}} · {{$order->channel}}</small>
@if($order->club)<b class="private">Club member</b>@endif
@if($order->tracking)<b>{{$order->carrier}} · {{$order->tracking}}</b>@endif</section>
@if($owner&&$order->total>$order->credited)<details class="panel"><summary>Record refund</summary><form method="post" class="stack" action="{{$base}}/credit">@csrf<input type="hidden" name="id" value="{{$id}}"><p>Record an external refund only. No payment will be issued.</p><label>Refund (£)<input name="amount" type="number" min=".01" step=".01" max="{{($order->total-$order->credited)/100}}" required></label><label>Reason and reference<input name="reason" required></label><button>Record refund</button></form></details>@endif
@elseif(isset($product))
@php($s=$stock->get($id))
<section class="panel stack"><h3>Inventory</h3><h2>{{$s->quantity??'Untracked'}}</h2>On hand
@if($write)<form method="post" action="{{$base}}/stock" class="stack">@csrf<input type="hidden" name="sku" value="{{$id}}"><label>{{$s?'Adjust by (+/−)':'Opening quantity'}}<input type="number" name="delta" required></label><label>Low stock alert<input type="number" name="threshold" min="0" value="{{$s->threshold??5}}" required></label><label>Reason<input name="reason" required></label><button class="primary">Save inventory</button></form>@endif</section>
@else<section class="panel stack"><h3>Contact</h3>{{$customer->name}}<small>{{$customer->email}}</small>{{$customer->address}}<small>Address from #{{$customer->number}}</small></section>@endif
</div></div>
