<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Corrige deux causes d'erreurs 500 sur les formulaires publics :
 *  - l'index UNIQUE sur l'e-mail empêchait un prospect de recontacter SODEFCI
 *    ou de demander un second devis ("Integrity constraint violation") ;
 *  - le champ message en VARCHAR(255) faisait échouer les messages longs
 *    ("Data too long for column 'message'").
 */
class FixContactsDevisColumns extends Migration
{
    public function up()
    {
        foreach (['contacts', 'devis'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            if ($this->hasIndex($table, $table . '_email_unique')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->dropUnique($table . '_email_unique');
                });
            }

            Schema::table($table, function (Blueprint $t) {
                $t->text('message')->change();
            });
        }
    }

    public function down()
    {
        foreach (['contacts', 'devis'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $t) {
                    $t->string('message')->change();
                });
            }
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        $indexes = DB::connection()->getDoctrineSchemaManager()->listTableIndexes($table);

        return array_key_exists(strtolower($index), array_change_key_case($indexes));
    }
}
