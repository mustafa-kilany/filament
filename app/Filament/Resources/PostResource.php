<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers\AuthorsRelationManager;
use App\Filament\Resources\PostResource\RelationManagers\CommentRelationManager;
use App\Models\Post;
use Dom\Comment;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Post Tabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Basic Info')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make('📝 Basic Information')
                                    ->description('Provide the core details for this post.')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Title')
                                            ->placeholder('Enter post title')
                                            ->hint('Should be unique and descriptive.')
                                            ->required()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->columnSpanFull(),

                                        TextInput::make('slug')
                                            ->label('Slug')
                                            ->placeholder('Unique slug (URL identifier)')
                                            ->hint('Auto-generate based on title if needed.')
                                            ->required()
                                            ->minLength(3)
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->columnSpanFull(),

                                        ColorPicker::make('color')
                                            ->label('Theme Color')
                                            ->helperText('Used for post-related UI elements.')
                                            ->rules(['required']),

                                        Select::make('category_id')
                                            ->relationship('category', 'name')
                                            ->label('Category')
                                            ->searchable()
                                            ->helperText('Select the category this post belongs to.')
                                            ->rules(['required']),

                                        Checkbox::make('published')
                                            ->label('Mark as Published')
                                            ->helperText('Check this to make the post publicly visible.')
                                            ->default(false),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Content')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('📄 Content & Media')
                                    ->description('Write your content and upload related media.')
                                    ->schema([
                                        MarkdownEditor::make('content')
                                            ->label('Content')
                                            ->placeholder('Write the full post content...')
                                            ->helperText('Use Markdown for formatting.')
                                            ->rules(['required', 'string', 'min:10'])
                                            ->columnSpanFull(),

                                        TagsInput::make('tags')
                                            ->label('Tags')
                                            ->placeholder('e.g., Laravel, PHP...')
                                            ->suggestions(['laravel', 'php', 'web', 'tutorial'])
                                            ->helperText('Helps categorize and search posts.')
                                            ->nullable(),

                                        FileUpload::make('thumbnail')
                                            ->label('Thumbnail Image')
                                            ->disk('public')
                                            ->directory('thumbnails')
                                            ->image()
                                            ->imagePreviewHeight('150')
                                            ->preserveFilenames()
                                            ->maxSize(2048)
                                            ->nullable()
                                            ->helperText('Optional. Maximum size: 2MB.'),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),
                            ]),
                        Forms\Components\Tabs\Tab::make('Meta Data')
                            ->icon('heroicon-o-user-group')
                            ->schema([
                                Section::make('👥 Authors')
                                    ->description('Select authors who contributed to this post.')
                                    ->schema([
                                        Select::make('authors')
                                            ->relationship('authors', 'name')
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->label('Authors')
                                            ->helperText('You can select one or more authors.')
                                    ])
                                    ->columns(1)
                                    ->collapsible(),
                            ]),
                    ])
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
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

    public static function getRelations(): array
    {
        return [
            AuthorsRelationManager::class,
            CommentRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
