<?php

namespace App\Filament\Pages;

use App\Support\DatabaseMigrationException;
use App\Support\DatabaseMigrationRunner;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Throwable;

class RunMigrations extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    protected static ?string $navigationLabel = 'Run Migrations';

    protected static ?string $title = 'Run Database Migrations';

    protected string $view = 'filament.pages.run-migrations';

    protected static \UnitEnum|string|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('runMigrations')
                ->label('Run Migrations')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Back up the database and run migrations?')
                ->modalDescription('A compressed MySQL backup will be created in private application storage and verified first. Migrations will run only after the backup passes verification. Laravel optimization will run only if migrations succeed.')
                ->modalSubmitActionLabel('Create backup and run migrations')
                ->action(function (): void {
                    abort_unless(auth()->user()?->hasRole('admin'), 403);

                    try {
                        $backupFilename = app(DatabaseMigrationRunner::class)->run();

                        Notification::make()
                            ->title('Migrations completed')
                            ->body("Private database backup saved as {$backupFilename}.")
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        logger()->error('Manual database maintenance failed.', [
                            'exception_class' => $exception::class,
                        ]);

                        $message = $exception instanceof DatabaseMigrationException
                            ? $exception->getMessage()
                            : 'The database maintenance action failed unexpectedly. Check the server logs; no credentials were included in this notification.';

                        Notification::make()
                            ->title('Database maintenance failed')
                            ->body($message)
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),
        ];
    }
}
