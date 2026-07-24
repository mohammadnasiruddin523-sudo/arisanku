<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\SoftDeletes;
class MemberProfile extends Model { use SoftDeletes; protected $guarded=[]; protected function casts():array{return ['joined_at'=>'date','birth_date'=>'date'];} public function user(){return $this->belongsTo(User::class);} public function organization(){return $this->belongsTo(Organization::class);} public function groups(){return $this->belongsToMany(ArisanGroup::class,'group_members')->withPivot(['joined_at','participant_number','status'])->withTimestamps();} public function dues(){return $this->hasMany(Due::class);} public function payments(){return $this->hasMany(Payment::class);} public function wins(){return $this->hasMany(Winner::class);} }
