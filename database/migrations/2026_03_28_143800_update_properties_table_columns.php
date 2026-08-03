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
        Schema::table('properties', function (Blueprint $table) {
            // Rename existing columns to match new schema
            $table->renameColumn('name', 'title');
            $table->renameColumn('beds', 'bedrooms');
            $table->renameColumn('baths', 'bathrooms');
            $table->renameColumn('sqft', 'area');
            $table->renameColumn('address', 'location');
        });

        Schema::table('properties', function (Blueprint $table) {
            // Add new columns
            $table->text('description')->nullable()->after('title');
            $table->decimal('latitude', 10, 7)->nullable()->after('location');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');

            // Drop columns that are no longer needed
            $table->dropColumn(['category', 'floor', 'zip_code', 'city', 'country']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Add back dropped columns
            $table->string('category')->nullable();
            $table->string('floor')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();

            // Drop new columns
            $table->dropColumn(['description', 'latitude', 'longitude']);
        });

        Schema::table('properties', function (Blueprint $table) {
            // Rename back
            $table->renameColumn('title', 'name');
            $table->renameColumn('bedrooms', 'beds');
            $table->renameColumn('bathrooms', 'baths');
            $table->renameColumn('area', 'sqft');
            $table->renameColumn('location', 'address');
        });
    }
};
