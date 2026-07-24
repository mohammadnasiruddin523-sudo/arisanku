<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Schedule extends Model { protected $guarded=[]; protected function casts():array{return ['event_date'=>'date'];} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} }
