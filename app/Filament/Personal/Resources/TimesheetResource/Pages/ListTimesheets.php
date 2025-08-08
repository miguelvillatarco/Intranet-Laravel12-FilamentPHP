<?php

namespace App\Filament\Personal\Resources\TimesheetResource\Pages;

use App\Filament\Personal\Resources\TimesheetResource;
use App\Imports\MyTimesheetImport;
use App\Models\Timesheet;
use Carbon\Carbon;
use EightyNine\ExcelImport\ExcelImportAction;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListTimesheets extends ListRecords
{
    protected static string $resource = TimesheetResource::class;

    protected function getHeaderActions(): array
    {
        $lastTimesheet = Timesheet::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->first();

        if ($lastTimesheet == null) {
            return [
                Action::make('inWork')
                ->label('Entrar a trabajar')
                ->color('success')
                ->requiresConfirmation()
                ->action(function (){
                    $user = Auth::user();
                    $timesheet = new Timesheet();
                    $timesheet->calendar_id = 1;
                    $timesheet->user_id = $user->id;
                    $timesheet->day_in = Carbon::now();
                    $timesheet->type= 'work';
                    $timesheet->save();
                }),
                Actions\CreateAction::make(),
            ];
        }

        return [
            Action::make('inWork')
            ->label('Entrar a trabajar')
            ->color('success')
            ->visible(!$lastTimesheet->day_out == null)
            ->disabled($lastTimesheet->day_out == null)
            ->requiresConfirmation()
            ->action(function (){
                $user = Auth::user();
                $timesheet = new Timesheet();
                $timesheet->calendar_id = 1;
                $timesheet->user_id = $user->id;
                $timesheet->day_in = Carbon::now();
                $timesheet->type= 'work';
                $timesheet->save();

                Notification::make()
                ->title('Has entrado a trabajar')
                ->body('Has empezado a trabajar a las: '.Carbon::now())
                ->color('success')
                ->success()
                ->send();

            }),

             Action::make('stopWork')
            ->label('Parar de Trabajar')
            ->color('success')
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type != 'pause')
            ->disabled(!$lastTimesheet->day_out == null)
            ->requiresConfirmation()
            ->action(function () use ($lastTimesheet){
                $lastTimesheet->day_out = Carbon:: now();
                $lastTimesheet->save();

                Notification::make()
                ->title('Has parado de trabajar')
                ->color('success')
                ->success()
                ->send();
            }),

            Action::make('inPause')
            ->label('Comenzar Pausa')
            ->color('info')
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type != 'pause')
            ->disabled(!$lastTimesheet->day_out == null)
            ->requiresConfirmation()
            ->action(function () use ($lastTimesheet){
                $lastTimesheet->day_out = Carbon:: now();
                $lastTimesheet->save();
                $timesheet = new Timesheet();
                $timesheet->calendar_id = 1;
                $timesheet->user_id = Auth::user()->id;
                $timesheet->day_in = Carbon::now();
                $timesheet->type= 'pause';
                $timesheet->save();

                Notification::make()
                ->title('Has comenzado tu pausa')
                ->color('info')
                ->success()
                ->send();
            }),

             Action::make('stopPause')
            ->label('Parar Pausa')
            ->color('info')
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type == 'pause')
            ->disabled(!$lastTimesheet->day_out == null)
            ->requiresConfirmation()
            ->action(function () use ($lastTimesheet){
                $lastTimesheet->day_out = Carbon:: now();
                $lastTimesheet->save();
                $timesheet = new Timesheet();
                $timesheet->calendar_id = 1;
                $timesheet->user_id = Auth::user()->id;
                $timesheet->day_in = Carbon::now();
                $timesheet->type= 'work';
                $timesheet->save();
                Notification::make()
                ->title('Has terminado tu pausa')
                ->color('info')
                ->success()
                ->send();
            }),

            Actions\CreateAction::make(),
            ExcelImportAction::make()->color("info")->use(MyTimesheetImport::class),

        ];
    }
}
