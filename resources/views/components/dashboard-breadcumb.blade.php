<nav aria-label="breadcrumb" role="navigation">
    <ol class="breadcrumb">
        @foreach(json_decode($navItems, true) as $name => $route)
            @if($name != 'active')
                <li class="breadcrumb-item"><a href="{{route($route)}}">{{$name}}</a></li>
            @else
                <li class="breadcrumb-item active" aria-current="page">{{$route}}</li>
            @endif
        @endforeach
    </ol>
</nav>