<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use TCG\Voyager\Models\DataRow;
use TCG\Voyager\Models\DataType;
use TCG\Voyager\Models\Menu;
use TCG\Voyager\Models\MenuItem;
use TCG\Voyager\Models\Permission;
use TCG\Voyager\Models\Role;

/**
 * Crée les modules d'administration SODEFCI (Contacts, Devis, Produits, Espace commercial)
 * s'ils n'existent pas encore. Les modules déjà configurés dans l'admin ne sont pas modifiés.
 *
 * php artisan db:seed --class=SodefciBreadSeeder --force
 */
class SodefciBreadSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            [
                'slug' => 'contacts', 'model' => \App\Models\Contact::class,
                'singular' => 'Contact', 'plural' => 'Contacts', 'icon' => 'voyager-telephone', 'order' => 20,
                'fields' => [
                    'name' => ['text', 'Nom'], 'email' => ['text', 'E-mail'], 'number' => ['text', 'Téléphone'],
                    'message' => ['text_area', 'Message'],
                ],
            ],
            [
                'slug' => 'devis', 'model' => \App\Models\Devis::class,
                'singular' => 'Devis', 'plural' => 'Devis', 'icon' => 'voyager-credit-cards', 'order' => 21,
                'fields' => [
                    'name' => ['text', 'Nom'], 'email' => ['text', 'E-mail'], 'number' => ['text', 'Téléphone'],
                    'profil' => ['text', 'Profil'], 'message' => ['text_area', 'Besoin'],
                ],
            ],
            [
                'slug' => 'products', 'model' => \App\Models\Product::class,
                'singular' => 'Demande produit', 'plural' => 'Demandes produits', 'icon' => 'voyager-basket', 'order' => 22,
                'fields' => [
                    'nameProduit' => ['text', 'Nom'], 'emailProduit' => ['text', 'E-mail'],
                    'numberProduit' => ['text', 'Téléphone'], 'produit' => ['text', 'Produit'], 'quantite' => ['number', 'Quantité'],
                ],
            ],
            [
                'slug' => 'espace-commercials', 'model' => \App\Models\EspaceCommercial::class,
                'singular' => 'Rendez-vous client', 'plural' => 'Espace commercial', 'icon' => 'voyager-wallet', 'order' => 23,
                'fields' => [
                    'entreprise' => ['text', 'Entreprise'], 'responsable' => ['text', 'Responsable'],
                    'localisation' => ['text', 'Localisation'], 'email' => ['text', 'E-mail'], 'contact' => ['text', 'Contact'],
                    'blocnote' => ['text_area', 'Bloc-note'], 'prochainrendezvous' => ['text', 'Prochain rendez-vous'],
                ],
            ],
        ];

        $menu = Menu::where('name', 'admin')->first();
        $admin = Role::where('name', 'admin')->first();

        foreach ($modules as $m) {
            $table = (new $m['model']())->getTable();

            $dataType = DataType::firstOrNew(['slug' => $m['slug']]);
            if (! $dataType->exists) {
                $dataType->fill([
                    'name'                  => $table,
                    'display_name_singular' => $m['singular'],
                    'display_name_plural'   => $m['plural'],
                    'icon'                  => $m['icon'],
                    'model_name'            => $m['model'],
                    'controller'            => '',
                    'generate_permissions'  => 1,
                    'description'           => '',
                    'server_side'           => 0,
                    'details'               => ['order_column' => 'created_at', 'order_direction' => 'desc'],
                ])->save();

                $order = 1;
                $rows = ['id' => ['number', 'ID', 0]]
                    + array_map(function ($f) { return [$f[0], $f[1], 1]; }, $m['fields'])
                    + ['created_at' => ['timestamp', 'Reçu le', 1], 'updated_at' => ['timestamp', 'Modifié le', 0]];

                foreach ($rows as $field => [$type, $label, $visible]) {
                    $editable = ! in_array($field, ['id', 'created_at', 'updated_at']);
                    DataRow::firstOrNew(['data_type_id' => $dataType->id, 'field' => $field])->fill([
                        'type'         => $type,
                        'display_name' => $label,
                        'required'     => $editable ? 1 : 0,
                        'browse'       => $visible && $type !== 'text_area' ? 1 : 0,
                        'read'         => $visible ? 1 : 0,
                        'edit'         => $editable ? 1 : 0,
                        'add'          => $editable ? 1 : 0,
                        'delete'       => 0,
                        'details'      => '{}',
                        'order'        => $order++,
                    ])->save();
                }
            }

            Permission::generateFor($table);
            if ($admin) {
                $ids = Permission::where('table_name', $table)->pluck('id')->all();
                $admin->permissions()->syncWithoutDetaching($ids);
            }

            if ($menu) {
                $item = MenuItem::firstOrNew(['menu_id' => $menu->id, 'route' => 'voyager.' . $m['slug'] . '.index']);
                if (! $item->exists) {
                    $item->fill([
                        'title' => $m['plural'], 'url' => '', 'target' => '_self',
                        'icon_class' => $m['icon'], 'color' => null, 'parent_id' => null, 'order' => $m['order'],
                    ])->save();
                }
            }
        }
    }
}
