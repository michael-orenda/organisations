<?php

namespace Rminchrist\Organisations\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Rminchrist\Organisations\Models\Organisation;

class OrganisationController extends Controller
{
    public function index()
    {
        return Organisation::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'parent_id' => 'nullable|integer']);
        return Organisation::create($data);
    }

    public function show(Organisation $organisation)
    {
        return $organisation;
    }

    public function update(Request $request, Organisation $organisation)
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'parent_id' => 'nullable|integer']);
        $organisation->update($data);
        return $organisation;
    }

    public function destroy(Organisation $organisation)
    {
        $organisation->delete();
        return response()->noContent();
    }

    public function ancestors(Organisation $organisation)
    {
        //return $organisation->ancestors()->get();
        return response()->json($organisation->ancestors());
    }

    public function descendants(Organisation $organisation)
    {
        
        return response()->json([
            'ancestors' => $organisation->ancestors(),
            'organisation' => $organisation,
            'descendants' => $organisation->descendants(),
        ]);
    }
}
