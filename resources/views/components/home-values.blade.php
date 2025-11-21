<section class="home-values-section">
    <div class="home-values">
    <div class="content">
        <h2 class="title title-section">{{$contents->find(2)->title}}</h2>
        {!! $contents->find(2)->content !!}
        <a class="btn btn-secondary" href="{{ route('history') }}" wire:navigate>Notre histoire</a>

    </div>

    <div class="illustration-values">
        <img src="{{ asset('img/dancers.jpg') }}" alt="2 jeunes danseurs lors d'un spectacle à la MJC" />
    </div>
</div>
</section>