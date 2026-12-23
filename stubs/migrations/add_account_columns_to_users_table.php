<?php

use Phaseolies\Support\Facades\DB;
use Phaseolies\Support\Facades\Schema;
use Phaseolies\Database\Migration\Blueprint;
use Phaseolies\Database\Migration\Migration;

return new class extends Migration
{
    /**
     * Run the migrations
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dateTime('email_verified_at')->nullable();
            $table->unsignedBigInteger('two_factor_last_step')->default(0);
        });

        // People log in with their address in any mix of capitals, so it is stored in lowercase.
        foreach (DB::query('SELECT id, email FROM users WHERE email <> LOWER(email)')->all() as $user) {
            $user = (array) $user;
            $email = mb_strtolower($user['email']);

            if (DB::query('SELECT id FROM users WHERE email = ?', [$email])->count() === 0) {
                DB::execute('UPDATE users SET email = ? WHERE id = ?', [$email, $user['id']]);
            }
        }
    }

    /**
     * Reverse the migrations
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'two_factor_last_step']);
        });
    }
};
