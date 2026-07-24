<?php
namespace App\Console\Commands;
use App\Models\ArisanGroup; use App\Services\DuesService; use Illuminate\Console\Command;
class GenerateDues extends Command { protected $signature='arisanku:generate-dues {--period=}'; protected $description='Generate tagihan arisan aktif tanpa duplikasi'; public function handle(DuesService $service):int{$period=$this->option('period')?:now()->format('Y-m');$total=0;ArisanGroup::where('status','active')->each(fn($g)=>$total+=$service->generate($g,$period));$this->info("$total tagihan dibuat untuk periode $period.");return self::SUCCESS;} }
