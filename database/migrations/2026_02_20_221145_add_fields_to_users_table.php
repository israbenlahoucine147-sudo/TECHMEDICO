<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
           
            $table->string('cne')->unique()->nullable()->after('email'); 
            $table->string('telephone')->nullable()->after('cne'); 
            
           
           $table->enum('role', ['patient', 'medecin', 'admin']);
            
            
            $table->string('adresse')->nullable()->after('role');  
            $table->string('assurance')->nullable()->after('adresse'); 
       
            $table->string('specialite')->nullable()->after('assurance');  
            $table->text('biographie')->nullable()->after('specialite'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        
            $table->dropColumn([
                'cne', 
                'telephone', 
                'role', 
                'adresse', 
                'assurance', 
                'specialite', 
                'biographie'
            ]);
        });
    }
};