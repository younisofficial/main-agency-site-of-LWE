<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Extra (optional) fields for enquiries from the international contact form.
// Only adds nullable columns, so existing messages and the admin panel keep working.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('company')->nullable()->after('phone');
            $table->string('country', 60)->nullable()->after('company');
            $table->string('source', 120)->nullable()->after('message'); // page the form was sent from
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['company', 'country', 'source']);
        });
    }
};
