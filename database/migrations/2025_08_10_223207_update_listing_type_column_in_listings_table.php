<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateListingTypeColumnInListingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update existing records using raw SQL to avoid issues with the change() method
        \DB::statement("UPDATE listings SET listing_type = 'normal' WHERE listing_type = 'New Car'");
        \DB::statement("UPDATE listings SET listing_type = 'événement' WHERE listing_type = 'Used Car'");
        
        // Modify the column to use the new values using raw SQL
        if (Schema::hasColumn('listings', 'listing_type')) {
            \DB::statement("ALTER TABLE listings MODIFY COLUMN listing_type ENUM('normal', 'événement') DEFAULT 'normal'");
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the column values using raw SQL
        \DB::statement("UPDATE listings SET listing_type = 'New Car' WHERE listing_type = 'normal'");
        \DB::statement("UPDATE listings SET listing_type = 'Used Car' WHERE listing_type = 'événement'");
        
        // Revert the column type using raw SQL
        if (Schema::hasColumn('listings', 'listing_type')) {
            \DB::statement("ALTER TABLE listings MODIFY COLUMN listing_type VARCHAR(255)");
        }
    }
}
