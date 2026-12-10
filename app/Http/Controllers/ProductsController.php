<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Mail\TestMail;
use App\Models\Product;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

class ProductsController extends Controller
{
    public function index()
    {
        // Scanner toutes les images du dossier produits
        $pathsToTry = [
            public_path('assets/images/works/quincaillerie'),
        ];

        if (!empty($_SERVER['DOCUMENT_ROOT'])) {
            $pathsToTry[] = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets/images/works/quincaillerie';
        }

        $productsPath = null;
        foreach ($pathsToTry as $path) {
            if (File::isDirectory($path)) {
                $productsPath = $path;
                break;
            }
        }

        $allFiles = [];
        if ($productsPath !== null) {
            $allFiles = File::files($productsPath);
        }

        // Filtrer uniquement les images (jpg, jpeg, png)
        $productImages = collect($allFiles)
            ->filter(function ($file) {
                return in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png']);
            })
            ->map(function ($file) {
                return $file->getFilename();
            })
            ->sort(function ($a, $b) {
                return strnatcasecmp($a, $b);
            })
            ->values()
            ->toArray();

        return view('pages.products', compact('productImages'))->with('seoPage', 'product');
    }


    public function store(StoreProductRequest $request)
    {

        $data = Product::create([
            'nameProduit'  => $request->nameProduit,
            'numberProduit'  => $request->numberProduit,
            'emailProduit'  => $request->emailProduit,
            'quantite'  => $request->quantite,
            'produit'  => $request->produit,

        ]);

        $this->notifierEquipe();
        return redirect()->route('pages.product')->with('success', 'Votre demande a été bien prise en compte ! Notre service client vous contactera.');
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
