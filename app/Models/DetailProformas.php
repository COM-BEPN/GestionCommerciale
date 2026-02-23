<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailProformas extends Model
{
        protected $fillable = [
        'proforma_id',
        'quantite',
        'type',
        'article_id',
        'service_id',
        'prix_unitaire',
        'montant',
    ];
    public function proformas()
    {
        return $this->belongsTo(Proformas::class, 'proforma_id');
    }
     public function article()
    {
        return $this->belongsTo(Article::class);
    }
        public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
