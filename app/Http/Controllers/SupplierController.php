<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $suppliers = Supplier::with('user')->latest()->paginate(20);
        return view('suppliers.index', compact('suppliers'));
    }

    public function show(Supplier $supplier)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $supplier->load(['user', 'applications.tender']);
        return view('suppliers.show', compact('supplier'));
    }

    public function profile()
    {
        $user = auth()->user();
        $supplier = $user->supplier ?? new Supplier(['user_id' => $user->id, 'address_country' => 'Timor-Leste']);
        return view('supplier.profile', compact('supplier'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $supplier = $user->supplier;

        $rules = [
            'company_name'          => 'required|string|max:255',
            'trading_name'          => 'nullable|string|max:255',
            'nif_number'            => 'required|string|regex:/^\d{9}$/',
            'sorca_number'          => 'nullable|string|max:50',
            'business_type'         => 'required|in:local,foreign_registered,joint_venture',
            'address_street'        => 'required|string|max:255',
            'address_suco'          => 'nullable|string|max:100',
            'address_district'      => 'required|in:' . implode(',', Supplier::$districts),
            'phone'                 => 'required|string|max:30',
            'email'                 => 'required|email|max:255',
            'website'               => 'nullable|url|max:255',
            'established_year'      => 'required|integer|min:1975|max:' . date('Y'),
            'number_of_employees'   => 'required|integer|min:1',
        ];

        // NIF must be unique (except own record)
        $rules['nif_number'] .= '|unique:suppliers,nif_number' . ($supplier ? ",{$supplier->id}" : '');

        $validated = $request->validate($rules);

        if ($supplier) {
            $supplier->update($validated);
        } else {
            $supplier = Supplier::create([
                ...$validated,
                'user_id'           => $user->id,
                'address_country'   => 'Timor-Leste',
                'status'            => 'pending',
                'registered_at'     => now(),
            ]);
        }

        AuditLog::record('supplier.profile_updated', $supplier, [], $validated);

        return back()->with('success', 'Company profile updated successfully.');
    }

    public function updateStatus(Request $request, Supplier $supplier)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $request->validate(['status' => 'required|in:active,suspended,blacklisted']);

        $old = $supplier->status;
        $supplier->update(['status' => $request->status]);
        AuditLog::record('supplier.status_changed', $supplier, ['status' => $old], ['status' => $request->status]);

        return back()->with('success', "Supplier status updated to {$request->status}.");
    }
}
