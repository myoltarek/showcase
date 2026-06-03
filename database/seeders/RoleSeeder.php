<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminPermissions = Permission::all();

        Role::updateOrCreate(['name' => 'Admin', 'slug' => 'admin','created_by'=>'Admin'])
            ->permissions()
            ->sync($adminPermissions->pluck('id'));

        $crmPermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.crm.index','app.crm.cc.view','app.crm.sales.view','app.crm.nps.view'])->get();

        Role::updateOrCreate(['name' => 'CRM', 'slug' => 'crm','created_by'=>'Admin'])
            ->permissions()
            ->sync($crmPermissions->pluck('id'));

        $automotivePermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.automotive.index','app.automotive.service.view','app.automotive.bike.view','app.automotive.vehicle.view'])->get();

        Role::updateOrCreate(['name' => 'Automotive', 'slug' => 'automotive','created_by'=>'Admin'])
            ->permissions()
            ->sync($automotivePermissions->pluck('id'));

        $healthcarePermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.healthcare.index','app.healthcare.hospital.view','app.healthcare.manage'])->get();

        Role::updateOrCreate(['name' => 'Healthcare', 'slug' => 'healthcare','created_by'=>'Admin'])
            ->permissions()
            ->sync($healthcarePermissions->pluck('id'));

        $ecomPermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.ecommerce.index'])->get();

        Role::updateOrCreate(['name' => 'E-Commerce', 'slug' => 'e-commerce','created_by'=>'Admin'])
            ->permissions()
            ->sync($ecomPermissions->pluck('id'));

        $fmcgPermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.fmcg.index','app.fmcg.bp.admin.view','app.fmcg.bp.app.view','app.fmcg.survey.view'])->get();

        Role::updateOrCreate(['name' => 'FMCG', 'slug' => 'fmcg','created_by'=>'Admin'])
            ->permissions()
            ->sync($fmcgPermissions->pluck('id'));

        $operationPermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.operation.index','app.operation.ticket.view','app.operation.stock.view'])->get();

        Role::updateOrCreate(['name' => 'Operation', 'slug' => 'operation','created_by'=>'Admin'])
            ->permissions()
            ->sync($operationPermissions->pluck('id'));

        $idmsPermissions = Permission::with('module')
        ->whereIn('slug',['app.dashboard','app.idms.index','app.idms.prime.view','app.idms.manage'])->get();

        Role::updateOrCreate(['name' => 'IDMS', 'slug' => 'idms','created_by'=>'Admin'])
            ->permissions()
            ->sync($idmsPermissions->pluck('id'));

    }
}
