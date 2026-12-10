<?php

namespace App\Widgets;

use Illuminate\Support\Str;
use TCG\Voyager\Facades\Voyager;
use TCG\Voyager\Widgets\BaseDimmer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class DevisDimmer extends BaseDimmer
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
        $count = \App\Models\Devis::count();
        $string = trans_choice('Devis', $count);

        return view('voyager::dimmer', array_merge($this->config, [
            'icon'   => 'voyager-credit-cards',
            'title'  => "{$count} {$string}",
            'text'   => "Vous avez {$count} {$string} dans votre base de données. Cliquez sur le bouton pour voir tous les devis demandés par les prospects.",
            'button' => [
                'text' => __('Voir tous les devis'),
                'link' => route('voyager.devis.index'),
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
        return Route::has('voyager.devis.index')
            && Auth::user()->can('browse', app(\App\Models\Devis::class));
    }
}
