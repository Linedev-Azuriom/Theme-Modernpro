<?php

/*
|--------------------------------------------------------------------------
| ModernPro — carte de visite Linedev (haut de la page de configuration)
|--------------------------------------------------------------------------
|
| Chargé par config/config.blade.php. Pour ajouter un site ou une ressource :
| compléter la liste, puis `promo.descriptions.<key>` dans lang/<locale>/theme.php.
|
*/

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

if (! function_exists('modernpro_promo_sites')) {
    function modernpro_promo_sites(): array
    {
        return [
            ['key' => 'linedev', 'name' => 'LineDev', 'url' => 'https://lank.li/linedev', 'logo' => 'linedev.webp'],
            ['key' => 'serveurliste', 'name' => 'ServeurListe', 'url' => 'https://lank.li/serveurliste-1', 'logo' => 'serveurliste.webp'],
            ['key' => 'lank', 'name' => 'Lank', 'url' => 'https://lank.li/lank-li', 'logo' => 'lank.webp'],
        ];
    }
}

if (! function_exists('modernpro_promo_resources')) {
    function modernpro_promo_resources(): array
    {
        $resources = [
            ['id' => 73, 'key' => 'staff', 'name' => 'Plugin Staff', 'icon' => 'bi-people-fill'],
            ['id' => 30, 'key' => 'modernpro', 'name' => 'Modern Pro', 'icon' => 'bi-layout-text-window'],
            ['id' => 71, 'key' => 'rainbow', 'name' => 'Rainbow', 'icon' => 'bi-stars'],
            ['id' => 171, 'key' => 'zodpress', 'name' => 'ZodPress', 'logo' => 'zodpress.svg'],
        ];
        $likes = modernpro_promo_likes(array_column($resources, 'id'));

        return array_map(fn (array $resource) => $resource + [
            'likes' => $likes[$resource['id']] ?? null,
            'url' => 'https://market.azuriom.com/resources/'.$resource['id'].'#if-you-like-the-theme-you-can-like-it',
        ], $resources);
    }
}

if (! function_exists('modernpro_promo_likes')) {
    /**
     * Compteurs lus en parallèle puis gardés en cache : la page n'attend pas le market à chaque
     * affichage. Un échec, même partiel, est retenté au bout de 10 minutes.
     *
     * @return array<int, int>
     */
    function modernpro_promo_likes(array $ids): array
    {
        $cached = Cache::get('modernpro.promo.likes');

        if (is_array($cached)) {
            return $cached;
        }

        $likes = [];

        try {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn (int $id) => $pool->as((string) $id)->timeout(2)->get('https://market.azuriom.com/api/resources/'.$id), $ids
            ));

            foreach ($responses as $id => $response) {
                if ($response instanceof Response && $response->successful() && is_numeric($response->json('likes'))) {
                    $likes[(int) $id] = (int) $response->json('likes');
                }
            }
        } catch (Throwable) {
            // Market injoignable : la carte s'affiche sans les compteurs.
        }

        Cache::put('modernpro.promo.likes', $likes, count($likes) === count($ids) ? now()->addHours(6) : now()->addMinutes(10));

        return $likes;
    }
}

if (! function_exists('modernpro_on_serveurliste')) {
    /**
     * Vrai si le site a déjà un lien de vote ServeurListe : lu dans la base du site (plugin Vote),
     * rien n'est envoyé ni demandé à l'extérieur.
     */
    function modernpro_on_serveurliste(): bool
    {
        try {
            return Schema::hasTable('vote_sites')
                && DB::table('vote_sites')->where('url', 'like', '%serveurliste.com%')->exists();
        } catch (Throwable) {
            return false;
        }
    }
}
