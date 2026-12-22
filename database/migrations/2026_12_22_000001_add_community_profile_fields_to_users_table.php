<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 40)->nullable()->unique()->after('name');
            $table->text('bio')->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('bio');
        });

        DB::table('users')->orderBy('id')->get(['id', 'name', 'email'])->each(function ($user) {
            $base = Str::limit(Str::slug((string) $user->name), 30, '');
            if (strlen($base) < 3) {
                $base = Str::limit(Str::slug((string) Str::before((string) $user->email, '@')), 30, '');
            }
            if (strlen($base) < 3) {
                $base = 'member-'.$user->id;
            }
            $slug = $base;
            $i = 2;
            while (DB::table('users')->where('username', $slug)->where('id', '!=', $user->id)->exists()) {
                $slug = Str::limit($base, 30, '').'-'.$i++;
            }
            DB::table('users')->where('id', $user->id)->update(['username' => $slug]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'bio', 'avatar_path']);
        });
    }
};
