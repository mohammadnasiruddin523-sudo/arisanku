<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
class ApiController extends Controller { protected function ok($data=null,string $message='Berhasil',int $code=200){return response()->json(['success'=>true,'message'=>$message,'data'=>$data,'errors'=>null],$code);} protected function fail(string $message,$errors=null,int $code=422){return response()->json(['success'=>false,'message'=>$message,'data'=>null,'errors'=>$errors],$code);} }
