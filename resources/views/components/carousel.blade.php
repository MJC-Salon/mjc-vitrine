<div class="mjc-carousel" aria-label="Catégories d’activités">
    <div class="mjc-carousel__track" tabindex="0" role="list">
        @forelse ($categories as $category)
            <article class="mjc-carousel__card" role="listitem" style="background-color: {{ $category->color }}">
                <div class="mjc-carousel__card-header">
                    <img
                        src="{{ asset("storage/" . $category->img) }}"
                        alt="Illustration de la catégorie {{ $category->title ?? 'activités' }}">
                </div>
                <div class="mjc-carousel__card-body">
                    <h3>{{ $category->title ?? 'Titre de catégorie' }}</h3>
                    
                        <p>
                        {{ \Illuminate\Support\Str::limit($category->short_content ?? 'Quelques mots pour présenter la catégorie et donner envie aux visiteurs de découvrir nos activités.', 120) }}
                        </p>
                        <a href="{{ $category->link ?? '#' }}"
                            class="btn btn-{{ $category->slug }}"
                            aria-label="En savoir plus sur {{ $category->title ?? 'la catégorie' }}">
                            En savoir plus
                        </a>
                    
                </div>
            </article>
        @empty
            <p class="mjc-carousel__empty">
                Aucune catégorie disponible pour le moment.
            </p>
        @endforelse

        <article class="mjc-carousel__card" role="listitem" style="background-color: #00006e">
                <div class="mjc-carousel__card-header">
                    <img
                        src="{{ asset("img/mjc-light-logo.png") }}"
                        alt="Logo MJC">
                </div>
                <div class="mjc-carousel__card-body">
                    <h3>MJC Salon-de-Provence</h3>
                    
                        <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Error iusto doloremque quaerat, vel dolore fuga explicabo !
                        </p>
                        <a href="{{ route('administration') }}"
                            class="btn btn-primary"
                            aria-label="Historique"
                            wire:navigate>
                            Qui sommes-nous ?
                        </a>
                    
                </div>
            </article>

    </div>
</div>
