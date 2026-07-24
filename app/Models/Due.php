<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Due extends Model { protected $guarded=[]; protected function casts():array{return ['due_date'=>'date','principal'=>'decimal:2','admin_fee'=>'decimal:2','penalty'=>'decimal:2','adjustment'=>'decimal:2','paid_amount'=>'decimal:2'];} public function member(){return $this->belongsTo(MemberProfile::class,'member_profile_id');} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} public function payments(){return $this->hasMany(Payment::class);} public function getTotalAttribute(){return $this->principal+$this->admin_fee+$this->penalty+$this->adjustment;} }
