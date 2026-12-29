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

@section('content')

    {{-- Chemins explicites : cette page peut aussi s'ouvrir quand ModernPro n'est pas le thème actif. --}}
    @php(require_once themes()->path('config/promo.php', $theme))
    {!! view()->file(themes()->path('config/promo.blade.php', $theme))->render() !!}

    {{-- Sans les textes du thème (thème inactif), l'encart n'aurait rien à afficher. --}}
    @if(is_array(trans('theme::theme.promo.notice')) && ! modernpro_on_serveurliste())
        {!! view()->file(themes()->path('config/serveurliste.blade.php', $theme))->render() !!}
    @endif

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
            <button type="submit" class="btn btn-primary px-4" id="mpSaveButton">
                <i class="bi bi-save me-1"></i> {{ trans('messages.actions.save') }}
            </button>
        </div>

    </form>
@endsection

