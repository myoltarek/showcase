<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [

            'Dashboard' => [
                ['Access', 'app.dashboard'],
            ],

            'CRM' => [
                ['Access', 'app.crm.index'],
                ['Contact Center View', 'app.crm.cc.view'],
                ['Sales View', 'app.crm.sales.view'],
                ['NPS View', 'app.crm.nps.view'],
            ],

            'IDMS' => [
                ['Access', 'app.idms.index'],
                ['Prime View', 'app.idms.prime.view'],
                ['Manage', 'app.idms.manage'],
            ],

            'Automotive' => [
                ['Access', 'app.automotive.index'],
                ['Service View', 'app.automotive.service.view'],
                ['Bike View', 'app.automotive.bike.view'],
                ['Vehicle View', 'app.automotive.vehicle.view'],
            ],

            'Healthcare' => [
                ['Access', 'app.healthcare.index'],
                ['Hospital View', 'app.healthcare.hospital.view'],
                ['Manage', 'app.healthcare.manage'],
            ],

            'E-Commerce' => [
                ['Access', 'app.ecommerce.index'],
                // ['Order View', 'app.ecom.order.view'],
                // ['Manage', 'app.ecom.manage'],
            ],

            'FMCG' => [
                ['Access', 'app.fmcg.index'],
                ['BP Admin View', 'app.fmcg.bp.admin.view'],
                ['BP App View', 'app.fmcg.bp.app.view'],
                ['Survey View', 'app.fmcg.survey.view'],
            ],

            'Operation' => [
                ['Access', 'app.operation.index'],
                ['Ticket View', 'app.operation.ticket.view'],
                ['Stock View', 'app.operation.stock.view'],
            ],

            'Agriculture' => [
                ['Access', 'app.agro.index'],
                ['Farm View', 'app.agro.farm.view'],
                // ['Manage', 'app.agro.manage'],
            ],

            'User & Role' => [
                ['Access', 'app.user.index'],
                ['Create User', 'app.user.create'],
                ['Edit User', 'app.user.edit'],
                ['Delete User', 'app.user.delete'],

                ['Access Role', 'app.role.index'],
                ['Create Role', 'app.role.create'],
                ['Edit Role', 'app.role.edit'],
                ['Delete Role', 'app.role.delete'],
            ],

            'Setting' => [
                ['Access', 'app.setting.index'],
                ['Edit', 'app.setting.edit'],
            ],
        ];

        foreach ($modules as $moduleName => $permissions) {

            $module = Module::updateOrCreate(
                ['name' => $moduleName],
                ['name' => $moduleName]
            );

            foreach ($permissions as $permission) {

                Permission::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'slug' => $permission[1],
                    ],
                    [
                        'name' => $permission[0],
                    ]
                );
            }
        }
    }
}
