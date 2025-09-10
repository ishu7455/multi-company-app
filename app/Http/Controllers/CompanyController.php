<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\UserActiveCompany;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Auth::user()->companies()->get();
        $activeCompany = UserActiveCompany::where('user_id', Auth::id())->first();

        return view('companies.index', compact('companies', 'activeCompany'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'address'  => 'required|string|max:500',
            'industry' => 'required|string|max:255',
        ]);

        $company = Auth::user()->companies()->create([
            'name'     => $request->name,
            'address'  => $request->address,
            'industry' => $request->industry,
        ]);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function edit($id)
    {
        $company = Auth::user()->companies()->find($id);

        if (!$company) {
            return redirect()->route('companies.index')->with('error', 'Company not found.');
        }

        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $company = Auth::user()->companies()->find($id);

        if (!$company) {
            return redirect()->route('companies.index')->with('error', 'Company not found.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'address'  => 'required|string|max:500',
            'industry' => 'required|string|max:255',
        ]);

        $company->update($request->only(['name', 'address', 'industry']));

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy($id)
    {
        $company = Auth::user()->companies()->find($id);

        if (!$company) {
            return redirect()->route('companies.index')->with('error', 'Company not found.');
        }

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }

    public function switchActive($id)
    {
        $company = Auth::user()->companies()->find($id);

        if (!$company) {
            return redirect()->route('companies.index')->with('error', 'Company not found.');
        }

        UserActiveCompany::updateOrCreate(
            ['user_id' => Auth::id()],
            ['company_id' => $company->id]
        );

        return redirect()->route('companies.index')->with('success', 'Active company switched successfully.');
    }
}
