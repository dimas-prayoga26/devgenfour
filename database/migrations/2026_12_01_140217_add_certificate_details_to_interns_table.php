<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Interns added before this have no division yet, so their certificate is only generated once the admin fills it in;
     * their certificate date starts as the end of the internship.
     */
    public function up(): void
    {
        Schema::table('interns', function (Blueprint $table) {
            $table->string('division', 100)->nullable()->after('name');
            $table->date('issue_date')->nullable()->after('end_date');
        });

        DB::table('interns')->update(['issue_date' => DB::raw('end_date')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interns', function (Blueprint $table) {
            $table->dropColumn(['division', 'issue_date']);
        });
    }
};
