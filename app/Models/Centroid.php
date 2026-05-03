<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Centroid extends Model
{
    protected $table = 'centroid';
    protected $fillable = ['kode_barang', 'sa', 'sk', 'st', 'tp'];
}