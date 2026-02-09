<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BasePeminjamanRuangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_peminjam' => 'required|string|max:100',
            'tanggal_pinjam' => 'required|date',
            'dasar_peminjaman' => 'required|string',
            'keterangan' => 'nullable|string'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_peminjam.required' => 'Nama peminjam harus diisi',
            'tanggal_pinjam.required' => 'Tanggal harus diisi',
            'dasar_peminjaman.required' => 'Dasar peminjaman harus diisi'
        ];
    }
}
