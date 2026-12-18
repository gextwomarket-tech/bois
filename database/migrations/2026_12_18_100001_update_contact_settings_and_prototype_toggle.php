<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Coordonnées réelles de la société, e-mail de réception des commandes et interrupteur « Prototype / MVP » (désactivé). */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $set = function (string $key, ?string $value, bool $overwrite = true) use ($now) {
            $row = DB::table('site_settings')->where('key', $key)->first();
            if ($row && ! $overwrite && filled($row->value)) {
                return;
            }
            DB::table('site_settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => $now, 'created_at' => $row->created_at ?? $now]);
        };

        $set('phone', '+33 7 56 98 71 39');
        $set('email', 'support@chauffages-berger.shop');
        $set('order_email', 'support@chauffages-berger.shop');
        $set('address', json_encode(['fr' => '15 rue de Gunsbach, 68200 Mulhouse, France'], JSON_UNESCAPED_UNICODE));
        $set('company_address', '15 rue de Gunsbach, 68200 Mulhouse, France', overwrite: false);
        $set('show_prototype', '0');

        Cache::forget('site_settings');
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'show_prototype')->delete();
        Cache::forget('site_settings');
    }
};
