<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class GroupCycle extends Model { protected $guarded=[]; protected function casts():array{return ['starts_at'=>'date','ends_at'=>'date'];} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} public function winners(){return $this->hasMany(Winner::class);} }
