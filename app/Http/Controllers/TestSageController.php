<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestSageController extends Controller
{
    public function test()
    {
        $results = [];
        
        // Test 1: Connexion MySQL
        try {
            DB::connection('mysql')->getPdo();
            $results['mysql'] = '✅ MySQL connecté';
        } catch (\Exception $e) {
            $results['mysql'] = '❌ MySQL: ' . $e->getMessage();
        }
        
        // Test 2: Connexion Sage
        try {
            DB::connection('sage')->getPdo();
            $results['sage_connection'] = '✅ Sage SQL Server connecté';
        } catch (\Exception $e) {
            $results['sage_connection'] = '❌ Sage: ' . $e->getMessage();
        }
        
        // Test 3: Lister les tables Sage
        try {
            $tables = DB::connection('sage')->select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'");
            $results['sage_tables'] = '✅ ' . count($tables) . ' tables trouvées';
            $results['tables_list'] = array_slice(array_map(fn($t) => $t->TABLE_NAME, $tables), 0, 10);
        } catch (\Exception $e) {
            $results['sage_tables'] = '❌ ' . $e->getMessage();
        }
        
        // Test 4: Compter les clients
        try {
            $count = DB::connection('sage')->table('F_COMPTET')->count();
            $results['clients'] = '✅ ' . $count . ' clients dans F_COMPTET';
        } catch (\Exception $e) {
            $results['clients'] = '❌ ' . $e->getMessage();
        }
        
        // Test 5: Compter les factures
        try {
            $count = DB::connection('sage')->table('F_DOCENTETE')->where('DO_Type', 6)->count();
            $results['factures'] = '✅ ' . $count . ' factures dans F_DOCENTETE';
        } catch (\Exception $e) {
            $results['factures'] = '❌ ' . $e->getMessage();
        }
        
        return view('test-sage', compact('results'));
    }
}
