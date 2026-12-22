<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = ['livre_id', 'adherent_id', 'date_emprunt', 'date_retour_prevue'];

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function retour()
    {
        return $this->hasOne(Retour::class);
    }
}