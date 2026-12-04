<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PresupuestoItems; 
use App\Http\Requests\StorePresupuestoItemRequest;
use App\Http\Requests\UpdatePresupuestoItemRequest;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class PresupuestoItem extends Model
{
    protected $table = 'presupuesto_items';
    protected $primaryKey = 'id_presupuesto_item';
    protected $fillable = ['id_presupuesto', 'id_categoria', 'monto_asignado', 'monto_ejecutado'];

    public function presupuesto()
    {
        return $this->belongsTo(Presupuesto::class, 'id_presupuesto', 'id_presupuesto');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }
}