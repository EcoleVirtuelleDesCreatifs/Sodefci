<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDevisRequest;
use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

class DevisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.devis')->with('seoPage', 'devis');
    }



    public function store(StoreDevisRequest $request)
    {

        $data = Devis::create([
            'name'  =>$request->name,
            'number'  =>$request->number,
            'profil'  =>$request->profil,
            'email'  =>$request->email,
            'message'  =>$request->message,

        ]);

        $this->notifierEquipe();
        return redirect()->route('pages.devis')->with('success', 'Votre demande a été bien prise en compte ! Notre service client vous contactera.');
    }

    /**
     * Envoie la notification e-mail à l'équipe.
     * Un problème SMTP ne doit jamais bloquer le visiteur : la demande est déjà enregistrée.
     */
    private function notifierEquipe()
    {
        try {
            Mail::to(config('mail.notification_address'))->send(new TestMail());
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
