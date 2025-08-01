<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Forms\Form;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = ['title',  'name',  'image', 'short_description','description','speciality','degrees','training','contact_info','work_days','services','status','qualification'];

    protected $casts = [
        'services' => 'array',
        'qualification' => 'array',
    ];

    public static function getForm(){
        return [
            Forms\Components\TextInput::make('title')
                ->required()
                ->label('Post/Designation')
                ->maxLength(400),
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(400),
            Forms\Components\FileUpload::make('image')
                ->image()
                ->label('Image is' )
                ->required(),
            Forms\Components\Textarea::make('short_description')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('description')
                ->columnSpanFull(),
            Forms\Components\TextInput::make('speciality')
                ->maxLength(400),
            Forms\Components\TextInput::make('degrees')
                ->maxLength(400),
            Forms\Components\Textarea::make('training')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('contact_info')
                ->columnSpanFull(),
            Forms\Components\Textarea::make('work_days')
                ->columnSpanFull(),
            Forms\Components\Repeater::make('services')
                ->schema([
                    Forms\Components\TextInput::make('service')
                        ->label('Service')
                        ->required()
                        ->maxLength(255),
                ])
                ->columnSpanFull()
                ->label('Services Offered')
                ->addActionLabel('Add Service')
                ->defaultItems(1)
                ->mutateRelationshipDataBeforeCreateUsing(
                    fn (array $data): array => array_column($data, 'service')
                )
                ->mutateRelationshipDataBeforeSaveUsing(
                    fn (array $data): array => array_column($data, 'service')
                )
                ->dehydrateStateUsing(
                    fn (?array $state): array => 
                        is_string($state) 
                            ? array_map('trim', explode(',', $state)) 
                            : ($state ?? [])
                ),
            
            Forms\Components\CheckBoxList::make('qualification')
                ->searchable()
                ->options([
                    'MBA' => 'MBA',
                    'BBA' => 'BBA',
                    'CBA' => 'CBA',
                ]),      
            Forms\Components\Toggle::make('status')     
                ->required(),
            ];
    }

    
}
