<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Pet extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function checkups()
    {
        return $this->hasMany(Checkup::class);
    }

    /**
     * Boot a new Eloquent model instance.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pet) {
            $time = now()->format('Hm');
            $ownerIdPadded = str_pad($pet->owner_id, 4, '0', STR_PAD_LEFT);
            
            $statement = DB::select("SHOW TABLE STATUS LIKE 'pets'");
            $nextId = $statement[0]->Auto_increment;
            $petIdPadded = str_pad($nextId, 4, '0', STR_PAD_LEFT);
            
            $pet->registration_code = $time . $ownerIdPadded . $petIdPadded;
        });
    }
}