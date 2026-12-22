<div class="scroll"><table>
@php
$headers = isset($matches)
    ? ['Product', 'SKU', 'Price', 'On hand', 'Alert at']
    : ($page === 'customers' && ! $id
        ? ['Customer', 'Email', 'Orders', 'Spent', 'Latest order']
        : ['Order', 'Date', 'Customer', 'Total', 'Fulfilment', 'Channel']);
@endphp
<thead><tr>
@if($bulk??false)<th class="check"><input type="checkbox" aria-label="Select eligible orders" id="all"></th>@endif
@foreach($headers as $h)
<th>{{$h}}</th>
@endforeach
</tr></thead><tbody>
@forelse($rows as $row)
<tr>
@if($bulk??false)<td class="check"><input form="bulk" type="checkbox" name="ids[]" value="{{$row->id}}" aria-label="Select {{$row->number}}" data-state="{{$row->status}}" @disabled(!in_array($row->status,$pending))></td>@endif
@if(isset($matches))
@php($s=$stock->get($row['sku']))
<td><a class="row" href="{{$base}}/products/{{$row['sku']}}"><img alt="" src="{{$row['image']}}" loading="lazy"><div>{{$row['name']}}<small>{{$row['variant']}}</small></div></a></td><td>{{$row['sku']}}</td><td>{{$money(round($row['price']*100))}}</td><td><span @class(['pill','amber'=>$s&&$s->quantity<=$s->threshold,'green'=>$s&&$s->quantity>$s->threshold])>{{$s->quantity??'Untracked'}}</span></td><td>{{$s->threshold??'—'}}</td>
@elseif($page==='customers'&&!$id)
<td><a href="{{$base}}/customers/{{$row->ref}}">{{$row->customer}}</a></td><td>{{$row->email}}</td><td>{{$row->purchases}}</td><td>{{$money($row->spent)}}</td><td>{{$row->recent}}</td>
@else
<td><a href="{{$base}}/orders/{{$row->id}}">#{{$row->number}}</a></td><td>{{date('j M, H:i',strtotime($row->placed_at))}}</td><td><a href="{{$base}}/customers/{{$row->id}}">{{$row->name}}</a></td><td>{{$money($row->total)}}</td><td><span @class(['pill','amber'=>in_array($row->status,$pending)||$row->status==='Return requested','green'=>$row->status==='Delivered','blue'=>$row->status==='Dispatched'])>{{$row->status}}</span></td><td>{{$row->channel}}</td>
@endif</tr>
@empty<tr><td colspan="6">No records found.</td></tr>@endforelse</tbody></table></div>
@if(!isset($series)) @include('commerce.pager') @endif
