<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $users = DB::table('users')->select('id','foto_path')->whereNotNull('foto_path')->limit(200)->get();
    echo "Users with foto_path:\n";
    echo json_encode($users, JSON_PRETTY_PRINT) . "\n\n";
} catch (Exception $e) {
    echo "Error querying users: " . $e->getMessage() . "\n";
}

try {
    if (DB::getSchemaBuilder()->hasTable('profil_organisasi')) {
        $orgs = DB::table('profil_organisasi')->select('id','foto_path')->whereNotNull('foto_path')->limit(200)->get();
        echo "Profil Organisasi with foto_path:\n";
        echo json_encode($orgs, JSON_PRETTY_PRINT) . "\n\n";
    }
} catch (Exception $e) {
    echo "Error querying profil_organisasi: " . $e->getMessage() . "\n";
}

echo "Done.\n";
