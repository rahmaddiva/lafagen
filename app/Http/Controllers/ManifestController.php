<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManifestController extends Controller
{
    /**
     * Manifest Web App per komunitas. Landing & Login publik memakai manifest
     * netral; setelah masuk area komunitas, manifest menyesuaikan ikon, warna,
     * dan pintasan (shortcuts) komunitas tersebut.
     *
     * URL: /manifest.webmanifest?community=fad|genre|public
     */
    public function __invoke(Request $request): Response
    {
        $key = $request->query('community');
        if (! in_array($key, ['fad', 'genre'], true)) {
            $key = 'public';
        }

        $isCommunity = $key !== 'public';
        $config = $isCommunity ? config("communities.{$key}") : null;

        $icon = fn (string $size, string $purpose) => [
            'src' => "/icons/icon-{$key}-{$size}".($purpose === 'maskable' ? '-maskable' : '').'.png',
            'sizes' => "{$size}x{$size}",
            'type' => 'image/png',
            'purpose' => $purpose,
        ];

        $shortcuts = $isCommunity
            ? [
                [
                    'name' => 'Dashboard',
                    'url' => "/{$key}/dashboard",
                    'icons' => [['src' => "/icons/icon-{$key}-192.png", 'sizes' => '192x192', 'type' => 'image/png']],
                ],
                [
                    'name' => 'Tambah Laporan',
                    'url' => "/{$key}/reports/create",
                    'icons' => [['src' => "/icons/icon-{$key}-192.png", 'sizes' => '192x192', 'type' => 'image/png']],
                ],
                [
                    'name' => 'Daftar Laporan',
                    'url' => "/{$key}/reports",
                    'icons' => [['src' => "/icons/icon-{$key}-192.png", 'sizes' => '192x192', 'type' => 'image/png']],
                ],
            ]
            : [
                [
                    'name' => 'Masuk FAD',
                    'url' => '/fad/login',
                    'icons' => [['src' => '/icons/icon-fad-192.png', 'sizes' => '192x192', 'type' => 'image/png']],
                ],
                [
                    'name' => 'Masuk GENRE',
                    'url' => '/genre/login',
                    'icons' => [['src' => '/icons/icon-genre-192.png', 'sizes' => '192x192', 'type' => 'image/png']],
                ],
            ];

        // theme-color selaras dengan warna komunitas (fallback ink netral).
        $themeColor = match ($key) {
            'fad' => '#0f766e',
            'genre' => '#042948',
            default => '#241f3a',
        };

        $manifest = [
            'id' => '/'.($isCommunity ? $key : ''),
            'name' => $isCommunity ? ($config['title'].' — Lafagen') : 'Lafagen',
            'short_name' => $isCommunity ? $config['short'] : 'Lafagen',
            'description' => $isCommunity
                ? "Pelaporan program kerja {$config['name']} Kabupaten Tanah Laut."
                : 'Sistem pelaporan program kerja komunitas FAD & GENRE Kabupaten Tanah Laut.',
            'start_url' => $isCommunity ? "/{$key}/dashboard" : '/',
            'scope' => $isCommunity ? "/{$key}/" : '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#fdfdff',
            'theme_color' => $themeColor,
            'lang' => 'id',
            'categories' => ['productivity', 'business'],
            'icons' => [
                $icon('192', 'any'),
                $icon('192', 'maskable'),
                $icon('512', 'any'),
                $icon('512', 'maskable'),
            ],
            'shortcuts' => $shortcuts,
        ];

        return response()
            ->json($manifest)
            ->header('Content-Type', 'application/manifest+json')
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }
}
