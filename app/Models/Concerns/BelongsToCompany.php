<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LogicException;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Global Workspace Scope
        |--------------------------------------------------------------------------
        */

        static::addGlobalScope('company', function (Builder $builder) {

            // Allow console operations such as migrations and seeders.
            if (app()->runningInConsole() && ! Auth::check()) {
                return;
            }

            // Unauthenticated web requests cannot retrieve company records.
            if (! Auth::check()) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $companyId = Auth::user()?->company_id;

            // Fail closed if the authenticated user has no workspace.
            if (! $companyId) {
                $builder->whereRaw('1 = 0');

                return;
            }

            $builder->where(
                $builder->getModel()->qualifyColumn('company_id'),
                $companyId
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Automatically Assign Workspace
        |--------------------------------------------------------------------------
        */

        static::creating(function ($model) {

            // Console-created records must explicitly supply company_id
            // when they belong to a particular workspace.
            if (app()->runningInConsole() && ! Auth::check()) {
                return;
            }

            // Require authentication for web-created records.
            if (! Auth::check()) {
                throw new LogicException(
                    'An authenticated user is required to create company records.'
                );
            }

            $companyId = Auth::user()?->company_id;

            if (! $companyId) {
                throw new LogicException(
                    'The signed-in user must belong to a company workspace.'
                );
            }

            $model->company_id = $companyId;
        });
    }
}
