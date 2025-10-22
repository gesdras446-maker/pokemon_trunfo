<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
  protected $fillable = [
    'id',
    'name',
    'Type',
    'is_Lendary',
    'size'
    'Attack',
    'HP',
    'Defense',
    'Special_Attack',
    'Special_Defense',
    'Speed'
    'created_at',
    'updeted_at',
  ]
}
