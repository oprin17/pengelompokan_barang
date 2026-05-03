<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proses extends Model
{
    protected $table = 'proses';
    protected $fillable = ['kode_barang', 'nama_barang', 'distance', 'cluster'];
}