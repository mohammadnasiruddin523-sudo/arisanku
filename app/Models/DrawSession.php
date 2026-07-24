<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DrawSession extends Model { protected $guarded=[]; protected function casts():array{return ['drawn_at'=>'datetime'];} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} public function cycle(){return $this->belongsTo(GroupCycle::class,'group_cycle_id');} public function winner(){return $this->hasOne(Winner::class);} }
