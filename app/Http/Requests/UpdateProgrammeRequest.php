<?php

namespace App\Http\Requests;

use App\Models\Programme;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estCoach();
    }

    public function rules(): array
    {
        return [
            'titre' => [
                'required', 'string', 'min:5', 'max:120',
                'unique:programmes,titre,'.$this->route('programme')->id,
            ],
            'niveau' => ['required', 'in:'.implode(',', Programme::NIVEAUX)],
            'semaines' => ['required', 'integer', 'min:1', 'max:52'],
            'seances_par_semaine' => ['required', 'integer', 'min:1', 'max:7'],
            'description' => ['required', 'string', 'min:20', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return (new StoreProgrammeRequest)->messages();
    }
}
