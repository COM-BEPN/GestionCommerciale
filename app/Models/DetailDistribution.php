<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailDistribution extends Model
{
       protected $fillable = [
        'quantite',
        'distribution_agence_id',
        'article_id',
        'user_id',
    ];

    public function distributionAgence()
    {
        return $this->belongsTo(DistributionAgence::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
