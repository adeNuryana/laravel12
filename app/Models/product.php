<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class product extends Model
{
public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->string('nama_product', 100);
            $table->string('harga', 100);
            $table->string('deskripsi', 255)->nullable();
            $table->timestamps();
        });
    }
protected $fillable = [
    'nama_product',
    'harga',
    'deskripsi'
];

   public function down(): void
    {
        Schema::dropIfExists('product');
    }
};


