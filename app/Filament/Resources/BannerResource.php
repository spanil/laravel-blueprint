<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Section;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(400),
               
                    Fieldset::make('Group Files')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                    ->image()
                    ->required(),
                    Forms\Components\TextInput::make('link')
                    ->maxLength(400),      
                Forms\Components\Toggle::make('status')
                    ->required(), // ...
                    ])
                    ->columns(3),
                    Section::make('Rate limiting')
                    ->description('Prevent abuse by limiting the number of requests per period')
                    ->schema([
                    Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(400),
                    Forms\Components\TextInput::make('designation')
                    ->required()
                    ->maxLength(400),
                    Forms\Components\TextInput::make('Post')
                    ->required()
                    ->maxLength(400),
                    ]),   

    Tabs::make('Tabs')
    ->tabs([
        Tabs\Tab::make('Tab 1')
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('First')
                    ->maxLength(400),
                    
                    Fieldset::make('Group Files')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                    ->image()
                    ->required(),
                    Forms\Components\TextInput::make('link')
                    ->maxLength(400),      
                Forms\Components\Toggle::make('status')
                    ->required(), // ...
                    ])
                    ->columns(3),
            ]),
        Tabs\Tab::make('Tab 2')
            ->schema([
                Forms\Components\TextInput::make('title')
                ->label('second')
                ->required()
                ->maxLength(400),
                
               
            ]),
        Tabs\Tab::make('Tab 3')
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('third')
                    ->maxLength(400),
                    
                    
            ]),
    ])
                    
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('link')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order')
                    ->searchable(),
                Tables\Columns\IconColumn::make('status')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
