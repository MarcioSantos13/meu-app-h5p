<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$libs = DB::table('h5p_libraries')->select('id','title','name','major_version','minor_version')->get();
echo "Total libraries: ".count($libs)."\n";
foreach ($libs as $l) {
    echo "  [{$l->id}] {$l->title} ({$l->name}) v{$l->major_version}.{$l->minor_version}\n";
}
