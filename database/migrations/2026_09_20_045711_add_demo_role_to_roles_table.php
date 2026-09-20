<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDemoRoleToRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $demoRoleExists = DB::table('roles')
            ->where('title', 'Demo')
            ->exists();

        if (!$demoRoleExists) {
            DB::table('roles')->insert([
                'title' => 'Demo',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('roles')
            ->where('title', 'Demo')
            ->delete();
    }
}