<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * Ambil data user yang aktif
    */
    public function collection()
    {
        return User::where('presence', 1)->get();
    }

    /**
    * Tentukan Judul Kolom (Sesuai gambar kamu)
    */
    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Password',
        ];
    }

    /**
    * Logika Mapping (Sesuai gambar kamu)
    */
    public function map($user): array
    {
        // Logika password: 4 huruf depan email + ID user
        $emailPart = substr($user->email, 0, 4);
        $defaultPassword = $emailPart . $user->id;

        return [
            $user->name,
            $user->email,
            // Jika is_password_updated bernilai 1, tampilkan teks khusus
            $user->is_password_updated 
                ? 'This account already edited the password' 
                : $defaultPassword,
        ];
    }
}