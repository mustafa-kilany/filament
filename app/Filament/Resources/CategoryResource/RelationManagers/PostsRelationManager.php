<?php

namespace App\Filament\Resources\CategoryResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Dom\Text;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;


class PostsRelationManager extends RelationManager
{
    protected static string $relationship = 'posts';

    public function form(Form $form): Form
    {
        return $form
           ->schema([
                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->placeholder('Enter post title')
                            ->rules(['required', 'string', 'min:3', 'max:255', 'unique:posts,title'])
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->placeholder('Unique slug')
                            ->rules(['required', 'string', 'min:3', 'max:255', 'unique:posts,slug'])
                            ->columnSpanFull(),
                        ColorPicker::make('color')
                            ->label('Color')
                            ->rules(['required']),
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->label('Category')
                            ->rules(['required']),
                        Checkbox::make('published')
                            ->label('Published')
                            ->default(false),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->description('Post details'),

                Section::make('Content & Media')
                    ->schema([
                        MarkdownEditor::make('content')
                            ->label('Content')
                            ->placeholder('Write your post content here...')
                            ->rules(['required', 'string', 'min:10']),
                        TagsInput::make('tags')
                            ->label('Tags')
                            ->placeholder('Add tags...')
                            ->suggestions(['laravel', 'php', 'web', 'tutorial'])
                            ->nullable(),
                        FileUpload::make('thumbnail')
                            ->disk('public')
                            ->directory('thumbnails')
                            ->image()
                            ->maxSize(2048) // 2MB
                            ->label('Thumbnail')
                            ->imagePreviewHeight('150')
                            ->preserveFilenames()
                            ->nullable()
                            ->rules(['nullable', 'image', 'max:2048']),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->description('Content and media for the post'),
            ])
            ->columns(1);
    }

    public function table(Table $table): Table
    {
         return $table
            ->columns([

                TextColumn::make('title')
                ->searchable()
                ->sortable()
                ->label('Post Title'),
                TextColumn::make('slug')
                ->searchable()
                ->sortable()
                ->label('Post Slug'),
                ColorColumn::make('color'),
                ImageColumn::make('thumbnail')
                    ->disk('public'),
                CheckboxColumn::make('published'),
                TextColumn::make('category.name')
                    ->label('Category'),
                TextColumn::make('created_at')
                    ->date()
                    ->label('Published At'),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
