<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\PracticeArea;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [];
        foreach (config('cyd.permissions') as $slug) {
            [$module] = explode('.', $slug, 2);
            $permissions[$slug] = Permission::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => Str::of($slug)->replace(['.', '_'], ' ')->title()->toString(),
                    'module' => $module,
                ]
            );
        }

        $privilegedSlugs = ['super_admin', 'administrator', 'founder_management'];
        $rolePermissions = [
            'super_admin' => config('cyd.permissions'),
            'administrator' => array_values(array_diff(config('cyd.permissions'), ['roles.manage', 'backup.manage'])),
            'founder_management' => [
                'dashboard.view', 'enquiries.manage', 'clients.manage', 'cases.manage',
                'lawyers.manage', 'lawyers.approve', 'reports.view', 'audit.view',
                'seminars.manage', 'campaigns.manage', 'campaigns.approve_send',
                'ai.crm_assistant', 'ai.content_assistant',
            ],
            'senior_advocate' => [
                'dashboard.view', 'clients.manage', 'cases.manage', 'cases.view_assigned',
                'case_updates.publish', 'case_updates.internal_notes', 'documents.manage',
                'documents.view_private', 'appointments.manage', 'tasks.manage',
                'ai.crm_assistant', 'ai.document_assistant',
            ],
            'advocate' => [
                'dashboard.view', 'cases.view_assigned', 'case_updates.publish',
                'case_updates.internal_notes', 'documents.manage', 'documents.view_private',
                'appointments.manage', 'tasks.manage', 'ai.document_assistant',
            ],
            'immigration_consultant' => [
                'dashboard.view', 'leads.manage', 'enquiries.manage', 'clients.manage',
                'cases.view_assigned', 'case_updates.publish', 'documents.manage',
                'documents.view_private', 'appointments.manage', 'follow_ups.manage',
                'ai.document_assistant', 'ai.crm_assistant',
            ],
            'crm_manager' => [
                'dashboard.view', 'leads.manage', 'enquiries.manage', 'clients.manage',
                'appointments.manage', 'follow_ups.manage', 'tasks.manage', 'reports.view',
                'ai.crm_assistant', 'consent.manage',
            ],
            'marketing_manager' => [
                'dashboard.view', 'seminars.manage', 'campaigns.manage', 'templates.manage',
                'seo.manage', 'cms.manage', 'reports.view', 'ai.content_assistant',
            ],
            'accountant' => [
                'dashboard.view', 'invoices.manage', 'payments.manage', 'reports.view',
            ],
            'client' => [],
            'registered_lawyer' => ['cases.view_assigned', 'case_updates.publish', 'documents.view_private'],
        ];

        foreach (config('cyd.roles') as $slug => $name) {
            $role = Role::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $name . ' role for CYM Legal Associates',
                    'is_privileged' => in_array($slug, $privilegedSlugs, true),
                ]
            );

            $permIds = collect($rolePermissions[$slug] ?? [])
                ->map(fn ($p) => $permissions[$p]->id ?? null)
                ->filter()
                ->all();
            $role->permissions()->sync($permIds);
        }

        foreach (config('cyd.advocate_practice_areas') as $area) {
            $category = str_contains(strtolower($area), 'immigration')
                ? 'immigration'
                : (str_contains(strtolower($area), 'documentation') || str_contains(strtolower($area), 'drafting')
                    ? 'documentation'
                    : 'legal');

            PracticeArea::firstOrCreate(
                ['slug' => Str::slug($area)],
                [
                    'name' => $area,
                    'category' => $category,
                    'description' => "Dedicated legal expertise and consultation in {$area}.",
                    'is_active' => true,
                ]
            );
        }
    }
}
