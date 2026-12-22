@if($page==='activity')
<section class="panel">@include('commerce.events',['history'=>$rows]) @include('commerce.pager')</section>
@elseif($page==='team')
<div class="grid"><section class="panel"><h3>Store staff</h3>
@foreach($team as $member)<div class="between line"><div>{{$member->name}} · {{$member->role}}<small>{{$member->email}}</small></div>@if($member->role!=='Owner')<form method="post" action="{{$base}}/access">@csrf<button name="id" value="{{$member->id}}">{{$member->enabled?'Disable':'Enable'}}</button></form>@endif</div>@endforeach</section>
<form class="panel stack" method="post" action="{{$base}}/staff">@csrf<h3>Add staff member</h3>
<label>Name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" autocomplete="new-password" name="password" required minlength="12"></label><label>Role<select name="role"><option>Analyst</option><option>Fulfilment</option></select></label><small>Analysts can view and export. Fulfilment can also update orders, notes and stock.</small><button class="primary">Create account</button></form></div>
@else
<div class="grid"><section class="panel stack"><h3>Discount codes</h3>
@forelse($codes as $code)<div class="between line"><div><b>{{$code->code}}</b> · {{$code->kind==='Percent'?$code->amount.'%':$money($code->amount)}} off
<small>{{$code->starts}} – {{$code->ends}} · {{!$code->enabled?'Paused':($code->starts>today()->toDateString()?'Scheduled':($code->ends<today()->toDateString()?'Expired':'Active'))}}</small></div>
@if($owner)<form method="post" action="{{$base}}/toggle">@csrf<button name="id" value="{{$code->id}}">{{$code->enabled?'Pause':'Resume'}}</button></form>@endif</div>@empty No codes created yet. @endforelse</section>
@if($owner)<form class="panel stack" action="{{$base}}/offer" method="post">@csrf<h3>Create discount</h3>
@if($sample)<small>Sample codes stay in this workspace.</small>@endif
<label>Code<input name="code" placeholder="SPRING15" required></label><label>Type<select name="kind"><option value="Percent">Percentage (%)</option><option value="Fixed">Fixed amount (£)</option></select></label><label>Value<input name="amount" type="number" step=".01" required></label>
<label>Starts<input name="starts" type="date" value="{{today()->toDateString()}}" required></label><label>Ends (inclusive)<input name="ends" type="date" value="{{today()->addMonth()->toDateString()}}" required></label><button class="primary">Create discount</button></form>@endif</div>
@endif
