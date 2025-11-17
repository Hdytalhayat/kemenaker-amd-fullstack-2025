<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class StorePetRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'owner_id' => 'required|exists:owners,id',
            'pet_data' => 'required|string', 
            
            
            'name' => [
                'required',
                'string',
                'max:255',
                 
                Rule::unique('pets')->where(function ($query) {
                    return $query->where('owner_id', $this->owner_id)
                                 ->where('type', $this->type); 
                }),
            ],
            'type' => 'required|string|max:255',
            'age_in_years' => 'required|integer|min:0',
            'weight_in_kg' => 'required|numeric|min:0',
        ];
    }


    protected function prepareForValidation()
    {
        
        $petData = $this->input('pet_data');
        
        $cleanedData = trim(preg_replace('/\s+/', ' ', $petData));
        
        $parts = explode(' ', $cleanedData, 4);

        if (count($parts) < 4) {
            $this->merge([
                'name' => null, 'type' => null, 'age_in_years' => null, 'weight_in_kg' => null,
            ]);
            return;
        }

        $name = $parts[0];
        $type = $parts[1];
        $ageStr = $parts[2];
        $weightStr = $parts[3];

        $processedName = Str::upper($name);
        $processedType = Str::upper($type);

        preg_match('/(\d+)/', $ageStr, $ageMatches);
        $processedAge = isset($ageMatches[1]) ? (int) $ageMatches[1] : null;

        $weightStrCleaned = str_replace(',', '.', $weightStr); // Ganti koma dengan titik
        preg_match('/(\d+\.?\d*)/', $weightStrCleaned, $weightMatches);
        $processedWeight = isset($weightMatches[1]) ? (float) $weightMatches[1] : null;

        $this->merge([
            'name' => $processedName,
            'type' => $processedType,
            'age_in_years' => $processedAge,
            'weight_in_kg' => $processedWeight,
        ]);
    }

    public function messages()
    {
        return [
            'pet_data.required' => 'Input data hewan tidak boleh kosong.',
            'name.unique' => 'Pemilik ini sudah memiliki hewan dengan nama dan jenis yang sama.',
            'age_in_years.required' => 'Format usia tidak valid atau tidak ditemukan. Contoh: 2Th.',
            'weight_in_kg.required' => 'Format berat tidak valid atau tidak ditemukan. Contoh: 4.5kg.',
        ];
    }
}