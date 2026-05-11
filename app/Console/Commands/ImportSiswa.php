<?php
namespace App\Console\Commands;

use App\Models\Siswa;
use Illuminate\Console\Command;

class ImportSiswa extends Command
{
    protected $signature = 'siswa:import {file}';
    protected $description = 'Import data siswa dari CSV';

    public function handle()
    {
        $file = $this->argument('file');
        $data = array_map('str_getcsv', file($file));
        array_shift($data); // hapus header

        foreach ($data as $row) {
            Siswa::updateOrCreate(
                ['nisn' => $row[0]],
                ['nama' => $row[1], 'kelas' => $row[2], 'status' => $row[3], 'keterangan' => $row[4] ?? '']
            );
        }
        $this->info('Import selesai!');
    }
}