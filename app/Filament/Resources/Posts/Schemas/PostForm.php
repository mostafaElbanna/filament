<?php
namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    TextInput::make('title')
                        ->required(),
                    RichEditor::make('content')
                        ->required(),
                ]),
                FileUpload::make('thumbnail')->image()->disk('public')->directory('posts')
                    ->required(fn(string $context): bool => $context == 'create'),
                TextInput::make('slug')
                    ->required(),
                Select::make('category_id')
                    ->relationship(name: 'category', titleAttribute: 'name')
                    ->required(),
                Toggle::make('published')
                    ->required(),
                TagsInput::make('tags')
                ,
            ]);
    }
}
