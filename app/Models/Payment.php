<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model { protected $guarded=[]; protected function casts():array{return ['paid_at'=>'datetime','verified_at'=>'datetime','total'=>'decimal:2','amount_paid'=>'decimal:2'];} public function due(){return $this->belongsTo(Due::class);} public function member(){return $this->belongsTo(MemberProfile::class,'member_profile_id');} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} }
