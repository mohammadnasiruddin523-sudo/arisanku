<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Announcement extends Model { protected $guarded=[]; protected function casts():array{return ['published_at'=>'datetime'];} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} }
