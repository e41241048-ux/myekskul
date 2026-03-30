<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NormalizeRoleMenusMenuKey extends Migration
{
    /**
     * Run the migrations.
     * This migration will normalize existing menu_key values using App\Helpers\MenuKeyHelper::normalize
     */
    public function up()
    {
        // We don't need schema changes; just update values in-place
        if (!class_exists('\App\Helpers\MenuKeyHelper')) {
            return;
        }

        $rows = \DB::table('role_menus')->select('id', 'menu_key')->get();
        foreach ($rows as $row) {
            $orig = (string) $row->menu_key;
            $norm = \App\Helpers\MenuKeyHelper::normalize($orig);
            if ($norm !== $orig) {
                \DB::table('role_menus')->where('id', $row->id)->update(['menu_key' => $norm]);
            }
        }
    }

    /**
     * Reverse the migrations.
     * We cannot reliably restore original values, so this is a no-op.
     */
    public function down()
    {
        // no-op
    }
}
