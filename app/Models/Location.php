<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Forms\Form;

class Location extends Model
{
    protected $fillable = ['district_id',  'location_name_en'];
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public static function getForm(){
        return [
            Forms\Components\Select::make('district_id')
                ->required()
                ->columnSpanFull()
                ->relationship('district','district_name_en')
                ->searchable(),
            Forms\Components\TextInput::make('location_name_en')
                ->required()
                ->label('Location Name')
                ->columnSpanFull()
                ->maxLength(500),
            
        ];
    }
   

}
