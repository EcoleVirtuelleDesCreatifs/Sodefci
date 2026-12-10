<?php

namespace App\Widgets;

use Illuminate\Support\Str;
use TCG\Voyager\Facades\Voyager;
use TCG\Voyager\Widgets\BaseDimmer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class ContactDimmer extends BaseDimmer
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
        $count = \App\Models\Contact::count();
        $string = trans_choice('Contacts', $count);

        return view('voyager::dimmer', array_merge($this->config, [
            'icon'   => 'voyager-telephone',
            'title'  => "{$count} {$string}",
            'text'   => "Vous avez {$count} {$string} dans votre base de données. Cliquez sur le bouton pour voir tous les prospects qui ont contacté SODEFCI.",
            'button' => [
                'text' => __('Voir tous les contacts'),
                'link' => route('voyager.contacts.index'),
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
        return Route::has('voyager.contacts.index')
            && Auth::user()->can('browse', app(\App\Models\Contact::class));
    }
}
