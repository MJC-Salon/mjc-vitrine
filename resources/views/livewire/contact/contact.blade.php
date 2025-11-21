<section class="container">
    <div class="title-section">
        <h1 class="title">MJC Salon-de-Provence - Nous Contacter :</h1>
    </div>

    <div class="contact">
        @foreach ($informations as $info)
            <div class="card">
                <div class="card-header">
                    <h3>{{$info->label}}</h3>
                </div>

                <div class="card-body">
                    <p>{{$info->address}} - {{$info->cp}} {{$info->city}}</p>
                    <p><span>Tel : </span>
                        <a href="{{ 'tel:+33' . str_replace('.', '', Str::substr($info->tel, 1)) }}">
                            {{$info->tel}}
                        </a>
                    </p>
                    <p><span>Email : </span><a href="{{ 'mailto:' . $info->email }}">{{$info->email}}</a></p>
                    <p><span>Horaires d'ouverture : </span>{{$info->hours}}</p>
                </div>
                
                
            </div>
        @endforeach
    </div>

    <div class="title-section">
        <h3 class="title">
            Formulaire de contact :
        </h3>
    </div>

    <form wire:submit="store">
        <div class="group">
            <div class="form-group">
            <label for="name">Nom* :</label>
            <input wire:model="name" type="text" placeholder="Jean Dupont">
                @error('name')
                    <span class="erreur">{{$message}}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email de contact* :</label>
                <input wire:model="email" type="email" placeholder="jeandupont@gmail.com" >
                @error('email')
                    <span class="erreur">{{$message}}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="message">Votre message* :</label>
            <textarea rows="6" wire:model="message" placeholder="..."></textarea>
            @error('message')
                <span class="erreur">{{$message}}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
        <p class="notification">{{$notification}}</p>
    </form>
</section>
