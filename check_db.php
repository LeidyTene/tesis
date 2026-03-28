<?php
require 'vendor/autoload.php';
use Illuminate\Support\Facades\DB;
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$records = DB::table('tramite')->select('id_estado', 'estado')->limit(5)->get();
foreach($records as $record) {
    echo "id_estado: " . $record->id_estado . ", estado: " . $record->estado . "\n";
}
?>