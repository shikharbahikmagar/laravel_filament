<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fields')
                    ->icon(Heroicon::Identification)
                    ->schema([
                        Group::make()
                            ->schema([
                                TextInput::make('name')->placeholder('John Doe'),
                                TextInput::make('email')->email()->required()->placeholder('doe@gmail.com'),
                            ])->columns(2),
                        Group::make()
                            ->schema([
                                TextInput::make('password')->required()->password()->placeholder('enter password'),
                                FileUpload::make('avatar')->disk('public')->directory('avatar'),
                            ])
                    ])->columnSpan(1),
                Section::make('About')
                    ->icon(Heroicon::AcademicCap)
                    ->schema([
                        MarkdownEditor::make('bio')->placeholder('bio...'),
                    ])
            ]);
    }
}
