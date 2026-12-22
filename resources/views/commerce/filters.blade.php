@php
$views=match($page){
'customers'=>['Club'],'returns'=>['Return requested','Returned'],'products','inventory'=>['Tracked','Low','Untracked'],default=>['Open','Unfulfilled','Packing','On hold','Dispatched','Delivered','Cancelled','Return requested','Returned']};
@endphp
<nav class="views" aria-label="Quick filters">
@foreach(['',...$views] as $viewName)
<a @if(($filter??'')===$viewName) aria-current="page" @endif href="{{request()->fullUrlWithQuery(['page'=>null,'filter'=>$viewName?:null])}}">{{$viewName==='Low'?'Low stock':($viewName?:'All')}}</a>
@endforeach
</nav>
<form class="row tools">
<input type="hidden" name="filter" value="{{$filter}}">
<input type="search" name="q" value="{{$q}}" placeholder="{{isset($matches)?'Search by SKU or product':'Search by name, order or email'}}" aria-label="Search list">
@if($page==='orders')
<select name="period" aria-label="Order date" onchange="this.form.submit()"><option value="">All dates</option>
@foreach([1,7,30,90] as $n)<option value="{{$n}}" @selected(request('period')==$n)>{{$n===1?'Today':"Last $n days"}}</option>@endforeach</select>
@endif
<select name="sort" aria-label="Sort by" onchange="this.form.submit()">@foreach($sorts as $value=>$title)<option value="{{$value}}" @selected($sort===$value)>{{$title}}</option>@endforeach</select>
<button>Search</button>@if($q||$filter||request('period')||$sort!==array_key_first($sorts))<a href="{{$base}}/{{$page}}">Clear</a>@endif
</form>
@if($bulk)
<form hidden id="bulk" class="row tools" method="post" action="{{$base}}/bulk">@csrf
<strong id="selection"></strong>
<button name="target" value="Packing">Start packing</button>
<button name="target" value="On hold">Put on hold</button>
<button name="target" value="Unfulfilled">Release hold</button>
<button type="button" id="clear">Deselect</button>
</form>
@endif
