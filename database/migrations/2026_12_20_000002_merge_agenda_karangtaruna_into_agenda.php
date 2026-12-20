<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agenda') && ! Schema::hasColumn('agenda', 'kategori')) {
            Schema::table('agenda', function (Blueprint $table) {
                $table->enum('kategori', ['desa', 'karangtaruna'])
                    ->default('desa')
                    ->after('id');
                $table->index(['kategori', 'tanggal'], 'agenda_kategori_tanggal_index');
            });
        }

        if (Schema::hasTable('agenda_karangtaruna')) {
            $rows = DB::table('agenda_karangtaruna')->orderBy('id')->get();

            foreach ($rows as $row) {
                DB::table('agenda')->insert([
                    'kategori' => 'karangtaruna',
                    'judul' => $row->judul,
                    'tanggal' => $row->tanggal,
                    'jam' => $row->jam,
                    'acara' => $row->acara,
                    'tempat' => $row->tempat,
                    'content' => $row->content,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }

            Schema::dropIfExists('agenda_karangtaruna');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('agenda_karangtaruna')) {
            Schema::create('agenda_karangtaruna', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('judul');
                $table->date('tanggal');
                $table->string('jam');
                $table->string('acara');
                $table->string('tempat');
                $table->text('content');
                $table->unsignedBigInteger('user_id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('agenda') && Schema::hasColumn('agenda', 'kategori')) {
            $ktRows = DB::table('agenda')
                ->where('kategori', 'karangtaruna')
                ->orderBy('id')
                ->get();

            foreach ($ktRows as $row) {
                DB::table('agenda_karangtaruna')->insert([
                    'judul' => $row->judul,
                    'tanggal' => $row->tanggal,
                    'jam' => $row->jam,
                    'acara' => $row->acara,
                    'tempat' => $row->tempat,
                    'content' => $row->content,
                    'user_id' => $row->user_id,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }

            DB::table('agenda')->where('kategori', 'karangtaruna')->delete();

            Schema::table('agenda', function (Blueprint $table) {
                $table->dropIndex('agenda_kategori_tanggal_index');
                $table->dropColumn('kategori');
            });
        }
    }
};
