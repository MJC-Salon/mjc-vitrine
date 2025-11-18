<div class="public-hero">
    <div class="illustration">
        <div class="hero-title">
            <h1>MJC Salon-de-Provence</h1>
            {{-- <q>Couveuse d'Envie et de Talents depuis 1962.</q> --}}
            <q>{{ $contents->where('title', '=', 'Citation Bannière')->first()->content }}</q>
        </div>

        <div class="hero-ctas">
            <a href="#" class="btn btn-light">Activités</a>
            <a href="#" class="btn btn-secondary">Stages & Événements</a>
        </div>
    </div>
</div>