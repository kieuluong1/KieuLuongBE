<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeding extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('khach_hangs')->delete();
        DB::table('khach_hangs')->truncate();
        DB::table('khach_hangs')->insert([
             [
                'ho_va_ten' => 'Kiều Lương',
                'email' => 'luongkieu292004@gmail.com',
                'so_dien_thoai' => '0339023009',
                'password' => bcrypt('123456'),
                'is_active' => 1,
            ],
             [
                'ho_va_ten' => 'Hoàng',
                'email' => 'hoang123@gmail.com',
                'so_dien_thoai' => '0338043005',
                'password' => bcrypt('123456'),
                'is_active' => 1,
            ],
             [
                'ho_va_ten' => 'Kiều Phước Lộc',
                'email' => 'phuocloc345@gmail.com',
                'so_dien_thoai' => '0332584556',
                'password' => bcrypt('123456'),
                'is_active' => 1,
            ],
             [
                'ho_va_ten' => 'Thân Đức Nguyên Chương',
                'email' => 'thanducnguyenchuong45@gmail.com',
                'so_dien_thoai' => '0335648550',
                'password' => bcrypt('123456'),
                'is_active' => 1,
            ],
             [
                'ho_va_ten' => 'Võ Khắc Tuấn',
                'email' => 'vokhactuan78@gmail.com',
                'so_dien_thoai' => '0384568956',
                'password' => bcrypt('123456'),
                'is_active' => 1,
            ],
        ]);
    }
}
