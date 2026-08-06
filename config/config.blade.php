@extends('admin.layouts.admin')

@section('footer_description', 'Theme config')

@push('footer-scripts')
    <script>
        function addLinkListener(el) {
            el.addEventListener('click', function () {
                const element = el.parentNode.parentNode.parentNode.parentNode;

                element.parentNode.removeChild(element);
            });
        }

        document.querySelectorAll('.link-remove').forEach(function (el) {
            addLinkListener(el);
        });

        document.getElementById('addLinkButton').addEventListener('click', function () {
            let input = '<div class="row gx-2 mt-2"><div class="form-group col-md-6">';
            input += '<input type="text" class="form-control" name="footer_links[{index}][name]" placeholder="{{ trans('messages.fields.name') }}"></div>';
            input += '<div class="form-group col-md-6"><div class="input-group">';
            input += '<input type="url" class="form-control" name="footer_links[{index}][value]" placeholder="{{ trans('messages.fields.link') }}">';
            input += '<div class="input-group-append"><button class="btn btn-outline-danger link-remove" type="button">';
            input += '<i class="bi bi-trash-fill"></i></button></div></div></div></div>';

            const newElement = document.createElement('div');
            newElement.innerHTML = input;

            addLinkListener(newElement.querySelector('.link-remove'));

            document.getElementById('links').appendChild(newElement);
        });

        document.getElementById('configForm').addEventListener('submit', function () {
            let i = 0;

            document.getElementById('links').querySelectorAll('.row').forEach(function (el) {
                el.querySelectorAll('input').forEach(function (input) {
                    input.name = input.name.replace('{index}', i.toString());
                });

                i++;
            });
        });
    </script>
@endpush

@push('styles')
<style>
/* LINEDEV PROMO BLOCK v2 -------------------------------------------------- */
.ldp2-label{font-size:.62rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;display:flex;align-items:center;gap:.45rem;margin-bottom:.6rem;color:var(--bs-secondary-color,#6c757d);}
.ldp2-label::before{content:'';width:3px;height:11px;border-radius:2px;background:var(--ldp2-c,#4f8ef7);flex-shrink:0;}
.ldp2-accordion{border:1px solid var(--bs-border-color,#dee2e6);border-radius:.45rem;overflow:hidden;}
details.ldp2-item{border-bottom:1px solid var(--bs-border-color,#dee2e6);}
details.ldp2-item:last-child{border-bottom:none;}
details.ldp2-item>summary{display:flex;align-items:center;gap:.45rem;padding:.55rem .8rem;cursor:pointer;list-style:none;user-select:none;transition:background .12s;}
details.ldp2-item>summary::-webkit-details-marker{display:none;}
details.ldp2-item>summary:hover{background:rgba(0,0,0,.03);}
details.ldp2-item[open]>summary{background:rgba(0,0,0,.025);}
.ldp2-name{font-size:.83rem;font-weight:600;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
.ldp2-badge{font-size:.56rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;padding:.18em .5em;border-radius:20px;flex-shrink:0;}
.ldp2-badge-success{background:rgba(32,201,151,.1);color:#198754;}
.ldp2-badge-primary{background:rgba(79,142,247,.12);color:#0d6efd;}
.ldp2-badge-secondary{background:rgba(108,117,125,.1);color:#6c757d;}
.ldp2-pill{display:inline-flex;align-items:center;gap:.22rem;background:rgba(220,53,69,.07);border:1px solid rgba(220,53,69,.2);border-radius:20px;padding:.13rem .52rem;flex-shrink:0;}
.ldp2-pill-n{font-size:.83rem;font-weight:800;color:#dc3545;line-height:1;}
.ldp2-pill-ico{color:#dc3545;font-size:.62rem;}
.ldp2-btn{display:inline-flex;align-items:center;gap:.22rem;padding:.17rem .62rem;border-radius:20px;font-size:.71rem;font-weight:600;border:1.5px solid;text-decoration:none!important;transition:background .14s,color .14s;line-height:1.4;flex-shrink:0;white-space:nowrap;}
.ldp2-btn-like{color:#dc3545;border-color:rgba(220,53,69,.38);}
.ldp2-btn-like:hover{background:#dc3545;color:#fff!important;border-color:#dc3545;}
.ldp2-btn-visit{color:#0d6efd;border-color:rgba(13,110,253,.32);}
.ldp2-btn-visit:hover{background:#0d6efd;color:#fff!important;border-color:#0d6efd;}
.ldp2-chevron{font-size:.7rem;color:var(--bs-secondary-color,#6c757d);flex-shrink:0;line-height:1;}
.ldp2-chevron i{display:inline-block;transition:transform .18s;}
details.ldp2-item[open] .ldp2-chevron i{transform:rotate(180deg);}
.ldp2-body{padding:.5rem .8rem .65rem;font-size:.78rem;color:var(--bs-secondary-color,#6c757d);line-height:1.5;border-top:1px solid var(--bs-border-color,#dee2e6);}
.ldp2-creator{border:1px solid var(--bs-border-color,#dee2e6);border-radius:.45rem;padding:.8rem;margin-bottom:.75rem;display:flex;gap:.7rem;align-items:flex-start;}
.ldp2-creator-ico{width:36px;height:36px;border-radius:.35rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0;}
.ldp2-creator-name{font-size:.86rem;font-weight:700;margin:0 0 .12rem;}
.ldp2-creator-role{font-size:.73rem;color:var(--bs-secondary-color,#6c757d);margin:0 0 .45rem;line-height:1.35;}
.ldp2-tags{display:flex;flex-wrap:wrap;gap:.28rem;}
.ldp2-tag{font-size:.58rem;font-weight:600;padding:.16em .55em;border-radius:20px;background:rgba(99,102,241,.09);color:#6366f1;border:1px solid rgba(99,102,241,.2);}
.ldp2-favicon{width:15px;height:15px;border-radius:2px;object-fit:contain;flex-shrink:0;}
.ldp2-btn-discord{color:#5865F2;border-color:rgba(88,101,242,.35);}
.ldp2-btn-discord:hover{background:#5865F2;color:#fff!important;border-color:#5865F2;}
.ldp2-btn-tiktok{color:#010101;border-color:rgba(0,0,0,.25);}
.ldp2-btn-tiktok:hover{background:#010101;color:#fff!important;border-color:#010101;}
.ldp2-btn-youtube{color:#FF0000;border-color:rgba(255,0,0,.32);}
.ldp2-btn-youtube:hover{background:#FF0000;color:#fff!important;border-color:#FF0000;}
/* ------------------------------------------------------------------------- */
</style>
@endpush

@section('content')

    {{-- =====================================================================
         BLOC PROMO LINEDEV — Identique dans toutes les ressources
         Pour ajouter/retirer une ressource : modifier $promoAzuriom ou $promoExternal ci-dessous
         ===================================================================== --}}
    @php
        $promoAzuriom = [
            ['id' => 73,  'name' => 'Plugin Staff', 'type' => trans('theme::theme.promo.type.plugin'), 'type_color' => 'success', 'description' => trans('theme::theme.promo.staff')],
            ['id' => 30,  'name' => 'Modern Pro',   'type' => trans('theme::theme.promo.type.theme'),  'type_color' => 'primary', 'description' => trans('theme::theme.promo.modernpro')],
            ['id' => 71,  'name' => 'Rainbow',      'type' => trans('theme::theme.promo.type.theme'),  'type_color' => 'primary', 'description' => trans('theme::theme.promo.rainbow')],
            ['id' => 171, 'name' => 'ZodPress',     'type' => trans('theme::theme.promo.type.theme'),  'type_color' => 'primary', 'description' => trans('theme::theme.promo.zodpress')],
        ];
        $promoExternal = [
            ['name' => 'LineDev',      'url' => 'https://lank.li/linedev',        'type' => trans('theme::theme.promo.type.site'), 'type_color' => 'secondary', 'description' => trans('theme::theme.promo.linedev')],
            ['name' => 'ServeurListe', 'url' => 'https://lank.li/serveurliste-1', 'type' => trans('theme::theme.promo.type.site'), 'type_color' => 'secondary', 'description' => trans('theme::theme.promo.serveurliste')],
            ['name' => 'Lank',         'url' => 'https://lank.li/lank-li',        'type' => trans('theme::theme.promo.type.site'), 'type_color' => 'secondary', 'description' => trans('theme::theme.promo.lank')],
        ];
        $promoResources = array_map(function ($res) {
            $res['likes']    = null;
            $res['url']      = 'https://market.azuriom.com/resources/' . $res['id'];
            $res['like_url'] = 'https://market.azuriom.com/resources/' . $res['id'] . '#if-you-like-the-theme-you-can-like-it';
            try {
                $resp = \Illuminate\Support\Facades\Http::timeout(2)
                    ->get('https://market.azuriom.com/api/resources/' . $res['id']);
                if ($resp->successful()) {
                    $res['likes'] = $resp->json('likes');
                }
            } catch (\Throwable $e) {
                // Timeout ou réseau — likes = null, la page ne plante pas
            }
            return $res;
        }, $promoAzuriom);
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="ldp2-creator">
                <div class="ldp2-creator-ico"><i class="bi bi-code-slash"></i></div>
                <div>
                    <p class="ldp2-creator-name">Yoan Latchere — Latshow</p>
                    <p class="ldp2-creator-role">{{ trans('theme::theme.promo.creator_role') }}</p>
                    <div class="ldp2-tags">
                        <span class="ldp2-tag">Vitrine</span>
                        <span class="ldp2-tag">E-Commerce</span>
                        <span class="ldp2-tag">Application Web</span>
                        <span class="ldp2-tag">{{ trans('theme::theme.promo.tag_themes') }}</span>
                        <span class="ldp2-tag">Plugins</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="https://lank.li/discord-linedev" target="_blank" rel="noopener"
                           class="ldp2-btn ldp2-btn-discord">
                            <i class="bi bi-discord"></i> {{ trans('theme::theme.promo.support') }}
                        </a>
                        <a href="https://www.tiktok.com/@linedev_" target="_blank" rel="noopener"
                           class="ldp2-btn ldp2-btn-tiktok">
                            <i class="bi bi-tiktok"></i> @linedev_
                        </a>
                        <a href="https://www.youtube.com/playlist?list=PLEF6-BIiO7ACVXzouHHSg_gW75Pq5HPDd" target="_blank" rel="noopener"
                           class="ldp2-btn ldp2-btn-youtube">
                            <i class="bi bi-youtube"></i> {{ trans('theme::theme.promo.tutorials') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="ldp2-label" style="--ldp2-c:#6c757d">{{ trans('theme::theme.promo.my_sites') }}</div>
            <div class="ldp2-accordion">
                @foreach($promoExternal as $extItem)
                    <details class="ldp2-item">
                        <summary>
                            <img src="https://www.google.com/s2/favicons?sz=32&domain={{ parse_url($extItem['url'], PHP_URL_HOST) }}"
                                 width="15" height="15" class="ldp2-favicon" alt="">
                            <span class="ldp2-name">{{ $extItem['name'] }}</span>
                            <a href="{{ $extItem['url'] }}" target="_blank" rel="noopener"
                               class="ldp2-btn ldp2-btn-visit" onclick="event.stopPropagation()">
                                <i class="bi bi-arrow-up-right-square"></i> {{ trans('theme::theme.promo.visit') }}
                            </a>
                            <span class="ldp2-chevron"><i class="bi bi-chevron-down"></i></span>
                        </summary>
                        <div class="ldp2-body">{{ $extItem['description'] }}</div>
                    </details>
                @endforeach
            </div>
        </div>
        <div class="col-md-6">
            <div class="ldp2-label" style="--ldp2-c:#4f8ef7">{{ trans('theme::theme.promo.my_resources') }}</div>
            <div class="ldp2-accordion">
                @foreach($promoResources as $promoItem)
                    <details class="ldp2-item">
                        <summary>
                            <span class="ldp2-name">{{ $promoItem['name'] }}</span>
                            <span class="ldp2-badge ldp2-badge-{{ $promoItem['type_color'] }}">{{ $promoItem['type'] }}</span>
                            <span class="ldp2-pill">
                                <i class="bi bi-heart-fill ldp2-pill-ico"></i>
                                <span class="ldp2-pill-n">{{ $promoItem['likes'] !== null ? $promoItem['likes'] : '--' }}</span>
                            </span>
                            <a href="{{ $promoItem['like_url'] }}" target="_blank" rel="noopener"
                               class="ldp2-btn ldp2-btn-like" onclick="event.stopPropagation()">
                                <i class="bi bi-heart"></i> {{ trans('theme::theme.promo.like') }}
                            </a>
                            <span class="ldp2-chevron"><i class="bi bi-chevron-down"></i></span>
                        </summary>
                        <div class="ldp2-body">{{ $promoItem['description'] }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
    <hr class="my-3">
    {{-- FIN BLOC PROMO LINEDEV --}}

    <form action="{{ route('admin.themes.config', $theme) }}" method="POST" id="configForm">
        @csrf

        {{-- ── Section : Page d'accueil ─────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header d-flex align-items-center gap-2 fw-bold">
                <i class="bi bi-house-door"></i> Page d'accueil
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold" for="subtitleInput">{{ trans('theme::theme.config.subtitle') }}</label>
                    <input type="text" class="form-control @error('subtitle') is-invalid @enderror" id="subtitleInput"
                           name="subtitle" value="{{ old('subtitle', theme_config('subtitle')) }}">
                    <small class="form-text text-muted">Texte affiché sous le logo/nom du site dans le header de la page d'accueil.</small>
                    @error('subtitle')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- ── Section : Pied de page ────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header d-flex align-items-center gap-2 fw-bold">
                <i class="bi bi-layout-text-sidebar-reverse"></i> Pied de page
            </div>
            <div class="card-body">

                <div class="mb-4">
                    <label class="form-label fw-semibold" for="footer_descriptionInput">{{ trans('theme::theme.config.footer_description') }}</label>
                    <input type="text" class="form-control @error('footer_description') is-invalid @enderror"
                           id="footer_descriptionInput" name="footer_description"
                           value="{{ old('footer_description', theme_config('footer_description')) }}">
                    <small class="form-text text-muted">Texte de présentation affiché dans le bloc "À propos" du footer.</small>
                    @error('footer_description')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">{{ trans('theme::theme.config.footer_links') }}</label>
                    <small class="form-text text-muted d-block mb-2">Liens affichés dans le footer (Discord, réseaux sociaux, site externe…).</small>
                    <div id="links">
                        @foreach(theme_config('footer_links') ?? [] as $link)
                            <div class="row gx-2 mt-2">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" name="footer_links[{index}][name]"
                                           placeholder="{{ trans('messages.fields.name') }}"
                                           value="{{ $link['name'] }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <div class="input-group">
                                        <input type="url" class="form-control" name="footer_links[{index}][value]"
                                               placeholder="{{ trans('messages.fields.link') }}"
                                               value="{{ $link['value'] }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-danger link-remove" type="button">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-3">
                    <button type="button" id="addLinkButton" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-lg"></i> {{ trans('messages.actions.add') }}
                    </button>
                </div>

            </div>
        </div>

        {{-- ── Section : Intégrations ────────────────────────────────────── --}}
        <div class="card shadow mb-4">
            <div class="card-header d-flex align-items-center gap-2 fw-bold">
                <i class="bi bi-link-45deg"></i> Intégrations
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="footerLienServeurlisteHidden"
                               name="footer[liens][serveurliste][active]"
                               @if(theme_config('footer.liens.serveurliste.active')) checked @endif>
                        <label class="form-check-label fw-semibold" for="footerLienServeurlisteHidden">
                            {{ trans('theme::theme.footer.liens.serveurliste.active') }}
                        </label>
                    </div>
                    <small class="form-text text-muted">Affiche un badge dans le footer indiquant que votre serveur est listé sur serveurliste.com.</small>
                </div>

                <div class="form-group mb-2">
                    <label for="footer_liens" class="form-label fw-semibold">{!! trans('theme::theme.footer.liens.serveurliste.link') !!}</label>
                    <input type="text"
                           class="form-control @error('footer[liens][serveurliste][link]') is-invalid @enderror"
                           id="footer_liens"
                           name="footer[liens][serveurliste][link]"
                           value="{{ old('footer[liens][serveurliste][link]', theme_config('footer.liens.serveurliste.link')) }}">
                    <small class="form-text text-muted">URL complète vers votre page ServeurListe (ex : https://serveurliste.com/server/xxx).</small>
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> {{ trans('messages.actions.save') }}
            </button>
        </div>

    </form>
@endsection

