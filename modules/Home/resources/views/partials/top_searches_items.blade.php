@foreach ($recent as $publication)
    @include('components.publications.feed-card', ['publication' => $publication])
@endforeach
