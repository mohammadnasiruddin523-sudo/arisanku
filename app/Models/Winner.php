<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Winner extends Model { protected $guarded=[]; protected function casts():array{return ['won_at'=>'datetime','handed_over_at'=>'datetime','prize_amount'=>'decimal:2'];} public function member(){return $this->belongsTo(MemberProfile::class,'member_profile_id');} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} public function drawSession(){return $this->belongsTo(DrawSession::class);} }
