<?php

namespace App\Widgets;

use Illuminate\Support\Str;
use TCG\Voyager\Facades\Voyager;
use TCG\Voyager\Widgets\BaseDimmer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class EspaceCommercialDimmer extends BaseDimmer
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $count = \App\Models\EspaceCommercial::count();
        $string = trans_choice('Rendez-vous clients', $count);

        return view('voyager::dimmer', array_merge($this->config, [
            'icon'   => 'voyager-wallet',
            'title'  => "{$count} {$string}",
            'text'   => "Vous avez {$count} {$string} dans votre base de données. Cliquez sur le bouton pour voir tous les rendez-vous clients des commerciaux.",
            'button' => [
                'text' => __('Voir tous les rendez-vous client'),
                'link' => route('voyager.espace-commercials.index'),
            ],
            'image' => voyager_asset('images/widget-backgrounds/01.jpg'),
        ]));
    }

    /**
     * Determine if the widget should be displayed.
     *
     * @return bool
     */
    public function shouldBeDisplayed()
    {
        // Masque le widget si le module BREAD n'existe pas (évite "Route [...] not defined")
        // ou si l'utilisateur n'a pas le droit de consulter ce module.
        return Route::has('voyager.espace-commercials.index')
            && Auth::user()->can('browse', app(\App\Models\EspaceCommercial::class));
    }
}
