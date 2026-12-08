<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $usesSqlite = DB::getDriverName() === 'sqlite';

        if (! $usesSqlite) {
            Schema::table('tim_pegawai', function (Blueprint $table) {
                $table->dropForeign('tim_pegawai_tim_id_foreign');
                $table->dropForeign('tim_pegawai_pegawai_id_foreign');
            });
        }

        Schema::rename('tim', 'mst_tim');
        Schema::table('mst_tim', function (Blueprint $table) {
            $table->renameColumn('id', 'tim_id');
            $table->renameColumn('nama_tim', 'tim_name');
            $table->string('kode_tim')->nullable()->change();
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->renameColumn('id', 'peg_id');
            $table->renameColumn('nama', 'peg_nama');
            $table->string('nip')->nullable()->change();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->change();
            $table->string('jabatan')->nullable()->change();
            $table->string('unit')->nullable()->change();
            $table->string('peg_nama')->nullable()->change();
        });

        Schema::rename('tim_pegawai', 'trx_tim_peg');
        Schema::table('trx_tim_peg', function (Blueprint $table) use ($usesSqlite) {
            $table->renameColumn('id', 'tim_peg_id');
            $table->renameColumn('pegawai_id', 'peg_id');
            if (! $usesSqlite) {
                $table->foreign('tim_id')->references('tim_id')->on('mst_tim')->cascadeOnDelete();
                $table->foreign('peg_id')->references('peg_id')->on('pegawai')->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        $usesSqlite = DB::getDriverName() === 'sqlite';

        if (! $usesSqlite) {
            Schema::table('trx_tim_peg', function (Blueprint $table) {
                $table->dropForeign('trx_tim_peg_tim_id_foreign');
                $table->dropForeign('trx_tim_peg_peg_id_foreign');
            });
        }

        Schema::rename('trx_tim_peg', 'tim_pegawai');
        Schema::table('tim_pegawai', function (Blueprint $table) {
            $table->renameColumn('tim_peg_id', 'id');
            $table->renameColumn('peg_id', 'pegawai_id');
        });

        Schema::table('pegawai', function (Blueprint $table) {
            $table->renameColumn('peg_id', 'id');
            $table->renameColumn('peg_nama', 'nama');
        });

        Schema::rename('mst_tim', 'tim');
        Schema::table('tim', function (Blueprint $table) {
            $table->renameColumn('tim_id', 'id');
            $table->renameColumn('tim_name', 'nama_tim');
        });

        if (! $usesSqlite) {
            Schema::table('tim_pegawai', function (Blueprint $table) {
                $table->foreign('tim_id')->references('id')->on('tim')->cascadeOnDelete();
                $table->foreign('pegawai_id')->references('id')->on('pegawai')->cascadeOnDelete();
            });
        }
    }
};
