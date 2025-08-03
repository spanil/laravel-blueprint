<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Forms\Form;
use App\Actions\Star;
use App\Actions\ResetStars;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;

class Faq extends Model
{
    use HasFactory;
    protected $fillable = ['question',  'answer', 'status'];

    public static function getForm(){
        return [
            Forms\Components\Textarea::make('question')
                ->required()
                ->columnSpanFull(),
            Forms\Components\Textarea::make('answer')
                ->required()
                ->columnSpanFull(),
            Forms\Components\Toggle::make('status')
                ->required(),
                Actions::make([
                    Action::make('star')
                    ->label('Fill with Factory Data')
                        ->icon('heroicon-m-star')
                        ->visible(function($operation){
                            if($operation != 'create'){
                                return false;
                            }
                            if(!app()->environment('local')){
                                return false;
                            }
                            return true;
                        })
                    
                        ->action(function ($livewire) {
                          $data = Faq::factory()->make()->toArray();
                          $livewire->form->fill($data);
                        }),                   
                ]),                           
        ];
        
        
    }
    
}
