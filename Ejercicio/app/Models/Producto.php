<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'codigo';
    public $incrementing = false;      // PK es varchar
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['codigo','nombre','descripcion','cantidad','precio','activo'];
    protected $casts = ['precio' => 'decimal:2', 'activo' => 'boolean'];
    
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'producto_id', 'codigo');
    }
}
