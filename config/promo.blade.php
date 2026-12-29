@push('styles')
<style>
.mp-promo { overflow: hidden; }
.mp-promo__id { padding: 1.5rem; color: #fff; background: linear-gradient(135deg, #4338ca, #7c3aed); }
.mp-promo__logo { display: grid; place-items: center; flex: none; width: 3rem; height: 3rem; border-radius: .6rem; font-size: 1.4rem; background: #fff; }
.mp-promo__name { font-size: 1.05rem; font-weight: 600; }
.mp-promo__job { font-size: .85rem; opacity: .85; }
.mp-promo__bio { margin: 1rem 0; }
.mp-promo__col { padding: 1.25rem 1rem; }
.mp-promo__col + .mp-promo__col { border-left: 1px solid var(--bs-border-color); }
.mp-promo__title { margin: 0 .5rem .5rem; font-size: .9rem; }
.mp-promo__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
.mp-promo__link { display: flex; align-items: center; gap: .65rem; padding: .5rem; border-radius: .4rem; color: var(--bs-body-color); text-decoration: none; }
.mp-promo__link:hover { color: var(--bs-body-color); text-decoration: none; background: var(--bs-tertiary-bg); }
.mp-promo__icon { display: grid; place-items: center; flex: none; width: 2.1rem; height: 2.1rem; border-radius: .4rem; color: #7c3aed; background: rgba(124, 58, 237, .13); }
[data-bs-theme="dark"] .mp-promo__icon { color: #b69cff; }
.mp-promo img.mp-promo__icon, .mp-promo__icon--modernpro { box-shadow: 0 0 0 1px var(--bs-border-color); }
.mp-promo .mp-promo__icon--staff { color: #fff; background: #4f3bd6; }
.mp-promo .mp-promo__icon--modernpro { color: #f7b500; background: #23242b; }
.mp-promo .mp-promo__icon--rainbow { color: #fff; background: linear-gradient(135deg, #ff4d6d, #b5179e 50%, #3a86ff); }
.mp-promo__text { flex: 1; min-width: 0; line-height: 1.3; }
.mp-promo__text strong, .mp-promo__text small { display: block; }
.mp-promo__text small { color: var(--bs-secondary-color); }
.mp-promo__like { flex: none; font-size: .8rem; font-weight: 600; color: var(--bs-danger); }
@media (max-width: 767.98px) {
    .mp-promo__col + .mp-promo__col { border-left: 0; border-top: 1px solid var(--bs-border-color); }
}
</style>
@endpush

{{-- Carte de visite Linedev : créateur, sites, ressources Azuriom (données : config/promo.php) --}}
<div class="card mp-promo mb-4">
    <div class="row g-0">
        <div class="col-xl-4 mp-promo__id">
            <div class="d-flex align-items-center gap-3">
                <img class="mp-promo__logo" src="{{ theme_asset('img/promo/linedev.webp') }}" alt="" width="48" height="48">
                <div>
                    <div class="mp-promo__name">Yoan Latchere — Latshow</div>
                    <div class="mp-promo__job">{{ trans('theme::theme.promo.job') }}</div>
                </div>
            </div>
            <p class="mp-promo__bio">{{ trans('theme::theme.promo.bio') }}</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="https://lank.li/discord-linedev" target="_blank" rel="noopener" class="btn btn-sm btn-light">
                    <i class="bi bi-discord"></i> {{ trans('theme::theme.promo.support') }}
                </a>
                <a href="https://www.tiktok.com/@linedev_" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-tiktok"></i> @linedev_
                </a>
                <a href="https://www.youtube.com/@linedevfr" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-youtube"></i> @linedevfr
                </a>
            </div>
        </div>

        <div class="col-md-5 col-xl-3 mp-promo__col">
            <h2 class="mp-promo__title">{{ trans('theme::theme.promo.my_sites') }}</h2>
            @foreach(modernpro_promo_sites() as $site)
                <a href="{{ $site['url'] }}" target="_blank" rel="noopener" class="mp-promo__link">
                    <img class="mp-promo__icon" src="{{ theme_asset('img/promo/'.$site['logo']) }}" alt="" width="34" height="34">
                    <span class="mp-promo__text">
                        <strong>{{ $site['name'] }}</strong>
                        <small>{{ trans('theme::theme.promo.descriptions.'.$site['key']) }}</small>
                    </span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </a>
            @endforeach
        </div>

        <div class="col-md-7 col-xl-5 mp-promo__col">
            <h2 class="mp-promo__title">{{ trans('theme::theme.promo.my_resources') }}</h2>
            <div class="mp-promo__grid">
                @foreach(modernpro_promo_resources() as $resource)
                    <a href="{{ $resource['url'] }}" target="_blank" rel="noopener" class="mp-promo__link">
                        @isset($resource['logo'])
                            <img class="mp-promo__icon" src="{{ theme_asset('img/promo/'.$resource['logo']) }}" alt="" width="34" height="34">
                        @else
                            <span class="mp-promo__icon mp-promo__icon--{{ $resource['key'] }}"><i class="bi {{ $resource['icon'] }}" aria-hidden="true"></i></span>
                        @endisset
                        <span class="mp-promo__text">
                            <strong>{{ $resource['name'] }}</strong>
                            <small>{{ trans('theme::theme.promo.descriptions.'.$resource['key']) }}</small>
                        </span>
                        <span class="mp-promo__like" title="{{ trans('theme::theme.promo.like') }}">
                            <i class="bi bi-heart-fill"></i> {{ $resource['likes'] ?? trans('theme::theme.promo.like') }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
