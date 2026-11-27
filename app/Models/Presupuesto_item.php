<?php
namespace App\Models;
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