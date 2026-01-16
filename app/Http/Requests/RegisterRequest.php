<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'    => 'required|string|max:255',
            'nomor_identitas' => 'required|string|max:255|unique:pendakis,nomor_identitas',
            'no_telepon'      => 'required|string|max:255',
            'email'           => 'required|email|max:255|unique:pendakis,email|unique:users,email',
            'username'        => 'required|string|max:255|unique:users,username',
            'password'        => 'required|min:6|confirmed',

            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'usia'            => 'required|integer|min:1',
            'berat_badan'     => 'required|integer|min:1',
            'tinggi_badan'    => 'required|integer|min:1',

            'alamat'          => 'required|string|max:255',

            // opsional/tergantung form, tapi ada di skema
            'id_kewarganegaraan' => 'required|in:WNI,WNA',
            'id_identitas'       => 'required|in:KTP,Kartu Pelajar,SIM,Passport,KIAS',
            'foto_identitas'     => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ];
    }
}
