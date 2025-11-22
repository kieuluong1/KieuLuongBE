<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nhan_viens')->delete();

        DB::table('nhan_viens')->truncate();

        DB::table('nhan_viens')->insert([
            [
                'email'             =>  'kieuluong99@gmail.com',
                'password'          =>  bcrypt('123456'),
                'ho_va_ten'         =>  'Kiều Lương',
                'so_dien_thoai'     =>  '0905.111.333',
                'dia_chi'           =>  'Đà Nẵng',
                'tinh_trang'        =>  1,
                'id_quyen'          =>  1,
            ],
             [
                'email'             =>  'luongkieu2992004@gmail.com',
                'password'          =>  bcrypt('123456'),
                'ho_va_ten'         =>  'Kiều Lương',
                'so_dien_thoai'     =>  '03.39023.009',
                'dia_chi'           =>  'Đà Nẵng',
                'tinh_trang'        =>  1,
                'id_quyen'          =>  1,
            ],
        ]);
    }
}
