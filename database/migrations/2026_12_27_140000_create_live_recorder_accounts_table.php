<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('live_recorder_accounts', function (Blueprint $table): void {
            $table->id();
            $table->string('username', 30)->unique();
            $table->boolean('enabled')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $accounts = [
            'knock1knock', 'emyii', 'cutefacebigass', 'cleopatra_sinns',
            'bamby_baby', 'wasianbby', 'miaside', 'ricasashaa',
            'julesxdann', 'leo_kitty', 'ms_dira', 'villanelle_l',
            'denobluora', 'kyrrax23', 'kategoodg1rl',
        ];
        $now = now();
        DB::table('live_recorder_accounts')->insert(array_map(
            fn (string $username): array => [
                'username' => $username,
                'enabled' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $accounts
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('live_recorder_accounts');
    }
};
