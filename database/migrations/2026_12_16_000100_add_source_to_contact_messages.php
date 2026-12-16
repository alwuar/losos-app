<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // De dónde llegó el prospecto (formulario de contacto o botón de WhatsApp).
        // El formulario de WhatsApp no pide apellido ni correo.
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('source', 20)->default('contacto')->after('id');
            $table->string('last_name', 80)->nullable()->change();
            $table->string('email', 150)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
