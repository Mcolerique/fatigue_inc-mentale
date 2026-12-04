<?php

namespace App\Http\Requests;

use App\Models\Invention;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Proposition d'une invention depuis la page "Mon compte".
 */
class StoreInventionRequest extends FormRequest
{
    /**
     * Sac d'erreurs dédié : permet de rouvrir l'onglet du formulaire en cas d'erreur.
     *
     * @var string
     */
    protected $errorBag = 'invention';

    public function authorize(): bool
    {
        return $this->user()->can('create', Invention::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom_invention' => ['required', 'string', 'max:255'],
            'date_invention' => ['required', 'date_format:Y-m-d'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['required', 'image', 'max:2048'],
            'themes' => ['required', 'array', 'min:1'],
            'themes.*' => ['integer', 'distinct', 'exists:themes,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nom_invention' => 'nom',
            'date_invention' => 'date',
            'description' => 'description',
            'image' => 'image',
            'themes' => 'thèmes',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'themes.required' => 'Choisissez au moins un thème.',
        ];
    }
}
