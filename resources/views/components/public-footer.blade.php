<footer class="public-footer">
    <div class="footer-container">
        <div class="footer-logo">
            <img src="{{ asset('img/mjc-light-logo.png') }}" alt="Logo MJC">
            <p>Depuis toujours, la MJC de Salon-de-Provence accompagne les envies, les talents et les générations</p>
        </div>

        <div class="footer-content">
            <div class="column1 column">
                <h3>Votre MJC</h3>
                <p>Association loi 1901 d’éducation populaire, la MJC de Salon-de-Provence accueille chaque année plus de 2 000 adhérents et plus de 80 activités différentes.</p>
                <ul>
                    <li><a href="#">Qui sommes-nous ?</a></li>
                    <li><a href="#">Conseil d'administration</a></li>
                    <li><a href="#">Historique</a></li>
                </ul>
            </div>

            <div class="column2 column">
                @foreach ($informations as $info)
                    <h3>{{$info->label}}</h3>
                    <div class="mb-4">
                        <p>{{$info->address}} - {{$info->cp}} {{$info->city}}</p>
                        <p><span>Tel : </span>
                            <a href="{{ 'tel:+33' . str_replace('.', '', Str::substr($info->tel, 1)) }}">
                                {{$info->tel}}
                            </a>
                        </p>
                        <p><span>Email : </span><a href="{{ 'mailto:' . $info->email }}">{{$info->email}}</a></p>
                        <p><span>Horaires d'ouverture : </span>{{$info->hours}}</p>
                    </div>
                @endforeach
            </div>

            <div class="column3 column">
                <h3>Ressources & liens</h3>
                <ul>
                    <li><a href="#">Nos activités</a></li>
                    <li><a href="#">Stages / Actualités</a></li>
                </ul>

                <h3 class="">Réseaux sociaux</h3>
                <ul>
                    <li><a href="https://www.facebook.com/MJCSalon/">Facebook</a></li>
                    <li><a href="https://www.instagram.com/mjcsalon/">Instagram</a></li>
                    <li><a href="https://g.page/r/CZA_ksXSgB4aEBM/review">Un avis sur google ?</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>