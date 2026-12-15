{{-- Réseaux du studio pour les fiches jeu (Jurassic Containment, Novum).
     Une seule liste : pour ajouter / changer un lien, c'est ici.

     @include('partials.game-social')                      → fin de fiche : titre + boutons texte
     @include('partials.game-social', ['variant'=>'hero']) → hero : icône + nom, sans titre
     @include('partials.game-social', ['variant'=>'icons']) → cartes de /studio-travaux : icônes seules --}}
@php
    $variant = $variant ?? 'full';
    $socials = [
        ['name' => 'YouTube',   'url' => 'https://www.youtube.com/@lakeustworks'],
        ['name' => 'TikTok',    'url' => 'https://www.tiktok.com/@lakeustworks'],
        ['name' => 'Instagram', 'url' => 'https://www.instagram.com/lakeust_works/'],
        ['name' => 'Patreon',   'url' => 'https://www.patreon.com/cw/Lakeust_Studio'],
    ];
    $icons = [
        'YouTube'   => '<rect x="3" y="5" width="18" height="14" rx="4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M10 9l5 3-5 3z" fill="currentColor"/>',
        'TikTok'    => '<path d="M14 3v11a3.5 3.5 0 1 1-3.5-3.5M14 3c.3 2.6 2.1 4.3 4.5 4.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'Instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor"/>',
        'Patreon'   => '<circle cx="14.5" cy="9.5" r="5.5" fill="currentColor"/><rect x="3" y="3" width="3.6" height="18" fill="currentColor"/>',
    ];
@endphp

@once
<style>
    .gs-link { display:inline-flex; align-items:center; gap:8px; color:var(--text-2); text-decoration:none;
        transition:color .25s ease, border-color .25s ease, background .25s ease; }
    .gs-link svg { width:18px; height:18px; flex:none; }
    .gs-link:hover, .gs-link:focus-visible { color:var(--text-hi); }
    .gs-link--hero { font-size:11px; letter-spacing:.2em; text-transform:uppercase; }
    .gs-link--icon { width:38px; height:38px; justify-content:center; border:1px solid var(--line-2, rgba(255,255,255,.14)); border-radius:50%; }
    .gs-link--icon:hover, .gs-link--icon:focus-visible { border-color:var(--accent-700, currentColor); background:rgba(255,255,255,.05); }
</style>
@endonce

@if ($variant === 'full')
    <div style="display:flex;flex-direction:column;gap:var(--s-3);" data-reveal="rise">
        <span class="label" data-i18n="project.social.label">Suivre le développement</span>
        <div style="display:flex;flex-wrap:wrap;gap:var(--s-3);">
            @foreach ($socials as $s)
                <a class="btn btn-ghost" href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer" data-barba-prevent aria-label="{{ $s['name'] }} — Lakeust Works (nouvel onglet)">{{ $s['name'] }} <span class="arrow" aria-hidden="true">↗</span></a>
            @endforeach
        </div>
    </div>
@else
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:{{ $variant === 'hero' ? 'var(--s-5)' : 'var(--s-2)' }};" aria-label="Réseaux Lakeust Works">
        @foreach ($socials as $s)
            <a class="gs-link {{ $variant === 'hero' ? 'gs-link--hero' : 'gs-link--icon' }}" href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer" data-barba-prevent
               title="{{ $s['name'] }}" aria-label="{{ $s['name'] }} — Lakeust Works (nouvel onglet)">
                <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$s['name']] !!}</svg>
                @if ($variant === 'hero')<span>{{ $s['name'] }}</span>@endif
            </a>
        @endforeach
    </div>
@endif
