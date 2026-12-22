@forelse($history as $event)<div class="line"><b>{{$event->actor}}</b> · {{$event->description}}<small>{{$event->subject}} · {{$event->created_at}}</small></div>@empty No activity yet. @endforelse
