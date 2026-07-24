<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model { protected $guarded=[]; protected function casts():array{return ['expense_date'=>'date','amount'=>'decimal:2'];} public function group(){return $this->belongsTo(ArisanGroup::class,'arisan_group_id');} }
